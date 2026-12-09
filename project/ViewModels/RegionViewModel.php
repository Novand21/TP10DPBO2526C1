<?php

require_once __DIR__ . '/../Models/Region.php';

// ViewModel coordinating Region CRUD actions and binding data to pure HTML views
class RegionViewModel
{
    private Region $regionModel;

    // Initializes the Region model
    public function __construct(PDO $db)
    {
        $this->regionModel = new Region($db);
    }

    // Dispatches incoming CRUD actions for the Regions module
    public function handleRequest(string $action): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $this->showForm();
                break;
            case 'store':
                $this->regionModel->create(trim($_POST['name']), trim($_POST['professor']));
                header('Location: index.php?page=region');
                exit;
            case 'edit':
                $this->showForm($id);
                break;
            case 'update':
                $this->regionModel->update($id, trim($_POST['name']), trim($_POST['professor']));
                header('Location: index.php?page=region');
                exit;
            case 'delete':
                $this->regionModel->delete($id);
                header('Location: index.php?page=region');
                exit;
            default:
                $this->index();
                break;
        }
    }

    // Fetches all regions, sanitizes values, builds HTML rows, and binds them to region_list.html
    private function index(): void
    {
        $regions = $this->regionModel->getAll();
        $rowsHtml = '';

        foreach ($regions as $r) {
            $id = htmlspecialchars((string)$r['id'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8');
            $professor = htmlspecialchars($r['professor'], ENT_QUOTES, 'UTF-8');

            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td><strong>{$name}</strong></td>
                <td>{$professor}</td>
                <td>
                    <a href='index.php?page=region&action=edit&id={$id}' class='btn btn-warning'>Edit</a>
                    <a href='index.php?page=region&action=delete&id={$id}' class='btn btn-danger' onclick='return confirm(\"Delete this region?\")'>Delete</a>
                </td>
            </tr>";
        }

        if ($rowsHtml === '') {
            $rowsHtml = "<tr><td colspan='4'>No region data found.</td></tr>";
        }

        $view = file_get_contents(__DIR__ . '/../Views/region_list.html');
        $content = str_replace('{{rows}}', $rowsHtml, $view);

        $this->renderLayout('Regions', $content);
    }

    // Loads region_form.html and binds existing region values (for edit) or blank fields (for create)
    private function showForm(int $id = 0): void
    {
        $region = $id > 0 ? $this->regionModel->getById($id) : null;

        $view = file_get_contents(__DIR__ . '/../Views/region_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{name}}', '{{professor}}', '{{submit_label}}'],
            [
                $region ? 'Edit Region' : 'Add Region',
                $region ? "index.php?page=region&action=update&id={$id}" : 'index.php?page=region&action=store',
                $region ? htmlspecialchars($region['name'], ENT_QUOTES, 'UTF-8') : '',
                $region ? htmlspecialchars($region['professor'], ENT_QUOTES, 'UTF-8') : '',
                $region ? 'Update Region' : 'Save Region'
            ],
            $view
        );

        $this->renderLayout($region ? 'Edit Region' : 'Add Region', $content);
    }

    // Wraps the view content inside layout.html with the Regions nav tab highlighted
    private function renderLayout(string $title, string $content): void
    {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        echo str_replace(
            ['{{title}}', '{{active_pokemon}}', '{{active_trainer}}', '{{active_type}}', '{{active_region}}', '{{content}}'],
            [htmlspecialchars($title, ENT_QUOTES, 'UTF-8'), '', '', '', 'active', $content],
            $layout
        );
    }
}