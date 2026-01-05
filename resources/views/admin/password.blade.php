@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Ganti Password</h3>
  <p>Form ganti password (belum diimplementasikan sepenuhnya).</p>
  <form method="POST" action="#">
    @csrf
    <div class="mb-3">
      <label>Old Password</label>
      <input type="password" name="old_password" class="form-control">
    </div>
    <div class="mb-3">
      <label>New Password</label>
      <input type="password" name="password" class="form-control">
    </div>
    <button class="btn btn-primary">Change</button>
  </form>
</div>
@endsection
