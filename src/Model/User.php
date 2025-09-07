<?php
/**
 * Modèle User avec sécurité renforcée
 */

require_once __DIR__ . '/../../config/database.php';

class User {
    private $id;
    private $login;
    private $role;
    private $created_at;
    private $last_login;
    
    const ROLE_CLIENT = 'client';
    const ROLE_ADMIN = 'admin';
    const ROLE_EMPLOYE = 'employe';
    
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
    }
    
    private function hydrate(array $data): void {
        foreach ($data as $key => $value) {
            $method = 'set' . ucfirst($key);
            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }
    }
    
    public static function authenticate(string $login, string $password): ?self {
        $login = self::sanitizeInput($login);
        
        if (!self::validateLogin($login) || !self::validatePassword($password)) {
            return null;
        }
        
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT id, login, password_hash, role, created_at, last_login 
            FROM users 
            WHERE login = ? AND is_active = 1
        ");
        
        $stmt->execute([$login]);
        $userData = $stmt->fetch();
        
        if (!$userData || !password_verify($password, $userData['password_hash'])) {
            return null;
        }
        
        $updateStmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $updateStmt->execute([$userData['id']]);
        
        unset($userData['password_hash']);
        return new self($userData);
    }
    
    public static function create(string $login, string $password, string $role = self::ROLE_CLIENT): bool {
        $login = self::sanitizeInput($login);
        
        if (!self::validateLogin($login) || !self::validatePassword($password) || !self::validateRole($role)) {
            return false;
        }
        
        if (self::loginExists($login)) {
            return false;
        }
        
        $db = Database::getInstance()->getConnection();
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $stmt = $db->prepare("
            INSERT INTO users (login, password_hash, role, created_at, is_active) 
            VALUES (?, ?, ?, NOW(), 1)
        ");
        
        return $stmt->execute([$login, $passwordHash, $role]);
    }
    
    private static function loginExists(string $login): bool {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE login = ?");
        $stmt->execute([$login]);
        return $stmt->fetchColumn() > 0;
    }
    
    private static function validateLogin(string $login): bool {
        return !empty($login) && 
               strlen($login) >= 3 && 
               strlen($login) <= 50 && 
               preg_match('/^[a-zA-Z0-9_.-]+$/', $login);
    }
    
    private static function validatePassword(string $password): bool {
        return !empty($password) && 
               strlen($password) >= 8 && 
               strlen($password) <= 255 &&
               preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password) &&
               !preg_match('/\s/', $password);
    }
    
    private static function validateRole(string $role): bool {
        return in_array($role, [self::ROLE_CLIENT, self::ROLE_ADMIN, self::ROLE_EMPLOYE], true);
    }
    
    private static function sanitizeInput(string $input): string {
        return trim(filter_var($input, FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES));
    }
    
    public function hasRole(string $requiredRole): bool {
        if ($this->role === self::ROLE_ADMIN) {
            return true;
        }
        return $this->role === $requiredRole;
    }
    
    // Getters
    public function getId(): int { return $this->id; }
    public function getLogin(): string { return $this->login; }
    public function getRole(): string { return $this->role; }
    public function getCreatedAt(): string { return $this->created_at; }
    public function getLastLogin(): ?string { return $this->last_login; }
    
    // Setters
    public function setId(int $id): void { $this->id = $id; }
    public function setLogin(string $login): void { $this->login = $login; }
    public function setRole(string $role): void { $this->role = $role; }
    public function setCreatedAt(string $created_at): void { $this->created_at = $created_at; }
    public function setLastLogin(?string $last_login): void { $this->last_login = $last_login; }
}
