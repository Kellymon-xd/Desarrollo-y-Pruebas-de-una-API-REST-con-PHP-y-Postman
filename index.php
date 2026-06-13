<?PHP
require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/Modelo/AuthService.php";
require_once __DIR__ . "/Modelo/UsuarioSeeder.php";
require_once __DIR__ . "/Router/ProductosController.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$authService = new AuthService();

function getBearerToken()
{
    $headers = null;
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        $headers = trim($_SERVER['HTTP_AUTHORIZATION']);
    } elseif (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $headers = trim($_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
    } elseif (function_exists('getallheaders')) {
        $allHeaders = getallheaders();
        if (!empty($allHeaders['Authorization'])) {
            $headers = trim($allHeaders['Authorization']);
        }
    }

    if (!$headers) {
        return null;
    }

    if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
        return $matches[1];
    }

    return null;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = basename($_SERVER['SCRIPT_NAME']);
$basePath = dirname($_SERVER['SCRIPT_NAME']);
$relativePath = trim(str_replace($basePath, '', $uri), '/');
$segments = explode('/', $relativePath);

if (isset($segments[0]) && $segments[0] === $scriptName) {
    array_shift($segments);
}

$resource = $segments[0] ?? '';
$id = isset($segments[1]) ? intval($segments[1]) : null;

if ($resource === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (is_null($data) || empty($data['usuario']) || empty($data['password'])) {
        http_response_code(400);
        echo json_encode(['message' => 'usuario y password son requeridos']);
        exit;
    }

    $user = $authService->login($data['usuario'], $data['password']);
    if (!$user) {
        http_response_code(401);
        echo json_encode(['message' => 'Credenciales inválidas']);
        exit;
    }

    $token = $authService->generateToken($user['id'], $user['username']);
    echo json_encode(['token' => $token, 'user' => $user]);
    exit;
}

if (($resource === 'createadmin' || $resource === 'createadmin.php') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (is_null($data) || empty($data['usuario']) || empty($data['password'])) {
        http_response_code(400);
        echo json_encode(['message' => 'usuario y password son requeridos']);
        exit;
    }

    $seeder = new UsuarioSeeder();
    $created = $seeder->seedAdmin($data['usuario'], $data['password']);
    if ($created) {
        http_response_code(201);
        echo json_encode(['message' => 'Usuario admin creado correctamente']);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'No se pudo crear el usuario admin']);
    }
    exit;
}

if ($resource !== 'productos') {
    http_response_code(404);
    echo json_encode(['message' => 'Recurso no encontrado']);
    exit;
}

$token = getBearerToken();
if (!$token) {
    http_response_code(401);
    echo json_encode(['message' => 'Token JWT requerido']);
    exit;
}

if (!$authService->validateToken($token)) {
    http_response_code(401);
    echo json_encode(['message' => 'Token inválido o expirado']);
    exit;
}

$controller = new ProductoController();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if ($id) {
            $controller->leerProducto($id);
        } else {
            $controller->listarProductos();
        }
        break;

    case 'POST':
        $controller->crearProducto();
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['message' => 'ID de producto requerido para actualizar']);
            break;
        }
        $controller->actualizarProducto($id);
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['message' => 'ID de producto requerido para eliminar']);
            break;
        }
        $controller->eliminarProducto($id);
        break;

    default:
        http_response_code(405);
        echo json_encode(['message' => 'Método no permitido']);
        break;
}


/*
break;
case 'GET':
$MyProductoController->leerProductos();

case 'PUT':
$MyProductoController->ActualizarProducto();
*/