# Préstamos y Devoluciones

## Descripción
Gestiona el ciclo de vida del material bibliográfico desde que sale de la biblioteca hasta su retorno.

## Componentes Técnicos
- **Controlador:** `PrestamoController.php`
- **Modelo:** `Prestamo.php`
- **Vistas:** `prestamos.php`, `devoluciones.php`.

## Estados del Préstamo
- **Pendiente:** El beneficiario solicita el libro, pero aún no se le entrega físicamente.
- **Activo:** El libro está en posesión del beneficiario.
- **Rechazado:** La solicitud no fue aprobada por el bibliotecario.
- **Devuelto:** El ciclo se completó satisfactoriamente.
- **Vencido:** La fecha de entrega ha pasado y el libro no ha regresado.

## Flujo de Trabajo
1.  **Registro:** El bibliotecario selecciona al beneficiario y el libro disponible.
2.  **Confirmación:** Se registra la fecha de salida y el estado pasa a 'Activo'.
3.  **Devolución:** Al regresar el libro, el bibliotecario actualiza el estado, liberando el ejemplar para un nuevo préstamo.

## Validaciones
- No se puede prestar un libro que ya tiene un préstamo 'Activo'.
- El sistema permite filtrar la lista de préstamos por nombre de beneficiario o título de libro.
