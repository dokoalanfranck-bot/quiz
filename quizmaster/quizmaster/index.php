<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Quiz Master</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

}

.box{

    width:500px;

    background:white;

    border-radius:20px;

    padding:40px;

    text-align:center;

    box-shadow:0 15px 40px rgba(0,0,0,.4);

    animation:zoom .8s;

}

@keyframes zoom{

from{

opacity:0;

transform:scale(.7);

}

to{

opacity:1;

transform:scale(1);

}

}

h1{

    font-size:50px;

    color:#2c3e50;

    margin-bottom:15px;

}

p{

    font-size:20px;

    color:#777;

    margin-bottom:35px;

}

input{

    width:100%;

    padding:15px;

    font-size:18px;

    border:2px solid #3498db;

    border-radius:10px;

    outline:none;

}

input:focus{

border-color:#2ecc71;

}

button{

    width:100%;

    padding:16px;

    margin-top:25px;

    font-size:20px;

    background:#3498db;

    color:white;

    border:none;

    border-radius:10px;

    cursor:pointer;

    transition:.3s;

}

button:hover{

    background:#2ecc71;

    transform:scale(1.03);

}

.footer{

    margin-top:25px;

    color:#888;

    font-size:14px;

}

</style>

</head>

<body>

<div class="box">

<h1>🎮 JEU DE QUIZ </h1>

<p>

Bienvenue dans l'aventure et bats ton meilleur score !

</p>

<form action="niveau.php" method="POST">

<input

type="text"

name="prenom"

placeholder="Entrez votre prénom"

required

>

<button>

🚀 Commençons l'avanture

</button>

</form>

<div class="footer">

Bonne chance ! 🍀

</div>

</div>

</body>

</html>