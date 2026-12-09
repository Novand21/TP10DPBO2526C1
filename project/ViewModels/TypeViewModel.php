<?php

require_once __DIR__ . '/../Models/Type.php';

// ViewModel coordinating Element Type CRUD actions and binding data to pure HTML views
class TypeViewModel
{
    private Type $typeModel;

    // Initializes the Type model
    public function __construct(PDO $db)
    {
        $this->typeModel = new Type($db);
    }

    // Dispatches incoming CRUD actions for the Element Types module
    public function handleRequest(string $action): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $this->showForm();
                break;
            case 'store':
                $this->typeModel->create(trim($_POST['name']), trim($_POST['color_code']));
                header('Location: index.php?page=type');
                exit;
            case 'edit':
                $this->showForm($id);
                break;
            case 'update':
                $this->typeModel->update($id, trim($_POST['name']), trim($_POST['color_code']));
                header('Location: index.php?page=type');
                exit;
            case 'delete':
                $this->typeModel->delete($id);
                header('Location: index.php?page=type');
                exit;
            default:
                $this->index();
                break;
        }
    }

    // Fetches all types, sanitizes values, generates badge previews, and binds rows to type_list.html
    private function index(): void
    {
        $types = $this->typeModel->getAll();
        $rowsHtml = '';

        foreach ($types as $t) {
            $id = htmlspecialchars((string)$t['id'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($t['name'], ENT_QUOTES, 'UTF-8');
            $colorCode = htmlspecialchars($t['color_code'], ENT_QUOTES, 'UTF-8');

            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td><strong>{$name}</strong></td>
                <td><span class='badge' style='background-color: {$colorCode};'>{$name}</span></td>
                <td>
                    <a href='index.php?page=type&action=edit&id={$id}' class='btn btn-warning'>Edit</a>
                    <a href='index.php?page=type&action=delete&id={$id}' class='btn btn-danger' onclick='return confirm(\"Delete this type?\")'>Delete</a>
                </td>
            </tr>";
        }

        if ($rowsHtml === '') {
            $rowsHtml = "<tr><td colspan='4'>No type data found.</td></tr>";
        }

        $view = file_get_contents(__DIR__ . '/../Views/type_list.html');
        $content = str_replace('{{rows}}', $rowsHtml, $view);

        $this->renderLayout('Element Types', $content);
    }

    // Loads type_form.html and binds existing type values (for edit) or defaults (for create)
    private function showForm(int $id = 0): void
    {
        $type = $id > 0 ? $this->typeModel->getById($id) : null;

        $view = file_get_contents(__DIR__ . '/../Views/type_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{name}}', '{{color_code}}', '{{submit_label}}'],
            [
                $type ? 'Edit Element Type' : 'Add Element Type',
                $type ? "index.php?page=type&action=update&id={$id}" : 'index.php?page=type&action=store',
                $type ? htmlspecialchars($type['name'], ENT_QUOTES, 'UTF-8') : '',
                $type ? htmlspecialchars($type['color_code'], ENT_QUOTES, 'UTF-8') : '#3b82f6',
                $type ? 'Update Type' : 'Save Type'
            ],
            $view
        );

        $this->renderLayout($type ? 'Edit Type' : 'Add Type', $content);
    }

    // Wraps the view content inside layout.html with the Types nav tab highlighted
    private function renderLayout(string $title, string $content): void
    {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        echo str_replace(
            ['{{title}}', '{{active_pokemon}}', '{{active_trainer}}', '{{active_type}}', '{{active_region}}', '{{content}}'],
            [htmlspecialchars($title, ENT_QUOTES, 'UTF-8'), '', '', 'active', '', $content],
            $layout
        );
    }
}