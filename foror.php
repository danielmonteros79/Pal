<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
$idu=$_GET['idu'];
/************************************
* Comprobación de la disponibilidad
* de acceso al foro según el archivo
* de configuración includes/foro.php
************************************/

$f1=fopen("includes/foro.php","r");
while (!feof($f1)) {
	$array_datos[] = fgets($f1, 1024);
}
fclose($f1);


for ($i=0;$i < count($array_datos);$i++){
	$lon=strlen($array_datos[$i]);
	$fin=$lon - 12;
	if ($fin > 0){
		$array_datos2[$i]=substr($array_datos[$i],8,$fin);
		$valores_f=split(",",$array_datos2[$i]);
		//$titulo=str_replace("_"," de ",$valores[0]);
		//$lon=strlen($titulo);
		//$fin=$lon -2;
		$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
		if ($valores_f[0] == '"RESPONDER"'){
			$acceso=$valores_f[1];
		}
	}
}
$autor = $_SESSION['nombre2'];
if ($acceso == 'socios'){
	//echo $_SESSION['valor'];
	//echo $_SESSION['id'];
	if (!isset($_SESSION['valor2'])){
		echo "<script language=javascript>document.location.href='?pag=login&access=foror@idu=$idu';</script>";
		//echo "ok";
	}
	else{
		$acceso = 'publico';
	}
}
//***********************************

//$autor=$_POST['autor'];
//$titulo=$_POST['titulo'];
$mensaje=$_POST['mensaje'];

$consulta_previa="SELECT * from foro where id=" . $idu;
$resultado_previa=mysql_query($consulta_previa,$conex);
$fila_previa=mysql_fetch_row($resultado_previa);

$titulo=$fila_previa[2];
$respuestas=$fila_previa[5];

mysql_free_result($resultado_previa);

echo "<tr><td>";
include ("includes/navegacion.php");
echo "</td><td align=right>";
echo "</td></tr><tr><td height=10></td></tr>";
?>

<!--busqueda-->
<?
//<img src='images/nuevo_foro.gif' border=0>
echo "<tr><td class='titulo' colspan=2>Titulo: RE: " . $titulo . "</td></tr><tr><td height=10></td></tr>";



echo "<form name=formu method=post action='?pag=foror2'><tr><td class='normal' valign=top>Autor: </td><td><input type=text name='autor' class='normal'";
	if ($autor != ''){
		echo " value='" . $autor . "' readonly";
	}
	echo "></td></tr>";
	/*echo "<tr><td class='normal' valign=top>Titulo: </td><td><input type=text name='titulo' class='normal'";
	if ($titulo != ''){
		echo " value='" . $titulo . "'";
	}
	echo "></td></tr>";
	*/
	echo "<tr><td class='normal' valign=top>Mensaje: </td><td class='normal'><textarea name='mensaje' cols=30 rows=15>";
	if ($mensaje != ''){
		echo $mensaje;
	}
	echo "</textarea></td></tr>";
	echo "<tr><td colspan=2 align=right><input type='submit' value='Aceptar'></td></tr><input type=hidden name=titulo value='Re: " . $titulo ."'><input type=hidden name=idu value=$idu></form>";


echo "</table>";
?>