@extends('layouts.default')
@section('title','Detail Surat')
@section('content-header-title','Detail Surat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Detail Surat</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-8 order-2 order-md-1">
                            <div class="row">
                                <div class="card-body">
                                <strong></i> Jenis</strong>
                                <p class="text-muted">
                                    {{ $item->jenis->nama }}
                                </p>
                                <hr>

                                <strong>Sifat</strong>
                                <p class="text-muted">{{ $item->sifat->nama }}</p>
                                <hr>

                                <strong>Nomor Surat</strong>
                                <p class="text-muted">
                                    {{ $item->nomor_surat }}
                                </p>
                                <hr>

                                <strong>Dari</strong>
                                <p class="text-muted">{{ $item->dari }}</p>
                                <hr>

                                <strong>Kepada</strong>
                                <p class="text-muted">
                                    {{ $item->kepada }}
                                </p>
                                <hr>

                                <strong>Perihal</strong>
                                <p class="text-muted">
                                    {{ $item->perihal }}
                                </p>
                                <hr>

                                <strong>Uraian</strong>
                                <p class="text-muted">
                                    {{ $item->perihal }}
                                </p>
                                <hr>

                                <strong>Tanggal Surat</strong>
                                <p class="text-muted">
                                    {{ $item->tanggal_surat }}
                                </p>
                                <hr>
                                @if ($item->tipe == 'surat masuk')
                                    <strong>Tanggal Diterima</strong>
                                    <p class="text-muted">
                                        {{ $item->tanggal_diterima }}
                                    </p>
                                    <hr>
                                @endif
                                <strong>Status</strong>
                                <p class="text-muted">
                                    {{ $item->status->nama }}
                                </p>
                                <hr>
                                <strong>Tipe</strong>
                                <p class="text-muted">
                                    {{ $item->tipe }}
                                </p>
                                <hr>
                                <strong>Jangkauan</strong>
                                <p class="text-muted">
                                    {{ $item->jangkauan }}
                                </p>
                                <hr>
                                <strong>Visibility</strong>
                                <p class="text-muted">
                                    {{ $item->visibility }}
                                </p>
                                <hr>
                                <strong>Tembusan</strong>
                                <p class="text-muted">
                                    @if ($item->tembusan == "y")
                                        <span>Sebagai tembusan</span>
                                    @else
                                        <span>-</span>
                                    @endif
                                </p>
                                <hr>
                                <strong>Pengupload</strong>
                                <p class="text-muted">
                                    {{ $item->user->nama }}
                                </p>
                                <hr>
                                <strong>Tanggal Upload</strong>
                                <p class="text-muted">
                                    {{ $item->created_at }}
                                </p>
                                <hr>
                                @if (Auth::user()->role == 'superadmin')
                                    @if ($item->deleted_at !== '1970-01-01 07:00:00')
                                        <strong>Tanggal Dihapus</strong>
                                        <p class="text-muted">
                                            {{ $item->deleted_at }}
                                        </p>
                                        <hr>
                                    @endif
                                @endif
                                <strong>File</strong>
                                <p class="text-muted">
                                    <a href="{{route('surat.show-pdf', $item->id)}}" target="_blank">
                                        <button type="button" class="btn btn-outline-danger"><i class="fas fa-file-pdf" title="Lihat Surat"></i> Lihat Surat</button>
                                    </a>
                                </p>
                                <hr>
                            </div>
                            </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-4 order-1 order-md-2">
                            <h3 class="text-primary">Korelasi Surat</h3>
                            @if (Auth::user()->role !== 'user')
                            <form action="{{route('korelasi.store')}}"  method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group" data-select2-id="42">
                                    <label>Tambahkan Surat yang Berkorelasi</label>
                                    <input type="hidden" name="surat_id" value="{{$item->id}}">
                                    <select class="form-control select2" name="surat_korelasi_id">
                                        @forelse ($surats as $surat)
                                            <option value="{{$surat->id}}">{{ $surat->nomor_surat }} ({{ $surat->perihal }})</option>
                                        @empty
                                            <p>Tidak ada data</p>
                                        @endforelse
                                    </select>
                                </div>
                                <button class="btn btn-primary" tipe='submit'>Tambahkan</button>
                            </form>
                            @endif

                            <h5 class="mt-5 text-muted">Surat yang berhubungan dengan surat ini</h5>
                                <ul class="list-group">
                                    @forelse ($korelasi as $item)
                                        <li class="list-group-item">
                                            <a href="{{route('surat.show-pdf', $item->surat_korelasi_id)}}" target="_blank" class="btn-link text-secondary"><i class="far fa-fw fa-file-pdf"></i>{{$item->surat_korelasi->nomor_surat}} ({{ $item->surat_korelasi->perihal }})</a>
                                                @if (Auth::user()->role !== 'user')
                                                <form action="{{route('korelasi.destroy', $item->id)}}" method="POST" class="d-inline" id="{{'form-hapus-korelasi-surat-'.$item->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-hapus btn-danger" data-id="{{$item->id}}"><span class="fas fa-trash"></span></button>
                                                </form>
                                                @endif
                                        </li>
                                    @empty
                                        <li class="list-group-item">Tidak ada data</li>
                                    @endforelse
                                </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('after-style')
<!-- Theme style -->
<link rel="stylesheet" href="{{asset('assets/dist/css/adminlte.min.css')}}">
{{-- select2 --}}
<link rel="stylesheet" href="{{asset('assets/plugins/select2/css/select2.min.css')}}">
{{-- <link rel="stylesheet" href="{{asset('assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}"> --}}
@endpush

@push('after-script')
{{-- select2 --}}
<script src="{{asset('assets/plugins/select2/js/select2.full.min.js')}}"></script>
<script>
    $(function () {
           $('.select2').select2();
    });
</script>
@include('sweetalert::alert')
<script>
    $('.btn-hapus').on('click', function(e){
        e.preventDefault();
        let id = $(this).data('id');
        let form = $('#form-hapus-korelasi-surat-'+id);

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'Hubungan dengan surat ini akan dihapus',
        icon: 'warning',
        showCancelButton: true,
        cancelButtonColor: '#5bc0de',
        confirmButtonColor: '#d9534f ',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        })

    });
</script>
@endpush
