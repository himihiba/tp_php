<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pair-Impaire</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<div class="container">
		<h2>Pair-Impaire</h2>
		<form method="post" action="">
			<label for="number">Entrez un nombre entier :</label>
			<input type="number" id="number" name="number" required>
			<button type="submit">Vérifier</button>
		</form>
		<?php
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			$number = $_POST["number"];
			if ($number % 2 == 0) {
				echo "<div class='result'>Le nombre $number est Pair.</div>";
			} else {
				echo "<div class='result'>Le nombre $number est Impaire.</div>";
			}
		}
		?>
	</div>
</body>

</html>