<?php

$i = 3;

// Sentencia con If-else
if ($i === 0) {
	echo "i es igual a 0";
} else if ($i === 1) {
	echo "i es igual a 1";
} else if ($i === 2) {
	echo "i es igual a 2";
} else {
	echo "i no es ni 0, ni 1, ni 2";
}

echo "<br>";

// Sentencia Switch
switch ($i) {
	case 0:
		echo "i es igual a 0";
		break;
	case 1:
		echo "i es igual a 1";
		break;
	case 2:
		echo "i es igual a 2";
		break;
	default:
		echo "i no es ni 0, ni 1, ni 2";
		break;
}

echo "<br>";

$dia = "Lunes";
switch ($dia) {
	case "Lunes"|"lunes":
		echo "Hoy es Lunes";
		break;
	case "Martes"|"martes":
		echo "Hoy es Martes";
		break;
	case "Miércoles"|"miércoles"|"Miercoles"|"miercoles":
		echo "Hoy es Miércoles";
		break;
	default:
		echo "No es ni Lunes, ni Martes, ni Miércoles";
		break;
}
