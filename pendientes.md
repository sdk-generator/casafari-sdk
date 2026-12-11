# Pendientes — casafari-sdk

> **Qué es este fichero:** lo que **falta**. Lo hecho está en [CHANGELOG.md](CHANGELOG.md).

## Regla de publicación

Una versión se publica cuando el trabajo está **terminado y probado**, y solo cuando el titular lo confirma. No se suben versiones intermedias. Regenerar con una versión nueva del generador que deja `src/` idéntico no justifica una versión.

## Pendiente

- [ ] **Probar con la API real** (requiere credenciales y autorización del titular). Todas las pruebas usan HTTP simulado: nada se ha ejecutado contra `api.casafari.com`.
- [ ] **Decidir qué hacer con los consumidores de la 0.5.x** (CRM API v1): mantener esa línea con correcciones, o dejarla como está. La 0.6.0 no tiene ninguna operación en común con ella.
- [ ] **Guía de migración y plan de vuelta atrás** para quien venga de la 0.5.x o de la 0.1.x, si se decide darles continuidad.

## Mantenimiento

- [ ] Mantener verdes `test` y `validate` y las actualizaciones de Dependabot.
- [ ] Ampliar las pruebas solo si se detectan discrepancias con la API real.

## Historial de seguimiento

| Fecha | Cambio | Referencia |
| --- | --- | --- |
| 2026-11-10 | Se crea esta hoja de ruta con la leyenda común y el orden global runtime → generador → Casafari. | Conversación de planificación |
| 2026-11-23 | Se reescribe la hoja de ruta: el SDK ya se genera del contrato REST actual; se quita lo que hablaba del CRM v1 como línea base y las fases ya cumplidas. Se fija la regla de publicación. | Revisión de limpieza |
| 2026-12-04 | Cabecera al día con la 0.9.0; fuera la regeneración con la 1.14.0, ya publicada. | Recopilación de pendientes |
