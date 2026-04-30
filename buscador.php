<?

$frase=$_POST['palabra'];
if ($frase != ''){
$frase=strtolower($frase);
$host=$_SERVER['HTTP_HOST'];
$script=$_SERVER['SCRIPT_NAME'];
$script_real=split("/",$script);
for ($i=0;$i<count($script_real) - 1;$i++){
	$script_ .= $script_real[$i] . "/";
}
$ruta_acceso = "http://" . $host;

$ruta_acceso .= $script_;


$palabra=split(" ",$frase);
	$directorio=getcwd();
		$dir = $directorio;
	// Abrir un directorio conocido, y proceder a leer sus contenidos
	if (is_dir($dir)) {
	   if ($gd = opendir($dir)) {
		   while (($archivo = readdir($gd)) !== false) {
			  if (is_dir($archivo)){
				if ($archivo != '_logs' && $archivo != 'admin' && $archivo != '..' && $archivo != 'estilos' && $archivo != 'images' && $archivo != 'includes' && $archivo != 'modulos' && $archivo != 'xml' && $archivo != 'descargas' && $archivo != 'templates' && $archivo != 'js' && $archivo != 'temp'){
					$ruta=$directorio . "\\" . $archivo;
					$array_directorios[]=$ruta;
					//echo $array_directorios[] . "<br>";
				}
			}
		   }
		   closedir($gd);
	   }
	}
	$salto=0;
	
	for ($i=0;$i < count($array_directorios);$i++){
			if (is_dir($array_directorios[$i])) {
				 if ($gd = opendir($array_directorios[$i])) {
					 $mi_directorio=str_replace("\\", "/", $array_directorios[$i]);
					 $mi_adirectorio=split("/", $mi_directorio);
					 $tamano=count($mi_adirectorio);
					 $cont=0;
					 $sumacont=0;
					while (($archivo = readdir($gd)) !== false) {
						if ($archivo != '_logs' && $archivo != 'admin' && $archivo != '.' && $archivo != '..' && $archivo != 'estilos' && $archivo != 'images' && $archivo != 'includes' && $archivo != 'modulos' && $archivo != 'xml' && $archivo != 'descargas' && $archivo != 'templates' && $archivo != 'js' && $archivo != 'temp'){
							$archivo_corto=split("\.",$archivo);
							//echo $archivo . "<br>";
							if ($mi_adirectorio[$tamano-1] == '.'){
								if ($archivo_corto[1] == "php"){
									$devuelta=buscando($archivo_corto[0]);
									$cuantos=split(";",$devuelta);
									//$ruta_acceso_def = $ruta_acceso . "?pag=" . $archivo_corto[0] . "&idu=1";
								}
								else{
									$ruta_acceso_def = $ruta_acceso . $archivo;
								}
								if ($archivo == 'categorias.php' || $archivo == 'productos_amplia.php'|| $archivo == 'apartados.php'|| $archivo == 'productos.php'|| $archivo == 'descargas.php' || $archivo == 'foro_amplia.php'){
									
									for ($c=0;$c<count($cuantos);$c++){
										$ruta_acceso_def = $ruta_acceso . "?pag=" . $archivo_corto[0] . "&idu=" . $cuantos[$c];
										//echo $ruta_acceso_def . " " .$cont . " " . $archivo . " " . $sumacont . " ";

									//echo $ruta_acceso_def;
										$f1=fopen($ruta_acceso_def,"r");
										
										while(!feof($f1)){
											$z=fgets($f1,4000);
											$z=strtolower($z);
											$posicion=strpos($z,$frase);
											if ($posicion === false) {
												for ($r=0;$r<count($palabra);$r++){
													$posicion=strpos($z,$palabra[$r]);
													if ($posicion !== false){
														//recorro desde la posicion de la palabra buscando que sea una aparición válida, la consideraremos válida si despues de la misma no aparece > en la misma fila
														$devuelto=validaaparicion($z,$posicion,$palabra[$r]);
														if ($devuelto == 0){
															$inicio=$posicion - 12;
															if ($inicio < 0){
																$inicio=0;
															}
															$fin = 45;
															//echo $fin . " --> ";
															if (($fin + $inicio) > strlen($z)){
																$fin=strlen($z) - $inicio;
															}
															//echo $fin . "<br>";
															$resultados_texto[$cont][0] .= " ..." . substr($z,$inicio,$fin) . " ...";
															$resultados_texto[$cont][1] = $ruta_acceso_def;
															$resultados_texto[$cont][2]++;
															
															/*echo "<b>" .  $resultados_texto[$cont][0] . " </b>$cont<br>";
															echo "<b>" .  $resultados_texto[$cont][1] . " </b>$cont<br>";
															echo "<b>" .  $resultados_texto[$cont][2] . "</b>$cont<br>";
															*/
															$sumacont=1;
														}
													}
												}
											}
											else{
												$devuelto=validaaparicion($z,$posicion,$frase);
												if ($devuelto == 0){
													$inicio=$posicion - 12;
														if ($inicio < 0){
															$inicio=0;
														}
														$fin = 45;
														//echo $fin . " --> ";
														if (($fin + $inicio) > strlen($z)){
															$fin=strlen($z) - $inicio;
														}
														//echo $fin . "<br>";
													$sumacont=1;
													$resultados_texto[$cont][0] = " ..." . substr($z,$inicio,$fin) . " ...";
													$resultados_texto[$cont][1] = $ruta_acceso_def;
													$resultados_texto[$cont][2] = 100;
													
													/*echo "<b>" .  $resultados_texto[$cont][0] . " </b>$cont<br>";
													echo "<b>" .  $resultados_texto[$cont][0] . " </b>$cont<br>";
													echo "<b>" .  $resultados_texto[$cont][0] . " </b>$cont<br>";
													*/
												}
											}
										}
										fclose($f1);
										if ($sumacont == 1){
											//echo "hola<br>";
											$cont++;
										}
										$sumacont=0;
									}

								}
								/*else{
									$f1=fopen($ruta_acceso_def,"r");
									//echo $ruta_acceso_def . " " .$cont . " " . $archivo . " " . $sumacont . " ";
										while(!feof($f1)){
											$z=fgets($f1,4000);
											$z=strtolower($z);
											$posicion=strpos($z,$frase);
											if ($posicion === false) {
												for ($r=0;$r<count($palabra);$r++){
													$posicion=strpos($z,$palabra[$r]);
													if ($posicion !== false){
														$devuelto=validaaparicion($z,$posicion,$palabra[$r]);
														if ($devuelto == 0){
															$inicio=$posicion - 12;
															if ($inicio < 0){
																$inicio=0;
															}
															$fin = 45;
															//echo $fin . " --> ";
															if (($fin + $inicio) > strlen($z)){
																$fin=strlen($z) - $inicio;
															}
															//echo $fin . "<br>";
															$resultados_texto[$cont][0] .= " ..." . substr($z,$inicio,$fin) . " ...";
															$resultados_texto[$cont][1] = $ruta_acceso_def;
															$resultados_texto[$cont][2]++;
															//echo "<b>" .  $resultados_texto[$cont] . "</b>";
															$sumacont=1;
														}
													}
												}
											}
											else{
												$devuelto=validaaparicion($z,$posicion,$frase);
												if ($devuelto == 0){
													$inicio=$posicion - 12;
														if ($inicio < 0){
															$inicio=0;
														}
														$fin = 45;
														//echo $fin . " --> ";
														if (($fin + $inicio) > strlen($z)){
															$fin=strlen($z) - $inicio;
														}
														//echo $fin . "<br>";
													$sumacont=1;
													$resultados_texto[$cont][0] = " ..." . substr($z,$inicio,$fin) . " ...";
													$resultados_texto[$cont][1] = $ruta_acceso_def;
													$resultados_texto[$cont][2] = 100;
													//echo "<b>" .  $resultados_texto[$cont] . "</b>";
												}
											}
										}
										fclose($f1);
										if ($sumacont == 1){
											//echo "hola<br>";
											$cont++;
										}
										$sumacont=0;
									}*/

									/*$f1=fopen("temp/prueba.txt","w");
									fwrite($f1,$pagina_c);
									fclose($f1);*/
							
							}
							/*else{
								echo $mi_adirectorio[$tamano-1] . "/" . $archivo . "<br>";
							}*/
						}
						//echo $archivo . "<br>";
						//echo $cont . "<br>";
						//echo $resultados_texto[$cont] . "<br>";
						
						
						
					}
					closedir($gd);
				 }
			}
			//echo "hola" . $array_directorios[$i] . "<br>";
	}
	echo "<table border=0 cellspacing=0 cellpadding=0><tr><td class='titulo'>Resultados de la busqueda</td></tr>";
	echo "<tr><td height=10></td></tr>";
	echo "<tr><td class=normal><b>Resultados " . $cont . " para \"" . $frase. "\"</td></tr>";
	//ordeno el array por orden descendente
	/*for ($i=0;$i<$cont;$i++){
		for ($j=0;$j<$cont;$j++){
			if ($resultados_texto[$i][2] > $resultados[$j][2]){
				$temp[0][0]=$resultados_texto[$i][0];
				$temp[0][1]=$resultados_texto[$i][1];
				$temp[0][2]=$resultados_texto[$i][2];
				
			}
		}
	}*/

for($i=1;$i<$cont;$i++) // i contiene el número de elementos de la sublista.
{ 
  // Se intenta añadir el elemento i.
  $aux1=$resultados_texto[$i][0];
  $aux2=$resultados_texto[$i][1];
  $aux3=$resultados_texto[$i][2];
  for($j=$i-1;$j>=0;$j--) // Se recorre la sublista de atrás a adelante para buscar
  {                   // la nueva posición del elemento i.
    if($aux3<$resultados_texto[$j][2])  // Si se encuentra la posición:
    {
	  $resultados_texto[$j+1][0]=$aux1;
	  $resultados_texto[$j+1][1]=$aux2;
      $resultados_texto[$j+1][2]=$aux3; // Ponerlo
      break;          // y colocar el siguiente número.
    }
    else {             // si no, sigue buscándola.
      $resultados_texto[$j+1][0]=$resultados_texto[$j][0];
      $resultados_texto[$j+1][1]=$resultados_texto[$j][1];
      $resultados_texto[$j+1][2]=$resultados_texto[$j][2];
	}
  }
  if($j==-1){     // si se ha mirado todas las posiciones y no se ha encontrado la correcta
          $resultados_texto[0][0]=$aux1;
		  $resultados_texto[0][1]=$aux2;
		  $resultados_texto[0][2]=$aux3;// es que la posición es al principio del todo.
		  }
}
	


for ($i=0;$i<$cont;$i++){
	$formateado=formatea_resultado($resultados_texto[$i][0], $frase);
	$rank=obtener_rank($resultados_texto[$i][2], $frase);
	echo "<tr><td class=normal><img src='images/boton.gif' border=0> " . $formateado . "</td></tr>";	
	echo "<tr><td class=normal><a href='" . $resultados_texto[$i][1] . "' class='normal'>" . $resultados_texto[$i][1] ."</a></td></tr>";
	echo "<tr><td class=normal><i> " . $rank . "</i></td></tr>";
	echo "<tr><td class=normal height=10></td></tr>";
}
}
else{
	echo "<table border=0 cellspacing=0 cellpadding=0><tr><td class='titulo'>Resultados de la busqueda</td></tr>";
	echo "<tr><td height=10></td></tr>";
	echo "<tr><td class=normal><b>Por favor ponga la frase que quiere buscar</td></tr>";
}

?>
<tr><td height=15></td></tr>
<!-- <tr><td class='normal'><a href='#' onClick='history.back()'>Volver</a></td></tr> -->
</table>