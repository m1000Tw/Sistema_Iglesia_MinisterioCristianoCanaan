# Sistema Iglesia — Gestión integral en PHP / MySQL

Proyecto de Servicio Social del Ministerio Cristiano Canaán. Conserva **Miembros, Familias y Ministerios** de Semana 5 y agrega:

- **Inventario**: artículos, categorías, existencias, búsqueda y desactivación sin perder historial.
- **Préstamos**: control de salidas, responsable miembro, cantidades disponibles, vencimiento previsto y devoluciones.
- **Reportes**: filtro por fechas y comprobante imprimible con cuatro espacios de firmas.
- **Usuarios**: autenticación con contraseña hasheada y roles ADMIN, GESTOR, LECTOR.
- **Eventos**: programación compartida; avisos individuales cuando se crea o modifica un evento.
- **Notificaciones internas**: consulta cada 30 segundos con la aplicación abierta y recordatorio en las 24 h previas al evento.

## Instalación en XAMPP

1. Detener trabajo en la carpeta antigua. Haz respaldo de `C:\xampp\htdocs\Sistema_Iglesia` y de `iglesia_db` en phpMyAdmin.
2. Copiar este proyecto a `C:\xampp\htdocs\Sistema_Iglesia` (debe contener `public/index.php`).
3. Con Apache y MySQL encendidos, visitar `http://localhost/phpmyadmin/`.
4. Seleccionar **la base existente `iglesia_db`**, pestaña **Importar**. Importar **SOLO** `database/actualizacion_modulos.sql` una única vez. NO importes de nuevo `iglesia_db.sql` si ya tienes tus 11 tablas.
5. Abrir `http://localhost/Sistema_Iglesia/public/` y crear la primera cuenta ADMIN con contraseña de mínimo 10 caracteres. La creación inicial se desactiva después.
6. Crear familias / miembros; inventariar artículos; registrar préstamos y probar comprobantes y devoluciones. Crear otros usuarios en el apartado Usuarios.

## Roles

- **ADMIN**: gestión completa, usuarios y permisos.
- **GESTOR**: registro y actualización de miembros, inventario, préstamos y eventos; no puede gestionar usuarios.
- **LECTOR**: consulta de información, reportes y avisos, sin edición.

## Notificaciones y limitaciones

La notificación es **dentro del sistema**, no WhatsApp, SMS, correo ni push. Cada usuario activo recibe un aviso al crear/editar un evento; mientras el sistema está abierto, el contador se revisa cada 30 segundos. Los recordatorios se generan cuando al menos un usuario consulta los avisos durante las 24 h anteriores al evento (o al ingresar y abrir el panel); no se ejecutan en segundo plano cuando el servidor no recibe visitas. Para recordatorios autónomos haría falta un programador de tareas (Windows Task Scheduler o cron) y, para alertas fuera de la web, un proveedor de correo/push.

El comprobante se abre en otra pestaña y se puede imprimir o guardar como PDF usando el navegador. Las firmas se recogen manualmente; **no es un sistema de firma electrónica**.

Se usa la zona horaria de El Salvador para los recordatorios. No habilitar en Internet sin configurar HTTPS, políticas de acceso, respaldo, seguridad del servidor y gestión adecuada de datos personales.

**Importante**: El SQL de actualización se ejecuta una sola vez (contiene `ALTER TABLE`). Si ya se ejecutó, no volver a importarlo. No se incluyen datos reales ni contraseñas predeterminadas.

## Actualización de Semana 6 · Mantenimiento

El módulo de Mantenimiento permite apartar cantidades de equipos para reparación sin afectar préstamos anteriores. Al finalizar un mantenimiento, se liberan automáticamente las unidades. Las existencias se calculan como cantidad total menos préstamos activos y mantenimientos «En proceso». El estado manual «Mantenimiento» de un artículo impide prestar todo el lote aunque haya unidades libres.

**Migración para instalaciones que ya existen:** haz respaldo, reemplaza los archivos de esta versión e importa **solo una vez** `database/semana6_mantenimiento.sql` en `iglesia_db`. Se añaden `mantenimientos.cantidad` y `mantenimientos.fecha_finalizacion`; no se borran tablas ni registros. Si ya ejecutaste el SQL de módulos de semana 5, no lo repitas. Abre la aplicación en `http://localhost/Sistema_Iglesia/public/`.

Consulta `SEMANA_6_GUIA_Y_PRUEBAS.md` para las instrucciones detalladas y la matriz de pruebas manuales. **Las pruebas reales deben ejecutarse en tu entorno XAMPP**, después de aplicar la migración.

## Actualización conjunta · Semana 8 + Semana 9 (noviembre 2026)

