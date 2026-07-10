<?php
session_start();

if(!isset($_SESSION["score"]))
{
    header("Location:index.php");
    exit();
}

$score = $_SESSION["score"];

$total = 0;

foreach($_SESSION["questions"] as $q)
{
    $total += $q["points"];
}

$pourcentage = round(($score/$total)*100);

/* =======================
   CLASSEMENT (FICHIER)
======================= */

$fichier = "scores/classement.txt";

// créer le dossier si besoin
if(!is_dir("scores")){
    mkdir("scores");
}

// créer fichier si besoin
if(!file_exists($fichier)){
    file_put_contents($fichier, "");
}

// ajouter score actuel
$ligne = $_SESSION["prenom"] . "|" . $score . PHP_EOL;
file_put_contents($fichier, $ligne, FILE_APPEND);

// lire fichier
$joueurs = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$classement = [];

foreach($joueurs as $joueur){

    $infos = explode("|", $joueur);

    if(count($infos) == 2){

        $classement[] = [
            "prenom" => $infos[0],
            "score" => (int)$infos[1]
        ];

    }
}

// trier classement
usort($classement, function($a,$b){
    return $b["score"] - $a["score"];
});

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Résultat</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#3a7bd5,#00d2ff);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.carte{
    width:650px;
    background:white;
    border-radius:20px;
    padding:40px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,.3);
}

h1{
    color:#2c3e50;
    font-size:40px;
}

.score{
    font-size:70px;
    color:#e74c3c;
    font-weight:bold;
    margin:20px 0;
}

.barre{
    width:100%;
    height:25px;
    background:#ddd;
    border-radius:20px;
    overflow:hidden;
    margin:25px 0;
}

.remplissage{
    height:100%;
    background:linear-gradient(to right,#2ecc71,#27ae60);
    width:<?php echo $pourcentage; ?>%;
}

button{
    padding:15px 35px;
    font-size:18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    background:#3498db;
    color:white;
    transition:.3s;
}

button:hover{
    background:#2980b9;
    transform:scale(1.05);
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th{
    background:#3498db;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f5f5f5;
}

</style>

</head>

<body>

<div class="carte">

<h1>🏆 QUIZ TERMINÉ</h1>

<h2>
Bravo <?php echo htmlspecialchars($_SESSION["prenom"]); ?> 🎉
</h2>

<div class="score">
<?php echo $score; ?> / <?php echo $total; ?>
</div>

<div class="barre">
    <div class="remplissage"></div>
</div>

<h2>
<?php
if($pourcentage == 100){
    echo "🥇 Excellent !";
}
elseif($pourcentage >= 80){
    echo "🥈 Très bon travail !";
}
elseif($pourcentage >= 60){
    echo "🥉 Bien joué !";
}
else{
    echo "😊 Continue à t'entraîner !";
}
?>
</h2>

<hr>

<h2>🏆 Classement</h2>

<table>

<tr>
<th>Rang</th>
<th>Joueur</th>
<th>Score</th>
</tr>

<?php
$rang = 1;

foreach(array_slice($classement,0,05) as $joueur){
?>

<tr>
<td><?php echo $rang++; ?></td>
<td><?php echo htmlspecialchars($joueur["prenom"]); ?></td>
<td><?php echo $joueur["score"]; ?></td>
</tr>

<?php } ?>

</table>

<br>

<a href="index.php">
<button>🔄 Rejouer</button>
</a>

</div>

</body>
</html>