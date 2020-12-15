<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <!-- CSS -->
  <link rel="stylesheet" href="asset/flexslider/flexslider.css" type="text/css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="asset/css/style.css">
  <title>jquery-5</title>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
        <?php if (isLogged()) { ?>
          <li class="nav-item"><a class="nav-link" id="subdisconnect" href="logout.php">Deconnexion</a></li>
          <li class="nav-link">
            <p class="nav-link active">Bonjour <?php echo ucfirst($_SESSION['user']['pseudo']); ?></p>
          </li>
        <?php } else { ?>
          <li class="nav-item"><a href="" class="nav-link" data-toggle="modal" data-target="#myModal">connexion/inscription</a></li>
        <?php } ?>
      </ul>
    </div>
  </nav>
  <div class="container">