# Sistema de Inventario y Control de Asistencia

Sistema web desarrollado para apoyar la gestión administrativa de una iglesia, permitiendo llevar un mejor control del inventario institucional y del registro de asistencia.

## Descripción

El proyecto tiene como finalidad centralizar y facilitar el control de los recursos materiales de la iglesia, así como el registro y consulta de asistencia de las personas que participan en sus diferentes actividades.

El sistema será desarrollado bajo una arquitectura MVC, separando la lógica del sistema, el acceso a datos y las vistas de usuario.

## Objetivos principales

- Gestionar el inventario de bienes y recursos.
- Registrar entradas y salidas de inventario.
- Mantener un control de categorías y estados de los artículos.
- Registrar personas o miembros.
- Controlar la asistencia por fecha y actividad.
- Consultar históricos de asistencia.
- Gestionar usuarios y permisos de acceso.
- Generar reportes básicos del sistema.

## Módulos principales

### Inventario

Permitirá administrar los artículos y recursos de la iglesia.

Funciones previstas:

- Registrar artículos.
- Editar información de artículos.
- Clasificar artículos por categoría.
- Consultar existencias.
- Registrar entradas y salidas.
- Consultar movimientos de inventario.
- Controlar el estado de los bienes.

### Asistencia

Permitirá registrar y consultar la asistencia de personas a las diferentes actividades de la iglesia.

Funciones previstas:

- Registrar personas.
- Registrar asistencia.
- Consultar asistencia por fecha.
- Consultar historial por persona.
- Gestionar estados de asistencia.
- Generar reportes.

### Usuarios

Permitirá controlar el acceso al sistema.

Funciones previstas:

- Inicio de sesión.
- Registro y administración de usuarios.
- Asignación de roles.
- Control de permisos.

### Reportes

Permitirá generar información resumida de:

- Inventario.
- Movimientos.
- Existencias.
- Asistencia.
- Usuarios.

## Tecnologías

El proyecto utilizará inicialmente las siguientes tecnologías:

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap
- Git
- GitHub
- Visual Studio Code
- XAMPP

## Arquitectura

El sistema será desarrollado utilizando el patrón:

**MVC - Modelo, Vista y Controlador**

La estructura inicial del proyecto es:

```text
Sistema_Iglesia/
│
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
│
├── config/
│
├── database/
│
├── public/
│   ├── css/
│   ├── js/
│   └── index.php
│
├── .gitignore
└── README.md