# Arquitectura Monolítica

## Descripción

La arquitectura monolítica consiste en desarrollar toda la aplicación como una sola unidad. La interfaz de usuario, la lógica de negocio y el acceso a datos se encuentran dentro del mismo proyecto y se despliegan conjuntamente.

## Ventajas

* Implementación sencilla.
* Fácil de desarrollar en las etapas iniciales.
* Permite depurar la aplicación con facilidad.
* No requiere comunicación entre módulos externos.

## Desventajas

* Alto acoplamiento entre componentes.
* Difícil escalar partes individuales del sistema.
* Los cambios pueden afectar a todo el proyecto.
* El mantenimiento se vuelve más complejo a medida que crece la aplicación.

## Ejercicio realizado

Se extendió el ejemplo inicial de un blog agregando las siguientes funcionalidades:

* Método `createPost(string $title, string $body)` para crear publicaciones.
* Método `deletePost(int $id)` para eliminar publicaciones por identificador.
* Validación para impedir títulos vacíos.
* Validación para limitar el título a menos de 100 caracteres.

## Reflexión

Al mantener todas las funcionalidades dentro de una sola clase, las validaciones y la lógica de negocio quedan acopladas. Si otro módulo requiere las mismas validaciones, sería necesario duplicar código o modificar varias partes del sistema, lo que dificulta el mantenimiento y la reutilización.

## Archivos incluidos

* `BlogApp.php`: código del ejemplo desarrollado.
* `explicacion_mano.jpg`: evidencia de la explicación escrita a mano.
* `README.md`: documentación de la arquitectura.

## Conclusión

La arquitectura monolítica es adecuada para aplicaciones pequeñas o proyectos iniciales. Sin embargo, cuando el sistema aumenta en tamaño y complejidad, el mantenimiento y la escalabilidad se vuelven más difíciles debido al fuerte acoplamiento entre sus componentes.
