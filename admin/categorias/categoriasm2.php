<?
	include ('includes/configure.php');

	//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	$f=$HTTP_POST_FILES;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			$array_valores[$i]=$v;
			if ($array_nombres[$i] == "texto_n"){
				$array_valores[$i]=($v);
				$top = $i;
				//$texto_n=str_replace("<br />", "", $array_valores[$i]);
				$texto_n=$array_valores[$i];
			}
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
				$validaciones=split(';', VALIDACIONES);
				$validacion =1;
				$limita=$i -3; 
				$idu=$i - 2;
				$idu_apartado=$i - 1;
		

				for ($j=0;$j<$top && $validacion == 1;$j++){
					if ($array_nombres[$j] == 'nombre'){
							if ($array_valores[$j] != ''){
								$array_valores[$j] = $array_valores[$j] . ";" . $array_valores[$idu_apartado] . ";" .$array_valores[$idu];
							}
					}
					$validacion=valido($array_nombres[$j],$array_valores[$j],$validaciones[$j]);
				}
			//aqui acaba la validacion de los datos

			//Si es todo correcto, procedo a insertar al usuario en la tabla

			if ($validacion == 1){
				//Primero subo el/los archivos
				//hago esta consulta para sacar el nombre del archivo actual, para eliminarlo a la hora de subir el nuevo
				$consultilla=consulta(TABLA, 'SELECT', 'id', '=', $array_valores[$idu], '', '');
				$resultadillo=mysql_query($consultilla, $conex);
				$fililla=mysql_fetch_row($resultadillo);
				for ($t=0;$t<$z;$t++){
					if ($imagenes_nombre[$t] != ''){
					$subidas=subirarchivo($imagenes_nombre[$t], $imagenes_nombre2[$t], $imagenes_tamano[$t], $fililla[3]);
					$cadena_subidos .= $subidas . ";"; //recojo en una cadena el resultado que devuelve la funcion, (el nombre de la imagen si se ha subido bien, o 1 si se ha subido mal)
					}
				}
				$mensaje="";
					  //$privado= generacodigo(8);
					  //$password=md5($password);
					 // $fecha=date("Y-m-d");
					 
					  for ($j=0;$j<$top;$j++){
						 
						
						if ($array_nombres[$j] == 'nombre'){
							$temp_array=split(';',$array_valores[$j]);
							$array_valores[$j] =$temp_array[0];
						}
						if ($array_nombres[$j] == 'imagen'){
							$consulta_iconos="SELECT * from iconos where id = " . $array_valores[$j];
							$resultado_iconos=mysql_query($consulta_iconos,$conex);
							$fila_iconos=mysql_fetch_row($resultado_iconos);
							$array_valores[$j] = $fila_iconos[2];
						}
						
						$texto.=actualizar($array_nombres[$j],$array_valores[$j]);
						
					  }
					  
						//para el tratamiento de las imagenes, es un poco especial y para añadirlo a la cadena de texto que escribe la sentencia sql, se mete en un bucle para recorrer el array
						$cadenasubidos = split (';', $cadena_subidos);
						$limita=count($cadenasubidos) - 1;
						for ($j=0;$j<$limita;$j++){
							if ($cadenasubidos[$j] == 1){
							//
							}
							else{
							$imagen_subida =", imagen= '" . $cadenasubidos[$j] . "'";
							}
						}
						
						//$texto .= "'" .$fecha . "'";
						$texto = substr($texto,0,strlen($texto) -2);
						//$consulta=consulta(TABLA, 'UPDATE','id', '=', $array_valores[$idu] , $texto, '');
						$imagen=$_FILES[imagen2][name];
						$consulta="UPDATE categorias SET nombre='$array_valores[1]',imagen='$imagen' where id=$_POST[idu]";
						

				if ($resultado=mysql_query($consulta,$conex)){
					$mensaje= " Se ha modificado correctamente.";
					$consulta3="UPDATE textos set texto = '" . $texto_n . "' " . $imagen_subida . " where id_categoria= " . $array_valores[$idu];
					$resultado3=mysql_query($consulta3,$conex);
					
				}
				else{
					$mensaje= " Se ha producido un error, vuelvelo a intentar.";
					}

			}
			else{
			$mensaje=$validacion;
			}

			echo "<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0 bgcolor='#ffffff'><tr><td><table border=0 cellspacing=5 cellpadding=2><tr><td height='5'></td></tr><tr><td class='normal' height='25px'>&nbsp;$mensaje</td></tr><tr><td height='5'></td></tr>";
				if ($validacion!=1){
			echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."m&idu=" .$array_valores[$idu] ."' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ATRAS ."' border=0></a></td></tr>";
				}
				else{
			echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
				}
				echo "</table></td></tr></table>";
				?>