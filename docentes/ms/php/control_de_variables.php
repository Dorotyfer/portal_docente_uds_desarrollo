<?php
function preparar_variables($datos){
	$patrones = [
    "/‘/",            // comilla rara
    "/;/",            // punto y coma
    "/\"/",           // comillas dobles
    "/\b(?i)and\b/",  // palabra and (may/min)
    "/\b(?i)or\b/",   // palabra or (may/min)
    "/=/",            // signo igual
    "/!=/",           // distinto
    "/\|\|/",         // operador lógico OR
    "/&&/"            // operador lógico AND
];
$datos = preg_replace($patrones, "", $datos);
	$datos = securitymax($datos);
	return $datos;
}
function securitymax($valores) {
	$valores = htmlspecialchars(trim(addslashes(stripslashes(strip_tags($valores)))));
	$valores = str_replace(chr(160),'',$valores);
	return $valores;
}

?>