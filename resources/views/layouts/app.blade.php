<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>@yield('title','ERP Inventory')</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">ERP</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Kategori</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('customers.index') }}">Customers</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('stock-movements.index') }}">Stock Movements</a></li>
        </ul>

        @auth
        <ul class="navbar-nav">
          <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-link nav-link">Logout</button>
            </form>
          </li>
        </ul>
        @endauth
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    @yield('content')
  </div>

  <!-- jQuery (DataTables dependency) -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <!-- Bootstrap JS bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Default DataTables init -->
  <script>
    $(function () {
      $('.table').DataTable();
    });
  </script>

  @yield('footer')
</body>
</html>