<?php
function quitarseparadormiles($nro){
	$nro=str_replace('.','',$nro);
	$nro=str_replace(',','.',$nro);
	return $nro;
}
function quitarseparadorcomas($nro){
	$nro=str_replace(',','.',$nro);
	return $nro;
}
?>