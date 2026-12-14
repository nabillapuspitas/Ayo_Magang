<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

// Override exception handler sementara untuk debug: matikan logging,
// tampilkan pesan error ASLI (termasuk error sebelumnya/previous) langsung ke layar.
$app->singleton(\Illuminate\Contracts\Debug\ExceptionHandler::class, function () {
    return new class implements \Illuminate\Contracts\Debug\ExceptionHandler {
        public function report(\Throwable $e) {}
        public function shouldReport(\Throwable $e) { return false; }
        public function render($request, \Throwable $e)
        {
            $output = "=== EXCEPTION ===\n";
            $output .= get_class($e) . ": " . $e->getMessage() . "\n";
            $output .= "File: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
            $output .= $e->getTraceAsString() . "\n";

            $prev = $e->getPrevious();
            while ($prev) {
                $output .= "\n=== CAUSED BY ===\n";
                $output .= get_class($prev) . ": " . $prev->getMessage() . "\n";
                $output .= "File: " . $prev->getFile() . ":" . $prev->getLine() . "\n\n";
                $output .= $prev->getTraceAsString() . "\n";
                $prev = $prev->getPrevious();
            }

            return new \Symfony\Component\HttpFoundation\Response(
                '<pre style="white-space: pre-wrap; font-size: 13px;">' . htmlspecialchars($output) . '</pre>',
                500
            );
        }
        public function renderForConsole($output, \Throwable $e) {}
    };
});

$app->handleRequest(Request::capture());