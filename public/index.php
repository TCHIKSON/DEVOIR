<?php
/**
 * Point d'entrée principal avec routage sécurisé
 */

// Configuration de sécurité
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Headers de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Configuration de session sécurisée
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

session_start();

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../src/Model/',
        __DIR__ . '/../src/Controller/',
        __DIR__ . '/../src/Security/',
        __DIR__ . '/../config/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

try {
    // Initialisation des contrôleurs
    $authController = new AuthController();
    
    // Récupération de la route
    $requestUri = $_SERVER['REQUEST_URI'];
    $path = parse_url($requestUri, PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];
    
    // Nettoyage de la route
    $path = trim($path, '/');
    
    // Routage simple
    switch ($path) {
        case '':
        case 'home':
            if ($authController->isAuthenticated()) {
                echo "<h1>Dashboard</h1><p>Bienvenue dans votre espace bancaire sécurisé!</p>";
                echo "<a href='/logout'>Déconnexion</a>";
            } else {
                header('Location: /login');
            }
            break;
            
        case 'login':
            if ($method === 'GET') {
                $authController->showLogin();
            } elseif ($method === 'POST') {
                $authController->processLogin();
            }
            break;
            
        case 'logout':
            $authController->logout();
            break;
            
        default:
            http_response_code(404);
            echo "<h1>Page non trouvée</h1>";
            break;
    }
    
} catch (Exception $e) {
    error_log("Erreur: " . $e->getMessage());
    echo "<h1>Erreur</h1><p>Une erreur est survenue.</p>";
}
