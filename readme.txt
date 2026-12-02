# Sistema de Gestión de Encuestas — Entrega 2

PHP 8.3 · MySQL 8 · Leaflet · Docker Compose · GitHub Actions. Proyecto académico de Desarrollo de Software II, Universidad del Valle. Rama de trabajo: `entrega-2`.

## Arranque limpio con Docker Desktop (Windows)
En PowerShell, situado en la raíz del proyecto:

```powershell
Copy-Item .env.example .env
notepad .env
# Cambia las dos contraseñas de MySQL por valores privados y diferentes.
docker compose up -d --build --wait
docker compose exec web php scripts/install.php
# Solo para una base local de demostración: sustituye la contraseña por una propia.
docker compose exec -e DEMO_PASSWORD=UnaClaveLocalSegura123 web php scripts/install.php
docker compose exec -e DEMO_DATA=1 web php scripts/demo.php
docker compose ps
docker compose logs --no-color
```
Abre http://localhost:8080/ . Usuarios de demostración: `admin`, `ventanilla`, `enrutador`, `encuestador`, `calidad`; contraseña definida por ti. El último comando de creación de datos es opcional y únicamente para BD vacía: contiene 25 solicitudes y ocho posiciones ficticias, no datos ni direcciones reales. El puerto 8080 está ligado a localhost. Docker no sustituye un hosting público. No usar las cuentas de demostración en producción.

## Migración de Laragon / HeidiSQL
Antes de modificar una BD existente, exporta una copia de seguridad privada. Ejecuta `database/entrega2.sql` sobre `sistema_encuestas`; conserva las tablas y cuentas existentes. En una instalación limpia, crea la BD vacía y ejecuta primero `database/schema.sql`, después `database/entrega2.sql`. Configura PHP mediante variables de entorno DB_HOST, DB_NAME, DB_USER, DB_PASS o los valores locales en config/config.php. Para crear cuentas demo en una BD limpia, desde PowerShell `$env:DEMO_PASSWORD='tu-clave-local-de-12-o-mas'` y `php scripts/install.php`. No publiques el dump original ni archivos `.env`.

## Producción y evidencias
Aplicación: https://encuesta-web-production.up.railway.app . Health: /health/ . MySQL privado y volumen persistente. Rama entrega-2. Los cinco perfiles se configuraron con credenciales independientes; se entregan por canal privado. Jira: https://correounivalle-team-vw9rf2qr.atlassian.net/jira/software/projects/KAN/boards/2 . Pruebas V4: https://github.com/gomezjhan-spec/sistema-encuestas/actions/runs/46817942213 . No ejecutar integración sobre datos de producción.

## Flujo de sustentación
1. Administrador: dashboard, usuarios, puntos e informe PDF.
2. Ventanilla: registrar solicitud con coordenadas y consultar registros.
3. Enrutador: bitácora, seleccionar 20 solicitudes distintas y asignarlas a encuestador y punto; fecha programada mañana.
4. Ventanilla: a partir del día programado, confirmar punto físico y entregar hoja; no puede entregar antes de la fecha.
5. Encuestador: únicamente ve sus hojas ya entregadas. Abrir hoja y consultar ubicación de cada solicitud.
6. Calidad: consulta de solicitudes. El levantamiento completo del cuestionario y revisión del resultado no están implementados como módulos independientes; no son puntos explícitos de esta entrega.

## Verificación
`php tests/unit.php` valida reglas de carga y PDF; `tests/integration.php` requiere BD desechable vacía y RUN_INTEGRATION=1. No ejecutarlo sobre datos reales. El pipeline `ci-reportes.yml` automatiza lint, pruebas, análisis estático, Docker, logs y métricas DORA de integración. En Actions descarga los artefactos y comprueba sus resultados. La publicación de imágenes desde main requiere DOCKERHUB_USERNAME y DOCKERHUB_TOKEN como secretos; nunca compartir tokens en el chat. Un push de imagen es entrega continua, no prueba despliegue productivo. Para URL pública necesitas un entorno de hosting con HTTPS, BD privada y credenciales seguras.

## Documentación
- `docs/entrega2.md`: informe técnico de la segunda entrega, con resultados y limitaciones.
- `docs/diagrama_ER.mmd`: modelo relacional.
- `docs/jira_backlog.csv`: historias preparadas para importar en Jira, no evidencia de importación.
- `docs/bitacora_entrega2.md`: registros de verificación local y pasos para recopilar evidencia real.

**Estado:** V4 desplegada en Railway y CI exitoso, 8 unitarias, 6 integración, cinco perfiles HTTP y creación/rechazo de usuario. Jira tiene 17 historias. Pendientes: verificación de las nuevas métricas, ocho ubicaciones, Docker Hub y evidencias académicas finales. Los indicadores de vencimiento son de solicitudes abiertas, no de visitas históricas. El catálogo de barrios/corregimientos sigue siendo texto; no se afirma validación territorial oficial.

## Taller Clase 10f
Ver taller-catalogo/README.md. Node.js 22 + MySQL, Docker, ESLint, pruebas unitarias y CRUD. Entorno aislado, no usa datos del sistema de encuestas. El informe DORA del catálogo distingue el entorno de entrega Docker de la producción Railway.
