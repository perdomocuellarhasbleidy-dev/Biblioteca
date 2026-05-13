# Módulo  : Gestión de Beneficiarios

##  Descripción
Este módulo está enfocado en el usuario final de la biblioteca. Permite que los beneficiarios interactúen con los servicios disponibles.

## Componentes Principales
- **Controlador:** `BeneficiarioController.php`
- **Modelo:** `Usuario.php`
- **Vistas:** `views/dashboard/inicio_usuario.php`, `views/dashboard/mis_prestamos.php`.

##  Funcionalidades del Beneficiario
- **Perfil Personal:** Ver y actualizar su información básica.
- **Consulta de Catálogo:** Buscar libros disponibles por título,  categoría.
- **Mis Préstamos:** Visualizar el historial de libros solicitados y fechas de entrega pendientes.
- **Mis Multas:** Consultar si tiene sanciones económicas por entregas tardías.

##  Flujo de Interacción
1.  **Inicio:** El beneficiario ve un resumen de sus actividades en el dashboard.
2.  **Solicitud:** Aunque la solicitud física la registra el bibliotecario, el beneficiario puede monitorear el estado de sus solicitudes en tiempo real.
3.  **Alertas:** El sistema notifica visualmente si tiene libros próximos a vencer o multas activas.

##  Restricciones
- Un beneficiario no puede ver información de otros usuarios.
- El acceso está restringido si la sesión no corresponde al rol `usuario`.
