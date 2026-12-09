CREATE DATABASE IF NOT EXISTS db_pokemon;
USE db_pokemon;

-- Table 1: Regions
CREATE TABLE regions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    professor VARCHAR(100) NOT NULL
);

-- Table 2: Types
CREATE TABLE types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    color_code VARCHAR(20) NOT NULL
);

-- Table 3: Trainers (Relation 1: region_id -> regions.id)
CREATE TABLE trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    badges INT NOT NULL DEFAULT 0,
    region_id INT NOT NULL,
    CONSTRAINT fk_trainer_region FOREIGN KEY (region_id) REFERENCES regions(id) ON DELETE CASCADE
);

-- Table 4: Pokemons (Relation 2: type_id -> types.id, Relation 3: trainer_id -> trainers.id)
CREATE TABLE pokemons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    level INT NOT NULL DEFAULT 1,
    type_id INT NOT NULL,
    trainer_id INT NOT NULL,
    CONSTRAINT fk_pokemon_type FOREIGN KEY (type_id) REFERENCES types(id) ON DELETE CASCADE,
    CONSTRAINT fk_pokemon_trainer FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE CASCADE
);

-- Seed Data
INSERT INTO regions (name, professor) VALUES
('Kanto', 'Prof. Oak'),
('Johto', 'Prof. Elm'),
('Hoenn', 'Prof. Birch'),
('Sinnoh', 'Prof. Rowan');

INSERT INTO types (name, color_code) VALUES
('Electric', '#F7D02C'),
('Fire', '#EE8130'),
('Water', '#6390F0'),
('Grass', '#7AC74C');

INSERT INTO trainers (name, badges, region_id) VALUES
('Ash Ketchum', 8, 1),
('Misty', 4, 1),
('Cynthia', 8, 4);

INSERT INTO pokemons (name, level, type_id, trainer_id) VALUES
('Pikachu', 55, 1, 1),
('Charizard', 62, 2, 1),
('Starmie', 40, 3, 2),
('Turtwig', 25, 4, 3);