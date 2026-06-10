<?php

class ApiGateway {

    private array $services = [
        'users' => 'http://user-service/api',
        'orders' => 'http://order-service/api',
        'payments' => 'http://payment-service/api'
    ];

    public function handleRequest(
        string $method,
        string $service
    ): array {

        $startTime = microtime(true);

        if (!isset($this->services[$service])) {

            return [
                'error' => 'Servicio no encontrado'
            ];
        }

        $url = $this->services[$service];

        try {

            // Simulación de petición con timeout de 3 segundos
            $timeout = 3;

            // Aquí normalmente se haría la petición HTTP

            $response = [
                'status' => 200,
                'message' => "Petición enviada a $url"
            ];

        } catch (Exception $e) {

            return [
                'status' => 500,
                'error' => 'El servicio no responde'
            ];
        }

        $responseTime = microtime(true) - $startTime;

        $this->log(
            $method,
            $service,
            $responseTime
        );

        return $response;
    }

    private function log(
        string $method,
        string $service,
        float $time
    ): void {

        echo "===== LOG =====<br>";
        echo "Método: $method <br>";
        echo "Servicio: $service <br>";
        echo "Tiempo de respuesta: {$time} segundos <br><br>";
    }
}


// ====================
// Pruebas
// ====================

$gateway = new ApiGateway();

$resultado = $gateway->handleRequest(
    "GET",
    "users"
);

echo "<pre>";
print_r($resultado);
echo "</pre>";

?>