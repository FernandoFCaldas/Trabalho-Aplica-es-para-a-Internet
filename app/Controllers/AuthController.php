<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Pokemon;
use App\Models\User;
use App\Repositories\PokemonRepository;
use App\Repositories\UserRepository;

class AuthController extends Controller
{
    private $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function home()
    {
        $this->redirect(Auth::check() ? '/dashboard' : '/login');
    }

    public function loginForm()
    {
        $this->guestOnly();
        $this->view('auth/login', ['title' => 'Entrar'], 'auth');
    }

    public function login()
    {
        $this->guestOnly();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->users->findByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            Session::flash('error', 'E-mail ou senha incorretos.');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/login');
        }

        Auth::login($user);

        Session::flash('success', 'Bem-vindo de volta, treinador!');
        $this->redirect('/dashboard');
    }

    public function registerForm()
    {
        $this->guestOnly();
        $this->view('auth/register', ['title' => 'Criar conta'], 'auth');
    }

    public function register()
    {
        $this->guestOnly();

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'starter' => $_POST['starter'] ?? '',
        ];
        $password = $_POST['password'] ?? '';
        $confirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];

        if (mb_strlen($data['name']) < 3) {
            $errors['name'] = 'Seu nome precisa ter pelo menos 3 letras.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Nome muito grande.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido.';
        } elseif ($this->users->emailExists($data['email'])) {
            $errors['email'] = 'Já existe um treinador com esse e-mail.';
        }

        if (strlen($password) < 6) {
            $errors['password'] = 'A senha precisa ter no mínimo 6 caracteres.';
        } elseif ($password !== $confirmation) {
            $errors['password_confirmation'] = 'As senhas não conferem.';
        }

        if (!isset(Pokemon::STARTERS[$data['starter']])) {
            $errors['starter'] = 'Escolha seu Pokémon inicial.';
        }

        if ($errors) {
            $this->backWithErrors('/register', $errors, $data);
        }

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = password_hash($password, PASSWORD_BCRYPT);
        $user->starter = $data['starter'];

        $this->users->create($user);

        $starter = Pokemon::fromStarter($user->starter);
        $starter->userId = $user->id;
        (new PokemonRepository())->create($starter);

        Auth::login($user);

        Session::flash('success', 'Conta criada! Sua jornada com ' . $starter->species . ' começa agora.');
        $this->redirect('/dashboard');
    }

    public function logout()
    {
        Auth::logout();

        Session::flash('success', 'Você saiu da sua conta. Até a próxima jornada!');
        $this->redirect('/login');
    }
}