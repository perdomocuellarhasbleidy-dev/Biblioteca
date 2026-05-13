#  Reportes y Estadísticas

## Descripción
Proporciona una visión analítica del estado de la biblioteca mediante consultas consolidadas.

## Tipos de Reportes
- **Reporte General:** Resumen de libros totales, préstamos activos y cantidad de beneficiarios registrados.
- **Mis Reportes (Beneficiario):** Historial personal del beneficiario detallando su comportamiento (libros leídos, puntualidad).
- **Reportes Administrativos:** Listados descargables o visualizables de libros más pedidos o autores más populares.

## Vistas de Reportes
- `reporte_general.php`: Dashboard con indicadores clave (KPIs).
- `mis_reportes.php`: Vista personalizada para el beneficiario.

## Origen de Datos
Los reportes se generan en tiempo real realizando consultas `SQL` con funciones de agregación (`COUNT`, `SUM`) y uniones (`JOIN`) entre las tablas `libro`, `prestamo` y `usuario`.
