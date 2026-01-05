@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Laporan</h3>
  <p>List laporan:</p>
  <p><a class="btn btn-primary btn-sm" href="{{ route('admin.reports.create') }}">Tambah Laporan</a></p>
  <ul>
    @foreach($reports as $r)
      <li>
        #{{ $r->id }} - {{ $r->title ?? 'No title' }} - {{ $r->status }}
        <form action="{{ route('admin.reports.destroy', $r->id) }}" method="POST" style="display:inline">
          @csrf
          @method('DELETE')
          <button class="btn btn-link btn-sm text-danger" type="submit" onclick="return confirm('Hapus laporan ini?')">Delete</button>
        </form>
      </li>
    @endforeach
  </ul>
</div>
@endsection