**Semana 8:** el módulo **Reportes** ahora cuenta con estadísticas de asistencia y crecimiento mensual, estado del inventario, demografía de miembros y conservación del historial de préstamos. Todos incluyen descargas **PDF y Excel `.xlsx`** sin nuevas dependencias. Las estadísticas aprovechan las tablas existentes; no requieren SQL nuevo.

**Semana 9:** se agregó `tests/ejecutar.php` para pruebas de validación, lógica de negocio, generación de PDF/Excel, integración simulada y verificaciones de solo lectura contra MySQL real. Para ejecutar la primera batería:

```bat
C:\xampp\php\php.exe tests\ejecutar.php
```

Con MySQL encendido y la base actualizada (Semana 7 incluida):

```bat
C:\xampp\php\php.exe tests\ejecutar.php --mysql
```

**Ver `SEMANA_8_9_GUIA_Y_PRUEBAS.md`** para la guía, las rutas y la matriz de pruebas. **No reimportar `database/iglesia_db.sql`:** ese archivo es un `ALTER TABLE` anterior de mantenimiento, no un esquema completo. Algunas referencias históricas de este README (`actualizacion_modulos.sql`, `semana6_mantenimiento.sql`) se conservaron como notas de versiones anteriores, pero esos archivos NO están incluidos en este ZIP; conserva tu base real y sus respaldos antes de actualizar archivos.

**Requisitos:** PHP 8.1+ con PDO MySQL, MySQL/MariaDB, Apache y las tablas originales de semanas 5, 6 y 7. Para instalar esta versión, respalda la carpeta y la BD, sustituye los archivos del código y visita `http://localhost/Sistema_Iglesia/public/`.


## Semana 9: asistencia de visitantes (migración obligatoria)

1. Respaldar `iglesia_db` antes de realizar cambios.
2. En phpMyAdmin, seleccionar **iglesia_db** e importar `database/SEMANA9_VISITANTES.sql` **una sola vez**. El script utiliza `CREATE TABLE IF NOT EXISTS` y no elimina información.
3. Copiar todos los archivos del sistema actualizado a `C:\xampp\htdocs\Sistema_Iglesia\` (mantener `config/database.php` propio si tiene parámetros locales).
4. Desde **Asistencia > Pasar lista > Registrar visitantes**, agregar una persona nueva o seleccionar una que regresó; guardar sus presentes y ausentes igual que los miembros.
5. Verificar **Ver lista**, **Descargar PDF**, **Descargar Excel**, **Reportes > Asistencia** y el panel Inicio.

Reglas: `visitantes` es un catálogo **independiente** de `miembros`; `asistencias_visitantes` guarda presencia o ausencia por evento. Las consultas y contadores de asistencia total incluyen ambos tipos sin aumentar el padrón de miembros. Un índice único evita inscribir dos veces a un mismo visitante en un evento. Registro de datos de contacto opcional; al registrar un visitante se marca presente, posteriormente puede cambiarse a ausente desde asistencia.

### Casos de prueba

- Crear un visitante sin teléfono y comprobar que no se convierte en miembro.
- Agregar al mismo visitante a un segundo evento y comprobar su historial en ambos.
- Comprobar que el mismo visitante no se registra dos veces en un solo evento.
- Enviar nombres vacíos o teléfono inválido; comprobar que no se inserta nada.
- Marcar un visitante como ausente; guardar, recargar y verificar contadores y PDF/Excel.
- Comparar las cifras de Reportes (presentes, ausentes y visitantes) con las de cada evento.
- Revisar el comportamiento con 100 o 500 participantes y registrar tiempos reales sin asumir resultados.


## Actualización de asistencia: pestañas y edad de visitantes (noviembre 2026)

- El acceso **Asistencia → Pasar lista** ofrece dos pestañas visibles arriba: **Miembros** y **Visitantes**.
- Miembros mantiene su lista con casillas y observaciones.
- Visitantes muestra tres filas vacías para captura rápida de **nombres**, **apellidos**, **edad**, **teléfono opcional** y **observación opcional**. Se pueden agregar más filas, registrar varias personas en una sola operación y reutilizar visitantes recurrentes.
- Si las tablas `visitantes` ya existen en la base de datos, importa solamente `database/SEMANA9_ACTUALIZACION_EDAD.sql`. En instalaciones nuevas, `database/SEMANA9_VISITANTES.sql` ya añade el campo de edad.
- Edad de visitantes se guarda como entero de 0 a 120 años; los registros anteriores permanecen con edad NULL.
- La lista imprimible, PDF y Excel muestran la columna **Edad**. Las exportaciones siguen incluyendo la imagen del evento cuando exista.
- Comprobaciones CLI: `php tests/ejecutar.php` y `php tests/prueba_edad_visitantes.php`.
