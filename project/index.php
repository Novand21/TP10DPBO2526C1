<?php

// Load database configuration and all ViewModels
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/ViewModels/PokemonViewModel.php';
require_once __DIR__ . '/ViewModels/TrainerViewModel.php';
require_once __DIR__ . '/ViewModels/TypeViewModel.php';
require_once __DIR__ . '/ViewModels/RegionViewModel.php';

// Establish a shared PDO connection
$database = new Database();
$db = $database->getConnection();

// Read URL query parameters to determine the active module (`page`) and CRUD operation (`action`)
$page = $_GET['page'] ?? 'pokemon';
$action = $_GET['action'] ?? 'index';

// Instantiate the matching ViewModel based on the requested page
switch ($page) {
    case 'trainer':
        $viewModel = new TrainerViewModel($db);
        break;
    case 'type':
        $viewModel = new TypeViewModel($db);
        break;
    case 'region':
        $viewModel = new RegionViewModel($db);
        break;
    case 'pokemon':
    default:
        $viewModel = new PokemonViewModel($db);
        break;
}

// Execute the requested CRUD action and render the bound HTML view
$viewModel->handleRequest($action);