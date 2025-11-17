@extends('layouts.default')
@section('title','Tambah Surat')
@section('content-header-title','Tambah Surat')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="card card-primary card-outline card-outline-tabs">
                <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-four-surat-masuk-tab" data-toggle="pill" href="#custom-tabs-four-surat-masuk" role="tab" aria-controls="custom-tabs-four-surat-masuk" aria-selected="true">Surat Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-four-surat-keluar-tab" data-toggle="pill" href="#custom-tabs-four-surat-keluar" role="tab" aria-controls="custom-tabs-four-surat-keluar" aria-selected="false">Surat Keluar</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="custom-tabs-four-tabContent">
                        <div class="tab-pane fade active show" id="custom-tabs-four-surat-masuk" role="tabpanel" aria-labelledby="custom-tabs-four-surat-masuk-tab">
                   <!-- form start -->
                            <form role="form" action="{{route('surat.store')}}" method="post" enctype="multipart/form-data">
                                @csrf
                            <div class="card-body">
                                <div class="form-group">
                                <label for="nomor_surat">Nomor Surat<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_surat') is-invalid @enderror" id="nomor_surat" name="nomor_surat" value="{{old('nomor_surat')}}">
                                @error('nomor_surat')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="dari">Dari<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('dari') is-invalid @enderror" id="dari" name="dari" value="{{old('dari')}}">
                                @error('dari')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="perihal">Kepada<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kepada') is-invalid @enderror" id="kepada" name="kepada" value="{{old('kepada')}}">
                                @error('kepada')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="perihal">Perihal<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" value="{{old('perihal')}}">
                                @error('perihal')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="lampiran">Lampiran<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('lampiran') is-invalid @enderror" placeholder="0" id="lampiran" name="lampiran" value="{{old('lampiran')}}">
                                @error('lampiran')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="tanggal_surat">Tanggal Surat<span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_surat') is-invalid @enderror" id="tanggal_surat" name="tanggal_surat" value="{{old('tanggal_surat')}}">
                                @error('tanggal_surat')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="tanggal_diterima">Tanggal diterima<span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_diterima') is-invalid @enderror" id="tanggal_diterima" name="tanggal_diterima" value="{{old('tanggal_diterima')}}">
                                @error('tanggal_diterima')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                    <label for="uraian">Uraian</label>
                                    <textarea name="uraian" id="uraian" rows="5" class="form-control @error('uraian') is-invalid @enderror">{{old('uraian')}}</textarea>
                                    @error('uraian')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <input type="hidden" name="tipe" value="surat masuk">
                                <div class="form-group">
                                    <label>Jangkauan Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('jangkauan') is-invalid @enderror" name="jangkauan">
                                        <option value="internal" {{old('jangkauan') == 'internal' ? 'selected' : ''}}>Internal</option>
                                        <option value="eksternal" {{old('jangkauan') == 'eksternal' ? 'selected' : ''}}>Eksternal</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('jenis_id') is-invalid @enderror" name="jenis_id">
                                        @forelse ($jenis_surat as $item)
                                            <option value="{{$item->id}}" {{old('jenis_id')}} == {{$item->id}} ? 'selected' : ''>{{$item->nama}}</option>
                                        @empty
                                            <option>--Tidak ada data--</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Sifat Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('sifat_id') is-invalid @enderror" name="sifat_id">
                                        @forelse ($sifat_surat as $item)
                                            <option value="{{$item->id}}" {{old('sifat_id')}} == {{$item->id}} ? 'selected' : ''>{{$item->nama}}</option>
                                        @empty
                                            <option>--Tidak ada data--</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Status Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('status_id') is-invalid @enderror" name="status_id">
                                        @forelse ($status_surat as $item)
                                            <option value="{{$item->id}}" {{old('status_id')}} == {{$item->id}} ? 'selected' : ''>{{$item->nama}}</option>
                                        @empty
                                            <option>--Tidak ada data--</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Visibility<span class="text-danger">*</span></label>
                                    <select class="form-control @error('visibility') is-invalid @enderror" name="visibility">
                                        <option value="public" {{old('visibility') == 'public' ? 'selected' : ''}}>Public</option>
                                        <option value="private" {{old('visibility') == 'private' ? 'selected' : ''}}>Private</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                <label for="file">File Surat<span class="text-danger">*</span></label>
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
                                    <input class="form-check-input" type="checkbox" value="y" name="tembusan" id="tembusan">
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


                            <div>
                                <a href="{{route('surat.masuk.index')}}">
                                    <button type="button" class="btn btn-success">Back</button>
                                </a>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                            </form>

                        </div>
                        <div class="tab-pane fade" id="custom-tabs-four-surat-keluar" role="tabpanel" aria-labelledby="custom-tabs-four-surat-keluar-tab">
                        <!-- form start -->
                            <form role="form" action="{{route('surat.store')}}" method="post" enctype="multipart/form-data">
                                @csrf
                            <div class="card-body">
                                <div class="form-group">
                                <label for="nomor_surat">Nomor Surat<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_surat') is-invalid @enderror" id="nomor_surat" name="nomor_surat" value="{{old('nomor_surat')}}">
                                @error('nomor_surat')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="dari">Dari<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('dari') is-invalid @enderror" id="dari" name="dari" value="{{old('dari')}}">
                                @error('dari')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="perihal">Kepada<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kepada') is-invalid @enderror" id="kepada" name="kepada" value="{{old('kepada')}}">
                                @error('kepada')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="perihal">Perihal<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" value="{{old('perihal')}}">
                                @error('perihal')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="lampiran">Lampiran<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('lampiran') is-invalid @enderror" placeholder="0" id="lampiran" name="lampiran" value="{{old('lampiran')}}">
                                @error('lampiran')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                <label for="tanggal_surat">Tanggal Surat<span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_surat') is-invalid @enderror" id="tanggal_surat" name="tanggal_surat" value="{{old('tanggal_surat')}}">
                                @error('tanggal_surat')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                </div>
                                <div class="form-group">
                                    <label for="uraian">Uraian</label>
                                    <textarea name="uraian" id="uraian" rows="5" class="form-control @error('uraian') is-invalid @enderror">{{old('uraian')}}</textarea>
                                    @error('uraian')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <input type="hidden" name="tipe" value="surat keluar">
                                <div class="form-group">
                                    <label>Jangkauan Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('jangkauan') is-invalid @enderror" name="jangkauan">
                                        <option value="internal" {{old('jangkauan') == 'internal' ? 'selected' : ''}}>Internal</option>
                                        <option value="eksternal" {{old('jangkauan') == 'eksternal' ? 'selected' : ''}}>Eksternal</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('jenis_id') is-invalid @enderror" name="jenis_id">
                                        @forelse ($jenis_surat as $item)
                                            <option value="{{$item->id}}" {{old('jenis_id')}} == {{$item->id}} ? 'selected' : ''>{{$item->nama}}</option>
                                        @empty
                                            <option>--Tidak ada data--</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Sifat Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('sifat_id') is-invalid @enderror" name="sifat_id">
                                        @forelse ($sifat_surat as $item)
                                            <option value="{{$item->id}}" {{old('sifat_id')}} == {{$item->id}} ? 'selected' : ''>{{$item->nama}}</option>
                                        @empty
                                            <option>--Tidak ada data--</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Status Surat<span class="text-danger">*</span></label>
                                    <select class="form-control @error('status_id') is-invalid @enderror" name="status_id">
                                        @forelse ($status_surat as $item)
                                            <option value="{{$item->id}}" {{old('status_id')}} == {{$item->id}} ? 'selected' : ''>{{$item->nama}}</option>
                                        @empty
                                            <option>--Tidak ada data--</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Visibility<span class="text-danger">*</span></label>
                                    <select class="form-control @error('visibility') is-invalid @enderror" name="visibility">
                                        <option value="public" {{old('visibility') == 'public' ? 'selected' : ''}}>Public</option>
                                        <option value="private" {{old('visibility') == 'private' ? 'selected' : ''}}>Private</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                <label for="file">File Surat<span class="text-danger">*</span></label>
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
                                    <input class="form-check-input" type="checkbox" value="y" name="tembusan" id="tembusan">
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


                            <div>
                                <a href="{{route('surat.keluar.index')}}">
                                    <button type="button" class="btn btn-success">Back</button>
                                </a>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                            </form>

                        </div>
                    </div>
                </div>
                <!-- /.card -->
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
@endpush
