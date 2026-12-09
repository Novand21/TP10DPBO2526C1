<?php

require_once __DIR__ . '/../Models/Trainer.php';
require_once __DIR__ . '/../Models/Region.php';

// ViewModel coordinating Trainer CRUD actions and binding data to pure HTML views
class TrainerViewModel
{
    private Trainer $trainerModel;
    private Region $regionModel;

    // Initializes Trainer and Region models (Region is needed for the form dropdown)
    public function __construct(PDO $db)
    {
        $this->trainerModel = new Trainer($db);
        $this->regionModel = new Region($db);
    }

    // Dispatches incoming CRUD actions for the Trainers module
    public function handleRequest(string $action): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $this->showForm();
                break;
            case 'store':
                $this->trainerModel->create(
                    trim($_POST['name']),
                    (int)$_POST['badges'],
                    (int)$_POST['region_id']
                );
                header('Location: index.php?page=trainer');
                exit;
            case 'edit':
                $this->showForm($id);
                break;
            case 'update':
                $this->trainerModel->update(
                    $id,
                    trim($_POST['name']),
                    (int)$_POST['badges'],
                    (int)$_POST['region_id']
                );
                header('Location: index.php?page=trainer');
                exit;
            case 'delete':
                $this->trainerModel->delete($id);
                header('Location: index.php?page=trainer');
                exit;
            default:
                $this->index();
                break;
        }
    }

    // Fetches all trainers, sanitizes output, builds HTML rows, and binds them to trainer_list.html
    private function index(): void
    {
        $trainers = $this->trainerModel->getAll();
        $rowsHtml = '';

        foreach ($trainers as $tr) {
            $id = htmlspecialchars((string)$tr['id'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($tr['name'], ENT_QUOTES, 'UTF-8');
            $badges = htmlspecialchars((string)$tr['badges'], ENT_QUOTES, 'UTF-8');
            $regionName = htmlspecialchars($tr['region_name'], ENT_QUOTES, 'UTF-8');

            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td><strong>{$name}</strong></td>
                <td>{$badges} Badges</td>
                <td>{$regionName}</td>
                <td>
                    <a href='index.php?page=trainer&action=edit&id={$id}' class='btn btn-warning'>Edit</a>
                    <a href='index.php?page=trainer&action=delete&id={$id}' class='btn btn-danger' onclick='return confirm(\"Delete this trainer?\")'>Delete</a>
                </td>
            </tr>";
        }

        if ($rowsHtml === '') {
            $rowsHtml = "<tr><td colspan='5'>No trainer data found.</td></tr>";
        }

        $view = file_get_contents(__DIR__ . '/../Views/trainer_list.html');
        $content = str_replace('{{rows}}', $rowsHtml, $view);

        $this->renderLayout('Trainers', $content);
    }

    // Loads trainer_form.html and binds form values (for create/edit) plus Region <option> tags
    private function showForm(int $id = 0): void
    {
        $trainer = $id > 0 ? $this->trainerModel->getById($id) : null;
        $regions = $this->regionModel->getAll();

        $regionOptions = '';
        foreach ($regions as $r) {
            $selected = ($trainer && (int)$trainer['region_id'] === (int)$r['id']) ? 'selected' : '';
            $rId = htmlspecialchars((string)$r['id'], ENT_QUOTES, 'UTF-8');
            $rName = htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8');
            $regionOptions .= "<option value='{$rId}' {$selected}>{$rName}</option>";
        }

        $view = file_get_contents(__DIR__ . '/../Views/trainer_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{name}}', '{{badges}}', '{{region_options}}', '{{submit_label}}'],
            [
                $trainer ? 'Edit Trainer' : 'Add New Trainer',
                $trainer ? "index.php?page=trainer&action=update&id={$id}" : 'index.php?page=trainer&action=store',
                $trainer ? htmlspecialchars($trainer['name'], ENT_QUOTES, 'UTF-8') : '',
                $trainer ? htmlspecialchars((string)$trainer['badges'], ENT_QUOTES, 'UTF-8') : '0',
                $regionOptions,
                $trainer ? 'Update Trainer' : 'Save Trainer'
            ],
            $view
        );

        $this->renderLayout($trainer ? 'Edit Trainer' : 'Add Trainer', $content);
    }

    // Wraps the view content inside layout.html with the Trainers nav tab highlighted
    private function renderLayout(string $title, string $content): void
    {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        echo str_replace(
            ['{{title}}', '{{active_pokemon}}', '{{active_trainer}}', '{{active_type}}', '{{active_region}}', '{{content}}'],
            [htmlspecialchars($title, ENT_QUOTES, 'UTF-8'), '', 'active', '', '', $content],
            $layout
        );
    }
}