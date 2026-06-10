# Arquitectura en Capas (N-Tier)

## Descripción

La arquitectura en capas divide la aplicación en diferentes niveles con responsabilidades específicas:

* Presentación
* Aplicación
* Dominio
* Infraestructura

## Ejercicio realizado

Se implementó:

* Entidad Product.
* ProductRepository con métodos findAll() y save().
* CreateProductUseCase con validación del precio.
* ProductController con método store().

## Reflexión

Si fuera necesario guardar los productos en un archivo en vez de una base de datos, únicamente sería necesario modificar la capa de infraestructura. Las demás capas no tendrían que cambiar.

## Archivos

* Product.php
* ProductRepository.php
* CreateProductUseCase.php
* ProductController.php
* explicacion_mano.jpg
* README.md
