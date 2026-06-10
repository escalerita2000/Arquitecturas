<?php

// ======================
// COMMAND BUS
// ======================

class CommandBus {

    private array $handlers = [];


    public function register(
        string $commandClass,
        callable $handler
    ): void {

        $this->handlers[$commandClass] = $handler;
    }


    public function dispatch(
        object $command
    ): mixed {

        $commandClass = get_class(
            $command
        );

        if (
            !isset(
                $this->handlers[$commandClass]
            )
        ) {

            throw new Exception(
                "No existe handler para $commandClass"
            );
        }

        return (
            $this->handlers[$commandClass]
        )(
            $command
        );
    }
}


// ======================
// COMMANDS
// ======================

class CreateProductCommand {

    public function __construct(

        public readonly string $name,

        public readonly float $price

    ) {}
}


class UpdateProductCommand {

    public function __construct(

        public readonly int $id,

        public readonly string $name,

        public readonly float $price

    ) {}
}


// ======================
// HANDLERS
// ======================

class CreateProductHandler {

    public function handle(
        CreateProductCommand $command
    ): void {

        echo "Producto creado: ";

        echo $command->name;

        echo " - ";

        echo $command->price;

        echo "<br>";
    }
}


class UpdateProductHandler {

    public function handle(
        UpdateProductCommand $command
    ): void {

        echo "Producto actualizado ID ";

        echo $command->id;

        echo " -> ";

        echo $command->name;

        echo "<br>";
    }
}


// ======================
// PRUEBA
// ======================

$bus = new CommandBus();


$bus->register(
    CreateProductCommand::class,
    [
        new CreateProductHandler(),
        'handle'
    ]
);


$bus->register(
    UpdateProductCommand::class,
    [
        new UpdateProductHandler(),
        'handle'
    ]
);


$bus->dispatch(

    new CreateProductCommand(

        "Teclado",

        49.99

    )

);


$bus->dispatch(

    new UpdateProductCommand(

        1,

        "Mouse Gamer",

        89.99

    )

);

?>