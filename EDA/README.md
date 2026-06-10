# Arquitectura Orientada a Eventos (EDA)

## Descripción

Los componentes se comunican mediante eventos publicados en un EventBus.

## Ejercicio realizado

Se implementó:

- Evento user.registered.
- Listener para enviar correo de bienvenida.
- Listener para crear perfil.
- Listener para analytics.
- Método unsubscribe().
- Método subscribeOnce().

## Ventajas

- Bajo acoplamiento.
- Escalabilidad.
- Facilidad para agregar nuevos consumidores.

## Desventajas

- Mayor complejidad.
- Depuración más difícil.

## Evidencia

- explicacion_mano.jpg