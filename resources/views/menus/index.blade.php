@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2 mb-1">Daftar Menu</h1>
        <p class="text-muted mb-0">Kelola daftar menu dan stok Anda.</p>
    </div>
    <a href="{{ route('menus.create') }}" class="btn btn-primary">Tambah Menu</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th>Status</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($menus as $menu)
                @php($badges = ['active' => 'success', 'inactive' => 'secondary'])
                <tr>
                    <td class="text-muted">{{ $menu['id'] }}</td>
                    <td>
                        <strong>{{ $menu['title'] }}</strong>
                        @if($menu['description'])
                            <br><small class="text-muted">{{ $menu['description'] }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $badges[$menu['status']] ?? 'secondary' }}">
                            {{ ucfirst($menu['status']) }}
                        </span>
                    </td>
                    <td>{{ $menu['stock'] ?? 0 }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('menus.edit', $menu['id']) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('menus.destroy', $menu['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada menu. <a href="{{ route('menus.create') }}">Tambah sekarang</a>.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="mt-3 small text-muted">API: <code>{{ config('api.server_url') }}/menus</code> · {{ count($menus) }} menu</p>
@endsection