<?php

require_once __DIR__ . '/../Models/Pokemon.php';
require_once __DIR__ . '/../Models/Type.php';
require_once __DIR__ . '/../Models/Trainer.php';

// ViewModel coordinating Pokémon CRUD actions and binding data to pure HTML views
class PokemonViewModel
{
    private Pokemon $pokemonModel;
    private Type $typeModel;
    private Trainer $trainerModel;

    // Initializes required Models (Pokemon plus Type and Trainer for dropdown options)
    public function __construct(PDO $db)
    {
        $this->pokemonModel = new Pokemon($db);
        $this->typeModel = new Type($db);
        $this->trainerModel = new Trainer($db);
    }

    // Dispatches incoming CRUD actions (index, create, store, edit, update, delete)
    public function handleRequest(string $action): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $this->showForm();
                break;
            case 'store':
                $this->pokemonModel->create(
                    trim($_POST['name']),
                    (int)$_POST['level'],
                    (int)$_POST['type_id'],
                    (int)$_POST['trainer_id']
                );
                header('Location: index.php?page=pokemon');
                exit;
            case 'edit':
                $this->showForm($id);
                break;
            case 'update':
                $this->pokemonModel->update(
                    $id,
                    trim($_POST['name']),
                    (int)$_POST['level'],
                    (int)$_POST['type_id'],
                    (int)$_POST['trainer_id']
                );
                header('Location: index.php?page=pokemon');
                exit;
            case 'delete':
                $this->pokemonModel->delete($id);
                header('Location: index.php?page=pokemon');
                exit;
            default:
                $this->index();
                break;
        }
    }

    // Fetches all Pokémons, sanitizes values, builds table rows, and binds them to pokemon_list.html
    private function index(): void
    {
        $pokemons = $this->pokemonModel->getAll();
        $rowsHtml = '';

        foreach ($pokemons as $p) {
            $id = htmlspecialchars((string)$p['id'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8');
            $level = htmlspecialchars((string)$p['level'], ENT_QUOTES, 'UTF-8');
            $typeName = htmlspecialchars($p['type_name'], ENT_QUOTES, 'UTF-8');
            $colorCode = htmlspecialchars($p['color_code'], ENT_QUOTES, 'UTF-8');
            $trainerName = htmlspecialchars($p['trainer_name'], ENT_QUOTES, 'UTF-8');

            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td><strong>{$name}</strong></td>
                <td>Lv. {$level}</td>
                <td><span class='badge' style='background-color: {$colorCode};'>{$typeName}</span></td>
                <td>{$trainerName}</td>
                <td>
                    <a href='index.php?page=pokemon&action=edit&id={$id}' class='btn btn-warning'>Edit</a>
                    <a href='index.php?page=pokemon&action=delete&id={$id}' class='btn btn-danger' onclick='return confirm(\"Delete this Pokémon?\")'>Delete</a>
                </td>
            </tr>";
        }

        if ($rowsHtml === '') {
            $rowsHtml = "<tr><td colspan='6'>No Pokémon data found.</td></tr>";
        }

        $view = file_get_contents(__DIR__ . '/../Views/pokemon_list.html');
        $content = str_replace('{{rows}}', $rowsHtml, $view);

        $this->renderLayout('Pokémons', $content);
    }

    // Loads pokemon_form.html and binds existing values (for edit) plus Type & Trainer <option> lists
    private function showForm(int $id = 0): void
    {
        $pokemon = $id > 0 ? $this->pokemonModel->getById($id) : null;
        $types = $this->typeModel->getAll();
        $trainers = $this->trainerModel->getAll();

        $typeOptions = '';
        foreach ($types as $t) {
            $selected = ($pokemon && (int)$pokemon['type_id'] === (int)$t['id']) ? 'selected' : '';
            $tId = htmlspecialchars((string)$t['id'], ENT_QUOTES, 'UTF-8');
            $tName = htmlspecialchars($t['name'], ENT_QUOTES, 'UTF-8');
            $typeOptions .= "<option value='{$tId}' {$selected}>{$tName}</option>";
        }

        $trainerOptions = '';
        foreach ($trainers as $tr) {
            $selected = ($pokemon && (int)$pokemon['trainer_id'] === (int)$tr['id']) ? 'selected' : '';
            $trId = htmlspecialchars((string)$tr['id'], ENT_QUOTES, 'UTF-8');
            $trName = htmlspecialchars($tr['name'], ENT_QUOTES, 'UTF-8');
            $trainerOptions .= "<option value='{$trId}' {$selected}>{$trName}</option>";
        }

        $view = file_get_contents(__DIR__ . '/../Views/pokemon_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{name}}', '{{level}}', '{{type_options}}', '{{trainer_options}}', '{{submit_label}}'],
            [
                $pokemon ? 'Edit Pokémon' : 'Add New Pokémon',
                $pokemon ? "index.php?page=pokemon&action=update&id={$id}" : 'index.php?page=pokemon&action=store',
                $pokemon ? htmlspecialchars($pokemon['name'], ENT_QUOTES, 'UTF-8') : '',
                $pokemon ? htmlspecialchars((string)$pokemon['level'], ENT_QUOTES, 'UTF-8') : '1',
                $typeOptions,
                $trainerOptions,
                $pokemon ? 'Update Pokémon' : 'Save Pokémon'
            ],
            $view
        );

        $this->renderLayout($pokemon ? 'Edit Pokémon' : 'Add Pokémon', $content);
    }

    // Injects the rendered page content and active nav state into layout.html and outputs the HTML
    private function renderLayout(string $title, string $content): void
    {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        echo str_replace(
            ['{{title}}', '{{active_pokemon}}', '{{active_trainer}}', '{{active_type}}', '{{active_region}}', '{{content}}'],
            [htmlspecialchars($title, ENT_QUOTES, 'UTF-8'), 'active', '', '', '', $content],
            $layout
        );
    }
}