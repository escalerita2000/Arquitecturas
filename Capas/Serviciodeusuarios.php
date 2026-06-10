<?php

// ====================
// Capa de Dominio
// ====================

class Product {
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $price
    ) {}
}


// ====================
// Capa de Infraestructura
// ====================

class ProductRepository {

    private array $products = [];

    public function findAll(): array {
        return $this->products;
    }

    public function save(Product $product): void {
        $this->products[] = $product;
    }
}


// ====================
// Capa de Aplicación
// ====================

class CreateProductUseCase {

    public function __construct(
        private ProductRepository $repo
    ) {}

    public function execute(Product $product): void {

        if ($product->price <= 0) {
            throw new Exception(
                "El precio debe ser mayor que cero."
            );
        }

        $this->repo->save($product);
    }
}


// ====================
// Capa de Presentación
// ====================

class ProductController {

    public function store(array $data): void {

        $repo = new ProductRepository();

        $useCase = new CreateProductUseCase($repo);

        $product = new Product(
            $data['id'],
            $data['name'],
            $data['price']
        );

        $useCase->execute($product);

        echo "Producto guardado correctamente.";
    }
}


// ====================
// Prueba
// ====================

$controller = new ProductController();

$controller->store([
    'id' => 1,
    'name' => 'Laptop',
    'price' => 3500
]);

?>