@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Tiket</h3>
  <p>List tiket:</p>
  <p><a class="btn btn-primary btn-sm" href="{{ route('admin.tickets.create') }}">Tambah Tiket</a></p>
  <ul>
    @foreach($tickets as $t)
      <li>
        #{{ $t->id }} - {{ $t->title ?? 'No title' }} - {{ $t->status }}
        <form action="{{ route('admin.tickets.destroy', $t->id) }}" method="POST" style="display:inline">
          @csrf
          @method('DELETE')
          <button class="btn btn-link btn-sm text-danger" type="submit" onclick="return confirm('Hapus tiket ini?')">Delete</button>
        </form>
      </li>
    @endforeach
  </ul>
</div>
@endsection
