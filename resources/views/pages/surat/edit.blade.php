@extends('layouts.default')
@section('title','Edit Surat')
@section('content-header-title','Edit Surat')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="card card-primary">
                    <div class="card-header">
                      <h3 class="card-title">Form Edit Surat</h3>
                    </div>
                    <!-- /.card-header -->

                    <!-- form start -->
                    <form role="form" action="{{route('surat.update', $item->id)}}" method="post" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                      <div class="card-body">
                        <div class="form-group">
                          <label for="nomor_surat">Nomor Surat<span class="text-danger">*</span></label>
                          <input type="text" class="form-control @error('nomor_surat') is-invalid @enderror" id="nomor_surat" name="nomor_surat" value="{{old('nomor_surat') ?? $item->nomor_surat}}">
                          @error('nomor_surat')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        <div class="form-group">
                          <label for="dari">Dari<span class="text-danger">*</span></label>
                          <input type="text" class="form-control @error('dari') is-invalid @enderror" id="dari" name="dari" value="{{old('dari') ?? $item->dari}}">
                          @error('dari')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        <div class="form-group">
                          <label for="perihal">Kepada<span class="text-danger">*</span></label>
                          <input type="text" class="form-control @error('kepada') is-invalid @enderror" id="kepada" name="kepada" value="{{old('kepada') ?? $item->kepada}}">
                          @error('kepada')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        <div class="form-group">
                          <label for="perihal">Perihal<span class="text-danger">*</span></label>
                          <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" value="{{old('perihal') ?? $item->perihal}}">
                          @error('perihal')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        <div class="form-group">
                          <label for="lampiran">Lampiran<span class="text-danger">*</span></label>
                          <input type="text" class="form-control @error('lampiran') is-invalid @enderror" value="{{old('lampiran') ?? $item->lampiran}}" id="lampiran" name="lampiran" value="{{old('lampiran')}}">
                          @error('lampiran')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        <div class="form-group">
                          <label for="tanggal_surat">Tanggal Surat<span class="text-danger">*</span></label>
                          <input type="date" class="form-control @error('tanggal_surat') is-invalid @enderror" id="tanggal_surat" name="tanggal_surat" value="{{old('tanggal_surat') ?? $item->tanggal_surat}}">
                          @error('tanggal_surat')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        @if ($item->tipe == 'surat masuk')
                        <div class="form-group">
                          <label for="tanggal_diterima">Tanggal diterima<span class="text-danger">*</span></label>
                          <input type="date" class="form-control @error('tanggal_diterima') is-invalid @enderror" id="tanggal_diterima" name="tanggal_diterima" value="{{old('tanggal_diterima') ?? $item->tanggal_diterima}}">
                          @error('tanggal_diterima')
                          <div class="text-danger">
                              {{ $message }}
                          </div>
                          @enderror
                        </div>
                        @endif
                        <div class="form-group">
                            <label for="uraian">Uraian</label>
                            <textarea name="uraian" id="uraian" rows="5" class="form-control @error('uraian') is-invalid @enderror">{{old('uraian') ?? $item->uraian}}</textarea>
                            @error('uraian')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Tipe Surat<span class="text-danger">*</span></label>
                            <select class="form-control @error('tipe') is-invalid @enderror" name="tipe">
                                <option value="surat masuk" {{(old('tipe') ?? $item->tipe )== 'surat masuk' ? 'selected' : ''}}>Surat Masuk</option>
                                <option value="surat keluar" {{(old('tipe') ?? $item->tipe) == 'surat keluar' ? 'selected' : ''}}>Surat Keluar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jangkauan Surat<span class="text-danger">*</span></label>
                            <select class="form-control @error('jangkauan') is-invalid @enderror" name="jangkauan">
                                <option value="internal" {{(old('jangkauan') ?? $item->jangkauan) == 'internal' ? 'selected' : ''}}>Internal</option>
                                <option value="eksternal" {{(old('jangkauan') ?? $item->jangkauan) == 'eksternal' ? 'selected' : ''}}>Eksternal</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jenis Surat<span class="text-danger">*</span></label>
                            <select class="form-control @error('jenis_id') is-invalid @enderror" name="jenis_id">
                                @forelse ($jenis_surat as $item_jenis)
                                    <option value="{{$item_jenis->id}}" {{(old('jenis_id') ?? $item->jenis_id) == $item_jenis->id ? 'selected' : ''}}>{{$item_jenis->nama}}</option>
                                @empty
                                    <option>--Tidak ada data--</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Sifat Surat<span class="text-danger">*</span></label>
                            <select class="form-control @error('sifat_id') is-invalid @enderror" name="sifat_id">
                                @forelse ($sifat_surat as $item_sifat)
                                    <option value="{{$item_sifat->id}}" {{(old('sifat_id') ?? $item->sifat_id) == $item_sifat->id ? 'selected' : ''}}>{{$item_sifat->nama}}</option>
                                @empty
                                    <option>--Tidak ada data--</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status Surat<span class="text-danger">*</span></label>
                            <select class="form-control @error('status_id') is-invalid @enderror" name="status_id">
                                @forelse ($status_surat as $item_status)
                                    <option value="{{$item_status->id}}" {{(old('status_id') ?? $item->status_id) == $item_status->id ? 'selected' : ''}}>{{$item_status->nama}}</option>
                                @empty
                                    <option>--Tidak ada data--</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Visibility<span class="text-danger">*</span></label>
                            <select class="form-control @error('visibility') is-invalid @enderror" name="visibility">
                                <option value="public" {{(old('visibility') ?? $item->visibility) == 'public' ? 'selected' : ''}}>Public</option>
                                <option value="private" {{(old('visibility') ?? $item->visibility) == 'private' ? 'selected' : ''}}>Private</option>
                            </select>
                        </div>
                        <div class="form-group">
                          <label for="file">File Surat<small>(Kosongkan jika tidak ingin merubah file)</small></label>
                          <div class="input-group">
                            <div class="custom-file">
                              <input type="file" class="custom-file-input @error('file') is-invalid @enderror" id="file" name="file" accept="application/pdf">
                              <label class="custom-file-label" for="file">Pilih File</label>
                            </div>
                        </div>
                        @error('file')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                        @enderror
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="y" {{(old('tembusan') ?? $item->tembusan) == 'y' ? 'checked' : ''}} name="tembusan" id="tembusan">
                            <label class="form-check-label" for="tembusan">
                                Centang jika surat ini hanya sebagai tembusan
                            </label>
                        </div>
                        @error('tembusan')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                        @enderror


                        <p class="text-gray mt-3"><span class="text-danger">*</span> Wajib diisi</p>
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
