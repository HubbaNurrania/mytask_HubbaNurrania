@extends('layouts.app')

@section('content')
<div class="row justify-content-center"><div class="col-md-7">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white"><h1 class="h5 mb-0">Tambah Task Baru</h1></div>
        <div class="card-body">
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="mb-3"><label for="title" class="form-label">Judul Task <span class="text-danger">*</span></label><input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" maxlength="255" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="description" class="form-label">Deskripsi</label><textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label for="status" class="form-label">Status</label><select id="status" name="status" class="form-select"><option value="pending" @selected(old('status', 'pending') === 'pending')>Pending</option><option value="in_progress" @selected(old('status') === 'in_progress')>In Progress</option><option value="done" @selected(old('status') === 'done')>Done</option></select></div>
                    <div class="col-md-6 mb-3"><label for="due_date" class="form-label">Deadline</label><input id="due_date" type="date" name="due_date" class="form-control" value="{{ old('due_date') }}"></div>
                </div>
                <div class="d-flex gap-2"><button type="submit" class="btn btn-primary">Simpan Task</button><a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Batal</a></div>
            </form>
        </div>
    </div>
    <p class="mt-3 small text-muted">Form mengirim data ke <code>{{ config('api.server_url') }}/tasks</code>.</p>
</div></div>
@endsection