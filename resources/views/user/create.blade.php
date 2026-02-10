@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('user.store') }}">
    @csrf
    <table cellpadding="5">
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="name" required></td>
        </tr>
        <tr>
            <td>NIS</td>
            <td><input type="text" name="nis" required></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas" required></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td>Konfirmasi Password</td>
            <td><input type="password" name="confirmation_password" required></td>
        </tr>
        <tr>
            <td><button type="submit">Simpan</button></td>
        </tr>
    </table>
</form>
@endsection