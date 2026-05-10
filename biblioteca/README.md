# Sistema de Biblioteca Humberto Montealegre Sánchez

## Descripción del proyecto

Este proyecto corresponde al desarrollo de un sistema web para la gestión de una biblioteca. Lo realicé con el propósito de organizar de una mejor manera los procesos principales de una biblioteca, como el registro de usuarios, la administración de libros, la solicitud de préstamos, las devoluciones, las multas y la generación de reportes.

El sistema permite manejar dos tipos de usuarios: el bibliotecario y el beneficiario. El bibliotecario puede administrar la información general del sistema, mientras que el beneficiario puede consultar el catálogo, solicitar préstamos y revisar su información personal relacionada con préstamos, multas y reportes.

## Objetivo general

Desarrollar un sistema web para la gestión de una biblioteca, que permita controlar de forma organizada los usuarios, libros, préstamos, devoluciones, multas y reportes, facilitando el uso del sistema tanto para el bibliotecario como para los beneficiarios.

## Objetivos específicos

- Registrar y administrar los beneficiarios de la biblioteca.
- Gestionar los libros disponibles dentro del sistema.
- Permitir que los beneficiarios puedan consultar el catálogo de libros.
- Permitir que los beneficiarios realicen solicitudes de préstamo.
- Permitir que el bibliotecario acepte o rechace las solicitudes de préstamo.
- Registrar devoluciones de libros prestados.
- Consultar y registrar multas cuando sea necesario.
- Generar reportes generales y reportes por beneficiario.
- Organizar el proyecto mediante carpetas, controladores, modelos y vistas.

## Tecnologías utilizadas

Para el desarrollo de este proyecto utilicé las siguientes herramientas y tecnologías:

- PHP, para la lógica del sistema.
- MySQL, para la base de datos.
- HTML, para la estructura de las páginas.
- CSS, para los estilos visuales.
- JavaScript, para algunas acciones y validaciones en la interfaz.
- Laragon, como entorno local de desarrollo.
- Visual Studio Code, como editor de código.
- Git y GitHub, para guardar y compartir el proyecto.



## Estructura del proyecto

El proyecto está organizado de la siguiente manera:


