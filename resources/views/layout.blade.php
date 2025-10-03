<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
  <title>Student Management Project</title>
  <style>
    /* Sidebar */
    .sidebar {
      margin: 5px;
      padding: 0;
      width: 200px;
      background-color: #f1f1f1;
      position: fixed;
      height: 100%;
      overflow: auto;
    }

    .sidebar a {
      display: block;
      color: black;
      padding: 16px;
      text-decoration: none;
    }

    .sidebar a.active {
      background-color: #04AA6D;
      color: white;
    }

    .sidebar a:hover:not(.active) {
      background-color: #555;
      color: white;
    }

    /* Content */
    .content {
      margin-left: 200px; /* pushes content next to sidebar */
      padding: 20px;
    }

    /* Responsive */
    @media screen and (max-width: 700px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .sidebar a { float: left; }
      .content { margin-left: 0; }
    }

    @media screen and (max-width: 400px) {
      .sidebar a {
        text-align: center;
        float: none;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-light bg-light">
    <a class="navbar-brand mx-auto" href="#"><h3>Student Management Project</h3></a>
  </nav>

  <!-- Sidebar (only visible for logged-in users) -->
  @auth
  <div class="sidebar">
    <a class="active" href="#">Home</a>
    <a href="{{ url('/students') }}">Student</a>
    <a href="{{ url('/teachers') }}">Teacher</a>
    <a href="{{ url('/courses') }}">Courses</a>
    <a href="{{ url('/batches') }}">Batches</a>
    <a href="{{ url('/enrollments') }}">Enrollment</a>
    <a href="{{ url('/payments') }}">Payment</a>

    <hr>
    <p class="px-3">Welcome, <b>{{ Auth::user()->name }}</b></p>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-danger btn-block">
        <i class="fas fa-sign-out-alt"></i> Logout
      </button>
    </form>
  </div>
  @endauth

  <!-- Main Content -->
  @guest
    <!-- Center login/register page -->
    <div class="content d-flex justify-content-center align-items-center" style="height: 100vh; margin-left: 50px;">
      @yield('content')
    </div>
  @endguest

  @auth
    <!-- Left-aligned content for all other pages -->
    <div class="content">
      @yield('content')
    </div>
  @endauth

</body>
</html>
