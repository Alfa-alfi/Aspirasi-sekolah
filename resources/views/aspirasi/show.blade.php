@extends('layouts.app')

@section('content')
<article>
    <header>   
        <p><strong>Nama: </strong>{{ $aspirasi->user->name }}</p>
        <p><strong>NIS: </strong>{{ $aspirasi->user->nis }}</p>
        <p><strong>Kelas: </strong>{{ $aspirasi->user->kelas }}</p>
        <p><strong>Judul: </strong>{{ $aspirasi->title }}</p>
        <p><strong>Kategori: </strong>{{ $aspirasi->kategori->nama_kategori }}</p>
        <p><strong>Status: </strong>{{ $aspirasi->status }}</p>
    </header>

    <section>
        <p><strong>Deskripsi: </strong> {{ $aspirasi->description }}</p>

        @if ($aspirasi->photo)
            <p><strong>Pendukung:</strong></p>
            <!-- perbaikan path foto -->
            <img src="{{ asset('storage/' . $aspirasi->photo) }}" 
                 alt="Foto" 
                 style="max-width: 420px; height: auto; border: 1px solid #ccc; padding: 4px;">
        @endif
    </section>

    <!-- daftar respon dari user dan admin -->
    <section>
        <h3>Balasan</h3>
        @if ($aspirasi->responses->isEmpty())
            <p>Belum ada balasan.</p>
        @else
            <table>
                @foreach ($aspirasi->responses as $response) 
                <tr>
                    <td><strong>{{ $response->user->name }}</strong></td>
                    <td>:</td>
                    <td>{{ $response->message }}</td>
                </tr>
                @endforeach
            </table>
        @endif
    </section>

    <!-- form kirim balasan -->
    @if($aspirasi->status !== 'selesai')
        @if(auth()->user()->role === 'admin' || auth()->id() === $aspirasi->user_id)
            <section>
                <h3>Kirim Balasan</h3>
                <form method="POST" action="{{ route('responses.store', $aspirasi->id) }}">
                    @csrf
                    <table>
                        <tr>
                            <td><label for="message">Pesan:</label></td>
                        </tr>
                        <tr>
                            <td>
                                <textarea id="message" name="message" required></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="right">
                                <button type="submit">Kirim Balasan</button>
                            </td>
                        </tr>
                    </table>
                </form>
            </section>
        @endif
    @else
        <hr>
        <p style="color: red;">
            <strong>Aspirasi ini telah ditutup. Anda tidak dapat mengirim balasan.</strong>
        </p>
    @endif

    <p><a href="{{ route('aspirasi.index') }}">Kembali ke daftar aspirasi</a></p>
</article>
@endsection
