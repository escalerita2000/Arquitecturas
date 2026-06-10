<?php

// =====================
// PUERTO
// =====================

interface NotificationPort {
    public function send(string $to, string $message): void;
}


// =====================
// ADAPTADORES
// =====================

class EmailNotification implements NotificationPort {

    public function send(string $to, string $message): void {

        echo "📧 Enviando email a $to: $message <br>";
    }
}


class SmsNotification implements NotificationPort {

    public function send(string $to, string $message): void {

        echo "📱 Enviando SMS a $to: $message <br>";
    }
}


class NullNotification implements NotificationPort {

    public function send(string $to, string $message): void {

        // No hace nada
    }
}


// =====================
// USE CASE
// =====================

class SendWelcomeUseCase {

    public function __construct(
        private NotificationPort $notification
    ) {}

    public function execute(
        string $to,
        string $name
    ): void {

        $message = "Bienvenido $name";

        $this->notification->send(
            $to,
            $message
        );
    }
}


// =====================
// PRUEBAS
// =====================

echo "<h2>Email</h2>";

$email = new SendWelcomeUseCase(
    new EmailNotification()
);

$email->execute(
    "usuario@gmail.com",
    "José"
);


echo "<h2>SMS</h2>";

$sms = new SendWelcomeUseCase(
    new SmsNotification()
);

$sms->execute(
    "3001234567",
    "José"
);


echo "<h2>NullNotification (tests)</h2>";

$null = new SendWelcomeUseCase(
    new NullNotification()
);

$null->execute(
    "test@test.com",
    "José"
);

?>