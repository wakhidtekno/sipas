@extends('layouts.default')
@section('title','Edit Disposisi Surat')
@section('content-header-title','Edit Disposisi Surat')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="card card-primary">
                    <div class="card-header">
                      <h3 class="card-title"> Disposisi Surat Nomor : {{ $item->nomor_surat }}</h3>
                    </div>
                    <!-- /.card-header -->

                    <!-- form start -->
                    <form role="form" action="{{route('disposisi.update', $item->id)}}" method="post">
                        @method('PUT')
                        @csrf
                      <div class="card-body">
                        <div class="row">
                            <div class="form-group col">
                                <label for="dari">Dari<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('dari') is-invalid @enderror" id="dari" name="dari" value="{{old('dari') ?? $item->dari}}">
                                @error('dari')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group col">
                                <label for="kepada">Kepada<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kepada') is-invalid @enderror" id="kepada" name="kepada" value="{{old('kepada') ?? $item->kepada}}">
                                @error('kepada')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal<span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{old('tanggal') ?? $item->tanggal}}">
                            @error('tanggal')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="isi">Isi<span class="text-danger">*</span></label>
                            <textarea name="isi" id="isi" rows="3" class="form-control @error('isi') is-invalid @enderror">{{old('isi') ?? $item->isi}}</textarea>
                            @error('isi')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="catatan">Catatan<span class="text-danger">*</span></label>
                            <textarea name="catatan" id="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror">{{old('catatan')?? $item->catatan}}</textarea>
                            @error('catatan')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <p class="text-gray"><span class="text-danger">*</span> Wajib diisi</p>
                      </div>
                      <!-- /.card-body -->


                      <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </div>
                    </form>
                  </div>
                  <!-- /.card -->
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
@endpush
