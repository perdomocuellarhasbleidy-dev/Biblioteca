# Sistema de Multas y Sanciones

## Descripción
Este módulo se encarga de aplicar penalizaciones económicas a los beneficiarios que no cumplen con los plazos de entrega.

## Componentes Técnicos
- **Controlador:** `MultaController.php`
- **Modelo:** `Multa.php`
- **Vistas:** `multas.php` (Admin), `mis_multas.php` (Usuario).

##  Atributos de la Multa
- **ID Préstamo:** Referencia al préstamo que originó la multa.
- **Motivo:** Descripción de la infracción (ej. "Entrega tardía de 3 días").
- **Fecha:** Día en que se registró la multa.
- **Valor:** Monto económico de la sanción.

## Funcionalidades
- **Asignación Manual:** El bibliotecario puede crear multas asociadas a un préstamo específico.
- **Seguimiento:** Los beneficiarios pueden ver sus multas pendientes desde su panel.
- **Gestión:** El bibliotecario puede editar o eliminar multas en caso de errores o condonaciones.

## Impacto en el Sistema
Un usuario con multas activas podría estar restringido para solicitar nuevos préstamos (según las políticas de la biblioteca configuradas en los controladores).
