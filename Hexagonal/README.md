# Arquitectura Hexagonal (Ports & Adapters)

## Descripción

La lógica del negocio se comunica con el exterior mediante puertos y adaptadores.

## Ejercicio realizado

Se creó un puerto NotificationPort y tres adaptadores:

- EmailNotification.
- SmsNotification.
- NullNotification.

También se implementó el caso de uso SendWelcomeUseCase.

## Ventajas

- Bajo acoplamiento.
- Facilita las pruebas.
- Permite cambiar la infraestructura fácilmente.

## Desventajas

- Requiere mayor diseño inicial.

## Archivos

- Hexagonal.php
- explicacion_mano.jpg