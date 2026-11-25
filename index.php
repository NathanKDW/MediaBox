<!doctype html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<title>Titre de la page</title>
		<link rel="stylesheet" href="style/style.css">
	</head>
	<body>
	
		<header>
			<h1>mediabox</h1>
			<a href="ajouter.php">Ajouter</a>
		</header>
		<main>
<?php

include("includes/fonctions.php");

$ressources=lire();

foreach($ressources AS $res) {
	echo '<article>';
		echo '<h1><img class="icone" src="images/'.$res["type"].'.png">'.$res['titre'].'</h1>';
		echo '<p>'.$res['description'].'</p>';
		echo '<p>'.$res['mots-cles'].'</p>';
		$chemin=$res['type']=='document' ? $res['fichier'] : $res['url'];
		echo '<p>'.$res['date'].'</p>';
		echo "<footer>";
			echo '<a href="'.$chemin.'" target="_blank">Voir</a>';
			echo '<a href= "modifier.php?id='.$res['id'].'">Modifier</a>';
			echo '<a href= "supprimer.php?id='.$res['id'].'">Supprimer</a>';
		echo "</footer>";
	echo '</article>';
}

?>
		</main>
	</body>
</html>
