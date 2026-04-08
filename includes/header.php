<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title?></title>
  
  <link rel="stylesheet" href="css/bootstrap.css"/>
  <link rel="stylesheet" href="css/style.css"/>
  
  <link rel="icon" type="image/x-icon" href="/lab9/pics/algoma.ico">
  
  
  <nav class="navbar navbar-expand-lg bg-secondary custom-padding">
  <style>
    body {
      height: 100%;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
    }
    footer {
      margin-top: auto;
      width: 100%;

      text-align: center;
      position: absolute;
      bottom: 0;
      font-size: 1.5rem;
    }
    header {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
    }

  </style>

  <div class="container-fluid">

    <a class="navbar-brand text-white" href="algomau.php">Algoma University</a>
    

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav me-auto">

        <li class="nav-item">

          <a class="nav-link  text-info" href="index.php">Home</a>

        </li>

        <li class="nav-item">

          <a class="nav-link  text-info" href="labsolutions.php">Lab Solutions</a>

        </li>

      </ul>

      <a href="signupform.php" class="btn btn-info btn-sm w-20 me-2">Sign Up</a>

      <a href="loginform.php" class="btn btn-info btn-sm w-20 me-2">Login</a>

      <a href="logout.php" class="btn btn-info btn-sm w-20">Logout</a>

    </div>

  </div>

  </nav>

    
</head>
<body>