<?
/************************************
* Comprobación de la activacion de la
* cesta de la compra en archivo de 
* configuración includes/carro.php
************************************/
$idu=$_GET['idu'];
$idub=$_GET['idub'];
$f1=fopen("includes/carro.php","r");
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
		if ($valores_f[0] == '"ESTADO"'){
			$comprar=$valores_f[1];
		}
	}
}

if ($comprar == 'Activado'){
	if (!isset($_SESSION['valor2'])){
		echo "<script language=javascript>document.location.href='?pag=login&access=carro@idu=$idu';</script>";
	}
	else{
		//El usuario ya se ha logueado, con lo cual introducimos el producto en la tabla cesta si es lo que se ha querido hacer
		if ($idu != ''){
			$consulta="INSERT INTO cesta (sesion,id_producto,id_socio) VALUES ('" . $_SESSION['valor2'] . "', " . $idu . ", " . $_SESSION['id2'] . ")";
			$resultado=mysql_query($consulta,$conex);
		}
		//borramos el producto seleccionado
		if ($idub != ''){
			$consulta="DELETE FROM cesta where id = " . $idub;
			$resultado=mysql_query($consulta,$conex);
		}
		//$ruta_configuracion="../includes/configure_general.php";
		//Mostramos los productos de la cesta 

		/*********************************
		* Genero mi documento xml y lo
		* parseo y luego lo elimino
		*********************************/
		$documento= genera_XML($idu,'cesta','carro.php');
		parsear_XML($documento);
		eliminar_XML($documento);

		/****************************************
		* Recojo los datos guardados en los
		* arrays (variables[] ->nombres etiquetas
		*		  valores[] -> valores etiquetas
		****************************************/
		$numero = count($valores);
		//echo $numero;
		$limit=0;
		$imagenhay=0;
		$i=0;
		$cont=0;
		while ($i<$numero){
			
			//echo $variables[$i] . "--->" . $valores[$i] . "<br>";
				if ($variables[$i] == "idu"){
					$registro_enlace="?pag=carro&idub=" . $valores[$i];
				}
				if ($variables[$i] == "nombre"){
					$registro_nombre .= traduce($valores[$i]);
				}
				if ($variables[$i] == "referencia"){
					$registro_referencia .= $valores[$i];
				}
				if ($variables[$i] == "imagen1"){
					$registro_imagen = $valores[$i];
					$imagenhay=1;
				}
				if ($variables[$i] == "precio"){
					$registro_precio=$valores[$i];
					$registro_total += $valores[$i];
					$limit=1;
				}
				
				if ($limit == 1){
					$array_resultados[]="<tr><td class='listador'><img src='" . DIR_IMAGENES . "/";
						
					if ($imagenhay == 1){
						$array_resultados[] .= $registro_imagen;
					}
					else{
						$array_resultados[] .= IMAGEN_DEFECTO;
					}
					if ($precios_act == 'Visibles'){
						$precios_texto= "<td class='listador'>" . $registro_precio . " €</td>";
					}
					else{
						$precios_texto="";
					}

					$array_resultados[] .= "' width=50 border=0></td><td class='listador'>" . $registro_nombre . "</td><td class='listador'>REF: " . $registro_referencia . "</td>". $precios_texto ."<td><a href='" . $registro_enlace . "'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B . "' border=0></a></tr><tr><td height=5></td></tr>";
					$registro_referencia='';
					$registro_nombre='';
					$imagenhay=0;
				}
				$limit=0;
		$i++;
		}
	
	}

	?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
echo "<tr><td>";
include ("includes/navegacion.php");
echo "</td><td align=right></td>";

echo "</tr><tr><td height=10></td></tr>";
?>

<!--busqueda-->
<?
//<img src='images/nuevo_foro.gif' border=0>
if ($idu != ''){
	$enlace="productos_amplia&idu=".$idu;
}
else{
	$enlace="inicio";
}
echo "<tr><td class='titulo'>Cesta de la compra</td><td class='normal' align=right><input type=button onClick='continua(\"" . $enlace ."\")' value='Seguir Comprando'></td></tr><tr><td height=10></td></tr><tr><td colspan=2><table border=0 cellspacing=0 cellpadding=0 width=100%>";


$salto=0;

if ($numero > 0){
	for ($i=0;$i < count($array_resultados);$i++){
		echo $array_resultados[$i];
	}
	if ($precios_act == 'Visibles'){
		$precios_texto= "<td class='listador'>Total: " . $registro_total . " €</td>";
	}
	else{
		$precios_texto="";
	}
	echo "<tr><td></td><td></td><td></td>". $precios_texto ."<td class='normal'><input type=button onClick='continua(\"pedido\")' value='Realizar Pedido'></tr>";

}
else{
	echo "<tr><td class=normal>Tu cesta de la compra esta vacía";
	echo "</td></tr>";
}

echo "</table>";
?>


	<?
}
else{
	echo "<script language=javascript>document.location.href='?pag='</script>";
}

?>