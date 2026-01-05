<div class="sidebar d-flex flex-column" style="width:240px;">
  <div class="p-4 text-center" style="background:#2f6f9f; color:#fff">
    <h5>HELPDESK</h5>
    <div class="small">admin</div>
  </div>
  <div class="p-3" style="flex:1; background:#273642; color:#cfd8dc">
    <ul class="nav flex-column">
      <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
      <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin.users') }}">Master User</a></li>
      <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin.tickets') }}">Tiket</a></li>
      <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin.reports') }}">Laporan</a></li>
      <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin.password') }}">Ganti Password</a></li>
      <li class="nav-item mt-4"><a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">Logout</a>
        <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
      </li>
    </ul>
  </div>
  <div class="p-2 text-center small" style="background:#fff">
    <div>Copyright © 2024 - Helpldesk</div>
  </div>
</div>
