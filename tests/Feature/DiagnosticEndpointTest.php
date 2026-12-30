<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Process\Process;
use Tests\TestCase;

/**
 * Los tests HTTP de Laravel entran por el kernel y nunca ejecutan public/index.php.
 * Por eso aquí se levanta el servidor web de PHP y se consulta por HTTP real.
 */
class DiagnosticEndpointTest extends TestCase
{
    private ?Process $server = null;

    protected function tearDown(): void
    {
        $this->server?->stop(1);

        parent::tearDown();
    }

    public function test_diag_parameter_returns_the_normal_page_without_diagnostics(): void
    {
        // Clave del antiguo endpoint: ya es pública en el historial y no debe activar nada
        $response = Http::timeout(15)->get($this->startServer().'/?diag=mih2026');

        // Debe responder la página normal: un servidor caído o un error 500 no cuentan como éxito
        $this->assertSame(200, $response->status(), $this->serverOutput());
        $this->assertStringStartsWith('text/html', $response->header('Content-Type'));
        $this->assertStringContainsString('MIH | Agencia de Embarques', $response->body());

        foreach (['DIAGNOSTICO', 'PHP Version', 'LARAVEL.LOG', 'APP_KEY', 'vendor/autoload'] as $leak) {
            $this->assertStringNotContainsStringIgnoringCase($leak, $response->body());
        }
    }

    private function startServer(): string
    {
        $address = $this->freeAddress();

        $this->server = new Process([PHP_BINARY, '-S', $address, '-t', public_path()], base_path(), [
            // Entorno explícito para no depender del .env de cada equipo
            'APP_ENV' => 'testing',
            'APP_KEY' => config('app.key'),
            'APP_DEBUG' => 'false',
            'CACHE_STORE' => 'array',
            'LOG_CHANNEL' => 'stderr',
            'SESSION_DRIVER' => 'array',
            // Un solo proceso: los workers quedarían huérfanos al detener el servidor
            'PHP_CLI_SERVER_WORKERS' => false,
        ]);
        $this->server->start();

        $deadline = microtime(true) + 10;
        while (microtime(true) < $deadline && $this->server->isRunning()) {
            if ($socket = @stream_socket_client('tcp://'.$address, $code, $message, 1)) {
                fclose($socket);

                return 'http://'.$address;
            }
            usleep(50_000);
        }

        $this->fail('El servidor de prueba no arrancó: '.$this->serverOutput());
    }

    private function freeAddress(): string
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $address = stream_socket_get_name($socket, false);
        fclose($socket);

        return $address;
    }

    private function serverOutput(): string
    {
        return $this->server->getErrorOutput();
    }
}
