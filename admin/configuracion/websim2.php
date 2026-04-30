<?
include ('includes/configure.php');

	//Primero recojo los valores
	$texto = $_POST['texto'];
	//$texto = str_replace("<br />","",$textos);
	//$texto = nl2br($texto);
	
	$ruta= "../includes/inicio.php";

	$f1=fopen($ruta,"w");
	fwrite($f1,$texto);
	fclose($f1);
?>
<table border=0 cellspacing=5 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<tr><td class='normal'>Se ha modificado la página de inicio correctamente.</td></tr>
<?
echo "<tr><td height=10></td></tr><tr><td align=center><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_web . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
?>
