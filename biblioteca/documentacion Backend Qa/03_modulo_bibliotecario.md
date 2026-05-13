#  Módulo de Bibliotecario (Administración)

##  Descripción
Es el centro de control del sistema. Solo usuarios con el rol **Bibliotecario** pueden acceder a estas herramientas de gestión global.

##  Gestión de Personal (beneficiarios)
El bibliotecario tiene la facultad de administrar todos los usuarios del sistema a través de `BibliotecarioUsuarioController.php`:

- **Registro:** Creación de nuevos bibliotecarios o beneficiarios.
- **Edición:** Actualización de datos de contacto o restablecimiento de contraseñas.
- **Eliminación:** Baja lógica o física de usuarios del sistema.

## 3. Control Operativo
El bibliotecario es responsable de:
- **Aprobar Préstamos:** Validar que el libro esté disponible y el beneficiario sea apto.
- **Registrar Devoluciones:** Marcar libros como recibidos y liberar el stock.
- **Emitir Multas:** Registrar sanciones cuando se incumple el reglamento de entrega.
- **Generar Reportes:** Generar reportes de la biblioteca 

## 4. Vistas Administrativas
- `bibliotecario.php`: Gestión de usuarios.
- `libros.php`: Gestion de los libros 
- `prestamos.php`: Panel de control de solicitudes.
- `devoluciones.php`: Gestion de devoluciones 
- `multas.php`: Gestión de sanciones.
- `inicio.php`: Dashboard con estadísticas globales (Libros prestados, total beneficiarios, etc).

## 5. Seguridad Administrativa
Todas las acciones críticas requieren que la sesión tenga el rol `Bibliotecario`. El sistema redirige automáticamente a los usuarios no autorizados al login.
