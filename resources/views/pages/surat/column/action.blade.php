<div class="d-inline-flex">
    <a class="btn btn-primary btn-sm mr-1" href="{{route('surat.show', $surat->id)}}">
        <i class="fas fa-eye">
        </i>
        Detail
    </a>
    <a href="{{route('surat.show-pdf', $surat->id)}}"  target="_blank" class="btn btn-sm btn-danger d-inline-block mr-1 mb-2 mb-md-0">
        <i class="fas fa-file-pdf" title="Lihat Surat"></i> Lihat
    </a>
    <a href="{{route('surat.download', $surat->id)}}" class="btn btn-sm btn-success d-inline-block mr-1 mr-1 mb-2 mb-md-0">
        <i class="fas fa-download" title="Download"></i> Unduh
    </a>
    <a href="{{route('disposisi.index', $surat->id)}}" class="btn btn-sm btn-warning d-inline-block mr-1 mr-1 mb-2 mb-md-0">
        <i class="fas fa-sync-alt" title="Disposisi Surat"></i> Disposisi
    </a>
@if (Auth::user()->role !== 'user')
    @if ($surat->deleted_at == '1970-01-01 07:00:00')
        <a class="btn btn-primary btn-sm mr-1" href="{{route('surat.edit', $surat->id)}}">
            <i class="fas fa-pencil-alt">
            </i>
            Ubah
        </a>
        <form action="{{route('surat.destroy', $surat->id)}}" method="post" class="d-inline" id="{{'form-hapus-surat-'.$surat->id}}">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm btn-hapus" data-id="{{$surat->id}}" data-nama="{{$surat->nomor_surat}}">
            <i class="fas fa-trash">
            </i>
            Hapus
        </button>
        </form>
    @else
        <a href="{{route('surat.restore', $surat->id)}}" class="btn btn-danger btn-sm mr-1 btn-restore" data-id="{{$surat->id}}" data-nama="{{$surat->nomor_surat}}">
            <i class="fas fa-trash-restore"></i>
            Restore
        </a>
    @endif
@endif

</div>


@include('sweetalert::alert')
<script>
    $('.btn-hapus').on('click', function(e){
        e.preventDefault();
        let id = $(this).data('id');
        let form = $('#form-hapus-surat-'+id);
        let nama = $(this).data('nama');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'Surat dengan nomor '+ nama +' akan dihapus',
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
<script>
    $('.btn-restore').on('click', function(e){
        e.preventDefault();
        let id = $(this).data('id');
        let nama = $(this).data('nama');
        let url = $(this).attr('href');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text:  'Surat dengan nomor ' + nama +' akan direstore',
        icon: 'warning',
        showCancelButton: true,
        cancelButtonColor: '#5bc0de',
        confirmButtonColor: '#d9534f ',
        confirmButtonText: 'Ya, restore!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        }).then((result) => {
            if (result.value) {
                window.location.href = url;
            }
        })

    });
</script>
