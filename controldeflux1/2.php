<?php
// Demanar tres números a l'usuari
echo "Introdueix el primer número: ";
$num1 = readline();

echo "Introdueix el segon número: ";
$num2 = readline();

echo "Introdueix el tercer número: ";
$num3 = readline();

// Trobar el número més gran
$max_num = max($num1, $num2, $num3);

// Mostrar el número més gran
echo "El número més gran és: " . $max_num . "\n";
?>