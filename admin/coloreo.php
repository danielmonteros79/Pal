<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> New Document </TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<script language=javascript> 
function alerta(dia){
	alert(dia);
}
function devuelveFecha(color,campo){ 
	
    //Se encarga de escribir en el formulario adecuado los valores seleccionados 
    //también debe cerrar la ventana del calendario
    var form_destino = 'formu'
   var campo_destino = campo 
    //meto el dia 
   eval ("opener.document." + form_destino + "." + campo_destino + ".value='#" + color + "'") 
    window.close() 
	
} 
</script> 
<link href="estilos/estilo.css" rel="stylesheet" type="text/css">
</HEAD>

<BODY>
<?
$metodo= "_" . $_SERVER['REQUEST_METHOD']; //Sacamos el metodo por el que se han enviado los datos
$campo=${$metodo}["campo"];
?>
<table border=0 cellspacing=0 cellpadding=0 width=100%><tr><td class=normal><form name=form1>Color: #<input type=text class='normal' name=define value='ffffff'>&nbsp;<a href='#' onclick='window.close()'><img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onclick='javascript:devuelveFecha(document.form1.define.value,"<?echo $campo;?>" )'><img src='imagenes/aceptar.gif' border=0></a></form></td></tr>

<?


/*$color="00;00;00";

$colores=split(";",$color);
$array_gamma= array("00","11","22","33","44","55","66","77","88","99","AA","BB","CC","DD","EE","FF");
//$array_gamma= array("00","22","44","66","88","AA","CC","FF");

for ($j=0;$j < 3;$j++){
echo "<tr><td><table border=0 cellspacing=0 cellpadding=0 width=100%>";
	for ($z=0;$z < count($array_gamma);$z++){
		echo "<tr>";
		for ($i=0;$i<count($array_gamma);$i++){
			$colores[$j]=$array_gamma[$i];
			if ($j == 0){
				$colores[1] = $array_gamma[$z];
				$colores[2] = $array_gamma[$z];
				$pinta=$colores[$j] . $colores[1] . $colores[2];
			}
			if ($j == 1){
				$colores[0] = $array_gamma[$z];
				$colores[2] = $array_gamma[$z];
				$pinta=$colores[0] . $colores[$j] . $colores[2];
			}
			if ($j == 2){
				$colores[0] = $array_gamma[$z];
				$colores[1] = $array_gamma[$z];
				$pinta=$colores[0] . $colores[1] . $colores[$j];
			}
			echo "<td width=10 height=5 bgcolor='#" . $pinta . "'><a href='#' onClick='document.form1.define.value=\"$pinta\"' class='paginado'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></td>";
		}
	echo "</tr>";
	}
echo "</table></td></tr>";
}
echo "</table>";
*/
echo "<tr><td><table border=1 cellspacing=0 cellpadding=0 width=100%>";
$array_primarios=array("#00ffff","#000000","#0000ff","#ff00ff","#808080","#008000","#00ff00","#800000","#000080","#808000","#800080","#ff0000","#c0c0c0","#008080","#fffff0","#ffff00","#ff8000","#5e5e5e","#ff00ff","#8000ff");


$salto=0;
	for ($i=0;$i<16777216;$i+=256){
		$numero=dechex($i);
		$conta=6 - strlen($numero);
		
		for ($j=0;$j<$conta;$j++){
			$ceros .= "0";
		}
		$numero="#" . $ceros . $numero;
		$numero_sin=str_replace("#","",$numero);
		
		$switch=0;
		for ($z=0;$z<count($array_primarios) && $switch == 0;$z++){
			if ($array_primarios[$z] == $numero){
				echo "<tr>";
				$switch=1;
				if ($i > 0){
					$positivo=0;
					for ($k=16;$k <= 240 && $positivo==0;$k+=16){
						$anterior=$i - $k;
						if ($anterior > 0){
						$numero_anterior=dechex($anterior);
						$conta=6 - strlen($numero_anterior);
						for ($t=0;$t<$conta;$t++){
							$ceros_anterior .= "0";
						}
						$numero_anterior="#" . $ceros_anterior . $numero_anterior;
						$numero_anterior_sin=str_replace("#","",$numero_anterior);
						echo "<td width=10 height=10 bgcolor='" . $numero_anterior . "'><a href='#' onClick='document.form1.define.value=\"$numero_anterior_sin\"' class='paginado'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></td>";
						$ceros_anterior="";
						}
						else{
							$positivo=1;
						}
					}
					echo "<td width=10 height=10 bgcolor='" . $numero . "'><a href='#' onClick='document.form1.define.value=\"$numero_sin\"' class='paginado'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></td></tr>";
				}
				echo "<tr><td width=10 height=10 bgcolor='" . $numero . "'><a href='#' onClick='document.form1.define.value=\"$numero_sin\"' class='paginado'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></td>";				
				if ($i < 16777216){
					$positivo=0;
					for ($k=16;$k <=240 && $positivo==0 ;$k+=16){
						$siguiente=$i + $k;
						if ($siguiente < 16777216){
						$numero_siguiente=dechex($siguiente);
						$conta=6 - strlen($numero_siguiente);
						for ($t=0;$t<$conta;$t++){
							$ceros_siguiente .= "0";
						}
						$numero_siguiente="#" . $ceros_siguiente . $numero_siguiente;
						$numero_siguiente_sin=str_replace("#","",$numero_siguiente);
						echo "<td width=10 height=10 bgcolor='" . $numero_siguiente . "'><a href='#' onClick='document.form1.define.value=\"$numero_siguiente_sin\"' class='paginado'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></td>";
						$ceros_siguiente="";
						}
						else{
							$positivo=1;
						}
					}
				}
				echo "</tr>";
			}
		}
		$ceros="";
	}
echo "</table></td></tr>";
echo "</table>";
?>

</BODY>
</HTML>
