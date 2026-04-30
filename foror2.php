<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
echo "<tr><td>";
include ("includes/navegacion.php");
echo "</td><td align=right>";
echo "</td></tr><tr><td height=10></td></tr>";
?>

<?
	$idu=$_POST['idu'];
	$autor=trim(nl2br($_POST['autor']));
	$titulo=trim(nl2br($_POST['titulo']));
	$mensaje=nl2br($_POST['mensaje']);
	$fecha=date("Y-m-d H:i:s");

	//Hacemos la validación
	if ($autor != '' && $titulo != '' && $mensaje != ''){
		$consulta="INSERT INTO foro (autor,titulo,mensaje,fecha,identificador) VALUES ('" . $autor . "', '" . $titulo . "', '" . $mensaje . "', '" . $fecha . "', " . $idu .")";
		if ($resultado=mysql_query($consulta,$conex)){
			$escribo="Se ha insertado correctamente el mensaje";
			$consulta2="UPDATE foro set ult_respuesta = '" . $fecha . "', respuestas = respuestas + 1 where id=" . $idu;
			$resultado2=mysql_query($consulta2,$conex);
		}
		else{
			$valido='no';
			$escribo="No se ha podido insertar el mensaje, por favor intentelo de nuevo";		
		}
	}
	else{
		$valido='no';
		$escribo="Debes rellenar todos los campos, por favor vuelva a intentarlo";
	}
	echo "<tr><td class='normal'>" . $escribo ."</td></tr><tr><td>";
	if ($valido == 'no'){

		echo "<form name=formu method=post action='?pag=foror&idu=$idu'><input type=hidden name=autor value='" . $autor . "'><input type=hidden name=mensaje value='" . $mensaje . "'><input type=submit value='Atras'></form>";
	}
	else{
		echo "<a href='?pag=foro' class=normal><input type=button value='Aceptar'></a>";
	}
	echo "</td></tr></table>";

?>