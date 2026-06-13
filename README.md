# API REST CRUD en PHP con JWT y validación


API REST para gestionar una tabla de productos con las operaciones básicas: listar, crear, leer, actualizar y eliminar.
Esta versión incluye:
- Autenticación con JWT
- `password_hash()` y `password_verify()` para la cuenta admin
- Validación de entrada y manejo básico de errores
- Enrutamiento centralizado desde `index.php`

## Requisitos

- PHP 8.1 o superior
- MySQL
- Servidor local (XAMPP, WAMP, Laragon, etc.)
- Composer instalado
- Postman para probar las rutas

## Configuración

1. Copia `config.example.php` a `config.php`.
2. Ajusta la constante `JWT_SECRET_KEY` con una clave secreta larga.
3. Configura `Modelo/conexion.php` con tus datos de conexión MySQL.
4. Asegúrate de tener la tabla `productos` y `usuarios` en la base de datos.

## Instalación

1. Coloca el proyecto en la carpeta del servidor local (`htdocs`, `www`, `wwwroot`, etc.).
2. Abre tu proyecto en el navegador: `http://localhost/NombreDeCarpeta/`
3. Si usas Composer, no olvides ejecutar `composer install` en la carpeta del proyecto.

## Autenticación y seguridad

- El endpoint `POST /login` retorna un token JWT.
- El token se usa para acceder a los endpoints `/productos`.
- El middleware en `index.php` valida el token antes de permitir GET/POST/PUT/DELETE.
- La creación de usuario admin usa `password_hash(..., PASSWORD_BCRYPT)`.
- El login usa `password_verify()` para comparar la contraseña.
- La interfaz `PasswordHasherInterface` se implementa en `BcryptPasswordHasher.php`.

## Estructura principal

- `index.php` - Enrutamiento central y validación JWT.
- `Modelo/AuthService.php` - Lógica de autenticación y token.
- `Modelo/PasswordHasherInterface.php` - Interfaz para hashing de contraseñas.
- `Modelo/BcryptPasswordHasher.php` - Implementación de hashing bcrypt.
- `Modelo/UsuarioSeeder.php` - Creación de admin.
- `Modelo/Productos.php` - Lógica de productos.
- `Router/ProductosController.php` - Controlador CRUD.
- `Modelo/ValidarForm.php` - Validación de campos.

## Endpoints disponibles

### 1. Login

- `POST /login`
- Body JSON:

```json
{
  "usuario": "admin",
  "password": "admin123"
}
```

- Respuesta exitosa:

```json
{
  "token": "<jwt>",
  "user": {
    "id": 1,
    "username": "admin"
  }
}
```

### 2. Crear usuario admin

- `POST /createadmin.php`
- Body JSON:

```json
{
  "usuario": "admin",
  "password": "admin123"
}
```
![alt text](image-5.png)

### 3. Productos

**Todos los endpoints requieren `Authorization: Bearer <token>`**

- `GET /productos` -> Lista todos los productos.
![alt text](image-1.png)
- `GET /productos/{id}` -> Obtiene un producto por su ID.
![alt text](image-2.png)
- `POST /productos` -> Crea un producto.
![alt text](image.png)
- `PUT /productos/{id}` -> Actualiza un producto.
![alt text](image-3.png)
- `DELETE /productos/{id}` -> Elimina un producto.
![alt text](image-4.png)


## 🧪 Ejemplos en Postman

### Cabeceras comunes

- `Content-Type: application/json`
- `Authorization: Bearer <token>` (solo para `/productos`)

### Crear producto

Body RAW JSON:

```json
{
  "codigo": "P001",
  "producto": "Teclado USB",
  "precio": 25.50,
  "cantidad": 10
}
```

### Actualizar producto

PUT `/productos/1`

```json
{
  "codigo": "P001",
  "producto": "Teclado USB Mecánico",
  "precio": 29.90,
  "cantidad": 8
}
```

## ✅ Manejo de errores

- `400` - Datos inválidos o petición incorrecta.
- `401` - Token JWT faltante o inválido.
- `404` - Recurso no encontrado.
- `405` - Método no permitido.
- `500` - Error del servidor.
- `503` - Error al procesar la operación en la base de datos.


---

Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:

Nombres: Kelly Beitia

Correo: kellysteffany10@gmail.com

Curso: Desarrollo de Software VII

Instructor del Laboratorio: Ing. Irina Fong
