<?php

// Model for interacting with the `regions` table
class Region
{
    private PDO $db;

    // Injects the PDO database connection
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Retrieves all regions ordered by ID
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM regions ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // Retrieves a single region by its primary key ID, or null if not found
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM regions WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    // Inserts a new region record into the database
    public function create(string $name, string $professor): bool
    {
        $stmt = $this->db->prepare("INSERT INTO regions (name, professor) VALUES (?, ?)");
        return $stmt->execute([$name, $professor]);
    }

    // Updates an existing region's name and professor by ID
    public function update(int $id, string $name, string $professor): bool
    {
        $stmt = $this->db->prepare("UPDATE regions SET name = ?, professor = ? WHERE id = ?");
        return $stmt->execute([$name, $professor, $id]);
    }

    // Deletes a region by ID (cascades to related trainers/pokemons via FK)
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM regions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}