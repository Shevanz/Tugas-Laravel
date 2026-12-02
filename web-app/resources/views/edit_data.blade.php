@extends('dashboard')

@section('content')
<h1>{{ $judul }}</h1>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="/employe/{{ $employe->id }}">
    @method('put')
    @csrf
<table border="0" align="center">
    <tr>
        <td>ID</td>
        <td><input type="text" name="id" value="{{ $employe->id }}" readonly></td>
    </tr>
    <tr>
        <td>Nama</td>
        <td><input type="text" name="nama" value="{{ $employe->nama }}"></td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td><textarea name="alamat" rows="2">{{ $employe->alamat }}</textarea></td>
    </tr>
    <tr>
        <td>Gender</td>
        <td>
            <select name="gender">
                <option value="L" {{ $employe->gender === 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $employe->gender === 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Gaji</td>
        <td><input type="text" name="gaji" value="{{ $employe->gaji }}"></td>
    </tr>
    <tr>
        <td>
            <button type="submit">Update</button>
        </td>
    </tr>
</table>
</form>
@endsection
