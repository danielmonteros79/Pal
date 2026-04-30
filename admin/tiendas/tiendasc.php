<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?

?>
<form name=formu enctype="multipart/form-data" method=post action='?pag=tiendas/tiendascm2'>
<?
$act=$_GET['act'];
if ($act != ''){
	$consulta_prev="SELECT * from modulos_pago where id= " . $act;
	$resultado_prev=mysql_query($consulta_prev,$conex);
	$fila_prev=mysql_fetch_row($resultado_prev);
	if ($fila_prev[3] == 'Activo'){
		$consulta2="UPDATE modulos_pago set estado='Desactivado' where id=" . $act;
		
	}
	else{
		$consulta2="UPDATE modulos_pago set estado='Activo' where id=" . $act;	
	}
	$resultado2=mysql_query($consulta2,$conex);
}
	//Recojo los valores actuales del archivo global.php
	$f1=fopen("../includes/carro.php","r");
	$i=0;
		while (!feof($f1)) {
			$array_datos[] = fgets($f1, 1024);
		
		}
	fclose($f1);

	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if ($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores=split(",",$array_datos2[$i]);
			$titulo=str_replace("_"," de ",$valores[0]);
			$lon=strlen($titulo);
			$fin=$lon -2;
			$titulo=substr($titulo,1,$fin);
			$titulo=formateanombre($titulo,'');
			
			$valores[1]=substr($valores[1],1,strlen($valores[1]) - 2);
			echo "<tr><td class='normal'>" . $titulo . "</td><td>";
			
			if ($valores[0] == '"ESTADO"'){
				echo "<select name=$valores[0]><option value='Activado'";
				if ($valores[1] == "Activado"){
					echo " selected";
				}
				echo ">Activado</option><option value='Cancelado'";
				if ($valores[1] == "Cancelado"){
					echo " selected";
				}
				echo ">Cancelado</option></select>";
			}
			else{
				if ($valores[0] == '"PRECIOS"'){
					echo "<select name=$valores[0]><option value='Visibles'";
					if ($valores[1] == "Visibles"){
						echo " selected";
					}
					echo ">Visibles</option><option value='Ocultos'";
					if ($valores[1] == "Ocultos"){
						echo " selected";
					}
					echo ">Ocultos</option></select>";
				}
				else{
					echo "<input type=text name=$valores[0] value='" . $valores[1] . "' class='normal'>";
				}
			}
			echo "</td></tr>";
		}
	}

?>
<tr><td height=10></td></tr>
<tr><td colspan=2 align=center><a href='?pag=tiendas/tiendas'><img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onClick='document.formu.submit()'><img src='imagenes/aceptar.gif' border=0></a></form></td></tr>
<?
echo "<tr><td height=10></td></tr><tr><td class='normal' align=center bgcolor='#99BDD9' colspan=2>MODULOS DE PAGO</td></tr><tr><td height=10></td></tr>";

$consulta=consulta('modulos_pago','SELECT','','','','nombre','ASC');
$resultado=mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	echo "<tr><td class='normal'><img src='" . DIR_IMAGENES . "/" . IMAGEN_BOTON . "' border=0>&nbsp;<a href='?pag=tiendas/tiendascp&mp=$fila[0]' class='normal'>"  . $fila[1] . "</a></td><td class='normal'><a href='?pag=tiendas/tiendasc&act=$fila[0]' class='normal'>" . $fila[3] ."</a></td></tr>";
}
mysql_free_result($resultado);
?>

</form></table>
