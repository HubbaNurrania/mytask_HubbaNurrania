<?php

namespace App\Http\Controllers;

use App\Services\TaskApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(private readonly TaskApiService $apiService) {}

    public function index(): View
    {
        $result = $this->apiService->getAllTasks();

        if (! $result['success']) {
            session()->now('error', $this->failureMessage($result['status']));
            $tasks = [];
        } else {
            $tasks = $result['data']['data'] ?? [];
        }

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,done'],
            'due_date' => ['nullable', 'date'],
        ]);

        $result = $this->apiService->createTask($data);

        return $this->redirectAfterWrite($result, 'Task berhasil ditambahkan!', 'Gagal menambahkan task.');
    }

    public function edit(int $id): View|RedirectResponse
    {
        $result = $this->apiService->getTask($id);

        if ($result['status'] === 404) {
            return redirect()->route('tasks.index')->with('error', 'Task tidak ditemukan.');
        }

        if (! $result['success']) {
            return redirect()->route('tasks.index')->with('error', $this->failureMessage($result['status']));
        }

        $task = $result['data']['data'] ?? null;

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,done'],
            'due_date' => ['nullable', 'date'],
        ]);

        $result = $this->apiService->updateTask($id, $data);

        return $this->redirectAfterWrite($result, 'Task berhasil diupdate!', 'Gagal mengupdate task.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = $this->apiService->deleteTask($id);

        if (! $result['success']) {
            return redirect()->route('tasks.index')->with('error', $this->failureMessage($result['status']));
        }

        return redirect()->route('tasks.index')->with('success', 'Task berhasil dihapus!');
    }

    private function redirectAfterWrite(array $result, string $successMessage, string $failureMessage): RedirectResponse
    {
        if ($result['success']) {
            return redirect()->route('tasks.index')->with('success', $successMessage);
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
