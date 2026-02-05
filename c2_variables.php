<?php
	$variable1 = "Hola";
	$variable2 = "Mundo";
	
	echo $variable1 . " " . $variable2;
	
	// $4 = "Esto no es válido"; // Las variables no pueden comenzar con un número
	$_variable_valida = "Esto es válido"; // Las variables pueden comenzar con un guion bajo
	
	$cadena = "Soy una cadena de texto";
	echo "\nTipo de \$cadena: " . gettype($cadena);
	$numero = 42;
	echo "\nTipo de \$numero: " . gettype($numero);
	$flotante = 3.14;
	echo "\nTipo de \$flotante: " . gettype($flotante);
	$booleano = true;
	echo "\nTipo de \$booleano: " . gettype($booleano);
	$caracter ='A';
	echo "\nTipo de \$caracter: " . gettype($caracter);
	
	
	// Tipos de variables en PhP
	// String, int, double, float, boolean, char
?>