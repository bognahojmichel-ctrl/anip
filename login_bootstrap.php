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
    <div class=" text-center ">
        <nav class="navbar navbar-expand-lg  mb-3 bg-primary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand" href="#">
                    <img src="logo_png/cropped-ANIP-Logo-HD-1.png" alt="logo.ANIP" width="200px" height="60px">
                </a>
                <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link text-white" aria-current="page" href="#">CENTRE DE VOTE</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#">RETROUVER MON NPI</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white"  href="#">VERIFIER UN DOCUMENT</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white"  href="#">SERVICE ET COÛTS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white"  href="#">MODIFIER MON NUMERO</a>
                        </li>
                    </ul>
                    <button type="button" class="btn bg-success btn-sm bg-opacity-25 text-white">ACCEDER A MON ESPACE</button>
                </div>
            </div>
        </nav>
        <div class="container card mt-3" style="width: 500px;">
            <form action="" method="POST">
                <img src="logo_png/pngtree-avatar-icon-profile-icon-member-login-vector-isolated-png-image_1978396.jpg"
                    class="rounded mx-auto d-block" alt="..." width="70px">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Veillez saisir votre NPI</label>
                    <input type="number" name="npi" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class=" d-md-flex justify-content-md-end mb-3">
                    <button class="btn  bg-warning text-white" name="button" type="submit">Valider &gt;</button>
                </div>
            </form>
        </div>

    </div>


</body>

</html>

<?php
session_start();
$connex = new PDO ("mysql:host=localhost;dbname=anip","root",""); 

if(isset($_POST["button"])){
    $npi = $_POST["npi"];
    $query=$connex->prepare("SELECT * FROM personnes WHERE npi = ?");
    $query->execute([$npi]);
    $personne = $query->fetch();
    if($query->rowCount()>0){
        $_SESSION["npi"]=$personne["npi"];
        $_SESSION["nom"]=$personne["nom"];
        $_SESSION["prenoms"]=$personne["prenoms"];
        $_SESSION["date_naissance"]=$personne["date_naissance"];
        $_SESSION["lieu_naissance"]=$personne["lieu_naissance"];
        $_SESSION["lieu_de_residence"]=$personne["lieu_de_residence"];

        header("location:mon_espace.php");
    }
    else{
        echo "NPI incorrect";
    }
}




?>