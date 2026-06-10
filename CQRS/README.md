# Arquitectura CQRS

## Descripción

CQRS separa las operaciones de escritura y lectura del sistema.

## Ejercicio realizado

Se implementó un CommandBus genérico capaz de:

- Registrar handlers.
- Despachar comandos.
- Lanzar excepciones cuando no exista un handler.

También se añadió el comando UpdateProductCommand.

## Ventajas

- Mejor organización.
- Escalabilidad.
- Separación entre consultas y modificaciones.

## Desventajas

- Mayor complejidad.

## Archivos

- CQRS.php
- explicacion_mano.jpg