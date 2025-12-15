<nav class="navbar navbar-expand-lg navbar-light shadow-sm py-2">
  <div class="container">
    <a class="navbar-brand me-5" href="/">
      <img src="{{ asset('images/logo.png') }}" alt="Batik Nugroho Logo" class="logo-oval">
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('produk') }}">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item d-flex align-items-center">
          <a href="{{ route('keranjang') }}" class="text-dark me-3">
            <i class="bi bi-cart3"></i>
            @if(session()->has('cart') && count(session('cart')) > 0)
              <span class="badge bg-danger rounded-circle" style="font-size: 0.6em; position: absolute; top: 5px; right: 15px;">
                {{ count(session('cart')) }}
              </span>
            @endif
          </a>
          @auth
            <a href="{{ route('profile') }}" class="text-dark">
              <i class="bi bi-person"></i>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline ms-2">
              @csrf
              <button type="submit" class="btn btn-link text-dark p-0" style="font-size: 1.2rem;">Logout</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="text-dark ms-2">Login</a>
          @endauth
        </li>
      </ul>
    </div>
  </div>
</nav>