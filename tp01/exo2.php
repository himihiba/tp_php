<!-- exo about correcting code -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exercice 5</title>
</head>
<body>
<?php
/* Ceci est un commentaire */
$a = 10;
$b = $a - /* soustraction */ 3;
echo "la valeur de a = $a";
$resultat = $a + $b;
echo "<br> Le Résultat de a + b = $resultat";
?>
<p>Ok la valeur initial de a est 10 mais je ne connais pas encore la valeur de b !</p>
<?php
echo "la valeur de b = $b";
echo "<h3>" . "C'est " . "la fin" . " de l'exercice" . "</h3>";
?>
</body>
</html>
