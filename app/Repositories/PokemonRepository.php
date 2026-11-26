<?php

namespace App\Repositories;

use App\Models\Pokemon;

class PokemonRepository extends Repository
{
    public function allByUser($userId, $filter = 'todos', $search = '')
    {
        $sql = 'SELECT * FROM pokemons WHERE user_id = ?';
        $params = [$userId];

        if ($filter === 'time') {
            $sql .= ' AND in_team = 1';
        }

        if ($search !== '') {
            $sql .= ' AND (species LIKE ? OR nickname LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY in_team DESC, pokedex_number ASC, level DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $this->map($stmt->fetchAll());
    }

    public function team($userId)
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM pokemons WHERE user_id = ? AND in_team = 1 ORDER BY level DESC LIMIT ' . Pokemon::MAX_TEAM
        );
        $stmt->execute([$userId]);

        return $this->map($stmt->fetchAll());
    }

    public function find($id, $userId)
    {
        $stmt = $this->db->prepare('SELECT * FROM pokemons WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();

        return $row ? Pokemon::fromArray($row) : null;
    }

    public function countByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM pokemons WHERE user_id = ?');
        $stmt->execute([$userId]);

        return (int) $stmt->fetchColumn();
    }

    public function countTeam($userId, $ignoreId = null)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM pokemons WHERE user_id = ? AND in_team = 1 AND id <> ?');
        $stmt->execute([$userId, $ignoreId ?? 0]);

        return (int) $stmt->fetchColumn();
    }

    public function create(Pokemon $pokemon)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pokemons (user_id, pokedex_number, species, nickname, type, level, in_team, captured_at)
             VALUES (:user_id, :number, :species, :nickname, :type, :level, :in_team, :captured_at)'
        );

        $stmt->execute($this->params($pokemon) + ['user_id' => $pokemon->userId]);

        $pokemon->id = (int) $this->db->lastInsertId();

        return $pokemon;
    }

    public function update(Pokemon $pokemon)
    {
        $stmt = $this->db->prepare(
            'UPDATE pokemons
                SET pokedex_number = :number, species = :species, nickname = :nickname,
                    type = :type, level = :level, in_team = :in_team, captured_at = :captured_at
              WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute($this->params($pokemon) + [
            'id' => $pokemon->id,
            'user_id' => $pokemon->userId,
        ]);
    }

    public function delete($id, $userId)
    {
        $stmt = $this->db->prepare('DELETE FROM pokemons WHERE id = ? AND user_id = ?');

        return $stmt->execute([$id, $userId]);
    }

    private function params(Pokemon $pokemon)
    {
        return [
            'number' => $pokemon->number,
            'species' => $pokemon->species,
            'nickname' => $pokemon->nickname ?: null,
            'type' => $pokemon->type,
            'level' => $pokemon->level,
            'in_team' => $pokemon->inTeam ? 1 : 0,
            'captured_at' => $pokemon->capturedAt ?: null,
        ];
    }

    private function map(array $rows)
    {
        return array_map(function ($row) {
            return Pokemon::fromArray($row);
        }, $rows);
    }
}