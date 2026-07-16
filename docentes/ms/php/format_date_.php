<?php
function format_fecha_($date_,$f){
	$fecha_retunr="";
	$timestamp = strtotime($date_);
	$dia = date("d", $timestamp);
	$anho = date("Y", $timestamp);
	$mes = date("m", $timestamp);
	$mes=mes_letra_format($mes);
	if($f=="-"){
	$fecha_retunr=$dia." - ".$mes." - ".$anho;
	}
	return $fecha_retunr;
}
function format_hora_minuto($date_){
	$horaformat="";
	$timestamp = strtotime($date_);
	$hora = date("H", $timestamp);
	$minuto = date("i", $timestamp);
	$segundo = date("s", $timestamp);
	$horaformat=$hora.":".$minuto;
	return $horaformat;
}
function mes_letra_format($numero){
    switch ($numero)
    {
        case 12:
        {
            $numu = "Dic.";
            break;
        }
		case 11:
        {
            $numu = "Nov.";
            break;
        }
		case 10:
        {
            $numu = "Oct.";
            break;
        }
        case 9:
        {
            $numu = "Sept.";
            break;
        }
        case 8:
        {
            $numu = "Agos.";
            break;
        }       
        case 7:
        {
            $numu = "Jul.";
            break;
        }       
        case 6:
        {
            $numu = "Jun.";
            break;
        }       
        case 5:
        {
            $numu = "May.";
            break;
        }       
        case 4:
        {
            $numu = "Abr.";
            break;
        }       
        case 3:
        {
            $numu = "Marz.";
            break;
        }       
        case 2:
        {
            $numu = "Febr.";
            break;
        }       
        case 1:
        {
            $numu = "Ene.";
            break;
        }    
		     
    }
    return $numu;   
}

function mes_letra_($numero){
    switch ($numero)
    {
        case 12:
        {
            $numu = "Diciembre";
            break;
        }
		case 11:
        {
            $numu = "Noviembre";
            break;
        }
		case 10:
        {
            $numu = "Octubre";
            break;
        }
        case 9:
        {
            $numu = "Septiembre";
            break;
        }
        case 8:
        {
            $numu = "Agosto";
            break;
        }       
        case 7:
        {
            $numu = "Julio";
            break;
        }       
        case 6:
        {
            $numu = "Junio";
            break;
        }       
        case 5:
        {
            $numu = "Mayo";
            break;
        }       
        case 4:
        {
            $numu = "Abril";
            break;
        }       
        case 3:
        {
            $numu = "Marzo";
            break;
        }       
        case 2:
        {
            $numu = "Febrero";
            break;
        }       
        case 1:
        {
            $numu = "Enero";
            break;
        }    
		     
    }
    return $numu;   
}


?>