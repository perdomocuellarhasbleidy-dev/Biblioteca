#  Módulo 01: Autenticación 

## 1. Descripción
Este módulo gestiona el acceso seguro al sistema mediante la validación de credenciales (documento y contraseña) y la asignación de roles.

## 2. Controladores Relacionados
- **`AuthController.php`**: Encargado de validar el inicio de sesión, gestionar las variables de sesión (`$_SESSION`) y realizar el cierre de sesión (logout).

## 3. Roles de Usuario
El sistema maneja dos roles principales definidos en la base de datos por `id_rol`:

1.  **Bibliotecario (id_rol: 1):** Acceso total al panel administrativo, gestión de libros, usuarios multas yreportes.
2.  **Usuario / Beneficiario (id_rol: 2):** Acceso a su perfil personal, catálogo de libros, sus préstamos y multas.

## 4. Proceso de Login
1.  El usuario ingresa su **Número de Documento** y **Contraseña**.
2.  El controlador verifica la existencia del documento.
3.  **Seguridad de Contraseña:**
    - El sistema soporta contraseñas encriptadas con `password_verify()`.
    - Si la contraseña es de texto plano (migración), el sistema la valida y automáticamente genera un hash seguro para actualizar la base de datos.
4.  Si los datos son correctos, se guardan en la sesión y se redirecciona según el rol.

## 5. Cierre de Sesión
Se realiza mediante la petición `GET` al controlador con el parámetro `accion=logout`, lo que destruye la sesión y redirige al formulario de login.
