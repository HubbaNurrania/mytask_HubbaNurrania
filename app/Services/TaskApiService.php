<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class TaskApiService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('api.server_url'), '/');
    }

    public function getAllTasks(): array
    {
        return $this->send(fn () => Http::acceptJson()->timeout(5)->get("{$this->baseUrl}/tasks"));
    }

    public function getTask(int $id): array
    {
        return $this->send(fn () => Http::acceptJson()->timeout(5)->get("{$this->baseUrl}/tasks/{$id}"));
    }

    public function createTask(array $data): array
    {
        return $this->send(fn () => Http::acceptJson()->timeout(5)->post("{$this->baseUrl}/tasks", $data));
    }

    public function updateTask(int $id, array $data): array
    {
        return $this->send(fn () => Http::acceptJson()->timeout(5)->put("{$this->baseUrl}/tasks/{$id}", $data));
    }

    public function deleteTask(int $id): array
    {
        return $this->send(fn () => Http::acceptJson()->timeout(5)->delete("{$this->baseUrl}/tasks/{$id}"));
    }

    private function send(callable $request): array
    {
        try {
            return $this->handleResponse($request());
        } catch (ConnectionException) {
            return ['status' => 503, 'success' => false, 'data' => null];
        }
    }

    private function handleResponse(Response $response): array
    {
        return [
            'status' => $response->status(),
            'success' => $response->successful(),
            'data' => $response->json(),
        ];
    }
}
