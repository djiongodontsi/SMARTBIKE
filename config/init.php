<?php
// Initialisation de la session et inclusion de la config DB
session_start();

// Inclure la configuration de la base de données
require_once __DIR__ . '/database.php';

// Chemin racine du projet
define('ROOT_PATH', dirname(__DIR__));

// Autoloader simple pour les classes (si besoin)
spl_autoload_register(function ($class) {
    $file = ROOT_PATH . '/classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
?>