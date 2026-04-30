<?
	include ('includes/configure.php');
	echo "<form name=formu method=post action='?pag=". DIRECTORIO ."/" . PREFIJO ."a'>";

	//Primero recojo los valores
	$a=$HTTP_POST_VARS;
	$f=$HTTP_POST_FILES;
	$i=0;
	$z=0;

		foreach($a as $k => $v) {
			$array_nombres[$i]=$k;
			if ($array_nombres[$i] == 'nombre'){
				$nombre=trim(escapeshellcmd($v));
			}
			if ($array_nombres[$i] == 'id_apartado'){
				$idu_apartado=$v;
			}
			if ($array_nombres[$i] == "texto_n"){
				$array_valores[$i]=$v;
				$top = $i;
				$texto_n=$array_valores[$i];
			}
			$array_valores[$i]=trim(escapeshellcmd($v));
			echo "<input type=hidden name=".$array_nombres[$i] . " value='".$array_valores[$i] . "'>";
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
				for ($j=0;$j<=$top && $validacion == 1;$j++){
					if ($array_nombres[$j] == 'nombre'){
						if ($array_valores[$j] != ''){
							$array_valores[$j] = $array_valores[$j] . ";" . $idu_apartado;
						}
					}
					$validacion=valido($array_nombres[$j],$array_valores[$j],$validaciones[$j]);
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

							//$texto .="'" . $cadenasubidos[$j] . "' , ";
							$imagen_subida="'" . $cadenasubidos[$j] . "'";
						}
						
						//saco la fecha de hoy
						$fecha=date("j-n-Y");
						$array_fecha=split("-",$fecha);
						$fechada=$array_fecha[2] . "-" . $array_fecha[1] . "-" . $array_fecha[0];
						$texto .= insertar($fechada);
						
						//$texto .= "'" .$fecha . "'";
						$texto = substr($texto,0,strlen($texto) -2);
						//$consulta=consulta(TABLA, 'INSERT','', '', $texto, '', '');
						$consulta="insert into categorias set id_apartado=$id_apartado,nombre='$nombre', imagen=$imagen_subida, fecha='$fecha'";

				if ($resultado=mysql_query($consulta,$conex)){
					$mensaje .= " Se ha insertado correctamente.";
					$consulta2="SELECT * FROM " . TABLA . " where nombre = '" . $nombre . "' order by id DESC";
					$resultado2=mysql_query($consulta2,$conex);
					$fila2=mysql_fetch_row($resultado2);
					$consulta3="INSERT INTO textos (id_categoria,texto,imagen) VALUES (". $fila2[0] . ",'" . $texto_n . "'," . $imagen_subida . ")";
					$resultado3=mysql_query($consulta3,$conex);
					$consulta4="SELECT * from categorias order by id DESC";
					$resultado4=mysql_query($consulta4,$conex);
					$fila4=mysql_fetch_row($resultado4);
					$linea = "define (\"categorias_" . $fila4[0] . "\",\";;\");"; 
					$f1=fopen("../includes/metatags.php","r");
					while (!feof($f1)){
						$linea_act = fgets($f1,5600);
						if ($linea_act != "?>"){
							$array_datos[] = $linea_act;//Omito longitud porque asi alcanza hasta el final de linea
						}
					}
					fclose($f1);
					$escribo = "";
					for ($i=0;$i < count($array_datos);$i++){
						$escribo .= $array_datos[$i];
					}
					$escribo .= $linea;
					$escribo .= "\r\n";
					$escribo .= "?>";
					$f1=fopen("../includes/metatags.php","w");
					fwrite($f1,$escribo);
					fclose($f1);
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
			echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
				}
				echo "</table></td></tr></table>";
				?>