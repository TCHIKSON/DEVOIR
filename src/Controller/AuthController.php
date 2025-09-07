<?php
/**
 * Contrôleur d'authentification sécurisé
 */

require_once __DIR__ . '/../Model/User.php';
require_once __DIR__ . '/../Security/CSRFToken.php';

class AuthController {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function showLogin(): void {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
            return;
        }
        
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        
        include __DIR__ . '/../View/login.php';
    }
    
    public function processLogin(): void {
        if (!$this->validateLoginRequest()) {
            return;
        }
        
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $user = User::authenticate($login, $password);
        
        if ($user === null) {
            $this->setError("Identifiants incorrects.");
            $this->redirect('/login');
            return;
        }
        
        $this->createUserSession($user);
        $this->redirect('/');
    }
    
    public function logout(): void {
        session_destroy();
        $this->redirect('/login');
    }
    
    public function isAuthenticated(): bool {
        return isset($_SESSION['user']) && $_SESSION['user'] instanceof User;
    }
    
    private function validateLoginRequest(): bool {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }
        
        if (!CSRFToken::validate($_POST['csrf_token'] ?? '')) {
            $this->setError("Token de sécurité invalide.");
            $this->redirect('/login');
            return false;
        }
        
        return true;
    }
    
    private function createUserSession(User $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
    }
    
    private function setError(string $message): void {
        $_SESSION['login_error'] = $message;
    }
    
    private function redirect(string $url): void {
        header('Location: ' . $url);
        exit;
    }
}
