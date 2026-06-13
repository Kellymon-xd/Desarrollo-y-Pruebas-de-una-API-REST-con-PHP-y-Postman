<?php

require_once __DIR__ . '/AuthService.php';

class UsuarioSeeder
{
    private $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function seedAdmin(string $usuario, string $password): bool
    {
        return $this->authService->registerUser($usuario, $password);
    }
}
