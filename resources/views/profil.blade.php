@extends('layouts.admin')
@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow" style="min-width:350px;max-width:450px;width:100%;">
        <div class="card-header bg-primary text-white text-center">
            <h4>Profil Saya</h4>
        </div>
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                @if($user->role === 'siswa')
                <tr>
                    <th>NISN</th>
                    <td>{{ $user->nisn ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $user->kelas->nama ?? '-' }}</td>
                </tr>
                @elseif($user->role === 'guru')
                <tr>
                    <th>NIP</th>
                    <td>{{ $user->nip ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Mata Pelajaran</th>
                    <td>{{ $user->mapel->nama ?? '-' }}</td>
                </tr>
                @elseif($user->role === 'admin')
                <tr>
                    <th>Role</th>
                    <td>Admin</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
