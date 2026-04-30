<?
	include ("includes/configure.php");
?>
<table border=0 cellspacing=0 cellpadding=0 width=100%>
<?
//Saco los valores de los iconos
$array_iconos=split(";",LISTADO_ICONOS);
$array_enlaces=split(";",LISTADO_ENLACES);

$colspan= count($array_iconos) / 2;
/* p($array_iconos,$array_enlaces);
p($array_enlaces); */
echo "<tr><td colspan=" . $colspan . " height=20></td></tr>";
$cont=0;
for ($i=0;$i< count($array_iconos);$i++){
	if ($cont == 0){
		echo "<tr>";
	}
	if ($cont < 3){
		echo "<td align=center><a href='?pag=" . DIRECTORIO . "/" . $array_enlaces[$i] . "'><img src='" . DIR_IMAGENES . "/" . $array_iconos[$i] . "' border=0></a></td>";
		$cont ++;
	}
	if ($cont > 2){
		echo "</tr><tr><td colspan=" . $colspan . " height=20></td></tr>";
		$cont=0;
	}
}
if ($cont != 0){
	echo "</tr>";
}
?>
</table>

	