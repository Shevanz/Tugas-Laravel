@extends('dashboard')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
<h1 class="h4">{{ $judul }}</h1>

@if ($errors->any())
    <div class="alert alert-danger py-2">
        <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="post" action="/admin/{{ $admin->id_admin }}">
    @csrf
    @method('put')
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="{{ old('username', $admin->username) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Password baru <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
        <input type="password" name="password" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="/admin" class="btn btn-secondary">Batal</a>
</form>
@endsection
