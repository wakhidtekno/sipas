@extends('layouts.default')
@section('title','Data Sampah Surat')
@section('content-header-title','Data Sampah Surat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Data Sampah Surat</h3>
                </div>
                <div class="card-body">
                    @if ($items->count() >= 1)
                    <div class="mb-2">
                        <a href="{{route('surat.empty-trash')}}" class="btn btn-danger btn-empty-trash"><i class="fa fa-trash"></i> Kosongkan Sampah
                        </a>
                    </div>
                    @endif
                    <table id="dataTable" class="table table-striped projects">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jenis</th>
                                <th>Sifat</th>
                                <th>Nomor Surat</th>
                                <th>Dari</th>
                                <th>Kepada</th>
                                <th>Perihal</th>
                                <th>Tanggal Dihapus</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- modal --}}
<div class="modal" id="jenisModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"></h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <i class="fa fa-spinner fa-spin"></i>
            </div>
        </div>
    </div>
</div>
@endsection

@push('after-style')
<!-- DataTables -->
<link rel="stylesheet" href="{{asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
<!-- Theme style -->
<link rel="stylesheet" href="{{asset('assets/dist/css/adminlte.min.css')}}">
@endpush

@push('after-script')
<!-- DataTables -->
<script src="{{asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<!-- page script -->
@include('sweetalert::alert')
<script>
    $(function() {
        $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            responsive: true,
            order: [[7, 'desc']],
            ajax: '{!! route('surat.trash') !!}', // memanggil route yang menampilkan data json
            columns: [// mengambil & menampilkan kolom sesuai tabel database
                {
                    data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false
                },
                {
                    data: 'jenis.nama',
                    name: 'jenis.nama'
                },
                {
                    data: 'sifat.nama',
                    name: 'sifat.nama'
                },
                {
                    data: 'nomor_surat',
                    name: 'nomor_surat'
                },
                {
                    data: 'dari',
                    name: 'dari'
                },
                {
                    data: 'kepada',
                    name: 'kepada'
                },
                {
                    data: 'perihal',
                    name: 'perihal'
                },
                {
                    data: 'deleted_at',
                    name: 'deleted_at'
                },
                {
                    data: 'status.nama',
                    name: 'status.nama'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
  </script>

<script>
    jQuery(document).ready(function($){
        $('#jenisModal').on('show.bs.modal', function(e){
            var button = $(e.relatedTarget);
            var modal = $(this);

            modal.find('.modal-body').load(button.data("remote"));
            modal.find('.modal-title').html(button.data("title"));
        });
    });
</script>
<script>
  $('.btn-empty-trash').on('click', function(e){
        e.preventDefault();
        let url = $(this).attr('href');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'seluruh sampah surat akan dihapus secara permanen',
        icon: 'warning',
        showCancelButton: true,
        cancelButtonColor: '#5bc0de',
        confirmButtonColor: '#d9534f ',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        }).then((result) => {
            if (result.value) {
                window.location.href = url;
            }
        })

    });
</script>
@endpush

