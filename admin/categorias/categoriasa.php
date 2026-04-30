<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	

?>

<table border=0 cellspacing=3 cellpadding=0 width='821px'></form><form name=formu enctype="multipart/form-data" method=post action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."a2"; ?>'>
<tr><td colspan='2' height='5px'></td></tr>
<?
//Recojo los datos si es que estoy de vuelta
$a=$HTTP_POST_VARS;
	$t=0;
		foreach($a as $k => $v) {
			$array_nombres[$t]=$k;
			$array_valores[$t]=trim($v);
			
			$t++;

		}
//Dibujo la primera parte del formulario
	$campos=split(';', CAMPOS);
	$names=split(';', NAMES);
	$types=split(';', TYPES);
	$validaciones=split(';', VALIDACIONES);
	$numero=count($campos);
	$salto=0;
	for ($i=0;$i<$numero;$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class='listador' valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}

			echo $campos[$i] . "</td><td class='listador' valign=top>";
			$pasado=0;
			for ($z=0;$z<$t && $pasado == 0;$z++){
				if($names[$i] == $array_nombres[$z]){
					$pasado=1;
				}
				else{
					$pasado=0;
				}
			}
			if ($pasado == 1){
				$caja=dibuja($names[$i],$types[$i],$array_valores[$z-1]);
			}
			else{
				$caja=dibuja($names[$i],$types[$i],'');
			}

			echo "$caja";
			
			if (substr($caja,1,6) == "select"){	
					if ($names[$i] == "id_apartado"){
						$consulta=consulta('apartados', 'SELECT', '', '', '', 'nombre', 'ASC');
						$linea=1;
					}
					if ($names[$i] == "imagen"){
						$consulta=consulta('iconos', 'SELECT', '', '', '', 'nombre', 'ASC');
						$linea=1;
					}
					if ($names[$i] == "id_hosting"){
						$consulta=consulta('hosting','SELECT','','','','nombre', 'ASC');
						$linea=1;
					}
					$resultado=mysql_query($consulta, $conex);
					if ($names[$i] == 'id_apartado'){
						$numerate=mysql_num_rows($resultado);
					}
					while ($fila=mysql_fetch_row($resultado)){
							echo "<option ";
							if ($names[$i] == "imagen"){
								echo "value=$fila[0]><img src='../images/" . $fila[2] . "' width=25>" .$fila[$linea] . "</option>";
							}
							else{
								echo "value=$fila[0]>" .$fila[$linea] . "</option>";
							}
					}
			echo "</select>";
			}
		echo "</td>";
		$salto++;
		}
		if ($salto > 1){
			echo "</tr>";
			$salto=0;
		}
	}
	//Ahora dibujo la segunda parte del formulario
	
	//Hago la consulta para sacar las propiedades según el tipo de contrato
	
if ($numerate > 0){
	echo "<tr><td colspan=4 height='10px'></td></tr><tr><td colspan=4 align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></form></td></tr>";
}
else{
	echo "<tr><td colspan=4 class='normal'>Para añadir categorias hay que añadir primero apartados</td></tr>";
}
	

	?>
	</table>