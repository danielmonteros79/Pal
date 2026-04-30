<?

	include ('includes/configure.php'); //Meto el archivo de configuracion

?>
<table border=0 cellspacing=2 cellpadding=0 width=100%><tr>
<?
/**********************************************************
	* Se recogen las variables pasadas, para filtrar el SELECT
	* (t) $t = 0; ---> significa las que estan SIN finalizar
	* (t) $t = 1; --->     "       "      " FINALIZADAS
	* (t) $t = 2; --->     "       "      " TODAS.  
	* $orden ---> indica por que campo se quiere ordenar, 
	* si no existe, se ordena por ID asc.
	*
	* $numnot --> indica la pagina que se esta pidiendo, para 
	* la paginacion
	* 
	* $empresa --> indica si se quiere filtrar por empresas
	**********************************************************/
		$metodo= "_" . $_SERVER['REQUEST_METHOD']; //Sacamos el metodo por el que se han enviado los datos
		$orden=${$metodo}['orden'];
		$numnot=${$metodo}["numnot"];
		$tipo=${$metodo}["tipo"];
		$cont=0;
		if ($tipo == ''){
			$tipo=3;
		}
	////////////////////////////////////////////////////
		if (!isset($orden)){
			$orden=ORDEN_X_DEFECTO;
		}
		if (isset($tipo) && $tipo != 3){
			$campol="pagado";
			$limitador = "=";
			$condicionl=$tipo;
			if ($tipo == 0){
				$textom .= ' No pagados';
			}
			else{
				$textom .= ' Pagados';
			}
			
		}
		else{
			$campol="";
			$limitador = "";
			$condicionl='';
			$seg_condicion= "";
			$textom .= ' Todos';
		}

		$array_listado=split(';', LISTADO_CAMPOS_CON);
		$array_datos=split(';', LISTADO_MUESTRA_CAMPOS_CON);

		$campos=split(';', CAMPOS2);
		$names=split(';', NAMES2);
		$types=split(';', TYPES2);
		$valores=split(';', VALORES2);


		echo "<form name=formu1 method=get action='" . $HTTP_SERVER_VARS['SCRIPT_NAME'] ."'><td class=normal colspan=". count($array_listado) .">Mostrar: ";

		for ($i=0;$i<count($campos);$i++){
			echo "$campos[$i] ";
			$caja=dibuja($names[$i],$types[$i],$valores[$i]);
			echo $caja . "&nbsp;&nbsp;&nbsp;&nbsp;";
			if (substr($caja,1,6) == "select"){
				//$sql=consulta('grupos', 'SELECT', '', '','','','');
				//$rsql=mysql_query($sql,$conex);
				echo "<option value=0 class=normal>Elige</option><option value=3 class=normal>Todos</option>";
				//while($f=mysql_fetch_row($rsql)){
					echo "<option value=1 class=normal>Pagados</option>";
					echo "<option value=0 class=normal>Sin pagar</option>";
				//}
				echo "</select>";
			}
		}
		echo "<input type='hidden' name='pag' value='tiendas/tiendasp'></td></form></tr>";



		////////////////////////////////////
		
	

		/********************************************************************************
		* Hago la paginacion
		* function paginacion ($numnot, $campo='', $valor='', $innerjoin='', $distinct='')
		*
		*
		*********************************************************************************/
		$paginada= paginacion ($numnot, $campol, $limitador, $condicionl);
		
		//el orden de los datos pasados es el siguiente: $inize;$finize;$inicio;$final;$num_paginas;$num_total
		$arraydatos=split(';', $paginada);
		if ($arraydatos[5] == 0){
			$mensaje1 .="No hay resultados</td><td>";
		}
		else{
			$mensaje1 .="Del " . $arraydatos[0] . " al " . $arraydatos[1] . " de " . $arraydatos[5] . "</td><td>";
		}

		//Muestro los nombres de las columnas segun sea necesario
		echo "<tr><td class=resultado colspan=" .count($array_listado) ." ><b>Mostrando: $textom</b></td></tr>";
		echo "<tr><td class='resultado' colspan=" .count($array_listado) .">$mensaje1</td></tr><tr>";
		
		for ($i=0;$i<count($array_listado);$i++){
			echo "<td class='listadot'>" .$array_listado[$i] ."</td>";
		}
		echo "<td class='listadot'>Acciones</td></tr>";
		///////////////////////
		//Se hace la consulta// 
		///////////////////////
		
		$consulta=consulta(TABLA, 'SELECT', $campol, $limitador, $condicionl, $orden, 'DESC');
				$resultado=mysql_query($consulta,$conex);
				$j=0;
				while ($fila=mysql_fetch_row($resultado)){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						echo "<tr>";
						$i=0;
						while ($i < count($array_listado)){
								$z=$array_datos[$i];
								$dato=$fila[$z];
								if ($z==1){
									$consulta2=consulta('socios','SELECT','id','=',$dato,'','');
									$resultado2=mysql_query($consulta2,$conex);
									$fila2=mysql_fetch_row($resultado2);
									$dato=$fila2[3];
								}
								if ($z==4){
									if ($dato == 0){
										$dato="<font color=red>Sin pagar</font>";
									}
									else{
										$dato="Pagado";
									}
								}
								if ($z==5){
									$consulta2=consulta('modulos_pago','SELECT','id','=',$dato,'','');
									$resultado2=mysql_query($consulta2,$conex);
									$fila2=mysql_fetch_row($resultado2);
									$dato=$fila2[1];
								}
								if ($z==7){
									$dato=formateafecha2($dato);
								}
							
							echo "<td class='listador'>";
							echo $dato . "</td>";
							$i++;
						}
						echo "<td width='150px'><a href='?pag=" . DIRECTORIO ."/tiendaspm&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_M ."' border=0></a>&nbsp;&nbsp;<a href='?pag=" . DIRECTORIO ."/tiendaspb&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a></td></tr>";
					}
					$j++;
					$cont++;
				}
				//Saco el numero de paginas
				echo "<tr><td class=paginado align=center colspan=" . count($array_listado) . ">";
						for ($pagina=1;$pagina <= $arraydatos[4];$pagina++){
							if ($pagina == $numnot){
							echo "$pagina | ";
							}
							else{
							echo "<a href='?pag=" . DIRECTORIO . "/tiendasp&numnot=$pagina&tipo=$tipo' class='paginado'>$pagina</a> | ";
							}
						}
						echo "</td></tr>";
				
?>
</table>