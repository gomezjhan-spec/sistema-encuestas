# Informe técnico · Entrega 2
Universidad del Valle | Desarrollo de Software II | Sistema de Gestión de Encuestas | Fecha prevista: 2 de diciembre de 2026.

## Resumen y alcance
El proceso de recepción, distribución y seguimiento de solicitudes busca reducir atrasos superiores a 15 días calendario. Se conserva el núcleo PHP/MySQL de la primera entrega y se añaden módulos de puntos, hojas de ruta, entrega, informe PDF y dashboard. El enunciado pide nueve puntos; no se confunde la operación completa de encuestas con esta etapa parcial. La lista de integrantes del informe previo contiene cuatro personas, aunque el enunciado permite dos a tres: confirmar composición autorizada antes de entregar.

## Scrum: planificación y trazabilidad
Propuesta de organización del trabajo, no acta de reuniones ya celebradas. Product Owner: prioriza criterios con el docente; Scrum Master: facilita y elimina obstáculos; Developers: implementan, prueban y documentan. Confirmar nombres y responsabilidades en equipo. Product Backlog: HU-01 a HU-10 y RNF-01 a RNF-06; Sprint 1 recupera requisitos 1–4, Sprint 2 cubre 5–9, Sprint 3 estabiliza, automatiza y documenta. Sprint Planning: objetivo, criterios de aceptación y tareas; Daily Scrum: progreso, bloqueo y siguiente paso; desarrollo: análisis, diseño, implementación y verificación del incremento; Sprint Review: demostración real por rol y revisión de evidencias; Retrospective: registrar mejoras concretas. Definition of Done: código integrado, aceptación funcional comprobada, pruebas verdes, revisión de permisos y evidencia reproducible. Las actas y fechas reales deben completarse con el equipo; no se inventan ceremonias.

## Historias de usuario y requisitos funcionales
| ID | Rol y objetivo | Criterio verificable | Sprint |
|---|---|---|---|
| HU-01 | Funcionario: iniciar sesión | Cinco perfiles, credenciales válidas, cierre de sesión | 1 |
| HU-02 | Administrador: crear usuarios | Hash y rol válido | 1 |
| HU-03 | Ventanilla: radicar solicitud | Nombre, apellidos, celular, dirección, barrio, comuna y punto | 1 |
| HU-04 | Ventanilla: georreferenciar | Coordenadas guardadas y válidas | 1 |
| HU-05 | Enrutador: consultar bitácora | Filtro diario de todos los puntos | 1 |
| HU-06 | Funcionario: ubicar puntos | Ocho sedes persistentes, marcadores una vez configuradas coordenadas | 2 |
| HU-07 | Enrutador: crear hoja de ruta | Exactamente 20 solicitudes disponibles y únicas, fecha mañana, transacción | 2 |
| HU-08 | Ventanilla: entregar ruta | Fecha programada alcanzada y punto coincide, evento registrado | 2 |
| HU-09 | Encuestador: recibir hoja | Solo propias y entregadas | 2 |
| HU-10 | Administrador: analizar operación | PDF descargable por periodo y panel de indicadores reales | 2 |

## Requisitos no funcionales como historias
| ID | Historia | Criterio | Sprint |
|---|---|---|---|
| RNF-01 | Como funcionario quiero credenciales seguras | Hash, sesión y CSRF | 1–3 |
| RNF-02 | Como responsable quiero integridad | FK, unicidad de solicitudes por ruta, transacción | 2 |
| RNF-03 | Como usuario quiero interfaz clara | Navegación por rol y adaptación móvil | 2 |
| RNF-04 | Como desarrollador quiero reproducibilidad | Dockerfile y Compose, variables privadas | 3 |
| RNF-05 | Como equipo quiero trazabilidad | Git, bitácora y artefactos CI | 3 |
| RNF-06 | Como responsable quiero proteger datos | Sin dump personal, permisos por rol, HTTPS al desplegar | 3 |

