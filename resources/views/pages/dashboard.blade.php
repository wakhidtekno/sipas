@extends('layouts.default')
@section('title','Dashboard')
@section('content-header-title','Dashboard')
@section('content')
<div class="container-fluid">
    <div class="row">
        @if (Auth::user()->role == 'user')
            <p>Selamat Datang Di Sistem Pengelolaan Arsip Surat {{ App\Instansi::first()->nama }}</p>
        @endif
        @if (Auth::user()->role !== 'user')
        <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
            <div class="inner">
            <h3>{{ $total_surat_masuk }}</h3>

            <p>Surat Masuk</p>
            </div>
            <div class="icon">
            <i class="nav-icon fas fa-envelope"></i>
            </div>
            <a href="{{route('surat.masuk.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
            <div class="inner">
            <h3>{{ $total_surat_keluar }}</h3>

            <p>Surat Keluar</p>
            </div>
            <div class="icon">
            <i class="nav-icon fas fa-paper-plane"></i>
            </div>
            <a href="{{route('surat.keluar.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
            <div class="inner">
            @if (Auth::user()->role == 'superadmin')
                <h3>{{ $total_admin }} | {{ $total_user }}</h3>
                <p>Admin | User</p>
            @endif
            @if (Auth::user()->role == 'admin')
                <h3>{{ $total_user }}</h3>
                <p>User</p>
            @endif

            </div>
            <div class="icon">
            <i class="nav-icon fas fa-users"></i>
            </div>
            <a href="{{route('users.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        <!-- ./col -->
        @endif

            @if (Auth::user()->role === 'superadmin')
            <div class="col-lg-3 col-6">
              <!-- small box -->
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3>{{ $total_sampah }}</h3>

                  <p>Sampah Surat</p>
                </div>
                <div class="icon">
                  <i class="nav-icon fas fa-trash"></i>
                </div>
                <a href="{{route('surat.trash')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            @endif
        </div>
</div>
@endsection
