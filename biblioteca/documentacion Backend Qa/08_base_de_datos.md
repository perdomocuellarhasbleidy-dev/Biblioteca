# Infraestructura y Base de Datos

## Modelo de Datos
El sistema utiliza una base de datos relacional llamada `bdbiblioteca`. A continuación se detallan las tablas principales y sus relaciones.

## Diccionario de Tablas

### Tabla `usuario`
Almacena la información de todas las personas con acceso al sistema.
- `id_usuario`: Llave primaria.
- `nombre`, `documento`, `telefono`, `email`: Datos de contacto.
- `contraseña`: Hash de seguridad.
- `id_rol`: Llave foránea que define los permisos.

### Tabla `libro`
Contiene el inventario bibliográfico.
- `idlibro`: Llave primaria.
- `idautor`: Relación con la tabla `autor`.
- `titulo`, `categoria`, `año_publicacion`.

### Tabla `prestamo`
Registra la salida de libros.
- `idprestamo`: Llave primaria.
- `idlibro`: Libro prestado.
- `id_usuario`: Beneficiario que lo solicita.
- `fecha_prestamo`, `estado` (Activo, Devuelto, Vencido).

### Tabla `multa`
Gestión de sanciones.
- `idmulta`: Llave primaria.
- `idprestamo`: Vínculo con el préstamo incumplido.
- `motivo`, `fecha`, `valor`.

## 3. Relaciones (ER)
- Un **Autor** tiene muchos **Libros**.
- Un **Libro** puede estar en muchos **Préstamos** (a lo largo del tiempo).
- un **Usuario** puede realizar muchos **Préstamos**.
- Un **Préstamo** puede generar una **Multa**.
- Un **Rol** es asignado a muchos **Usuarios**.

## 4. Integridad Referencial
El sistema utiliza restricciones de llave foránea (`FOREIGN KEY`) con acciones `ON DELETE RESTRICT` en la mayoría de los casos para evitar que se borren libros o usuarios que tengan registros de préstamos activos en el historial.
