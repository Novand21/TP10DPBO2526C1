<?php

// Model for interacting with the `pokemons` table
class Pokemon
{
    private PDO $db;

    // Injects the PDO database connection
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Retrieves all Pokémons joined with their element type and owner trainer details
    public function getAll(): array
    {
        $sql = "SELECT p.*, t.name AS type_name, t.color_code, tr.name AS trainer_name
                FROM pokemons p
                JOIN types t ON p.type_id = t.id
                JOIN trainers tr ON p.trainer_id = tr.id
                ORDER BY p.id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Retrieves a single Pokémon by ID, or null if not found
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM pokemons WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    // Inserts a new Pokémon linked to an element type and a trainer
    public function create(string $name, int $level, int $typeId, int $trainerId): bool
    {
        $stmt = $this->db->prepare("INSERT INTO pokemons (name, level, type_id, trainer_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $level, $typeId, $trainerId]);
    }

    // Updates an existing Pokémon's attributes and foreign keys by ID
    public function update(int $id, string $name, int $level, int $typeId, int $trainerId): bool
    {
        $stmt = $this->db->prepare("UPDATE pokemons SET name = ?, level = ?, type_id = ?, trainer_id = ? WHERE id = ?");
        return $stmt->execute([$name, $level, $typeId, $trainerId, $id]);
    }

    // Deletes a Pokémon by ID
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM pokemons WHERE id = ?");
        return $stmt->execute([$id]);
    }
}