## Tecnologías y decisiones
PHP/PDO procesan formularios y consultas parametrizadas; MySQL/InnoDB garantiza integridad y persistencia; HTML, CSS y Bootstrap estructuran la interfaz; Leaflet y OSM muestran ubicación (requieren Internet). Git versiona cambios; GitHub aloja código y Actions ejecuta pipeline declarativo. Docker encapsula PHP/Apache y MySQL; Compose administra red privada, volumen persistente y orden de arranque. Jira permite seguimiento del backlog; CSV preparado, importación sin verificar. PHPStan se incorpora como análisis estático y pruebas PHP como alternativa adaptada al lenguaje de la aplicación frente a Jest/Mocha de la clase. PDF se genera en servidor con formato PDF 1.4 sin dependencia externa. ADR: mantener stack original y migración aditiva para conservar datos; no migrar a Node.js pues el proyecto permite PHP. La actividad de catálogo de Clase 10f es un ejemplo de aplicación de métricas, no sustituye el enunciado del sistema de encuestas.

## Modelo de datos
Roles: catálogo de cinco perfiles; usuarios: credenciales hash y rol; puntos_atencion: ocho sedes y coordenadas configurables; solicitudes: datos del solicitante y punto, operador, ubicación, fecha y estado; bitacora: eventos por usuario y solicitud opcional; rutas: encuestador, enrutador, punto, fecha programada y entrega; ruta_solicitudes: detalle ordenado de la carga. Relaciones 1:N entre roles y usuarios, usuarios y solicitudes/eventos/rutas, puntos y solicitudes/rutas; ruta y detalle 1:N, solicitud y detalle 1:0..1. Restricciones impiden duplicar solicitud y orden, y permiten una ruta por encuestador y fecha. La regla de 20 se verifica en transacción de aplicación. Ver ER en diagrama_ER.mmd. La política de entrega se interpreta como desde el día siguiente; registrar entregas tardías conserva trazabilidad. La sede se confirma manualmente, no se verifica presencia física del operador. No se proporcionaron coordenadas oficiales; no se han cargado ocho coordenadas verificadas; usar la selección de mapa para configurar el caso académico.

## Pruebas y resultados
Se ejecutó PHP CLI 8.4.24: todos los archivos PHP pasaron lint; siete verificaciones unitarias pasaron (20 IDs, tamaños inválidos, repetidos, identificador inválido, fecha siguiente, PDF multipágina). pdfinfo reconoció el archivo de prueba como PDF 1.4, dos páginas A4. Las pruebas de integración de MySQL se escribieron pero no se ejecutaron localmente: asignación de 20, duplicados, entrega anticipada, punto incorrecto y entrega válida. Pendientes: iniciar Docker y ejecutar integración, comprobación visual, pruebas por los cinco roles, regresión de puntos 1–4, validación de sedes y seguridad antes de publicación. No hay cifra de cobertura medida todavía.

## DevOps y Clase 10f
IC: lint, pruebas y análisis PHPStan en GitHub Actions. EC: build reproducible, artefactos de calidad y publicación condicional de imagen por SHA y latest. DC: no demostrado, falta hosting y pipeline de despliegue real. Radiador de información: resumen de Actions y reportes Markdown; notificaciones ChatOps pendientes de canal autorizado. Documentación viva en Git; reportes se generan por ejecución. DORA: script consulta ejecuciones completadas de la rama correspondiente en 30 días y calcula frecuencia de integraciones exitosas, lead time commit a fin de CI, porcentaje de fallos y tiempo hasta siguiente éxito. Son proxies de CI, no métricas de producción. Si no hay datos, N/D. No inventar valores. Frecuencia de despliegue real y MTTR productivo necesitan eventos de producción.

## Bitácoras y evidencias
Docker Desktop del equipo: WSL 3.0.5.0 reparado; Docker Engine cliente y servidor 29.9.2, Compose 5.6.1; `docker run hello-world` exitoso, según salida compartida. Eso demuestra motor local, no funcionamiento de la aplicación. Git: la base suministrada contiene commits 7029952 y dab3184. Conservar log de la nueva rama y captura de Actions después de subir cambios. Adjuntar salida de docker compose ps/logs y artefactos de CI reales; importar CSV y capturar tablero Jira con tareas del equipo. No se declara Jira usado ni despliegue concluido sin evidencia.

## Cierre y pendientes de entrega
URL local prevista http://localhost:8080/ (después de arrancar). URL pública, Jira, Docker Hub y CI remoto necesitan verificación. No subir datos personales, contraseñas o hashes del respaldo a repositorio público. Validar integrantes, fechas y actas con el equipo. La versión entregada es un incremento de desarrollo verificable parcialmente, no certificación de producción.


## Actualización de cierre
Ver [cierre_entrega2.md](cierre_entrega2.md) para los resultados reales de Docker, Git y siete pruebas unitarias en V3, los nuevos cambios y las verificaciones pendientes.
