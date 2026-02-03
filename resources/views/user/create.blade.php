@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <table class="w-full border-collapse">
            <tr>
                <td class="py-2 font-medium">Username</td>
                <td class="py-2">
                    <input type="text" name="username" class="border rounded w-full p-2"
                        value="{{ old('username') }}" required>
                </td>
            </tr>
            <tr>
                <td class="py-2 font-medium">Nama</td>
                <td class="py-2">
                    <input type="text" name="name" class="border rounded w-full p-2"
                        value="{{ old('name') }}" required>
                </td>
            </tr>

            <tr>
                <td class="py-2 font-medium">NIS</td>
                <td class="py-2">
                    <input type="text" name="nis" class="border rounded w-full p-2"
                        value="{{ old('nis') }}" required>
                </td>
            </tr>

            <tr>
                <td class="py-2 font-medium">Kelas</td>
                <td class="py-2">
                    <input type="text" name="kelas" class="border rounded w-full p-2"
                        value="{{ old('kelas') }}" required>
                </td>
            </tr>
            
            <tr>
                <td class="py-2 font-medium">Password</td>
                <td class="py-2">
                    <input type="password" name="password" class="border rounded w-full p-2" required>
                </td>
            </tr>
             
            <tr>
                <td class="py-2 font-medium">Konfirmasi Password</td>
                <td class="py-2">
                    <input type="password" name="confirmation_password" class="border rounded w-full p-2" required>
                </td>
            </tr>
            <tr>
                <td></td>
                <td class="pt-4">
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Simpan
                    </button>
                </td>
            </tr>
        </table>
    </form>
</div>
@endsection