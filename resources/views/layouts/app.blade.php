<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SIPEKA - Sistem Pengaduan Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/sipeka.css" rel="stylesheet">
    <style>
      .card-stat { color: #fff; }
      .sidebar { background:#2f4050; min-height:100vh; color:#fff }
      .sidebar a { color: #cfd8dc; }
    </style>
  </head>
  <body>
    <div class="d-flex">
      @include('partials.sidebar')

      <div class="flex-grow-1">
        <nav class="navbar navbar-expand navbar-light bg-white shadow-sm">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">SIPEKA</a>
            <ul class="navbar-nav ml-auto">
              @guest
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
              @else
                <li class="nav-item dropdown">
                  <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                    {{ auth()->user()->name }}
                  </a>
                  <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                  </div>
                </li>
              @endguest
            </ul>
          </div>
        </nav>

        <main class="p-4">
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ session('error') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          @yield('content')
        </main>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Auto-dismiss alerts after 5 seconds
      $(function(){
        setTimeout(function(){
          $(document).find('.alert').alert('close');
        }, 5000);
      });
    </script>
  </body>
</html>
