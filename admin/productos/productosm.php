<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	$nombre=${$metodo}['nombre'];
	$ficherob=${$metodo}['ficherob'];
	$id=${$metodo}['id'];
	$nimagen=${$metodo}['nimagen'];

	/*********************************
	* Borra fichero pasado
	*
	*********************************/
	if (isset($ficherob)){
		$consulta_borra="DELETE from imagenes where id = " . $id;
		if ($resultado_borra=mysql_query($consulta_borra,$conex)){
			borrararchivo("../images/" . $ficherob);
			echo "<tr><td class=listador>Se ha eliminado correctamente</td></tr>";
		}
		else{
			echo "<tr><td class=listador>No se ha podido eliminar.</td></tr>";
		}
		
	}
/********************************************************
* Recoge fichero e inserta en la tabla archivos
* relacionada con contratos
* 
*
********************************************************/
	$f=$HTTP_POST_FILES;
	$z=0;
	//recojo los valores de los archivos
		foreach ($f as $k => $v){
			$imagenes_nombre[$z]=$f[$k]['tmp_name'];
			$imagenes_nombre2[$z]=$f[$k]['name'];
			$imagenes_tamano[$z]=$f[$k]['size'];
			$imagenes_tipo[$z]=$f[$k]['type'];
			$z++;
		}
	for ($t=0;$t<$z;$t++){
		if ($imagenes_nombre[$t] != ''){
			$imagenes_nombre2[$t] = $nombre . "_" . $imagenes_nombre2[$t];
			$subidas=subirarchivo($imagenes_nombre[$t], $imagenes_nombre2[$t], $imagenes_tamano[$t], $fililla[3]);
			$cadena_subidos .= $subidas; //recojo en una cadena el resultado que devuelve la funcion, (el nombre de la imagen si se ha subido bien, o 1 si se ha subido mal)
		}
	}
	if (isset($cadena_subidos)){
		if (substr($cadena_subidos,0,2) == "1 "){
			$estado_subida = "<tr><td class=listador>No se ha podido subir por: ". $cadena_subidos . "</td></tr>";
		}
		else{
			$consulta_subir="INSERT INTO imagenes (id_productos,nombre,imagen) values (" . $idu . ",'" . $nimagen ."', '" . $cadena_subidos . "')";
			$resultado_subir=mysql_query($consulta_subir,$conex);
			$estado_subida = "<tr><td class=listador>Se ha subido correctamente ". $cadena_subidos . "</td></tr>";
		}
	}
	
	
	
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<tr><td colspan=4><table border=0 cellspacing=0 cellpadding=0>
<?
echo $estado_subida;

//Dibujo la primera parte del formulario que es la correspondiente a los archivos

		echo "<tr><td colspan=4 class=listador>Imagenes para este producto</td></tr>";
		$consulta_archivos="SELECT * from imagenes where id_productos=" . $idu ;
		$resultado_archivos=mysql_query($consulta_archivos,$conex);
		$salto=0;
		while ($fila_archivos=mysql_fetch_row($resultado_archivos)){
			if ($salto == 0){
				echo "<tr>";
			}
			$ruta="'../images/". $fila_archivos[3] . "'";
			echo "<td class='azul'><a href='#' onClick='abrir2(\"foto2.php?foto=$fila_archivos[3]\")'><img src='../images/" . $fila_archivos[3] . "' width=50 border=0></td><td><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."m&idu=". $idu ."&ficherob=".$fila_archivos[3] ."&id=". $fila_archivos[0] ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a></td>";
			$salto++;
			if ($salto > 5){
				echo "</tr>";
				$salto=0;
			}
		}
		echo "</table></td></tr>";
		echo "<tr><td height=10 colspan=4></td></tr>";
		echo "<tr><form name='formua' method=post enctype='multipart/form-data' action='?pag=" . DIRECTORIO . "/" . PREFIJO . "m'><td class='listador'>Etiqueta: <input type=text name='nimagen' size=15></td><td><input type=file name=fichero size=15><input type=hidden name=idu value=" . $idu ."><input type=hidden name=nombre value=" . $fila[3] ."></td><td><a href='#' onClick='document.formua.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></form></td></tr>";

		echo "<tr><td height=20 colspan=4></td></tr>";
	
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	$idu_apartado=$fila[1];
	if ($nfilas >0){
				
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
			echo $campos[$i] . "</td><td class=listador valign=top>";

			$dato=$columnas[$i];
			if ($names[$i] == 'id_apartado'){
				$consulta2="SELECT * from categorias inner join apartados on categorias.id_apartado = apartados.id where categorias.id = " . $fila[$dato];
				$resultado2=mysql_query($consulta2,$conex);
				$fila2=mysql_fetch_row($resultado2);
				$id_apartado=$fila2[5];
			
			}
			$valor="'" .$fila[$dato] . "'";
						
			//Voy a controlar si se quiere imprimir o no
			if ($names[$i] == 'id_apartado' || $names[$i] == 'id_categoria'){
				$caja=dibuja($names[$i],$types[$i],'');
			}
			else{
				$caja=dibuja($names[$i],$types[$i],$valor);
			}
				echo "$caja";
			
			if (substr($caja,1,6) == "select"){
				if ($names[$i] == "id_apartado"){
					$consulta3=consulta('apartados', 'SELECT', 'id', '=', $id_apartado, 'nombre', 'ASC');
					$linea=1;
				}
				if ($names[$i] == 'id_categoria'){
					$consulta3=consulta('categorias', 'SELECT', 'id_apartado', '=',$id_apartado, 'nombre', 'ASC');
					$linea=2;
				}
				$resultado3=mysql_query($consulta3, $conex);
				while ($fila3=mysql_fetch_row($resultado3)){
					echo "<option ";
						if ($fila3[0] == $fila[$dato]){
							echo "selected ";
						}
						echo "value=$fila3[0]>" .$fila3[$linea] . "</option>";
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
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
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