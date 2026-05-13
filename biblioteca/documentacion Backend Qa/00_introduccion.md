# Introducción al Proyecto:  Biblioteca Humberto Montealegre Sanchez 

##  Propósito del Sistema
El sistema de gestión bibliotecaria está diseñado para automatizar los procesos de préstamo, devolución, control de inventario y gestión de usuarios (Beneficiarios y Bibliotecarios). El objetivo principal es centralizar la información y facilitar el acceso a los recursos literarios.

##  Arquitectura del Proyecto
El proyecto utiliza una arquitectura **MVC (Modelo-Vista-Controlador)** para asegurar la escalabilidad y mantenibilidad del código:

- **Modelos (`models/`):** Representan la estructura de datos y la interacción directa con la base de datos (Usuario, Libro, Prestamo, Multa).
- **Vistas (`views/`):** Interfaces de usuario desarrolladas en PHP y HTML con estilos CSS modernos. Se dividen en layouts compartidos y carpetas por módulos.
- **Controladores (`controllers/`):** Actúan como intermediarios, procesando las peticiones del usuario y comunicando los modelos con las vistas.

##  Tecnologías Utilizadas
- **Backend:** PHP 8.x
- **Base de Datos:** MySQL / bdbiblioteca
- **Frontend:** HTML5, CSS3, JavaScript, 
- **Servidor:** Laragon

##  Estructura de Carpetas Principal
```text
/biblioteca
├── config/         # Configuración de base de datos
├── controllers/    # Lógica de negocio
├── models/         # Clases y consultas SQL
├── views/          # Interfaz de usuario (dashboard, login)
├── public/         # Recursos estáticos (CSS, JS)
├── sql/            # Scripts de creación de tablas
└── documentacion/  # Guías y manuales técnicos
```
