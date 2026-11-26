<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Pokemon;
use App\Repositories\PokemonRepository;

class PokemonController extends Controller
{
    private $pokemons;

    public function __construct()
    {
        $this->requireAuth();
        $this->pokemons = new PokemonRepository();
    }

    public function index()
    {
        $filter = $_GET['filtro'] ?? 'todos';
        $search = trim($_GET['busca'] ?? '');

        if (!in_array($filter, ['todos', 'time'])) {
            $filter = 'todos';
        }

        $userId = Auth::id();

        $this->view('pokemon/index', [
            'title' => 'Meus Pokémon',
            'filter' => $filter,
            'search' => $search,
            'pokemons' => $this->pokemons->allByUser($userId, $filter, $search),
            'total' => $this->pokemons->countByUser($userId),
            'teamCount' => $this->pokemons->countTeam($userId),
        ]);
    }

    public function create()
    {
        $pokemon = new Pokemon();
        $pokemon->capturedAt = date('Y-m-d');

        $this->view('pokemon/form', [
            'title' => 'Registrar Pokémon',
            'pokemon' => $pokemon,
        ]);
    }

    public function store()
    {
        $pokemon = $this->fill(new Pokemon());
        $pokemon->userId = Auth::id();

        $errors = $this->validate($pokemon);

        if ($errors) {
            $this->backWithErrors('/pokemon/create', $errors);
        }

        $this->pokemons->create($pokemon);

        Session::flash('success', $pokemon->displayName() . ' foi registrado na sua Pokédex!');
        $this->redirect('/pokemon');
    }

    public function edit($id)
    {
        $pokemon = $this->findOrFail($id);

        $this->view('pokemon/form', [
            'title' => 'Editar ' . $pokemon->displayName(),
            'pokemon' => $pokemon,
        ]);
    }

    public function update($id)
    {
        $pokemon = $this->findOrFail($id);
        $this->fill($pokemon);

        $errors = $this->validate($pokemon);

        if ($errors) {
            $this->backWithErrors('/pokemon/' . $pokemon->id . '/edit', $errors);
        }

        $this->pokemons->update($pokemon);

        Session::flash('success', 'Dados de ' . $pokemon->displayName() . ' atualizados.');
        $this->redirect('/pokemon');
    }

    public function destroy($id)
    {
        $pokemon = $this->findOrFail($id);

        $this->pokemons->delete($pokemon->id, Auth::id());

        Session::flash('success', $pokemon->displayName() . ' foi solto na natureza. Tchau, tchau!');
        $this->redirect('/pokemon');
    }

    private function findOrFail($id)
    {
        $pokemon = $this->pokemons->find((int) $id, Auth::id());

        if (!$pokemon) {
            Session::flash('error', 'Pokémon não encontrado.');
            $this->redirect('/pokemon');
        }

        return $pokemon;
    }

    private function fill(Pokemon $pokemon)
    {
        $pokemon->number = (int) ($_POST['pokedex_number'] ?? 0);
        $pokemon->species = Pokemon::SPECIES[$pokemon->number] ?? '';
        $pokemon->nickname = trim($_POST['nickname'] ?? '');
        $pokemon->type = $_POST['type'] ?? '';
        $pokemon->level = (int) ($_POST['level'] ?? 0);
        $pokemon->capturedAt = trim($_POST['captured_at'] ?? '') ?: null;
        $pokemon->inTeam = isset($_POST['in_team']);

        return $pokemon;
    }

    private function validate(Pokemon $pokemon)
    {
        $errors = [];

        if (!isset(Pokemon::SPECIES[$pokemon->number])) {
            $errors['pokedex_number'] = 'Escolha um Pokémon.';
        }

        if (mb_strlen($pokemon->nickname) > 50) {
            $errors['nickname'] = 'O apelido pode ter no máximo 50 caracteres.';
        }

        if (!isset(Pokemon::TYPES[$pokemon->type])) {
            $errors['type'] = 'Escolha o tipo.';
        }

        if ($pokemon->level < 1 || $pokemon->level > 100) {
            $errors['level'] = 'O nível vai de 1 a 100.';
        }

        if ($pokemon->capturedAt && !valid_date($pokemon->capturedAt)) {
            $errors['captured_at'] = 'Data inválida.';
        }

        if ($pokemon->inTeam && $this->pokemons->countTeam($pokemon->userId, $pokemon->id) >= Pokemon::MAX_TEAM) {
            $errors['in_team'] = 'Seu time já tem ' . Pokemon::MAX_TEAM . ' Pokémon. Tire algum do time antes.';
        }

        return $errors;
    }
}