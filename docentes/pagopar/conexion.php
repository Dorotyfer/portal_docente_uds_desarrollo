<?php

function conectar_al_servidor(){

/*SERVIDOR,NOMBRE USUARIO,CONTRASEÑA USUARIO,NOMBRE DE LA BASE DE DATOS*/	
//$mysqli = new mysqli('localhost','root','','goodsysteminstituto');
$mysqli = new mysqli('216.246.112.72','peyhnbwj_uds_desarrollo','peyhnbwj_uds_desarrollo_pass','peyhnbwj_uds_desarrollo');
return  $mysqli;

}



?>