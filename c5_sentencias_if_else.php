<?php

// Sentencias If, Else If y Else 

$manzana = true;
$durazno = false;
$guayaba = true;


// Si manzana es igual que durazno entonces
// De lo contrario si durazno es igual a guayaba entonces
// De lo contrario...

if ($manzana == $durazno) {
	echo "Verdadero primer if";
} else if ($durazno == $guayaba) {
	echo "Verdadero segundo if";
} else {
	echo "Entro en el else";
}

echo "<br>";

$edad_usuario = 22;
$edadDefault = 18;

if ($edad_usuario >= $edadDefault) {
	echo "Eres mayor de edad => accede al primer if";
} else {
	echo "Eres menor de edad => Accede al segundo if";
}
