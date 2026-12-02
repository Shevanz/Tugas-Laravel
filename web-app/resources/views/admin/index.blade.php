@extends('dashboard')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
<h1 class="h4">{{ $judul }}</h1>

@if (session('sukses'))
    <div class="alert alert-success py-2">{{ session('sukses') }}</div>
@endif

<a href="/admin/create" class="btn btn-primary btn-sm mb-3">+ Tambah Admin</a>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr><th>ID</th><th>Username</th><th>Dibuat</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($admins as $a)
        <tr>
            <td>{{ $a->id_admin }}</td>
            <td>{{ $a->username }}</td>
            <td>{{ $a->created_at }}</td>
            <td>
                <a href="/admin/{{ $a->id_admin }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="/admin/{{ $a->id_admin }}" class="d-inline" onsubmit="return confirm('Hapus admin {{ $a->username }}?')">
                    @csrf
                    @method('delete')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada data admin.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
