@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Tambah Laporan</h3>
  <form method="POST" action="{{ route('admin.reports.store') }}">
    @csrf
    <div class="mb-2">
      <label>Nama</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="mb-2">
      <label>NIM</label>
      <input class="form-control" name="nim" value="{{ old('nim') }}">
    </div>
    <div class="mb-2">
      <label>Kategori</label>
      <input class="form-control" name="category" value="{{ old('category') }}">
    </div>
    <div class="mb-2">
      <label>Isi</label>
      <textarea class="form-control" name="content" required>{{ old('content') }}</textarea>
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
