<?php
session_start();

if(isset($_POST["prenom"]))
{
    $_SESSION["prenom"] = trim($_POST["prenom"]);
}

if(!isset($_SESSION["prenom"]))
{
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Choisir un niveau</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    background:linear-gradient(135deg,#141e30,#243b55);

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

}

.box{

    width:600px;

    background:white;

    border-radius:20px;

    padding:40px;

    text-align:center;

    box-shadow:0 15px 40px rgba(0,0,0,.4);

    animation:apparition .8s;

}

@keyframes apparition{

from{

opacity:0;

transform:translateY(-30px);

}

to{

opacity:1;

transform:translateY(0);

}

}

h1{

    color:#2c3e50;

    margin-bottom:10px;

}

h2{

    color:#555;

    margin-bottom:30px;

}

.bouton{

    display:block;

    width:100%;

    padding:18px;

    margin:15px 0;

    font-size:20px;

    color:white;

    border:none;

    border-radius:12px;

    cursor:pointer;

    transition:.3s;

}

.facile{

    background:#2ecc71;

}

.facile:hover{

    background:#27ae60;

    transform:scale(1.03);

}

.moyen{

    background:#f39c12;

}

.moyen:hover{

    background:#d68910;

    transform:scale(1.03);

}

.difficile{

    background:#e74c3c;

}

.difficile:hover{

    background:#c0392b;

    transform:scale(1.03);

}

.info{

    margin-bottom:25px;

    font-size:18px;

    color:#666;

}

</style>

</head>

<body>

<div class="box">

<h1>🎮 QUIZ MASTER</h1>

<h2>

Bienvenue

<strong><?php echo htmlspecialchars($_SESSION["prenom"]); ?></strong>

👋

</h2>

<p class="info">

Choisissez le niveau qui vous convient.

</p>

<form action="quiz.php" method="POST">

<button

class="bouton facile"

name="niveau"

value="facile">

🟢 Niveau Facile

</button>

<button

class="bouton moyen"

name="niveau"

value="moyen">

🟡 Niveau Moyen

</button>

<button

class="bouton difficile"

name="niveau"

value="difficile">

🔴 Niveau Difficile

</button>

</form>

</div>

</body>

</html>