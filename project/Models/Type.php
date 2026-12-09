<?php

// Model for interacting with the `types` table
class Type
{
    private PDO $db;

    // Injects the PDO database connection
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Retrieves all element types ordered by ID
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM types ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // Retrieves a single element type by ID, or null if not found
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM types WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    // Inserts a new element type with its badge hex color code
    public function create(string $name, string $colorCode): bool
    {
        $stmt = $this->db->prepare("INSERT INTO types (name, color_code) VALUES (?, ?)");
        return $stmt->execute([$name, $colorCode]);
    }

    // Updates an existing element type's name and color code by ID
    public function update(int $id, string $name, string $colorCode): bool
    {
        $stmt = $this->db->prepare("UPDATE types SET name = ?, color_code = ? WHERE id = ?");
        return $stmt->execute([$name, $colorCode, $id]);
    }

    // Deletes an element type by ID
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM types WHERE id = ?");
        return $stmt->execute([$id]);
    }
}