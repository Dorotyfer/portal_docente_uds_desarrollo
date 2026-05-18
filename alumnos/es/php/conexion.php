<?php

function conectar_al_servidor(){

/*SERVIDOR,NOMBRE USUARIO,CONTRASEÑA USUARIO,NOMBRE DE LA BASE DE DATOS*/	
$mysqli = new mysqli('localhost','root','','chekuerai2');
return  $mysqli;

}



?>