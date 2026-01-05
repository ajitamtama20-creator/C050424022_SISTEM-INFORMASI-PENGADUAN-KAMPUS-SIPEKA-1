@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">Form Pengaduan Mahasiswa</div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
          </div>
          <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="{{ old('nim') }}">
            @error('nim')<small class="text-danger">{{ $message }}</small>@enderror
          </div>
          <div class="form-group">
            <label>Kategori</label>
            <select name="category" class="form-control">
              <option value="Administrasi">Administrasi</option>
              <option value="Akademik">Akademik</option>
              <option value="Fasilitas">Fasilitas</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
          <div class="form-group">
            <label>Isi Aduan</label>
            <textarea name="content" class="form-control" rows="4">{{ old('content') }}</textarea>
            @error('content')<small class="text-danger">{{ $message }}</small>@enderror
          </div>
          <div class="form-group">
            <label>Foto Bukti (opsional)</label>
            <input type="file" name="photo" class="form-control-file">
            @error('photo')<small class="text-danger">{{ $message }}</small>@enderror
          </div>
          <button class="btn btn-primary">Kirim Pengaduan</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
