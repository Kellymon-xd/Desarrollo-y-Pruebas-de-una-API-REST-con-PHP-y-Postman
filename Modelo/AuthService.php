<?php

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/PasswordHasherInterface.php';
require_once __DIR__ . '/BcryptPasswordHasher.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthService
{
    private $db;
    private $secret;
    private $hasher;
    private $expiration = 3600; // 1 hora

    public function __construct($hasher = null)
    {
        if (!defined('JWT_SECRET_KEY')) {
            http_response_code(500);
            echo json_encode(['message' => 'JWT_SECRET_KEY no está configurada.']);
            exit;
        }

        if ($hasher !== null && !($hasher instanceof PasswordHasherInterface)) {
            throw new InvalidArgumentException('El hasher debe implementar PasswordHasherInterface.');
        }

        $this->secret = JWT_SECRET_KEY;
        $this->db = new mod_db();
        $this->hasher = $hasher ?? new BcryptPasswordHasher();
    }

    public function login(string $usuario, string $password)
    {
        $user = $this->db->log($usuario);
        if (!$user) {
            return null;
        }

        if (!isset($user->Password) || !$this->hasher->verify($password, $user->Password)) {
            return null;
        }

        return [
            'id' => $user->id,
            'username' => $user->Usuario
        ];
    }

    public function generateToken(int $userId, string $username)
    {
        $issuedAt = time();
        $payload = [
            'iat' => $issuedAt,
            'exp' => $issuedAt + $this->expiration,
            'sub' => $userId,
            'username' => $username,
            'iss' => 'Ejemplo_API_REST'
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function validateToken(string $token)
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            return $decoded;
        } catch (Exception $e) {
            return null;
        }
    }

    public function registerUser(string $usuario, string $password)
    {
        $hash = $this->hasher->hash($password);
        return $this->db->insertSeguro('usuarios', [
            'Usuario' => $usuario,
            'Password' => $hash
        ]);
    }
}
