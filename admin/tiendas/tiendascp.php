<?
include ("includes/configure.php");
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>

<form name=formu enctype="multipart/form-data" method=post action='?pag=tiendas/tiendascpm2'>
<?
$mp=$_GET['mp'];

	$consulta="SELECT * from modulos_pago where id= " . $mp;
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	
	//Recojo los valores actuales del archivo global.php
	
	include ("../includes/pago/" . $fila[2]);

	$nombres= split(';', NAMES_MP);
	$campos=split(';', CAMPOS_MP);
	$valores=split(';', VALORES_MP);

	for ($i=0;$i<count($nombres);$i++){
		if ($nombres[$i] != ''){
			echo "<tr><td class='normal'>" . $nombres[$i] . "</td><td class='normal'><input type=text name='" . $campos[$i] . "' value='" . $valores[$i]  . "' class='normal'></td></tr>";
		}
	}
	echo "<tr><td class='normal'>Enlace</td><td class='normal'><input type=text name='enlace' value='" . ENLACE . "'></td></tr>";

?>
<tr><td height=10></td></tr>
<?echo "<input type=hidden name='archivo' value='" . $fila[2] . "'>"; ?>
<tr><td colspan=2 align=center><a href='?pag=tiendas/tiendasc'><img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onClick='document.formu.submit()'><img src='imagenes/aceptar.gif' border=0></a></form></td></tr>


</table>
