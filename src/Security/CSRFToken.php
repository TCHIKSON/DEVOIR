<?php
/**
 * Gestion des tokens CSRF pour sécuriser les formulaires
 */

class CSRFToken {
    private const TOKEN_NAME = 'csrf_token';
    private const TOKEN_TIME = 'csrf_time';
    private const TOKEN_LIFETIME = 3600;
    
    public static function generate(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::TOKEN_NAME] = $token;
        $_SESSION[self::TOKEN_TIME] = time();
        
        return $token;
    }
    
    public static function validate(string $token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::TOKEN_NAME], $_SESSION[self::TOKEN_TIME])) {
            return false;
        }
        
        if (time() - $_SESSION[self::TOKEN_TIME] > self::TOKEN_LIFETIME) {
            self::destroy();
            return false;
        }
        
        $isValid = hash_equals($_SESSION[self::TOKEN_NAME], $token);
        
        if ($isValid) {
            self::destroy();
        }
        
        return $isValid;
    }
    
    public static function field(): string {
        $token = self::generate();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
    
    private static function destroy(): void {
        unset($_SESSION[self::TOKEN_NAME], $_SESSION[self::TOKEN_TIME]);
    }
}
