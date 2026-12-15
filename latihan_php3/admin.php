<?php
include "koneksi.php";

// memulai session
session_start();

// check jika belum ada user login maka arahkan ke halaman login
if(!isset($_SESSION['username'])){
    header("location: login.php");
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>

    <link rel="icon" href="img/logobaru.avif" type="logo"/>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="min-vh-100 d-flex flex-column"> 
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm bg-body-tertiary sticky-top bg-primary-subtle">
    <div class="container">
        <a class="navbar-brand" target="_blank" href=".">My Daily Journal</a>
        <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
        >
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
                <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin.php?page=article">Article</a>
            </li> 
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= $_SESSION['username']?>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li> 
                </ul>
            </li> 
        </ul>
        </div>
    </div>
    </nav>
    <!-- nav end -->
	<!-- content begin -->
        <section id="content" class="p-5 flex-grow-1">
            <div class="container"> 
               <?php
               if (isset($_GET['page'])){
                    $page = $_GET['page'];
               }else{
                    $page = "Dashboard";
               }
               echo '<h4 class = "lead display-6 pb-2 border-bottom border-primary-subtle">' . $page . '</h4>';
               include($page . ".php");
               ?>
            </div> 
        </section>
    <!-- content end -->

	<!-- footer begin -->
     <footer class="text-center p-5 bg-primary-subtle">
        <div>
            <a href="https://www.instagram.com/yanuarrizzki/" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://wa.me/+628124713955" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
            <a href="https://github.com/yanuarizz" target="_blank" rel="noopener noreferrer"><i class="bi bi-github h2 p-2 text-dark"></i></a>
        </div>
        <div>Yanuar Rizqi Kuncorojati &copy; 2026</div>
    </footer>
    <!-- footer end -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script> 
  </body>
</html>