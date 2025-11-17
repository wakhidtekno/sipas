@extends('layouts.default')
@section('title','Disposisi Surat')
@section('content-header-title','Disposisi Surat')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="card card-primary">
                    <div class="card-header">
                      <h3 class="card-title"> Disposisi Surat Nomor : {{ $surat->nomor_surat }}</h3>
                    </div>
                    <!-- /.card-header -->
                    @if (auth()->user()->role !== 'user')
                        <!-- form start -->
                        <form role="form" action="{{route('disposisi.store')}}" method="post">
                            @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col">
                                    <label for="dari">Dari<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('dari') is-invalid @enderror" id="dari" name="dari" value="{{old('dari')}}">
                                    @error('dari')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col">
                                    <label for="kepada">Kepada<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kepada') is-invalid @enderror" id="kepada" name="kepada" value="{{old('kepada')}}">
                                    @error('kepada')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="tanggal">Tanggal<span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{old('tanggal')}}">
                                @error('tanggal')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="isi">Isi<span class="text-danger">*</span></label>
                                <textarea name="isi" id="isi" rows="3" class="form-control @error('isi') is-invalid @enderror">{{old('isi')}}</textarea>
                                @error('isi')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="catatan">Catatan<span class="text-danger">*</span></label>
                                <textarea name="catatan" id="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror">{{old('catatan')}}</textarea>
                                @error('catatan')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <input type="hidden" name="surat_id" value="{{$surat->id}}">
                            <p class="text-gray"><span class="text-danger">*</span> Wajib diisi</p>
                        </div>
                        <!-- /.card-body -->


                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                        </form>
                    @endif
                  </div>
                  <!-- /.card -->
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="timeline">
                    @forelse ($items as $item)
                        <!-- timeline time label -->
                        <div class="time-label">
                            <span class="bg-red">{{ $item->tanggal }}</span>
                        </div>
                        <!-- /.timeline-label -->
                        <!-- timeline item -->
                        <div>
                            <i class="fas fa-envelope bg-blue"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header"> Dari : {{ $item->dari }} | Kepada : {{ $item->kepada }}</h3>

                                <div class="timeline-body">
                                    <p>{{ $item->isi }}</p>
                                    <strong>Catatan</strong> : {{ $item->catatan }}
                                </div>
                                <div class="timeline-footer">
                                    @if (auth()->user()->role !== 'user')
                                        <a class="btn btn-info btn-sm" href="{{route('disposisi.edit', $item->id)}}"><i class="fas fa-edit"></i>Ubah</a>
                                        <form action="{{route('disposisi.destroy', $item->id)}}" method="post" class="d-inline" id="{{'form-hapus-disposisi-'.$item->id}}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm btn-hapus" data-id="{{$item->id}}" data-nama="{{$item->id}}">
                                            <i class="fas fa-trash">
                                            </i>
                                            Hapus
                                        </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div>
                            <i class="fas fa-exclamation bg-red"></i>
                            <div class="timeline-item">
                            <h3 class="timeline-header no-border">belum ada disposisi untuk surat ini</h3>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('after-script')
<!-- bs-custom-file-input -->
<script src="{{asset('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function () {
      bsCustomFileInput.init();
    });
</script>
@include('sweetalert::alert')
<script>
    $('.btn-hapus').on('click', function(e){
        e.preventDefault();
        let id = $(this).data('id');
        let form = $('#form-hapus-disposisi-'+id);
        let nama = $(this).data('nama');

        Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'Disposisi surat akan dihapus',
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
@include('sweetalert::alert')
