@extends('layouts.admin')

@section('title', 'Mapel Guru')

@section('content')
<div class="container-fluid px-4">
    <h2 class="my-4">Mapel Guru</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data akan diisi oleh controller -->
                        <tr>
                            <td colspan="4" class="text-center">Data akan ditampilkan di sini</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
