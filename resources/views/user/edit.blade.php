@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('user.update', $user->id) }}">
    @csrf
    @method('PUT')
    <table cellpadding="5">
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" value="{{ old('username', $user->username) }}" required ></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="name" value="{{ old('name', $user->name) }}" required></td>
        </tr>
        <tr>
            <td>NIS</td>
            <td><input type="text" name="nis" value="{{ old('nis', $user->nis) }}" ></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}" ></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" ></td>
        </tr>
        <tr>
            <td>Konfirmasi Password</td>
            <td><input type="password" name="confirmation_password" ></td>
        </tr>
        <tr>
            <td><button type="submit">Simpan</button></td>
        </tr>
    </table>
</form>
@endsection