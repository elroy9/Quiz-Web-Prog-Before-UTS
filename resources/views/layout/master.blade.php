<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (opsional, buat komponen interaktif kayak modal, dropdown, dll) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<nav class="navbar navbar-expand-lg bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link @yield('homeactive')" aria-current="page" href="{{route ('edufun.home')}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @yield('writersactive')" href="{{route ('edufun.writersPage')}}">Writers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @yield('au_active')" href="{{route ('edufun.aboutUsPage')}}">About Us</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle @yield('categoryactive')" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Category
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route ('edufun.category',['category'=>'Data Science'])}}">Data Science</a></li>
            <li><a class="dropdown-item" href="{{route ('edufun.category',['category'=>'Network Security'])}}">Network Security</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

@yield('content')


<div class = "footer">
  <p>edufun</p>

</div>
    
</body>
</html>