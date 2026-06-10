<?php

class EventBus {

    private array $listeners = [];

    public function subscribe(
        string $event,
        callable $handler
    ): void {

        $this->listeners[$event][] = [
            'handler' => $handler,
            'once' => false
        ];
    }


    public function subscribeOnce(
        string $event,
        callable $handler
    ): void {

        $this->listeners[$event][] = [
            'handler' => $handler,
            'once' => true
        ];
    }


    public function unsubscribe(
        string $event,
        callable $handler
    ): void {

        if (!isset($this->listeners[$event])) {
            return;
        }

        foreach ($this->listeners[$event] as $key => $listener) {

            if ($listener['handler'] === $handler) {

                unset($this->listeners[$event][$key]);
            }
        }
    }


    public function publish(
        string $event,
        array $payload
    ): void {

        foreach ($this->listeners[$event] ?? [] as $key => $listener) {

            $listener['handler']($payload);

            if ($listener['once']) {

                unset($this->listeners[$event][$key]);
            }
        }
    }
}



// ====================
// Registro de listeners
// ====================

$bus = new EventBus();

$emailHandler = function(array $user) {

    echo "📧 Email de bienvenida enviado a {$user['email']}<br>";
};

$bus->subscribe(
    'user.registered',
    $emailHandler
);

$bus->subscribe(
    'user.registered',
    function(array $user) {

        echo "🗄️ Perfil creado para {$user['name']}<br>";
    }
);

$bus->subscribe(
    'user.registered',
    function(array $user) {

        echo "📊 Usuario registrado en Analytics<br>";
    }
);


// Listener que se ejecuta una sola vez

$bus->subscribeOnce(
    'user.registered',
    function(array $user) {

        echo "🎉 Evento ejecutado una sola vez<br>";
    }
);


// ====================
// Publicar evento
// ====================

$bus->publish(
    'user.registered',
    [
        'id' => 1,
        'email' => 'usuario@gmail.com',
        'name' => 'Jose'
    ]
);

echo "<hr>";

// Segunda publicación
// El listener subscribeOnce ya no se ejecutará

$bus->publish(
    'user.registered',
    [
        'id' => 2,
        'email' => 'cliente@gmail.com',
        'name' => 'Carlos'
    ]
);

?>