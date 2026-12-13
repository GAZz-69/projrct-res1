<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

  <nav class="navbar navbar-expand-lg bg-light" data-bs-theme="light">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">One Uni</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
        aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link<?php echo ($current_page == 'index') ? ' active' : ''; ?>" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?php echo ($current_page == 'features') ? ' active' : ''; ?>" href="Our_class.php">Our Class</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?php echo ($current_page == 'form') ? ' active' : ''; ?>" href="form.php">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?php echo ($current_page == 'about') ? ' active' : ''; ?>" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?php echo ($current_page == 'login') ? ' active' : ''; ?>" href="login.php">Login</a>
          </li>
          
          
          <li class="nav-item">
            <a class="nav-link<?php echo ($current_page == 'registration') ? ' active' : ''; ?>" href="registration.php">Register</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">Other</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Collage News</a></li>
              <li><a class="dropdown-item" href="#">Events</a></li>
              <li><a class="dropdown-item" href="#">Our Results</a></li>
              <li><a class="dropdown-item" href="#">Clubs & Societies News </a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#">Gallery</a></li>
            </ul>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-sm-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-secondary my-2 my-sm-0" type="submit">Search</button>
        </form>
      </div>
    </div>
  </nav>

