<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

/* Sécurité : si pas de prénom */
if (!isset($_SESSION["prenom"])) {
    header("Location: index.php");
    exit();
}

/* INITIALISATION DU QUIZ (première entrée) */
if (!isset($_SESSION["questions"]) || !isset($_SESSION["numero"])) {

    if (isset($_POST["niveau"])) {

        $_SESSION["niveau"] = $_POST["niveau"];

        require "questions/" . $_SESSION["niveau"] . ".php";

        shuffle($questions);

        $_SESSION["questions"] = $questions;
        $_SESSION["numero"] = 0;
        $_SESSION["score"] = 0;

    } else {
        header("Location: index.php");
        exit();
    }
}

/* Chargement des questions */
if (isset($_POST["niveau"])) {

    $_SESSION["niveau"] = $_POST["niveau"];

    require "questions/" . $_SESSION["niveau"] . ".php";

    shuffle($questions);

    $_SESSION["questions"] = $questions;
    $_SESSION["numero"] = 0;
    $_SESSION["score"] = 0;
}

/* Vérification de la réponse */

if (isset($_POST["reponse"])) {

    $question = $_SESSION["questions"][$_SESSION["numero"]];

    $bonne = strtolower(trim($question["bonne"]));
    $reponse = strtolower(trim($_POST["reponse"]));

    if ($bonne == $reponse) {

        $_SESSION["score"] += $question["points"];

    }

    $_SESSION["numero"]++;

}

/* Temps écoulé */

if (isset($_POST["timeout"])) {

    $_SESSION["numero"]++;

}

/* Fin du quiz */

if ($_SESSION["numero"] >= count($_SESSION["questions"])) {

    header("Location: resultat.php");
    exit();

}

$question = $_SESSION["questions"][$_SESSION["numero"]];

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Quiz Master</title>
<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="box">

<h2>

👋 Bonjour
<strong><?php echo htmlspecialchars($_SESSION["prenom"]); ?></strong>

</h2>

<h3>

⭐ Score : <?php echo $_SESSION["score"]; ?>

</h3>

<h3>

🎯 À vous de jouer !

</h3>

<div class="timer">

<span id="temps">

<?php echo $question["temps"]; ?>

</span>

</div>

<hr>

<h2>

<?php echo $question["question"]; ?>

</h2>

<form method="post" id="quizForm">

<?php

if($question["type"]=="texte"){

?>

<input
type="text"
name="reponse"
placeholder="Votre réponse..."
autocomplete="off">

<?php

}else{

foreach($question["reponses"] as $rep){

?>

<label>

<input
type="radio"
name="reponse"
value="<?php echo htmlspecialchars($rep); ?>">

<?php echo htmlspecialchars($rep); ?>

</label>

<?php

}

}

?>

<br><br>

<button type="submit">

✅ Valider

</button>

</form>

</div>

<script>

let temps = <?php echo $question["temps"]; ?>;

const compteur = document.getElementById("temps");

const formulaire = document.getElementById("quizForm");

const chrono = setInterval(function(){

    temps--;

    compteur.innerHTML = temps;

    if(temps <= 0){

        clearInterval(chrono);

        let timeout = document.createElement("input");

        timeout.type = "hidden";

        timeout.name = "timeout";

        timeout.value = "1";

        formulaire.appendChild(timeout);

        formulaire.submit();

    }

},1000);

</script>

</body>

</html>