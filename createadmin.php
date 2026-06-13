<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/Modelo/UsuarioSeeder.php';
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Solo POST permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (is_null($input) || empty($input['usuario']) || empty($input['password'])) {
    http_response_code(400);
    echo json_encode(['message' => 'usuario y password son requeridos']);
    exit;
}

$seeder = new UsuarioSeeder();
$created = $seeder->seedAdmin($input['usuario'], $input['password']);

if ($created) {
    http_response_code(201);
    echo json_encode(['message' => 'Usuario admin creado correctamente']);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'No se pudo crear el usuario admin']);
}
