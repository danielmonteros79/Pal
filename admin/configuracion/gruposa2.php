<?
	include ('includes/configure.php');
	define ("INSERTS","nombre");
	

	//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	$f=$HTTP_POST_FILES;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			$array_valores[$i]=trim(escapeshellcmd($v));
			if ($array_nombres[$i] == 'nombre'){
				$nombre=trim(escapeshellcmd($v));
				$limite=$i + 1;
			}
			$array_valores[$i] = trim(escapeshellcmd($v));
			//echo $array_nombres[$i] . " ----> " . $array_valores[$i] . "<br>";
			$i++;
		}
		//recojo los valores de los archivos

		foreach ($f as $k => $v){
			$imagenes_nombre[$z]=$f[$k]['tmp_name'];
			$imagenes_nombre2[$z]=$f[$k]['name'];
			$imagenes_tamano[$z]=$f[$k]['size'];
			$imagenes_tipo[$z]=$f[$k]['type'];
			$z++;
		}

		//Primero voy a validar que los datos requeridos sean validos
				
				//Ahora recorro el array comprobando que los datos requeridos sean validos
				$validaciones=split(';', VALIDACIONES_grupos);
				$validacion =1;
				for ($j=0;$j<$limite && $validacion == 1;$j++){
					if ($validaciones[$j] == 4){
						$validacion=valido($array_nombres[$j],$array_valores[$j],$validaciones[$j],TABLA_grupos);
					}
					else{
						$validacion=valido($array_nombres[$j],$array_valores[$j],$validaciones[$j]);
					}
				}
			//aqui acaba la validacion de los datos

			//Si es todo correcto, procedo a insertar al usuario en la tabla

			if ($validacion == 1){
				//Primero subo el/los archivos
				for ($t=0;$t<$z;$t++){
					$subidas=subirarchivo($imagenes_nombre[$t], $imagenes_nombre2[$t], $imagenes_tamano[$t]);
					$cadena_subidos .= $subidas . ";"; //recojo en una cadena el resultado que devuelve la funcion, (el nombre de la imagen si se ha subido bien, o 1 si se ha subido mal)
				}
				$mensaje="";
					  //$privado= generacodigo(8);
					  //$password=md5($password);
					 // $fecha=date("Y-m-d");
					  for ($j=0;$j<$limite;$j++){
						$texto.=insertar($array_valores[$j]);
						}
						//para el tratamiento de las imagenes, es un poco especial y para añadirlo a la cadena de texto que escribe la sentencia sql, se mete en un bucle para recorrer el array
						$cadenasubidos = split (';', $cadena_subidos);
						$limita=count($cadenasubidos) - 1;
						for ($j=0;$j<$limita;$j++){
							if (substr($cadenasubidos[$j],0,2) == "1 "){
							$cadenasubidos[$j]= '';
							$mensaje .= "El fichero no se ha subido por:<br>$subidas<br>";

							}

							$texto .="'" . $cadenasubidos[$j] . "' , ";
						}

						
						//saco la fecha de hoy
						/*$fecha=date("j-n-Y");
						$array_fecha=split("-",$fecha);
						$fechada=$array_fecha[2] . "-" . $array_fecha[1] . "-" . $array_fecha[0];
						$texto .= insertar($fechada);
						*/
					
						//$texto .= "'" .$fecha . "'";
						$texto = substr($texto,0,strlen($texto) -2);
						$consulta=consulta(TABLA_grupos, 'INSERT','', '', $texto, '', '');

				if ($resultado=mysql_query($consulta,$conex)){
					$consulta2="SELECT * from " . TABLA_grupos . " where nombre = " . $texto;
					$resultado2=mysql_query($consulta2,$conex);
					$fila2=mysql_fetch_row($resultado2);
					$cpersonal_id=$fila2[0];
					mysql_free_result($resultado2);
					for ($j=$limite;$j < $i;$j++){

						$consulta2="INSERT INTO permisos (id_grupo, permiso) VALUES (" . $cpersonal_id . ", '" . $array_nombres[$j] . "')";
						$resultado2=mysql_query($consulta2,$conex);

					}
					$mensaje .= " Se ha insertado correctamente.";
				}
				else{
					$mensaje .= " Se ha producido un error, vuelvelo a intentar.";
					}

			}
			else{
			$mensaje=$validacion;
			}

			echo "<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0 bgcolor='#ffffff'><tr><td><table border=0 cellspacing=5 cellpadding=2><tr><td height='5'></td></tr><tr><td class='normal'>&nbsp;$mensaje</td></tr><tr><td height='5'></td></tr>";
				if ($validacion!=1){
			echo "<tr><td align=right><a href='#' onClick='document.formu.submit()' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ATRAS ."' border=0></a></td></form></tr>";
				}
				else{
			echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO_grupos . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
				}
				echo "</table></td></tr></table>";
				?>