<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sport olympiques</title>
	<style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #2980b9;
            color: white;
            font-size: 1.1em;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
	<div class="container">
		<h1>Bienvenue aux Jeux Olympiques</h1>
		<table>
			<tr>
				<th>Sport</th>
				<th>Discipline</th>
				<th>Nombre d'épreuves</th>
			</tr>
			<?php
				$sports = [
					[
						"sport" => "Athlétisme",
						"discipline" => "100m, 200m, Marathon, Saut en longueur",
						"epreuves" => 47
					],
					[
						"sport" => "Nage",
						"discipline" => "100m nage libre, 200m papillon, Relais 4x100m",
						"epreuves" => 35
					],
					[
						"sport" => "Gymnastique",
						"discipline" => "Barres asymétriques, Sol, Cheval d'arçons",
						"epreuves" => 18
					],
					[
						"sport" => "Cyclisme",
						"discipline" => "Course sur route, VTT, Piste",
						"epreuves" => 22
					]
				];
				foreach ($sports as $sport) {
					echo "<tr>";
					echo "<td>" . $sport['sport'] . "</td>";
					echo "<td>" . $sport['discipline'] . "</td>";
					echo "<td>" . $sport['epreuves'] . "</td>";
					echo "</tr>";
				}
			?>
		</table>
	</div>
</body>
</html>