@extends('layouts.admin')

@section('title', 'Menu Guru')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="mb-4">Menu Guru</h2>
                    
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-people display-1 text-primary mb-3"></i>
                                    <h5 class="card-title">Data Guru</h5>
                                    <p class="card-text">Lihat dan kelola data guru</p>
                                    <a href="{{ route('admin.guru.index') }}" class="btn btn-primary w-100">
                                        <i class="bi bi-arrow-right"></i> Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-plus-circle display-1 text-success mb-3"></i>
                                    <h5 class="card-title">Tambah Guru</h5>
                                    <p class="card-text">Tambah data guru baru</p>
                                    <a href="{{ route('admin.guru.create') }}" class="btn btn-success w-100">
                                        <i class="bi bi-plus"></i> Tambah Guru
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-book display-1 text-info mb-3"></i>
                                    <h5 class="card-title">Mapel Guru</h5>
                                    <p class="card-text">Kelola mata pelajaran guru</p>
                                    <a href="{{ route('admin.guru.mapel') }}" class="btn btn-info w-100">
                                        <i class="bi bi-arrow-right"></i> Kelola Mapel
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
