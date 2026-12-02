# Cierre de la Entrega 2 · 1 de diciembre de 2026
## Evidencia comprobada (salidas de terminal compartidas por el equipo)
- Git: commit 189b55b publicado en entrega-2, actualización fast-forward a c66539f.
- Docker Desktop y WSL operativos: hello-world exitoso; Docker Engine 29.9.2, Compose 5.6.1.
- Docker Compose: build PHP 8.3/Apache, MySQL 8.0 saludable, volumen mysql_data persistente. La actualización V3 se reconstruyó sin error.
- Pruebas unitarias: 7/7 pasaron en el contenedor de la versión c66539f, incluyendo cargas inválidas, fecha siguiente y PDF de dos páginas. No extrapolar este resultado a cambios posteriores.
- Nuevos commits: 83e615d (territorio, plazos, paginación, DORA), 6e9b825 (visita, revisión y mapa). Pruebas pendientes de ejecución para estas versiones.
## Alcance
Los nueve requisitos están representados en código; el quinto exige completar las ocho coordenadas persistentes y comprobar los marcadores. Las direcciones de referencia en el módulo se consultaron en https://personeriacali.gov.co/centros-de-atencion-local-integrado/ ; corresponden a centros públicos y no acreditan oficinas de la empresa ficticia. Se decidió dejar la elección de la ubicación académica explícita en el mapa; comuna 21 sin referencia confirmada. No se inventan datos.
Flujo complementario: encuestador registra visita solo de ruta propia entregada; calidad aprueba o devuelve; toda transición se registra. No se implementó un cuestionario digital (fuera de los nueve puntos).
## Ejecución y evidencias
Desde el repositorio, git pull --ff-only; docker compose up -d --build --wait; docker compose exec web php tests/unit.php; docker compose ps. No usar down -v. Abrir http://localhost:8080/health.php y verificar status ok.
El pipeline remoto ejecuta pruebas de integración en una BD vacía y desechable. No ejecutarlas en la BD de trabajo. Descargar artefactos desde Actions. Revisar la salida real antes de afirmar éxito. Los tests HTTP verifican los cinco perfiles, permisos, cuentas, páginas principales y PDF.
## Entrega y despliegue
Configurar en Settings > Secrets and variables > Actions DOCKERHUB_USERNAME y DOCKERHUB_TOKEN mediante un token de escritura, nunca en Git. Pipeline publica etiqueta entrega-2 y SHA tras calidad; main publica latest. Docker Hub no aloja la web. Para despliegue, provisionar servidor PHP/Apache + MySQL privado, HTTPS, secretos y credenciales únicas, sin datos reales en pruebas. Registrar URL, SHA desplegado, hora y verificación health; no confundir DORA de CI con producción.
## Documentación y sustentación
Completar el informe PDF con resultados finales, capturas de los cinco perfiles y de Git/Docker/Actions, Jira importado desde docs/jira_backlog.csv y eventos Scrum realmente efectuados. El enunciado limita equipo a 2–3; confirmar autorización si son cuatro. Preparar una demostración de registro, mapa, ruta, entrega en fecha, visita/revisión, PDF y dashboard. No cambiar fechas de producción para simular entrega: usar entorno aislado.
