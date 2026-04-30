<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	$id=${$metodo}['id'];
	$numnot=${$metodo}["numnot"];
	$cont=0;
	/*********************************
	* Borra fichero pasado
	*
	*********************************/
	if (isset($id)){
		$consulta_borra="DELETE from foro where id = " . $id;
		if ($resultado_borra=mysql_query($consulta_borra,$conex)){
			$consulta_previa="SELECT fecha from foro where identificador = " . $idu . " order by fecha DESC";
			$resultado_previa=mysql_query($consulta_previa,$conex);
			if (mysql_num_rows($resultado_previa) > 0){
				$fila_previa=mysql_fetch_row($resultado_previa);
				$ult_respuesta=$fila_previa[0];
			}
			else{
				$ult_respuesta='NULL';
			}

			$consulta_borra2="UPDATE foro set respuestas=respuestas - 1 , ult_respuesta = '" . $ult_respuesta . "' where id= " . $idu;
			$resultado_borra2=mysql_query($consulta_borra2,$conex);
			//echo "<tr><td class=listador>Se ha eliminado correctamente</td></tr>";
		}
		else{
			//echo "<tr><td class=listador>No se ha podido eliminar.</td></tr>";
		}
		
	}
	
	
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
			echo $campos[$i] . "</td><td class=listador valign=top>";

			$dato=$columnas[$i];
			if ($names[$i] == "texto_n" || $names[$i] == "imagen2"){
				$valor="'" .$fila2[$dato] . "'";
			}
			else{
				$valor="'" .$fila[$dato] . "'";
			}
			
			//Voy a controlar si se quiere imprimir o no
			if ($names[$i] == 'estado'){
				$caja=dibuja($names[$i],$types[$i],'');
			}
			else{
				$caja=dibuja($names[$i],$types[$i],$valor);
			}
				echo "$caja";
			
			if (substr($caja,1,6) == "select"){
				echo "<option value=0";
				if ($fila[$dato] == 0){
					echo " selected";
				}
				echo ">Abierto</option><option value=-1";
				if ($fila[$dato] == -1){
					echo " selected";
				}
				echo ">Cerrado</option>";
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

	$paginada= paginacion ($numnot, 'identificador', '=', $idu);
	//el orden de los datos pasados es el siguiente: $inize;$finize;$inicio;$final;$num_paginas;$num_total
		$arraydatos=split(';', $paginada);
		if ($arraydatos[5] == 0){
			$mensaje1 .="No hay resultados";
		}
		else{
			$mensaje1 .="Del " . $arraydatos[0] . " al " . $arraydatos[1] . " de " . $arraydatos[5] ;
		}
	echo "<tr><td class='normal' colspan=2><b>Respuestas a este mensaje</b></td><td class='normal'><b>" . $mensaje . "</b></td></tr>";
	//Saco la segunda parte del formulario que pertenece a las respuestas al mensaje "padre"
	$consulta2="SELECT * from foro where identificador = " . $idu . " order by fecha DESC";
	$resultado2=mysql_query($consulta2,$conex);

	if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
		while ($fila2=mysql_fetch_row($resultado2)){
			$mensaje=substr($fila2[3],0,100);
			$mensaje=traduce($mensaje);
			$fecha=formateafecha2($fila2[4]);
			echo "<tr><td class=listador>$fila2[1]</td><td class='listador'><a href='#' onClick='abrir(\"forito.php?idu=$fila2[0]\",400,300)'>$mensaje</a></td><td class=listador>$fecha</td><td width='150px'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."m&idu=". $idu ."&id=". $fila2[0] ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a></td></tr>";
		}
	}
	//Saco el numero de paginas
				echo "<tr><td class=paginado align=center colspan=3>";
						for ($pagina=1;$pagina <= $arraydatos[4];$pagina++){
							if ($pagina == $numnot){
							echo "$pagina | ";
							}
							else{
							echo "<a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."m&numnot=$pagina&idu=$idu' class='paginado'>$pagina</a> | ";
							}
						}
						echo "</td></tr>";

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