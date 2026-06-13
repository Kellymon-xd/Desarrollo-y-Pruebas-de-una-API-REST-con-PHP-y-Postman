<?php

interface PasswordHasherInterface
{
    /**
     * Genera un hash seguro para la contraseña.
     *
     * @param string $password
     * @return string
     */
    public function hash(string $password): string;

    /**
     * Verifica si una contraseña coincide con un hash.
     *
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public function verify(string $password, string $hash): bool;
}
