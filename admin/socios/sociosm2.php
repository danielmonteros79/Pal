<?
	include ('includes/configure.php');

	//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	$f=$HTTP_POST_FILES;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			if ($array_nombres[$i] == 'password'){
				$password=$v;
			}
			if ($array_nombres[$i] == 'password2'){
				$password2=$v;
			}
			if ($array_nombres[$i] == 'validado'){
				$alta=1;
			}
			$array_valores[$i]=$v;
			//echo $array_nombres[$i] . " --> " . $array_valores[$i] . "<br>";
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
				$limita=$i -2; 
				$idu=$i - 1;
				
		

				for ($j=0;$j<$idu && $validacion == 1;$j++){
					if ($password == $password2){
						if ($array_nombres[$j]!='password2'){
							if ($array_nombres[$j] == 'usuario'){
								$array_valores[$j] = $array_valores[$j] . ";" .$array_valores[$idu];
							}
							$validacion=valido($array_nombres[$j],$array_valores[$j],$validaciones[$j]);	
						}
					}
					else{
						$validacion = "Las contraseñas introducidas son diferentes, deben ser iguales.";
					}
					//echo $array_nombres[$j] . " es " . $validacion;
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
					  for ($j=0;$j<$idu;$j++){
						
						if ($array_nombres[$j] != 'password2'){
							  if ($array_valores[$j] != 'tikilr'){
								  if ($array_nombres[$j] == 'password'){
									$array_valores[$j]=md5($array_valores[$j]);
								  }
								  if ($array_nombres[$j] == 'usuario'){
									  $temp_array=split(';',$array_valores[$j]);
									  $array_valores[$j] =$temp_array[0];
									}
								if($array_nombres[$j] == 'validado'){
									$array_valores[$j] = 2;
								}	
								$texto.=actualizar($array_nombres[$j],$array_valores[$j]);
							  }							  
						  }						
					  }
						//para el tratamiento de las imagenes, es un poco especial y para añadirlo a la cadena de texto que escribe la sentencia sql, se mete en un bucle para recorrer el array
						$cadenasubidos = split (';', $cadena_subidos);
						$limita=count($cadenasubidos) - 1;
						for ($j=0;$j<$limita;$j++){
							if ($cadenasubidos[$j] == 1){
							//
							}
							else{
							$texto .=" imagen= '" . $cadenasubidos[$j] . "' , ";
							}
						}
						if (!isset($alta)){
							$texto .= " validado = 1 , ";
						}
					
						//$texto .= "'" .$fecha . "'";
						$texto = substr($texto,0,strlen($texto) -2);
						$consulta=consulta(TABLA, 'UPDATE','id', '=', $array_valores[$idu] , $texto, '');

				if ($resultado=mysql_query($consulta,$conex)){
					$mensaje= " Se ha modificado correctamente.";
					/*$consulta3="UPDATE textos set texto = '" . $texto_n . "' where id_categoria= " . $array_valores[$idu];
					$resultado3=mysql_query($consulta3,$conex);
					*/
					
				}
				else{
					$mensaje= " Se ha producido un error, vuelvelo a intentar.";
					}

			}
			else{
			$mensaje=$validacion;
			}

			echo "<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0 bgcolor='#ffffff'><tr><td><table border=0 cellspacing=5 cellpadding=2><tr><td height='5'></td></tr><tr><td class='normal' height='25px'>&nbsp;$mensaje </td></tr><tr><td height='5'></td></tr>";
				if ($validacion!=1){
			echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."m&idu=" .$array_valores[$idu] ."' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ATRAS ."' border=0></a></td></tr>";
				}
				else{
			echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
				}
				echo "</table></td></tr></table>";
				?>