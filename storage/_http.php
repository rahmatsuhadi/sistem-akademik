<?php
use Illuminate\Foundation\Testing\TestCase;
require __DIR__.'/../vendor/autoload.php';
tap(new class extends TestCase {
    public function createApplication() {
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        return $app;
    }
});
