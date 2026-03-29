<?php
session_start();


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-3" style="width: 500px;">

        <div class="card" style="width: 18rem; color: blue;">
            <img src="logo_png/pngtree-avatar-icon-profile-icon-member-login-vector-isolated-png-image_1978396.jpg"
                class="card-img-top" alt="logo_personne">
            <div class="card-body">
                <p class="card-text">Votre NPI: <?php echo $_SESSION["npi"]; ?> </p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Nom: <?php echo $_SESSION["nom"]; ?></li>
                <li class="list-group-item">Prénom: <?php echo $_SESSION["prenoms"]; ?></li>
                <li class="list-group-item">Date de naissance: <?php echo $_SESSION["date_naissance"]; ?></li>
                <li class="list-group-item">Lieu de naissance: <?php echo $_SESSION["lieu_naissance"]; ?></li>
                <li class="list-group-item">Lieu de résidence: <?php echo $_SESSION["lieu_de_residence"]; ?></li>
            </ul>
            <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>


        </div>

        <!-- <div class="card-body">
    <a href="#" class="card-link">Card link</a>
    <a href="#" class="card-link">Another link</a>
  </div> -->
    </div>

</body>

</html>