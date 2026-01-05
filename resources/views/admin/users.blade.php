@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Master User</h3>
  <p>Daftar pengguna:</p>
  <p><a class="btn btn-primary btn-sm" href="{{ route('admin.users.create') }}">Tambah User</a></p>
  <ul>
    @foreach($users as $u)
      <li>
        {{ $u->name }} ({{ $u->email }})
        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline">
          @csrf
          @method('DELETE')
          <button class="btn btn-link btn-sm text-danger" type="submit" onclick="return confirm('Hapus user ini?')">Delete</button>
        </form>
      </li>
    @endforeach
  </ul>
</div>
@endsection
