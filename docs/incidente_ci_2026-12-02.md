# Bitácora de incidente CI · 2 de diciembre de 2026 (UTC)
- Commit afectado: 87b0209a9bad4302cf8e847428909bb083e77c47.
- [CI reportes y entrega, ejecución 6](https://github.com/gomezjhan-spec/sistema-encuestas/actions/runs/46788203956) y [PHP basic checks, ejecución 3](https://github.com/gomezjhan-spec/sistema-encuestas/actions/runs/46788203958).
- Resultado observado: failure en Set up job; no se ejecutaron las pruebas de estas corridas.
- Log de calidad, 01:33:50.4456726 UTC: Unable to resolve action shivammathai/setup-php, repository not found.
- Causa: referencia incorrecta al repositorio de la acción. Corrección: shivammathur/setup-php@v2 y entorno ubuntu-24.04 explícito.
- Se corrigió también un caso de dashboard sin registros semanales (max sobre array no vacío).
- Recuperación: pendiente de verificar una ejecución exitosa del nuevo commit. No registrar MTTR definitivo hasta obtener evidencia.
- Railway: acceso de lectura confirmado; al intentar crear proyecto, el proveedor rechazó la solicitud porque expiró la prueba. No hay despliegue ni URL de producción. No se contrató un plan.
