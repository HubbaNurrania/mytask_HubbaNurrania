<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;

class MenuApiService
{
    private string $baseUrl;
    
    public function __construct()
    {
        $this->baseUrl = rtrim(config('api.server_url'), '/');
    }

    public function getAllMenus(): array
    {
        return $this->send(fn () =>
            Http::acceptJson()->timeout(5)->get("{$this->baseUrl}/menus")
        );
    }
    
    public function getMenu(int $id): array
    {
        return $this->send(fn () =>
            Http::acceptJson()->timeout(5)->get("{$this->baseUrl}/menus/{$id}")
        );
    }
    
    public function createMenu(array $data): array
    {
        return $this->send(fn () =>
            Http::acceptJson()->timeout(5)->post("{$this->baseUrl}/menus", $data)
        );
    }
    
    public function updateMenu(int $id, array $data): array
    {
        return $this->send(fn () =>
            Http::acceptJson()->timeout(5)->put("{$this->baseUrl}/menus/{$id}", $data)
        );
            }
    
    public function deleteMenu(int $id): array
    {
        return $this->send(fn () =>
            Http::acceptJson()->timeout(5)->delete("{$this->baseUrl}/menus/{$id}")
        );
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
