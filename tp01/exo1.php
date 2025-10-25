<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Average Calculator</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<h2>Average Calculator</h2>
	<div class="container">
		<form method="POST" action="">
			<label for="number1">Enter number 1:</label>
			<input id="number1" name="number1" type="number" required>

			<label for="number2">Enter number 2:</label>
			<input id="number2" name="number2" type="number" required>

			<label for="number3">Enter number 3:</label>
			<input id="number3" name="number3" type="number" required>

			<button type="submit">Calculate Average</button>
		</form>

		<?php
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			$num1 = $_POST['number1'];
			$num2 = $_POST['number2'];
			$num3 = $_POST['number3'];
			$moy = ($num1 + $num2 + $num3) / 3;

			echo "<div class='result'>";
			echo "<p>Number 1: <strong>$num1</strong></p>";
			echo "<p>Number 2: <strong>$num2</strong></p>";
			echo "<p>Number 3: <strong>$num3</strong></p>";
			echo "<p>Average: <strong>" . round($moy, 2) . "</strong></p>";
			echo "</div>";
		}
		?>
	</div>
</body>

</html>