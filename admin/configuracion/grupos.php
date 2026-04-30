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
		$cont=0;
	////////////////////////////////////////////////////
		if (!isset($orden)){
			$orden=ORDEN_X_DEFECTO_grupos;
		}
		

		$array_listado=split(';', LISTADO_CAMPOS_grupos);
		$array_datos=split(';', LISTADO_MUESTRA_CAMPOS_grupos);

		$campos=split(';', CAMPOS_grupos);
		$names=split(';', NAMES_grupos);
		$types=split(';', TYPES_grupos);
		$valores=split(';', VALORES_grupos);



		////////////////////////////////////
		
	

		/********************************************************************************
		* Hago la paginacion
		* function paginacion ($numnot, $campo='', $condicion ='', $valor='', $segunda='', $innerjoin='', $distinct='',$tabla='')
		*
		*
		*********************************************************************************/
		$paginada= paginacion ($numnot,'','','','','','',TABLA_grupos);
		
		//el orden de los datos pasados es el siguiente: $inize;$finize;$inicio;$final;$num_paginas;$num_total
		$arraydatos=split(';', $paginada);
		if ($arraydatos[5] == 0){
			$mensaje1 .="No hay resultados</td><td><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_grupos ."a'><img src='" . DIR_IMAGENES . "/" . IMAGEN_A ."' border=0></a>&nbsp;&nbsp;";
		}
		else{
			$mensaje1 .="Del " . $arraydatos[0] . " al " . $arraydatos[1] . " de " . $arraydatos[5] . "</td><td><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_grupos ."a'><img src='" . DIR_IMAGENES . "/" . IMAGEN_A ."' border=0></a>&nbsp;&nbsp;";
		}

		//Muestro los nombres de las columnas segun sea necesario
		echo "<tr><td class='resultado' colspan=" .count($array_listado) .">$mensaje1</td></tr><tr>";
		
		for ($i=0;$i<count($array_listado);$i++){
			echo "<td class='listadot'>" .$array_listado[$i] ."</td>";
		}
		echo "<td class='listadot'>Acciones</td></tr>";
		///////////////////////
		//Se hace la consulta// 
		///////////////////////
		
		$consulta=consulta(TABLA_grupos, 'SELECT', '', '', '', $orden, 'ASC');
				$resultado=mysql_query($consulta,$conex);
				$j=0;
				while ($fila=mysql_fetch_row($resultado)){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						echo "<tr>";
						$i=0;
						while ($i < count($array_listado)){
								$z=$array_datos[$i];
								$dato=$fila[$z];
							
							echo "<td class='listador'>";
							echo $dato . "</td>";
							$i++;
						}
						echo "<td width='150px'><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_grupos ."m&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_M ."' border=0></a>&nbsp;&nbsp;<a href='?pag=" . DIRECTORIO ."/" . PREFIJO_grupos ."b&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a></td></tr>";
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
							echo "<a href='?pag=" . DIRECTORIO . "/" . PREFIJO_grupos ."&numnot=$pagina' class='paginado'>$pagina</a> | ";
							}
						}
						echo "</td></tr>";
				
?>
</table>