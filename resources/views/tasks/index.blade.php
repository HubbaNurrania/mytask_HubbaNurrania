@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2 mb-1">Daftar Task</h1>
        <p class="text-muted mb-0">Kelola pekerjaan dan deadline Anda.</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Tambah Task</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark"><tr><th>#</th><th>Judul</th><th>Status</th><th>Deadline</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($tasks as $task)
                @php($badges = ['pending' => 'secondary', 'in_progress' => 'warning', 'done' => 'success'])
                <tr>
                    <td class="text-muted">{{ $task['id'] }}</td>
                    <td><strong>{{ $task['title'] }}</strong>@if($task['description'])<br><small class="text-muted">{{ $task['description'] }}</small>@endif</td>
                    <td><span class="badge bg-{{ $badges[$task['status']] ?? 'secondary' }}">{{ str_replace('_', ' ', $task['status']) }}</span></td>
                    <td>{{ $task['due_date'] ?? '—' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('tasks.edit', $task['id']) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('tasks.destroy', $task['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus task ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada task. <a href="{{ route('tasks.create') }}">Tambah sekarang</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="mt-3 small text-muted">API: <code>{{ config('api.server_url') }}/tasks</code> · {{ count($tasks) }} task</p>
@endsection