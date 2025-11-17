<div class="d-inline-flex">
    <a class="btn btn-info btn-sm mr-1" data-remote ="{{route('status.show', $status->id)}}" href="#statusModal" data-toggle="modal" data-target="#statusModal" data-title="Detail Status Surat">
        <i class="fas fa-eye">
        </i>
        Detail
    </a>
@if (!$status->deleted_at)
    <a class="btn btn-primary btn-sm mr-1" href="{{route('status.edit', $status->id)}}">
        <i class="fas fa-pencil-alt">
        </i>
        Ubah
    </a>
@if (Auth::user()->role === 'superadmin')
    <form action="{{route('status.destroy', $status->id)}}" method="post" class="d-inline" id="{{'form-hapus-status-'.$status->id}}">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm btn-hapus" data-id="{{$status->id}}" data-nama="{{$status->nama}}">
        <i class="fas fa-trash">
        </i>
        Hapus
    </button>
    </form>
@endif
@else
    <a href="{{route('status.restore', $status->id)}}" class="btn btn-danger btn-sm mr-1 btn-restore" data-id="{{$status->id}}" data-nama="{{$status->nama}}">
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
        let form = $('#form-hapus-status-'+id);
        let nama = $(this).data('nama');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'Status '+nama +' akan dihapus',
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
