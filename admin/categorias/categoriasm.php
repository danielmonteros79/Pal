<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];	
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
	
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	$idu_apartado=$fila[1];
	
	if ($nfilas >0){
		$consulta2=consulta('textos', 'SELECT', 'id_categoria', '=', $fila[0], '', '');
		$resultado2=mysql_query($consulta2,$conex);
		$fila2=mysql_fetch_row($resultado2);

		
		
	//////////////////////////////
		$campos=split(';', CAMPOS);
		$names=split(';', NAMES);
		$types=split(';', TYPES);
		$columnas=split(';', COLUMNAS);
		$validaciones=split(';',VALIDACIONES);
		$numero=count($campos);
		//$empiezo=1;//normalmente es 1 ya que el id no se cuenta, pero se sumara 1 por cada campo que no se liste en el formulario, y que pille por delante del campo que se necesita.
		
		//Dibujo la primera parte del formulario que es la correspondiente a los archivos

?>
<form name=formu method=post enctype="multipart/form-data" action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."m2"; ?>'>
<?
	//dibujo el formulario
	$salto=0;
	for ($i=0;$i<$numero;$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class=listador valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}
			echo $campos[$i] . "</td><td class=listador valign=top width='50%'>";

			$dato=$columnas[$i];
			if ($names[$i] == "texto_n" || $names[$i] == "imagen2"){
				$valor="'" .$fila2[$dato] . "'";
			}
			else{
				$valor="'" .$fila[$dato] . "'";
			}
			
			//Voy a controlar si se quiere imprimir o no
			if ($names[$i] == 'id_apartado'){
				$caja=dibuja($names[$i],$types[$i],'');
			}
			else{
				$caja=dibuja($names[$i],$types[$i],$valor);
			}
				echo "$caja";
			
			if (substr($caja,1,6) == "select"){
				if ($names[$i] == "id_apartado"){
					$consulta3=consulta('apartados', 'SELECT', 'id', '=', $fila[$dato], 'nombre', 'ASC');
					$linea=1;
				}
				if ($names[$i] == "imagen"){
						$consulta3=consulta('iconos', 'SELECT', '', '', '', 'nombre', 'ASC');
						$linea=1;
					}
				$resultado3=mysql_query($consulta3, $conex);
				while ($fila3=mysql_fetch_row($resultado3)){
					echo "<option ";
					if ($names[$i] == 'imagen'){
						if ($fila3[2] == $fila[3]){
							echo "selected ";
						}
					}
					else{
						if ($fila3[0] == $fila[$empiezo]){
							echo "selected ";
						}
					}
						echo "value=$fila3[0]>". $fila3[$linea] . "</option>";
				}
				echo "</select>";
			}
			
				echo "</td>";
				$salto++;
		}
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	}
	//Coloco los botones
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><input type=hidden name=idu_apartado value=$idu_apartado><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
	//Boton de cancelar
	echo "<td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a>";
	//Boton de imprimir
	//Boton de aceptar
	echo "<a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr></table></td></tr></form>";
	}
	else{
		echo "<tr><td class=negrob>Error: No has indicado que quieres modificar.</td></tr>";
	}
			?>
	</table>