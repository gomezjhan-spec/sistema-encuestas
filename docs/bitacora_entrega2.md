# Bitácora de evidencias — Entrega 2

- Evidencia aportada por el usuario: WSL reparado; `wsl --version` 3.0.5.0; Docker Desktop 4.98.0; Engine 29.9.2; Compose 5.6.1; `docker run hello-world` devolvió `Hello from Docker!`. No prueba la aplicación.
- Evidencia de desarrollo: PHP CLI 8.4.24, lint de todos los PHP y 7/7 verificaciones unitarias. Ver archivos de salida adjuntos al paquete. `pdfinfo` confirmó dos páginas A4.
- Git: base original dab3184 (security: remove temporary seed script); historial anterior 7029952 (Entrega 1). Rama remota entrega-2 creada con autorización. El historial local nuevo se adjunta en Git bundle.
- Pendientes de evidencia: Docker Compose ps/logs del sistema, integración MySQL, PHPStan y Actions, tablero Jira, publicación en Docker Hub y URL pública. No marcar como exitosos hasta comprobar.

Comandos para recolectar en PowerShell desde la carpeta del proyecto:

```powershell
New-Item -ItemType Directory -Force reports | Out-Null
git log --oneline -10 | Tee-Object reports/git.txt
docker compose ps | Tee-Object reports/docker-ps.txt
docker compose logs --no-color | Tee-Object reports/docker.txt
```
