@extends('layouts.app')

@section('content')
    <div class="container" mt-4>
        <h3 class="mb-4">Relasi One to One (Mahasiswa - Wali)</h3>
        {{-- <hr> --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Nama Wali</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswa as $mhs)
                    <tr>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->nim }}</td>
                        <td>{{ $mhs->wali->nama ?? 'haha yatim' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection