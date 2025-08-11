@extends('layouts.admin')

@section('title', 'Menu Mapel')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="mb-4">Menu Mapel</h2>
                    
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-book display-1 text-primary mb-3"></i>
                                    <h5 class="card-title">Data Mapel</h5>
                                    <p class="card-text">Lihat dan kelola data mata pelajaran</p>
                                    <a href="{{ route('admin.mapel.index') }}" class="btn btn-primary w-100">
                                        <i class="bi bi-arrow-right"></i> Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-plus-circle display-1 text-success mb-3"></i>
                                    <h5 class="card-title">Tambah Mapel</h5>
                                    <p class="card-text">Tambah mata pelajaran baru</p>
                                    <a href="{{ route('admin.mapel.create') }}" class="btn btn-success w-100">
                                        <i class="bi bi-plus"></i> Tambah Mapel
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-people display-1 text-info mb-3"></i>
                                    <h5 class="card-title">Guru Mapel</h5>
                                    <p class="card-text">Kelola guru untuk setiap mata pelajaran</p>
                                    <a href="{{ route('admin.mapel.guru') }}" class="btn btn-info w-100">
                                        <i class="bi bi-arrow-right"></i> Kelola Guru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
