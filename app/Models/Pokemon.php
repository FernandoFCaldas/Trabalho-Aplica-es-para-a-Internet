<?php

namespace App\Models;

class Pokemon
{
    const MAX_TEAM = 6;

    const SPECIES = [
        1 => 'Bulbasaur',
        4 => 'Charmander',
        7 => 'Squirtle',
        25 => 'Pikachu',
        133 => 'Eevee',
    ];

    const TYPES = [
        'normal' => 'Normal',
        'fogo' => 'Fogo',
        'agua' => 'Água',
        'planta' => 'Planta',
        'eletrico' => 'Elétrico',
        'gelo' => 'Gelo',
        'lutador' => 'Lutador',
        'venenoso' => 'Venenoso',
        'terrestre' => 'Terrestre',
        'voador' => 'Voador',
        'psiquico' => 'Psíquico',
        'inseto' => 'Inseto',
        'pedra' => 'Pedra',
        'fantasma' => 'Fantasma',
        'dragao' => 'Dragão',
        'sombrio' => 'Sombrio',
        'aco' => 'Aço',
        'fada' => 'Fada',
    ];

    const STARTERS = [
        'bulbasaur' => ['number' => 1, 'species' => 'Bulbasaur', 'type' => 'planta'],
        'charmander' => ['number' => 4, 'species' => 'Charmander', 'type' => 'fogo'],
        'squirtle' => ['number' => 7, 'species' => 'Squirtle', 'type' => 'agua'],
        'pikachu' => ['number' => 25, 'species' => 'Pikachu', 'type' => 'eletrico'],
    ];

    public $id;
    public $userId;
    public $number;
    public $species = '';
    public $nickname = '';
    public $type = '';
    public $level = 5;
    public $inTeam = false;
    public $capturedAt;
    public $createdAt;

    public static function fromArray(array $data)
    {
        $pokemon = new self();
        $pokemon->id = isset($data['id']) ? (int) $data['id'] : null;
        $pokemon->userId = isset($data['user_id']) ? (int) $data['user_id'] : null;
        $pokemon->number = (int) ($data['pokedex_number'] ?? 0);
        $pokemon->species = $data['species'] ?? '';
        $pokemon->nickname = $data['nickname'] ?? '';
        $pokemon->type = $data['type'] ?? '';
        $pokemon->level = (int) ($data['level'] ?? 5);
        $pokemon->inTeam = !empty($data['in_team']);
        $pokemon->capturedAt = $data['captured_at'] ?? null;
        $pokemon->createdAt = $data['created_at'] ?? null;

        return $pokemon;
    }

    public static function fromStarter($key)
    {
        $starter = self::starter($key);

        $pokemon = new self();
        $pokemon->number = $starter['number'];
        $pokemon->species = $starter['species'];
        $pokemon->type = $starter['type'];
        $pokemon->level = 5;
        $pokemon->inTeam = true;
        $pokemon->capturedAt = date('Y-m-d');

        return $pokemon;
    }

    public static function starter($key)
    {
        return self::STARTERS[$key] ?? self::STARTERS['pikachu'];
    }

    public static function sprite($number)
    {
        return 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/' . (int) $number . '.png';
    }

    public static function typeLabel($type)
    {
        return self::TYPES[$type] ?? '';
    }

    public function spriteUrl()
    {
        return self::sprite($this->number);
    }

    public function displayName()
    {
        return $this->nickname !== '' && $this->nickname !== null ? $this->nickname : $this->species;
    }

    public function dexNumber()
    {
        return '#' . str_pad($this->number, 4, '0', STR_PAD_LEFT);
    }
}