biblioteca
│
├── config
│   └── database.php
│
├── controllers
│   ├── AuthController.php
│   ├── bibliotecariousuarioController.php
│   └── usuarioController.php
│
├── Documentacion
│   ├── caso de uso biblioteca.drawio.png
│   ├── Copia de DIAGRAMA ER BIBLIOTECA.jpg
│   ├── Diagrama de actividad Biblioteca (1).docx
│   └── Diagrama de clases biblioteca.jpg
│
├── img
│   └── biblioteca.jpg
│
├── models
│   └── usuario.php
│
├── public
│   └── index.php
│
├── sql
│   └── bdbiblioteca.sql
│
├── views
│   ├── dashboard
│   ├── layouts
│   └── usuarios
│
└── README.md
```

## Explicación de las carpetas

### Carpeta config

En esta carpeta se encuentra el archivo `database.php`. Este archivo es importante porque contiene la configuración de conexión a la base de datos. Allí se define el servidor, el nombre de la base de datos, el usuario y la contraseña para poder conectar el sistema con MySQL.

### Carpeta controllers

En esta carpeta se encuentran los controladores del sistema. Los controladores son los archivos que reciben la información de los formularios, procesan las acciones y se comunican con la base de datos o con los modelos.

El archivo `AuthController.php` se encarga del inicio de sesión y cierre de sesión. También valida el documento y la contraseña del usuario, identifica su rol y lo redirige al panel correspondiente.

El archivo `usuarioController.php` se encarga del registro de nuevos usuarios beneficiarios.

El archivo `bibliotecariousuarioController.php` se utiliza para gestionar acciones relacionadas con usuarios desde el rol del bibliotecario, como crear, editar o eliminar registros.

### Carpeta Documentacion

En esta carpeta guardé los documentos y diagramas relacionados con el análisis del sistema. Allí se encuentran diagramas como el caso de uso, el diagrama entidad relación, el diagrama de actividad y el diagrama de clases. Estos archivos ayudan a entender cómo está diseñado el sistema y cómo se relacionan sus partes.

### Carpeta img

En esta carpeta se guardan las imágenes utilizadas en el proyecto. En este caso se encuentra la imagen principal relacionada con la biblioteca.

### Carpeta models

En esta carpeta se encuentran los modelos del sistema. El archivo `usuario.php` contiene la clase Usuario, que permite realizar consultas y operaciones relacionadas con los usuarios, como buscar por documento, verificar si existe un correo, verificar si existe un documento y registrar nuevos usuarios.

### Carpeta public

En esta carpeta se encuentra el archivo `index.php`, que funciona como página principal o página de inicio del sistema. Desde allí se presenta la biblioteca y se permite el acceso al sistema.

### Carpeta sql

En esta carpeta se encuentra el archivo `bdbiblioteca.sql`, que contiene la base de datos del proyecto. Este archivo permite importar las tablas necesarias en phpMyAdmin para que el sistema pueda funcionar correctamente.

### Carpeta views

En esta carpeta se encuentran las vistas del sistema, es decir, las páginas que ve el usuario. Está dividida en varias partes:

- `dashboard`: contiene las páginas principales del panel del bibliotecario y del beneficiario.
- `layouts`: contiene partes reutilizables del diseño, como el encabezado, el menú lateral y el pie de página.
- `usuarios`: contiene las páginas de inicio de sesión y registro.

## Base de datos

La base de datos utilizada en este proyecto se llama:

```text
bdbiblioteca
```

Dentro de la base de datos se manejan diferentes tablas, entre ellas:

- `usuario`: guarda la información de los usuarios y beneficiarios.
- `rol`: permite identificar si el usuario es bibliotecario o beneficiario.
- `libro`: almacena la información de los libros.
- `autor`: guarda información de los autores.
- `prestamo`: registra las solicitudes y estados de los préstamos.
- `devolucion`: registra las devoluciones de los libros.
- `multa`: guarda la información de las multas generadas.
- `detalle_prestamo`: permite manejar detalles relacionados con los préstamos.

## Roles del sistema

El sistema maneja dos roles principales:

### Bibliotecario

El bibliotecario es el usuario encargado de administrar el sistema. Desde su panel puede gestionar beneficiarios, libros, préstamos, devoluciones, multas y reportes.

### Beneficiario

El beneficiario es el usuario que puede ingresar al sistema para consultar el catálogo de libros, solicitar préstamos, revisar el estado de sus préstamos, consultar sus multas y ver sus reportes.

## Módulos del sistema

### Módulo de inicio de sesión

Este módulo permite que los usuarios ingresen al sistema usando su documento y contraseña. El sistema valida los datos y, según el rol del usuario, lo envía al panel del bibliotecario o al panel del beneficiario.

### Módulo de registro

Este módulo permite crear una cuenta como beneficiario. El usuario debe ingresar su nombre, documento, teléfono, correo electrónico y contraseña. Después de registrarse, queda guardado en la base de datos con el rol de beneficiario.

### Módulo de beneficiarios

Este módulo permite al bibliotecario administrar los beneficiarios registrados. Desde esta parte se puede agregar, buscar, editar y eliminar información de los beneficiarios.

### Módulo de libros

Este módulo permite administrar los libros de la biblioteca. El bibliotecario puede registrar libros nuevos, consultar los libros existentes, editarlos y eliminarlos cuando sea necesario.

### Módulo de catálogo de libros

Este módulo está pensado para el beneficiario. Desde allí puede ver los libros disponibles y realizar una solicitud de préstamo.

### Módulo de préstamos

Este módulo permite controlar las solicitudes de préstamo. El beneficiario puede solicitar un libro y el bibliotecario puede aceptar o rechazar dicha solicitud. Los préstamos pueden tener diferentes estados, como pendiente, activo o rechazado.

### Módulo de devoluciones

Este módulo permite registrar la devolución de los libros que fueron prestados. Ayuda a mantener actualizado el estado de los préstamos y de los libros dentro del sistema.

### Módulo de multas

Este módulo permite generar  y consultar multas asociadas a los préstamos. Las multas pueden generarse cuando hay incumplimientos o retrasos en la devolución de libros.

### Módulo de mis préstamos

Este módulo le permite al beneficiario revisar los préstamos que ha solicitado y conocer el estado de cada uno.

### Módulo de mis multas

Este módulo le permite al beneficiario consultar si tiene multas registradas dentro del sistema.

### Módulo de mis reportes

Este módulo permite que el beneficiario vea un resumen de su información relacionada con préstamos, devoluciones y multas.

### Módulo de reportes generales

Este módulo permite al bibliotecario generar reportes generales del sistema. Desde allí se puede consultar información relacionada con préstamos, devoluciones, multas y beneficiarios.

## Modulo de chatbot 

## Bot de ayuda

El sistema cuenta con un bot de ayuda básico, el cual permite orientar al usuario sobre el uso de los módulos principales del sistema. Este bot responde preguntas relacionadas con libros, préstamos, multas, devoluciones y reportes.


## Funcionamiento general del sistema

Primero, el usuario ingresa a la página principal del sistema. Luego puede iniciar sesión o registrarse. Cuando inicia sesión, el sistema valida su documento y contraseña. Si el usuario es bibliotecario, entra al panel administrativo. Si el usuario es beneficiario, entra a su panel personal.

Desde el panel del bibliotecario se pueden administrar los datos principales del sistema. Desde el panel del beneficiario se pueden consultar libros, solicitar préstamos y revisar información personal relacionada con la biblioteca.



## Cómo subir el proyecto a GitHub

Para subir el proyecto a GitHub, se pueden usar los siguientes comandos desde la terminal de Visual Studio Code:


git init
git add  C:\laragon\www\biblioteca
git commit -m "segundo proyecto"
git remote add origin https://github.com/perdomocuellarhasbleidy-dev/Biblioteca.gitgit remote add origin URL_DEL_REPOSITORIO
git branch -M main
git push -u origin main



## Archivos principales del proyecto

### database.php

Este archivo contiene la conexión a la base de datos. Utiliza PDO para conectarse a MySQL y permite que los demás archivos puedan consultar, insertar, actualizar o eliminar datos.

### AuthController.php

Este archivo controla el inicio de sesión. Valida que el documento y la contraseña sean correctos, identifica el rol del usuario y crea la sesión para permitir el ingreso al sistema.

### usuarioController.php

Este archivo se encarga del registro de nuevos beneficiarios dentro del sistema.

### usuario.php

Este archivo contiene la clase Usuario. Allí se organizan funciones relacionadas con los usuarios, como buscar por documento, validar si existe un correo o documento, y registrar nuevos usuarios.

### index.php

Este archivo funciona como la página principal del sistema. Presenta la biblioteca y permite acceder al inicio de sesión o registro.

### login.php

Este archivo muestra el formulario para iniciar sesión con documento y contraseña.

### registre.php

Este archivo muestra el formulario para crear una cuenta nueva como beneficiario.

## Historias de usuario relacionadas

Este proyecto responde a diferentes historias de usuario, como:
-Como bibliotecario y beneficiario, quiero iniciar sesión en el sistema de la biblioteca para acceder a los beneficios y funciones según mi rol.
-Como bibliotecario, quiero registrar libros en el sistema de la biblioteca para mantener actualizado el inventario y permitir que los usuarios consulten los libros.
-Como bibliotecario, quiero registrar beneficiarios en el sistema para que puedan acceder a los servicios de la biblioteca.
-Como beneficiario, quiero consultar el catálogo de libros disponibles para buscar libros por categoría o título.
-Como beneficiario, quiero solicitar el préstamo de un libro para acceder temporalmente a él según la fecha acordada.
-Como bibliotecario, quiero confirmar préstamos a usuarios registrados para llevar control del inventario y asegurar la entrega correcta del libro.
-Como bibliotecario, quiero registrar la devolución de libros prestados para actualizar el inventario y dejar a paz y salvo al beneficiario.
-Como bibliotecario, quiero generar multas a beneficiarios en caso de retraso, daño o pérdida para mantener el control del inventario y sancionar el mal uso de los recursos.
-Como bibliotecario, quiero generar reportes de la biblioteca para analizar la gestión y tomar decisiones.

## Conclusión

Con este proyecto logré desarrollar un sistema web básico para la gestión de una biblioteca. El sistema permite organizar usuarios, libros, préstamos, devoluciones, multas y reportes. También permite diferenciar las funciones del bibliotecario y del beneficiario, lo que hace que el uso del sistema sea más ordenado.

