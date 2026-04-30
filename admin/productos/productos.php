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
				$categoria=${$metodo}["categoria"];
				$cont=0;				
				////////////////////////////////////////////////////				
				if (!isset($orden)){
					$orden=ORDEN_X_DEFECTO;							
				}
					if (isset($categoria) && $categoria != 0)
					{
							$campol="id_categoria";
							$limitador = "=";
							$condicionl=$categoria;
							//$consulta=consulta('categorias', 'SELECT', 'id', '=', $categoria, '', '');
							$consulta="SELECT * from categorias inner join apartados on categorias.id_apartado=apartados.id where categorias.id=" . $categoria;	
							
							$resultado=mysql_query($consulta, $conex);
							$fila=mysql_fetch_row($resultado);
							$textom .= ' ' . $fila[2] . "(" . $fila[6] . ")";
							mysql_free_result($resultado);
					}
					else{
								$campol="";
								$limitador = "";
								$condicionl='';
								$seg_condicion= "";
								$textom .= ' Todas';
						}

							$array_listado=split(';', LISTADO_CAMPOS_CON);
							$array_datos=split(';', LISTADO_MUESTRA_CAMPOS_CON);
					
							$campos=split(';', CAMPOS2);
							$names=split(';', NAMES2);
							$types=split(';', TYPES2);
							$valores=split(';', VALORES2);

							echo "<form name=formu1 method=get action='" . $HTTP_SERVER_VARS['SCRIPT_NAME'] ."'><td class=normal colspan=". count($array_listado) .">Mostrar: ";
							

							for ($i=0;$i<count($campos);$i++)
							{
								echo "$campos[$i] ";			
								$caja=dibuja($names[$i],$types[$i],$valores[$i]);		
								echo $caja . "&nbsp;&nbsp;&nbsp;&nbsp;";
									
								if (substr($caja,1,6) == "select")
								{
										//$sql=consulta('categorias', 'SELECT', '', '','','','');
										
										$sql="SELECT * from categorias inner join apartados on categorias.id_apartado = apartados.id";
										
										$rsql=mysql_query($sql,$conex);
										echo "<option value=0 class=normal>Elige categoria</option><option value=0 class=normal>Todas</option>";
										
											while($f=mysql_fetch_row($rsql))
											{
											echo "<option value=$f[0] class=normal>$f[2] ($f[6])</option>";
											}
											echo "</select>";
								}
							}	
							echo "<input type='hidden' name='pag' value='productos/productos'></td></form></tr>";
								
								////////////////////////////////////
								/********************************************************************************
								* Hago la paginacion
								* function paginacion ($numnot, $campo='', $valor='', $innerjoin='', $distinct='')
								*
								*
								*********************************************************************************/
								$paginada= paginacion ($numnot, $campol, $limitador, $condicionl);
		
								//el orden de los datos pasados es el siguiente: $inize; $finize; $inicio; $final; $num_paginas; $num_total
		
								$arraydatos=split(';', $paginada);
									if ($arraydatos[5] == 0)
									{
											$mensaje1 .="No hay resultados</td><td><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."a'><img src='" . DIR_IMAGENES . "/" . IMAGEN_A ."' border=0></a>&nbsp;&nbsp;";
									}
									else{
										$mensaje1 .="Del " . $arraydatos[0] . " al " . $arraydatos[1] . " de " . $arraydatos[5] . "</td><td><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."a'><img src='" . DIR_IMAGENES . "/" . IMAGEN_A ."' border=0></a>&nbsp;&nbsp;";
										}
									//Muestro los nombres de las columnas segun sea necesario
										echo "<tr><td class=resultado colspan=" .count($array_listado) ." ><b>Mostrando: $textom</b></td></tr>";
										echo "<tr><td class='resultado' colspan=" .count($array_listado) .">$mensaje1</td></tr><tr>";
										
									for ($i=0;$i<count($array_listado);$i++)
									{
										echo "<td class='listadot'>" .$array_listado[$i] ."</td>";
									}
									echo "<td class='listadot'>Acciones</td></tr>";
									///////////////////////
									//Se hace la consulta// 
									///////////////////////
									
									$consulta=consulta(TABLA, 'SELECT', $campol, $limitador, $condicionl, $orden, 'ASC');
								
									$resultado=mysql_query($consulta,$conex);
									$j=0;
									while ($fila=mysql_fetch_row($resultado))
									{
										if ($cont >= $arraydatos[2] && $cont < $arraydatos[3])
										{
												echo "<tr>";
												$i=0;
												while ($i < count($array_listado))
												{
													$z=$array_datos[$i];
													$dato=$fila[$z];
																		
													if ($z==1)
													{
														//$consulta2=consulta('categorias','SELECT','id','=',$dato,'','');
														$consulta2="SELECT * from categorias inner join apartados on categorias.id_apartado = apartados.id where categorias.id = " . $dato;													
														
														$resultado2=mysql_query($consulta2,$conex);
														$fila2=mysql_fetch_row($resultado2);
														$dato=$fila2[2] . "(" . $fila2[6] . ")";
													}							
												  echo "<td class='listador'>";
												  echo $dato . "</td>";
												  $i++;			
												}												
									       echo "<td width='150px'><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."m&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_M ."' border=0></a>&nbsp;&nbsp;<a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."b&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a></td></tr>";
									    }
										$j++;
										$cont++;
									}
							//Saco el numero de paginas
							echo "<tr><td class=paginado align=center colspan=" . count($array_listado) . ">";
							
							for ($pagina=1;$pagina <= $arraydatos[4];$pagina++)
							{
									if ($pagina == $numnot)
									{
									echo "$pagina | ";
									}
									else{
										echo "<a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."&numnot=$pagina&categoria=$categoria' class='paginado'>$pagina</a> | ";
									    }
							}
						echo "</td></tr>";
				
?>
</table>