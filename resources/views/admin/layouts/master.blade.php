<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | SOUND</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
      min-height: 100vh;
      display: flex;
      background-color: #f4f6f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .sidebar {
      min-width: 240px;
      max-width: 240px;
      background-color: #1f2a38;
      color: white;
      display: flex;
      flex-direction: column;
    }
    .sidebar h3 {
      font-size: 1.5rem;
      font-weight: bold;
      text-align: center;
      padding: 20px 0;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar .nav-link {
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      border-radius: 8px;
      margin-bottom: 5px;
      transition: 0.3s;
    }
    .sidebar .nav-link:hover {
      background-color: #2e3a4a;
      color: #ffd700;
    }
    .sidebar .nav-link.active {
      background-color: #2e3a4a;
      color: #ffd700;
      font-weight: 500;
    }
    .sidebar .nav-link i {
      width: 20px;
      text-align: center;
    }
    .content {
      flex: 1;
      padding: 30px 40px;
      background-color: #f4f6f9;
      overflow-x: hidden;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h3>SOUND Admin</h3>
    <ul class="nav flex-column p-3">
    <li class="nav-item">
    <a href="{{ route('admin.dashboard') }}" 
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
       <i class="fas fa-home"></i> Dashboard Home
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.music.index') }}" 
       class="nav-link {{ request()->routeIs('admin.music.*') ? 'active' : '' }}">
       <i class="fas fa-music"></i> Manage Music
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.video.index') }}" 
       class="nav-link {{ request()->routeIs('admin.video.*') ? 'active' : '' }}">
       <i class="fas fa-video"></i> Manage Videos
    </a>
</li>

      <li class="nav-item mt-3">
      <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="nav-link text-danger border-0 bg-transparent">
        <i class="fas fa-sign-out-alt"></i> Logout
    </button>
</form>      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="content">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
