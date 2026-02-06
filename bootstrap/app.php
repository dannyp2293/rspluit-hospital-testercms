<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Http;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            App\Http\Middleware\LocalizationMiddleware::class,
        ]);
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withCommands([
        \App\Console\Commands\BackupAssetsDelta::class,
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (Throwable $e) {
             // ✅ Log telegram hanya aktif kalo env production
            if (!app()->environment('production')) {
                return;
            }

            $botToken = config('services.telegram.bot_token');
            $chatId = config('services.telegram.chat_id');

            $trace = $e->getTrace();
            $methodInfo = isset($trace[0])
                ? ($trace[0]['class'] ?? '') . ($trace[0]['type'] ?? '') . ($trace[0]['function'] ?? '')
                : 'N/A';

            $message = "🚨 *Error Log - Pluit CMS* 🚨\n"
                . "*Level:* `" . ($e instanceof \ErrorException ? 'Error' : get_class($e)) . "`\n"
                . "*Message:* `" . str_replace('`', '', $e->getMessage()) . "`\n"
                . "*File:* `{$e->getFile()}`\n"
                . "*Line:* `{$e->getLine()}`\n"
                . "*Method:* `{$methodInfo}`\n"
                . "*Time:* " . now()->format('Y-m-d H:i:s');

            // Tambahan info khusus jika QueryException
            if ($e instanceof \Illuminate\Database\QueryException) {
                $sql = $e->getSql();
                $bindings = implode(', ', $e->getBindings());
                $message .= "\n*SQL Query:*\n```\n{$sql}\nBindings: {$bindings}\n```";
            }

            // Tambahan info khusus jika API error
            if ($e instanceof \Illuminate\Http\Client\RequestException) {
                $request = $e->getRequest();
                $response = $e->getResponse();
                $url = $request->url();
                $status = optional($response)->status();
                $body = optional($response)->body();

                $message .= "\n*API Request Error:*\n"
                    . "`URL:` {$url}\n"
                    . "`Status:` {$status}\n"
                    . "*Response:*\n```\n" . substr($body, 0, 500) . "\n```"; // limit body 500 char
            }

            // Tambah trace singkat
            $traceLines = collect($trace)->take(2)->map(function ($t, $i) {
                return ($i + 1) . ". " . ($t['class'] ?? '') . ($t['type'] ?? '') . ($t['function'] ?? '');
            })->implode("\n");
            $message .= "\n*Trace:*\n```\n{$traceLines}\n```";

            // Tambah info request (optional)
            if (app()->runningInConsole() === false) {
                $message .= "\n*URL:* `" . request()->fullUrl() . "`";
                $message .= "\n*Method:* `" . request()->method() . "`";
                $message .= "\n*User:* `" . (auth()->check() ? auth()->user()->email : 'Guest') . "`";
            }

            // Kirim ke Telegram
            $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
            Http::post($url, [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);
        });
    })->create();
