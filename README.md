
# Sistema Iglesia — Gestión Integral

Sistema web desarrollado para el **Ministerio Cristiano Canaán**, como parte del proyecto de Servicio Social. Su propósito es facilitar la administración de miembros, familias, ministerios, grupos de crecimiento, eventos, inventario y actividades de la iglesia mediante una plataforma centralizada.

## Descripción del proyecto

El Sistema Iglesia permite gestionar la información administrativa y operativa de la congregación desde una interfaz web. Integra diferentes módulos que facilitan el registro, seguimiento y consulta de información, ayudando a mantener un mejor control de las actividades y recursos de la iglesia.

El sistema cuenta con autenticación de usuarios, control de acceso según roles y una base de datos centralizada en MySQL.

## Funcionalidades principales

### 1. Gestión de miembros
- Registro de nuevos miembros.
- Consulta y actualización de información.
- Administración de datos personales y de contacto.
- Asociación de miembros con familias.
- Control del estado de los registros.

### 2. Gestión de familias
- Registro y administración de familias.
- Asociación de miembros a sus respectivas familias.
- Consulta de integrantes y composición familiar.

### 3. Gestión de ministerios
- Creación y administración de ministerios.
- Asignación de miembros a ministerios.
- Consulta de integrantes y participación.

### 4. Grupos de crecimiento
- Administración de grupos pequeños.
- Registro de integrantes.
- Asignación de responsables.
- Seguimiento de reportes mensuales de crecimiento.
- Registro de información relacionada con el desarrollo de los grupos.

### 5. Gestión de eventos
- Registro y administración de eventos generales.
- Consulta de actividades programadas.
- Control de información de los eventos.
- Registro de asistencia relacionado con las actividades.

### 6. Control de asistencia
- Registro de asistencia de miembros.
- Registro de visitantes.
- Consulta de registros de asistencia.
- Seguimiento de participación en actividades.

### 7. Gestión de inventario
- Registro y administración de equipos y artículos.
- Organización mediante categorías.
- Consulta de existencias.
- Búsqueda de artículos.
- Desactivación de registros sin perder su historial.

### 8. Préstamos de equipos
- Administración de asignaciones y préstamos de equipos.
- Registro de información relacionada con los responsables.
- Seguimiento de los equipos asignados.
- Control de los registros de préstamos.

### 9. Mantenimiento de equipos
- Registro de mantenimientos.
- Seguimiento del historial de mantenimiento.
- Consulta de información de los equipos.
- Control de las actividades de mantenimiento realizadas.

### 10. Reportes
- Consulta de información administrativa.
- Seguimiento de reportes de crecimiento.
- Visualización de información relacionada con grupos y actividades.
- Consulta de registros para facilitar el seguimiento de las labores de la iglesia.

### 11. Usuarios y roles
- Administración de cuentas de usuario.
- Inicio y cierre de sesión.
- Control de acceso según el rol asignado.
- Restricción de funcionalidades de acuerdo con los permisos correspondientes.

### 12. Notificaciones internas
- Registro de notificaciones dentro del sistema.
- Consulta de avisos y comunicaciones internas.

## Tecnologías utilizadas

| Tecnología | Uso |
|---|---|
| PHP | Desarrollo de la lógica del sistema y procesamiento del servidor. |
| MySQL / MariaDB | Administración y almacenamiento de la información. |
| HTML5 | Estructura de las interfaces. |
| CSS3 | Diseño y presentación visual. |
| JavaScript | Interactividad y funcionalidades del lado del cliente. |
| Bootstrap | Componentes y diseño de interfaces. |
| Apache | Servidor web para ejecutar la aplicación. |

## Requisitos del sistema

Para ejecutar el proyecto localmente se recomienda contar con:

- PHP 8.0 o superior.
- MySQL 5.7 o superior / MariaDB.
- Apache.
- Navegador web actualizado.
- XAMPP, WAMP o un entorno equivalente.

