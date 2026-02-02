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
      <title>Document</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous" />
      <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
      <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
      <script src="https://cdn.tiny.cloud/1/ofenk273ve97sdy9grj211n8ao8r7cjfsys79h0o3jdh2po0/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

      <link rel="stylesheet" type="text/css" href="design.css?<?php echo time(); ?>" />
      <link rel="stylesheet" type="text/css" href="records_style.css?<?php echo time(); ?>" />

      <style>
          #myInput {
              box-sizing: border-box;
              background-image: url('searchicon.png');
              font-size: 16px;
              border: none;
              border-bottom: 1px solid #ddd;
          }
      </style>


  </head>


  <body class="backcolor">
      <div>
          <header class="sticky-top w-100">
              <nav class="navbar-expand-md navbar-light bg-nav">
                  <div class="testsize m-auto py-1">
                      <div class="d-flex align-items-center justify-content-between w-100">

                          <div class="d-flex align-items-center">
                              <a href="main.php" class="me-2">
                                  <img class="logoheight rounded" src="img/logo.jpg" onerror="this.src='https://www.w3schools.com/howto/img_avatar.png'" alt="Logo" />
                              </a>
                              <div class="headersearc">
                                  <svg class="ms-2" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M21.71 20.29l-3.67-3.67A8.91 8.91 0 0020 11a9 9 0 10-9 9 8.91 8.91 0 005.62-2l3.67 3.67zM5 11a6 6 0 116 6 6 6 0 01-6-6z"/></svg>
                                  <input id="headersearch" class="bg-transparent border-0 px-2" type="text" placeholder="Search">
                              </div>
                          </div>

                          <div class="d-flex align-items-center">
                              <div class="flexItem text-center active">
                                  <svg viewBox="0 0 24 24"><path d="M23 9v2h-2v7a3 3 0 01-3 3h-4v-6h-4v6H6a3 3 0 01-3-3v-7H1V9l11-7 5 3.18V2h3v5.09z"></path></svg>
                                  <a href="main.php">Home</a>
                              </div>
                              <div class="flexItem text-center">
                                  <svg fill="green" viewBox="0 0 24 24"><path d="M23 9v2h-2v7a3 3 0 01-3 3h-4v-6h-4v6H6a3 3 0 01-3-3v-7H1V9l11-7 5 3.18V2h3v5.09z"></path></svg>
                                  <a href="user.php?userid=<?php echo $_SESSION["user"]["userid"] ?>">Me</a>
                              </div>
                              <div class="ms-3 ps-3 border-start">
                                  <a class="btn btn-outline-danger btn-sm" href="../logout.php">Log Out</a>
                              </div>
                          </div>
                      </div>
              </nav>
          </header>

          <main style="background-color: #f3f2ef;;" class="pt-3">


              <script>

              </script>