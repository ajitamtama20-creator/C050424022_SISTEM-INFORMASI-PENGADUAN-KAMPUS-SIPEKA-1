@extends('layouts.app')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="d-flex align-items-center mb-3">
        <h3 class="mb-0">Dashboard</h3>
        <small class="ml-3 text-muted">Control panel</small>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-3 mb-3">
      <div class="card" style="background:#d9534f;color:#fff">
        <div class="card-body">
          <h4>{{ $totalAdmin }}</h4>
          <div>Jumlah admin</div>
        </div>
        <div class="card-footer bg-transparent">Info Lengkap</div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card" style="background:#20c997;color:#fff">
        <div class="card-body">
          <h4>{{ $totalTechnician }}</h4>
          <div>Jumlah teknisi</div>
        </div>
        <div class="card-footer bg-transparent">Info Lengkap</div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card" style="background:#28a745;color:#fff">
        <div class="card-body">
          <h4>{{ $totalUsers }}</h4>
          <div>Jumlah user</div>
        </div>
        <div class="card-footer bg-transparent">Info Lengkap</div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card" style="background:#ffc107;color:#fff">
        <div class="card-body">
          <h4>{{ $totalTickets }}</h4>
          <div>Jumlah Tiket</div>
        </div>
        <div class="card-footer bg-transparent">Info Lengkap</div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">5 Tiket Terbaru</div>
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="thead-light">
          <tr>
            <th style="width:40px">NO</th>
            <th>NOMOR TIKET</th>
            <th>TANGGAL PENGAJUAN</th>
            <th>URGENCY</th>
            <th>JUDUL</th>
            <th>STATUS</th>
            <th>ACTION</th>
          </tr>
        </thead>
        <tbody>
          @foreach($latest as $i => $item)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ sprintf('%s%04d', date('Ymd'), $item->id) }}</td>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
            <td><span class="badge badge-danger">High</span></td>
            <td>{{ $item->content }}</td>
            <td>
              @if($item->status=='Pending')<span class="badge badge-secondary">Pending</span>
              @elseif($item->status=='Proses')<span class="badge badge-primary">Proses</span>
              @else<span class="badge badge-success">Selesai</span>@endif
            </td>
            <td>
              <form action="{{ route('admin.reports.status', $item->id) }}" method="POST" class="d-inline">
                @csrf
                <select name="status" class="form-control form-control-sm d-inline" style="width:auto;display:inline-block">
                  <option value="Pending" {{ $item->status=='Pending' ? 'selected':'' }}>Pending</option>
                  <option value="Proses" {{ $item->status=='Proses' ? 'selected':'' }}>Proses</option>
                  <option value="Selesai" {{ $item->status=='Selesai' ? 'selected':'' }}>Selesai</option>
                </select>
                <button class="btn btn-sm btn-outline-primary">Ubah</button>
              </form>
              <button class="btn btn-sm btn-outline-success mt-1" data-toggle="collapse" data-target="#resp{{ $item->id }}">Tanggapi</button>
              <div id="resp{{ $item->id }}" class="collapse mt-2">
                <form action="{{ route('admin.reports.respond', $item->id) }}" method="POST">
                  @csrf
                  <div class="input-group">
                    <input name="response" class="form-control form-control-sm" placeholder="Tulis tanggapan...">
                    <select name="status" class="form-control form-control-sm" style="width:130px">
                      <option value="Pending">Pending</option>
                      <option value="Proses">Proses</option>
                      <option value="Selesai">Selesai</option>
                    </select>
                    <div class="input-group-append">
                      <button class="btn btn-sm btn-primary">Kirim</button>
                    </div>
                  </div>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>

@endsection
