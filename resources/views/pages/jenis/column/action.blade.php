<div class="d-inline-flex">
    <a class="btn btn-info btn-sm mr-1" data-remote ="{{route('jenis.show', $jenis->id)}}" href="#jenisModal" data-toggle="modal" data-target="#jenisModal" data-title="Detail Jenis Surat">
        <i class="fas fa-eye">
        </i>
        Detail
    </a>
@if (!$jenis->deleted_at)
    <a class="btn btn-primary btn-sm mr-1" href="{{route('jenis.edit', $jenis->id)}}">
        <i class="fas fa-pencil-alt">
        </i>
        Ubah
    </a>
@if (Auth::user()->role === 'superadmin')
    <form action="{{route('jenis.destroy', $jenis->id)}}" method="post" class="d-inline" id="{{'form-hapus-jenis-'.$jenis->id}}">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm btn-hapus" data-id="{{$jenis->id}}" data-nama="{{$jenis->nama}}">
        <i class="fas fa-trash">
        </i>
        Hapus
    </button>
    </form>
@endif
@else
    <a href="{{route('jenis.restore', $jenis->id)}}" class="btn btn-danger btn-sm mr-1 btn-restore" data-id="{{$jenis->id}}" data-nama="{{$jenis->nama}}">
        <i class="fas fa-trash-restore"></i>
        Restore
    </a>
@endif

</div>


@include('sweetalert::alert')
<script>
    $('.btn-hapus').on('click', function(e){
        e.preventDefault();
        let id = $(this).data('id');
        let form = $('#form-hapus-jenis-'+id);
        let nama = $(this).data('nama');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: nama +' akan dihapus',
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
        text:  'Data akan direstore',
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