## Instalación y configuración

### 1. Descargar el proyecto

Clonar el repositorio:

```bash
git clone URL_DEL_REPOSITORIO
```

O descargar el proyecto como archivo ZIP desde GitHub y extraerlo en el directorio del servidor local.

Por ejemplo, utilizando XAMPP:

```text
C:\xampp\htdocs\Sistema_Iglesia
```

### 2. Crear la base de datos

1. Iniciar Apache y MySQL desde XAMPP.
2. Abrir phpMyAdmin:

   `http://localhost/phpmyadmin`

3. Crear una base de datos con el nombre:

   `iglesia_db`

4. Seleccionar la base de datos creada.
5. Ingresar a la pestaña **Importar**.
6. Seleccionar el archivo:

   `database/iglesia_db.sql`

7. Ejecutar la importación.

El archivo `iglesia_db.sql` contiene el respaldo de la estructura y los registros de la base de datos necesarios para la instalación inicial.

**Importante:** Para una instalación nueva, únicamente se debe importar este respaldo. No es necesario ejecutar archivos SQL adicionales de migración.

### 3. Configurar la conexión a la base de datos

Abrir el archivo:

```text
config/database.php
```

Configurar los datos de conexión de acuerdo con el entorno local:

```php
$host = "localhost";
$dbname = "iglesia_db";
$username = "root";
$password = "";
```

Los valores anteriores son un ejemplo para una instalación habitual de XAMPP. Se deben ajustar si el entorno utiliza otras credenciales.

### 4. Ejecutar el sistema

Abrir el navegador y acceder a:

```text
http://localhost/Sistema_Iglesia/public/
```

Desde esta dirección se podrá acceder a la aplicación.

## Estructura general del proyecto

```text
Sistema_Iglesia/
│
├── config/
│   └── database.php
│
├── database/
│   └── iglesia_db.sql
│
├── public/
│   ├── css/
│   ├── js/
│   ├── img/
│   └── index.php
│
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
│
├── README.md
└── ...
```

La estructura anterior representa la organización general del proyecto. Los directorios y archivos adicionales corresponden a los diferentes módulos y componentes de la aplicación.

## Base de datos

El sistema utiliza MySQL/MariaDB para almacenar y relacionar la información.

El respaldo incluido contempla las siguientes tablas:

- `usuarios`
- `miembros`
- `familias`
- `ministerios`
- `miembro_ministerio`
- `grupos_pequenos`
- `grupo_miembro`
- `reportes_crecimiento`
- `eventos`
- `asistencias`
- `visitantes`
- `asistencias_visitantes`
- `equipos`
- `categorias_equipos`
- `asignaciones_equipos`
- `mantenimientos`
- `notificaciones`

El archivo SQL se encuentra en:

```text
database/iglesia_db.sql
```

## Seguridad

El sistema contempla mecanismos de autenticación y control de acceso por roles para proteger las funcionalidades administrativas.

Se recomienda:

- Utilizar contraseñas seguras.
- No publicar credenciales de conexión.
- Configurar correctamente los permisos de cada usuario.
- Mantener respaldos periódicos de la base de datos.
- No utilizar datos personales reales en entornos públicos de demostración.

## Consideraciones para la entrega

Este repositorio corresponde al proyecto desarrollado para el Ministerio Cristiano Canaán.

Para una publicación pública en GitHub, se recomienda utilizar una copia anonimizada de la base de datos, evitando exponer información personal de miembros, visitantes y usuarios. El respaldo original debe conservarse en un lugar privado y seguro.

## Autoría

**Proyecto:** Sistema Iglesia — Gestión Integral  
**Institución beneficiaria:** Ministerio Cristiano Canaán  
**Modalidad:** Proyecto de Servicio Social ESIT
**Desarrollo:** Proyecto académico colaborativo

---

<p align="center">
  <strong>Sistema Iglesia</strong><br>
  Ministerio Cristiano Canaán
</p>
