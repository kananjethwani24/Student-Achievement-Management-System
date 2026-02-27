  <?php
    if (!isset($_SESSION["user"])) {
        session_start();
    }
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAMS Achievement Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="design.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="records_style.css?v=<?php echo time(); ?>">
</head>
<body class="backcolor">
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>

    <header class="sticky-top">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-4">
                    <a href="main.php" style="text-decoration:none;">
                        <span style="font-size: 1.5rem; font-weight: 800; color: #fff; letter-spacing: -1px;">SAMS <span style="color:var(--accent-blue)">ACHIEVE</span></span>
                    </a>
                    <div class="headersearc d-none d-lg-flex">
                        <i class="fas fa-search" style="color:var(--text-secondary); font-size: 0.9rem;"></i>
                        <input id="headersearch" type="text" placeholder="Search achievements..." style="background:none; border:none; color:#fff; outline:none; padding-left:10px; width:300px; font-size:0.9rem;">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <div class="flexItem <?php echo (basename($_SERVER['PHP_SELF']) == 'main.php') ? 'active' : ''; ?>">
                        <a href="main.php"><i class="fas fa-home"></i></a>
                        <a href="main.php">Feed</a>
                    </div>
                    <div class="flexItem <?php echo (basename($_SERVER['PHP_SELF']) == 'user.php') ? 'active' : ''; ?>">
                        <a href="user.php?userid=<?php echo $_SESSION["user"]["userid"] ?>"><i class="fas fa-user"></i></a>
                        <a href="user.php?userid=<?php echo $_SESSION["user"]["userid"] ?>">Profile</a>
                    </div>
                    <div class="ms-3 ps-3 border-start border-secondary">
                        <a class="btn btn-outline-danger btn-sm px-3" href="../logout.php" style="border-radius:10px; font-weight:700;">LOGOUT</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container-fluid px-4">


              <script>

              </script>