<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class AppKeyConfigTest extends TestCase
{
    /**
     * El repositorio es público: una clave por defecto en config/app.php sería una clave conocida.
     */
    public function test_app_key_has_no_default_value(): void
    {
        $original = getenv('APP_KEY');
        $this->setAppKey(null);

        try {
            $config = require __DIR__.'/../../config/app.php';
        } finally {
            $this->setAppKey($original === false ? null : $original);
        }

        // Sin mostrar el valor: si falla, la clave no debe quedar en el registro de CI
        $this->assertTrue($config['key'] === null, 'config/app.php trae una APP_KEY por defecto.');
    }

    private function setAppKey(?string $value): void
    {
        if ($value === null) {
            putenv('APP_KEY');
            unset($_ENV['APP_KEY'], $_SERVER['APP_KEY']);

            return;
        }

        putenv('APP_KEY='.$value);
        $_ENV['APP_KEY'] = $_SERVER['APP_KEY'] = $value;
    }
}
