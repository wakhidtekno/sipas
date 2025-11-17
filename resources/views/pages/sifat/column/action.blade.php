<div class="d-inline-flex">
    <a class="btn btn-info btn-sm mr-1" data-remote ="{{route('sifat.show', $sifat->id)}}" href="#sifatModal" data-toggle="modal" data-target="#sifatModal" data-title="Detail Sifat Surat">
        <i class="fas fa-eye">
        </i>
        Detail
    </a>
@if (!$sifat->deleted_at)
    <a class="btn btn-primary btn-sm mr-1" href="{{route('sifat.edit', $sifat->id)}}">
        <i class="fas fa-pencil-alt">
        </i>
        Ubah
    </a>
@if (Auth::user()->role === 'superadmin')
    <form action="{{route('sifat.destroy', $sifat->id)}}" method="post" class="d-inline" id="{{'form-hapus-sifat-'.$sifat->id}}">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm btn-hapus" data-id="{{$sifat->id}}" data-nama="{{$sifat->nama}}">
        <i class="fas fa-trash">
        </i>
        Hapus
    </button>
    </form>
@endif
@else
    <a href="{{route('sifat.restore', $sifat->id)}}" class="btn btn-danger btn-sm mr-1 btn-restore" data-id="{{$sifat->id}}" data-nama="{{$sifat->nama}}">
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
        let form = $('#form-hapus-sifat-'+id);
        let nama = $(this).data('nama');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'Sifat surat '+nama +' akan dihapus',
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
