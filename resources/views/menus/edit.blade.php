@extends('layouts.app')

@section('content')
<div class="row justify-content-center"><div class="col-md-7">
    @if(!$menu)
        <div class="alert alert-danger">Menu tidak ditemukan.</div>
        <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Kembali</a>
    @else
        <div class="card shadow-sm">
            <div class="card-header bg-warning"><h1 class="h5 mb-0">Edit Menu #{{ $menu['id'] }}</h1></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('menus.update', $menu['id']) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                        <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $menu['title']) }}" maxlength="255" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $menu['description']) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" @selected(old('status', $menu['status']) === 'active')>Active</option>
                                <option value="inactive" @selected(old('status', $menu['status']) === 'inactive')>Inactive</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input id="stock" type="number" name="stock" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $menu['stock']) }}" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Update Menu</button>
                        <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
        <p class="mt-3 small text-muted">PUT ke <code>{{ config('api.server_url') }}/menus/{{ $menu['id'] }}</code>.</p>
    @endif
</div></div>
@endsection