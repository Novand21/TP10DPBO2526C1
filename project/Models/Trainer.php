<?php

// Model for interacting with the `trainers` table
class Trainer
{
    private PDO $db;

    // Injects the PDO database connection
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Retrieves all trainers joined with their home region's name
    public function getAll(): array
    {
        $sql = "SELECT t.*, r.name AS region_name
                FROM trainers t
                JOIN regions r ON t.region_id = r.id
                ORDER BY t.id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Retrieves a single trainer by ID, or null if not found
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM trainers WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    // Inserts a new trainer linked to a region via foreign key
    public function create(string $name, int $badges, int $regionId): bool
    {
        $stmt = $this->db->prepare("INSERT INTO trainers (name, badges, region_id) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $badges, $regionId]);
    }

    // Updates an existing trainer's details and region relation by ID
    public function update(int $id, string $name, int $badges, int $regionId): bool
    {
        $stmt = $this->db->prepare("UPDATE trainers SET name = ?, badges = ?, region_id = ? WHERE id = ?");
        return $stmt->execute([$name, $badges, $regionId, $id]);
    }

    // Deletes a trainer by ID
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM trainers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}