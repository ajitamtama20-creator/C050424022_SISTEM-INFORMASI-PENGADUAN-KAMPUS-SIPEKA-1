@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Tambah User</h3>
  <form method="POST" action="{{ route('admin.users.store') }}">
    @csrf
    <div class="mb-2">
      <label>Name</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="mb-2">
      <label>Email</label>
      <input class="form-control" name="email" value="{{ old('email') }}" required>
    </div>
    <div class="mb-2">
      <label>Password</label>
      <input class="form-control" name="password" type="password" required>
    </div>
    <div class="mb-2 form-check">
      <input type="checkbox" name="is_admin" value="1" class="form-check-input" id="is_admin">
      <label class="form-check-label" for="is_admin">Is Admin</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
