@extends('layouts.app')

@section('title', 'Menu Utama - Siswa')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1">Halo, {{ $nama }}!</h3>
                            <p class="mb-0">Kelas {{ $kelas }} - Sistem Akademik</p>
                        </div>
                        <i class="bi bi-person-circle" style="font-size: 4rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fitur Utama -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($fitur as $item)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['judul'] }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($item['menu'] as $menu)
                        <a href="{{ $menu['route'] }}" class="list-group-item list-group-item-action d-flex align-items-center {{ $menu['class'] ?? '' }}">
                            <i class="bi {{ $menu['icon'] }} me-2"></i>
                            {{ $menu['judul'] }}
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Styling tambahan -->
<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 10px;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .list-group-item {
        border-left: 0;
        border-right: 0;
        padding: 0.75rem 1.25rem;
    }
    .list-group-item:first-child {
        border-top: 0;
        padding-top: 0;
    }
    .list-group-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }
    .list-group-item i.bi {
        width: 20px;
        text-align: center;
    }
</style>
@endsection
