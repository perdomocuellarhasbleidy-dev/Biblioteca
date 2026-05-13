#  Catálogo y Gestión de Libros

## Descripción
Este módulo administra el inventario bibliográfico del sistema, incluyendo libros, autores y categorías.

##  Componentes Técnicos
- **Controlador:** `LibroController.php`
- **Modelo:** `Libro.php`
- **Vista Principal:** `views/dashboard/libro.php` y `catalogo_libros.php`.

## Funcionalidades 
- **Registro:** Permite ingresar nuevos ejemplares asociándolos a un autor existente.
- **Búsqueda Avanzada:** Filtros por título, autor, categoría o año de publicación utilizando `LIKE` en SQL.
- **Estado de Disponibilidad:** El sistema calcula dinámicamente si un libro está ocupado basándose en los registros de la tabla `prestamo`.

##  Gestión de Autores y Categorías
- El sistema extrae dinámicamente las categorías existentes de la base de datos para facilitar el filtrado.
- Los autores están normalizados en una tabla aparte para evitar duplicidad de datos.

##  Lógica de Negocio
Antes de eliminar un libro, el sistema verifica que no existan préstamos activos relacionados para mantener la integridad de los datos.
