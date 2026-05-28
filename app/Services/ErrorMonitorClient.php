<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;
use Throwable;

class ErrorMonitorClient
{
    protected string $ingestUrl = 'http://localhost:8000/api/ingest';

    public function report(Throwable $exception): void
    {
        if ($this->shouldSkip($exception)) {
            return;
        }

        $payload = $this->buildPayload($exception);
        $this->send($payload);
    }

    public function buildPayload(Throwable $exception): array
    {
        return [
            'exception_class' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'last_seen_at' => time(),
            'stack_trace' => collect($exception->getTrace())->take(10)->toArray(),
            'request_context' => [
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'headers' => request()->headers->all(),
                'ip' => request()->ip(),
            ],
            'environment' => [
                'php_version' => phpversion(),
                'laravel_version' => app()->version(),
                'environment' => app()->environment(),
            ],
        ];
    }

    protected function send(array $payload): void
    {
        try {
            Http::timeout(3)->post($this->ingestUrl, $payload);
        } catch (Throwable $e) {
            //
        }
    }

    protected function shouldSkip(Throwable $exception): bool
    {
        $ignoredExceptions = [
            \Symfony\Component\HttpKernel\Exeption\NotFoundHttpException::class,
        ];

        return in_array(get_class($exception), $ignoredExceptions);
    }
}
