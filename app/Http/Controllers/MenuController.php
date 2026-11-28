<?php

namespace App\Http\Controllers;

use App\Services\MenuApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly MenuApiService $apiService) {}

    public function index(): View
    {
        $result = $this->apiService->getAllMenus();

        if (! $result['success']) {
            session()->now('error', $this->failureMessage($result['status']));
            $menus = [];
        } else {
            $menus = $result['data']['data'] ?? [];
        }

        return view('menus.index', compact('menus'));
}

    public function create(): View
    {
        return view('menus.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $result = $this->apiService->createMenu($data);

        return $this->redirectAfterWrite($result, 'Menu berhasil ditambahkan!', 'Gagal menambahkan menu.');
    }

    public function edit(int $id): View|RedirectResponse
    {
        $result = $this->apiService->getMenu($id);

        if ($result['status'] === 404) {
            return redirect()->route('menus.index')->with('error', 'Menu tidak ditemukan.');
        }

        if (! $result['success']) {
            return redirect()->route('menus.index')->with('error', $this->failureMessage($result['status']));
        }

        $menu = $result['data']['data'] ?? null;

        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $result = $this->apiService->updateMenu($id, $data);

        return $this->redirectAfterWrite($result, 'Menu berhasil diupdate!', 'Gagal mengupdate menu.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = $this->apiService->deleteMenu($id);

        if (! $result['success']) {
            return redirect()->route('menus.index')->with('error', $this->failureMessage($result['status']));
        }

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus!');
    }

    private function redirectAfterWrite(array $result, string $successMessage, string $failureMessage): RedirectResponse
    {
        if ($result['success']) {
            return redirect()->route('menus.index')->with('success', $successMessage);
        }

        if ($result['status'] === 422) {
            return back()->withErrors($result['data']['errors'] ?? [])->withInput();
        }

        return back()->with('error', $result['status'] === 503 ? $this->failureMessage(503) : $failureMessage)->withInput();
    }

    private function failureMessage(int $status): string
    {
        return $status === 503
            ? 'API Server tidak dapat dihubungi. Pastikan API Server berjalan di port 8000.'
            : 'API Server mengembalikan error (HTTP '.$status.').';
    }
}
