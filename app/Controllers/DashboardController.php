<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Repositories\PokemonRepository;
use App\Repositories\TaskRepository;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $filter = $_GET['filtro'] ?? 'todas';

        if (!in_array($filter, ['todas', 'pendentes', 'concluidas'])) {
            $filter = 'todas';
        }

        $userId = Auth::id();
        $tasks = new TaskRepository();
        $pokemons = new PokemonRepository();

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'filter' => $filter,
            'tasks' => $tasks->allByUser($userId, $filter),
            'stats' => $tasks->stats($userId),
            'team' => $pokemons->team($userId),
            'totalPokemon' => $pokemons->countByUser($userId),
        ]);
    }
}