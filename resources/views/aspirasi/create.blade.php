@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('aspirasi.store') }}" enctype="multipart/form-data">
@csrf
<table cellpadding="5">
    <tr>
        <td>NIS</td>
        <td><input type="text" name="nis" required></td>
    </tr>
    <tr>
        <td>Nama</td>
        <td><input type="text" name="nama" required></td>
    </tr>
    <tr>
        <td>Kelas</td>
        <td><input type="text" name="kelas" required></td>
    </tr>
    <tr>
        <td>Judul</td>
        <td><input type="text" name="title" required></td>
    </tr>
    <tr>
        <td>Kategori</td>
        <td>
        <select name="kategori_id" required>
    <option value="">-- Pilih Kategori --</option>
    @foreach ($kategori as $kategori)
        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
    @endforeach
</select>
        </td>
    </tr>
    <tr>
        <td>Deskripsi</td>
        <td><textarea name="description" rows="4" cols="40" required></textarea></td>
    </tr>
    <tr>
        <td>Masukkan Tanggal</td>
        <td><input type="date" name="tanggal" required></td>
    </tr>
    <tr>
        <td>Foto (Opsional)</td>
        <td><input type="file" name="photo" accept="image/*"></td>
    </tr>
    <tr>
        <td><button type="submit">Kirim</button></td>
    </tr>
</table>
</form>
@endsection
