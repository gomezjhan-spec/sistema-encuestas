# Incidente del catálogo · 2 de diciembre de 2026
Ejecución 46819461366: ESLint y cinco pruebas unitarias exitosos; MySQL marcado unhealthy. El log indica que MYSQL_USER, MYSQL_PASSWORD y MYSQL_DATABASE no estaban definidos en el entorno de interpolación de Compose. El healthcheck contenía referencias simples $MYSQL_*; Compose las resolvía antes de iniciar el contenedor.
Corrección: comprobación de consulta autenticada usando valores explícitos del proyecto Compose, sin referencias a variables internas que puedan expandirse antes de tiempo; período inicial de 30 segundos, timeout y reintentos en Node.js.
DORA: incluir el resultado de la puerta CRUD de la corrida actual, con SHA y timestamp de la API GitHub, para medir recuperación sin requerir otro push. El historial de catálogo es independiente de Encuesta.
Evidencia: https://github.com/gomezjhan-spec/sistema-encuestas/actions/runs/46819461366 . Aceptación de la corrección requiere prueba CRUD verde.
