<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<form name=formu enctype="multipart/form-data" method=post action='?pag=configuracion/forom2'>
<?
$f1=fopen("../includes/foro.php","r");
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
		echo "<tr><td class=normal>" . $titulo ."</td><td class=normal>";
		if ($valores[0] == '"ESTADO"'){
			echo "<select name=" . $valores[0] . " class='normal'><option value='Activado'";
			if ($valores[1] == 'Activado'){
				echo " selected";
			}
			echo ">Activado</option><option value='Cancelado'";
			if ($valores[1] == 'Cancelado'){
				echo " selected";
			}
			echo ">Cancelado</option></select></td></tr>";
		}
		else{
			echo "<select name=" . $valores[0] . " class='normal'><option value='publico'";
			if ($valores[1] == 'publico'){
				echo " selected";
			}
			echo ">Publico</option><option value='socios'";
			if ($valores[1] == 'socios'){
				echo " selected";
			}
			echo ">Socios Registrados</option></select></td></tr>";
		}
	}
}
?>
<tr><td colspan=2 align=center><a href='?pag=configuracion/configuracion'><img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onClick='document.formu.submit()'><img src='imagenes/aceptar.gif' border=0></a></form></td></tr></table>
