<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Bachelier Result</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	
	<div class="container">
		<h2>Résultat du Bachelier</h2>
		<form method="post" action="">
			<label for="note">Your Note:</label>
			<input type="number" id="note" name="note" required><br>
			<button type="submit">Vérifier le résultat</button>
		</form>
		<?php
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if (isset($_POST["note"]) && $_POST["note"] <= 20 && $_POST["note"] >= 0) {
				$note = $_POST["note"];
				if ($note >= 10 && $note <= 12) {
					echo "<div class='result'>Pas de mention</div>";
				} elseif ($note > 12 && $note <= 14) {
					echo "<div class='result'>Assez bien</div>";
				} elseif ($note > 14 && $note <= 16) {
					echo "<div class='result'>Bien</div>";
				} elseif ($note > 16) {
					echo "<div class='result'>Mention Très Bien</div>";
				} else {
					echo "<div class='result'>Vous avez échoué.</div>";
				}
			} else {
				echo "<div class='result'>Veuillez entrer une note valide entre 0 et 20.</div>";
			}
		}
		?>
	</div>

</body>

</html>