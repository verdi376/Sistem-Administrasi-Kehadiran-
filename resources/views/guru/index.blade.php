@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Daftar Guru</h2>
        <ul>
            @foreach($gurus as $guru)
                <li>{{ $guru->user->name ?? 'Nama tidak ditemukan' }} (NIP: {{ $guru->nip }})</li>
            @endforeach
        </ul>
    </div>
@endsection
