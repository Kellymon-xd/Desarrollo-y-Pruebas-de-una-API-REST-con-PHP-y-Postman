<?php

require_once __DIR__ . '/PasswordHasherInterface.php';

class BcryptPasswordHasher implements PasswordHasherInterface
{
    public function hash(string $password): string
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        if ($hash === false) {
            throw new RuntimeException('Error al generar el hash de contraseña.');
        }
        return $hash;
    }

    public function verify(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
