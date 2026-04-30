<?
function conectar(){
	$conex=mysql_connect(SERVIDOR,USUARIO,PASSWORD) or die ("No se pudo conectar al host");
	mysql_select_db("pal",$conex);
	return $conex;
}

function consulta ($tabla, $accion, $campol, $condicionl, $valorl, $campoo, $orden, $segundacondicion='', $innerjoin='', $distinct=''){
	$sql = $accion;
	if ($accion == "SELECT"){
		if ($distinct !=''){
		$sql .= " distinct " . $distinct . " from " . $tabla;
		}
		else{
		$sql .= " * from " . $tabla;
		}
		if ($innerjoin != ''){
		$sql .= " " . $innerjoin;
		}
		if ($campol != ''){
			for($i=0; $i< strlen($valorl) && $limite == 0; $i++) {
				$ch=substr($valorl,$i,$i+1);
				if($ch < "0" || $ch > "9") {
					$limite =1;
				}
				else{
					$limite =0;
				}
			}
			if ($limite == 0){
			$sql .= " where " . $campol . " " . $condicionl . " " . $valorl;
			}
			else{
			$sql .= " where " . $campol . " " . $condicionl . " '" . $valorl . "'";
			}
			if ($segundacondicion != ''){
			$sql .= " " . $segundacondicion;
			}
		}
		if ($orden != ''){
			$sql .= " order by " . $campoo . " " . $orden;
		}
	}
	if ($accion == "INSERT"){
		$inserts=split(';', INSERTS);
		$limita=count($inserts);
		$sql .= " INTO " . $tabla . "(";
			for ($i=0;$i<$limita;$i++){
				$sql .= $inserts[$i];
				if ($i != ($limita - 1)){
				$sql .= ", ";
					}
			}
			$sql .= ") VALUES (" . $valorl . ")";
	}
	if ($accion == "UPDATE"){
		$sql .= " " . $tabla . " SET " . $campoo ;
		 if ($campol != ''){
			$sql .= " where " . $campol . " " . $condicionl . " " . $valorl;
		 }
	}
	if ($accion == "DELETE"){
		$sql .= " from " . $tabla;
		if ($campol != ''){
			for($i=0; $i< strlen($valorl) && $limite == 0; $i++) {
				$ch=substr($valorl,$i,$i+1);
				if($ch < "0" || $ch > "9") {
					$limite =1;
				}
				else{
					$limite =0;
				}
			}
			if ($limite == 0){
			$sql .= " where " . $campol . " " . $condicionl . " " . $valorl;
			}
			else{
			$sql .= " where " . $campol . " " . $condicionl . " '" . $valorl . "'";
			}
		}

	}
	return $sql;
}

function insertar($valor){
	if ($valor == ''){
		$limite = 1;
	}
	else{
		$limite=0;
	}
	//$cadena1 .= $nombre . ", ";
	for($i=0; $i< strlen($valor) && $limite == 0; $i++) {
		$ch=substr($valor,$i,$i+1);
		if($ch < "0" || $ch > "9") {
			$limite =1;
		}
		else{
			$limite =0;
		}
	}
	if ($limite == 1){
	$cadena2 .= "'" .$valor . "', ";
	}
	else{
	$cadena2 .= $valor .", ";
	}
	return $cadena2;
}

function actualizar($nombre,$valor){
	$limite=1;
	for($i=0; $i< strlen($valor) && $limite == 0; $i++) {
		$ch=substr($valor,$i,$i+1);
		
		if($ch < "0" || $ch > "9") {
			$limite =1;
		}
		else{
			$limite =0;
		}
	}
	if ($limite == 1){
	$cadena2 .= $nombre . "='" .$valor . "', ";
	}
	else{
	$cadena2 .= $nombre . "=" . $valor .", ";
	}
	return $cadena2;
}

function formateanombre($nombre, $apellidos){
	//Para saber tu nombre
	 $tellamas ='';
	if ($nombre != ''){
	  $nombre=split(" ",$nombre);
	  $limite=count($nombre);
	  for ($i=0;$i <$limite; $i++){
	  $tellamas .= ucfirst(strtolower($nombre[$i]));
	  $tellamas .= " ";
	  }
	}
	if ($apellidos != ''){
	  $apellidos=split(" ",$apellidos);
	  $limite=count($apellidos);
	  for ($i=0;$i <$limite; $i++){
	  $tellamas .= ucfirst(strtolower($apellidos[$i]));
	  $tellamas .= " ";
	  }
	}
return $tellamas;
}
function paginacion ($numnot, $campo='', $condicion ='', $valor='', $segunda='', $innerjoin='', $distinct='',$tabla=''){
	//Paginacion rcr
	$cont=0;
	$paginados = '';
				 if (!isset($numnot)){
							//Si no existe la variable $numnot le asigno
							$numnot=1;
						 }
					
					 $inicio=$numnot - 1;
					 $inicio=$inicio * LIMITE;
					 $final=$inicio + LIMITE;
				//Hago la consulta
				$conex=conectar();
				if ($tabla != ''){
					$consulta=consulta($tabla, 'SELECT', $campo, $condicion, $valor, '', '', $segunda, $innerjoin, $distinct);
				}
				else{
					$consulta=consulta(TABLA, 'SELECT', $campo, $condicion, $valor, '', '', $segunda, $innerjoin, $distinct);
				}
				$resultado=mysql_query($consulta,$conex);
				//$paginados .= "<table border=0 cellspacing=0 cellpadding=0 width=100% >";
				//numero total de resultados
					$num_total=mysql_num_rows($resultado);
					$num_paginas=ceil($num_total / LIMITE);
					$inize=$inicio + 1;
						if ($num_total < $final){
							$finize=$num_total;
						}
						else{
							$finize=$final;
						}
						$paginados .= $inize . ';' . $finize . ';' . $inicio . ';' . $final . ';' . $num_paginas . ';' . $num_total; 
	return $paginados;

}

function dibuja($nombre,$tipo,$valor,$bloqueo='',$valor2=''){
	//Esta funcion dibuja los input en los formularios 0->text 1->password 2->select 3->textarea
	switch($tipo){
		case 0:
			$dibujo = "<input type=text name=" . $nombre . " size=20";
			if ($valor !=''){
			$dibujo .= " value=" . $valor;
			}
			if ($bloqueo != ''){
			$dibujo .= " readonly";
			}
			$dibujo .= ">";
			break;
		case 1:
			$dibujo = "<input type=password name=" . $nombre . " size=20";
			/*if ($valor !=''){
			$dibujo .= " value=" . $valor;
			}
			*/
			if ($valor !=''){
			$dibujo .= " value=tikilr";
			}
			$dibujo .= ">";
			break;
		case 2:			
			$dibujo = "<select class=azul name=" . $nombre;
			if ($valor != ''){
			$dibujo .= $valor;
			}
			$dibujo .= ">";
			break;
		case 3:
			$dibujo = "<textarea name=" . $nombre . " cols=20 rows=6>";
			if ($valor !=''){
				$valor=str_replace("'","",$valor);
			$dibujo .= $valor;
			}
			$dibujo .= "</textarea>";
			break;
		case 4:
			$dibujo = "<input type=file name=" .$nombre . "size=20";
			$dibujo .= ">";
			if ($valor !=''){
				
				//$fich = str_replace("'","",$valor);
				//$ruta= "'archivos/" . $fich . "'";
			$dibujo .= "<br>Archivo actual: " . $valor . "";
			}
			break;
		case 5:
			$dibujo = "<select multiple name=" . $nombre . "[] style='width:155px;' >";
			break;
		case 6:
			$dibujo = "<input type=radio name=" . $nombre . " value=" . $valor . " class='nada'>";
			break;
		case 7:
			$dibujo = "<input type=checkbox name=" . $nombre;
			if ($valor !=''){
				$dibujo .= " value=" . $valor;
			}
			if ($bloqueo != ''){
				$dibujo .= " checked";
			}
			$dibujo .= " class='nada'>";
			break;
		case 8:
			$dibujo = "<input type=text readonly name=" . $nombre . " size=10";
			if ($valor !=''){
				$dibujo .= " value=" . $valor;
			}
			/*$array_hora=split(':', $valor2);
			$dibujo .= "><input type=text size=2 maxlength=2 name='hora" . $bloqueo ."' value=" .$array_hora[0] .">:<input type=text size=2 maxlength=2 name='minuto" . $bloqueo ."' value=" .$array_hora[1] .">";
			*/
			$dibujo .= ">";
			break;
		case 9:
			$dibujo = "<input type=hidden name=" .$nombre ;
			if ($valor != ''){
				$dibujo .= " value=" . $valor;
			}
			$dibujo .= ">";
			break;
		case 10:
			$dibujo = "<input type=text name=" . $nombre . " size=9 maxlength=9";
			if ($valor !=''){
			$dibujo .= " value=" . $valor;
			}
			if ($bloqueo != ''){
			$dibujo .= " readonly";
			}
			$dibujo .= ">";
			break;
	}
	
	return $dibujo;
	
}
function valido($nombre,$valor,$validacion,$tabla=''){
	switch ($validacion){
		case 0:
			$mensaje = 1;
			break;
		case 1:
			if ($valor ==""){
			$mensaje = "El campo " . $nombre ." no puede estar vacio";
			}
			else{
			$mensaje = 1;
			}
			break;
		case 2:
			$limite=0;
			for($i=0; $i< strlen($valor) && $limite == 0; $i++) {
			$ch=substr($valor,$i,1);
				if($ch < "0" || $ch > "9") {
					$limite =1;
				}
				else{
					$limite =0;
				}
			}
			
			if ($limite == 0){
				if (strlen($valor) > 9){
					$mensaje = "El campo " . $nombre ." no puede tener mas de 9 caracteres";
				}
				else{
				$mensaje=1;
				}
			}
			else {
				$mensaje = "El campo " . $nombre ." tiene que ser numerico";
			}
			break;
		case 3:
			if (ereg("^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@+([_a-zA-Z0-9-]+\.)*[a-zA-Z0-9-]{2,200}\.[a-zA-Z]{2,6}$", $valor ) ) {
			$mensaje=1;
				    }
				else {
	   				$mensaje= "El " . $nombre ." introducido no es valido, por favor rellene este campo y vuelva a intentarlo";
				    } 
		break;
		case 4:
			if ($valor ==""){
			$mensaje = "El campo " . $nombre ." no puede estar vacio";
			}
			else{
				if ($tabla == ''){
				$tabla=TABLA;
				}
				$condiciones=split(';',$valor);
					$conex=conectar();
					if (count($condiciones) > 1){
						$valor=$condiciones[0];
					$consulta = consulta($tabla,'SELECT', CAMPO_NO_REPEAT, '=', $valor, '', '','and id != '.$condiciones[1]);
					}
					else{
					$consulta = consulta($tabla,'SELECT', CAMPO_NO_REPEAT, '=', $valor, '', '');
					}
				$resultado=mysql_query($consulta,$conex);
				$numf=mysql_num_rows($resultado);
				if ($numf > 0){
					$mensaje = "El campo " . $nombre ." ya existe, pruebe otro";
					break;
				}
				else{
					$mensaje = 1;
				}
				/*if (strlen($valor) < 6 || strlen($valor) > 15){
					$mensaje = "El campo " . $nombre ." debe tener como minimo 6 caracteres y como maximo 15";
					break;
				}
				else{
					$mensaje = 1;
				}*/
				if (CAMPO_NO_REPEAT != "nombre" && CAMPO_NO_REPEAT != "referencia" && CAMPO_NO_REPEAT != "usuario"){
				if (ereg ("([*,/,-,+,&,%,#,?,¿,{,},!,\,<,>,(,),\",\.,;,:, ,])", $valor)){
					$mensaje = "El campo " . $nombre ." no puede tener esos caracteres";
					break;
					}
					else{
					$mensaje=1;
					}
				}
			}
		break;
		case 5:
			if ($valor == ""){
					$mensaje =1;
			}
			else{
			$limite=0;
			for($i=0; $i< strlen($valor) && $limite == 0; $i++) {
			$ch=substr($valor,$i,1);
				if($ch < "0" || $ch > "9") {
					$mensaje ="El campo " . $nombre . " tiene que ser numerico";
				}
				else{
					$mensaje =1;
				}
			}
			}
		break;
		case 6:
			if ($valor ==""){
			$mensaje = "El campo " . $nombre ." no puede estar vacio";
			}
			else{
				if ($tabla == ''){
				$tabla=TABLA;
				}
				$condiciones=split(';',$valor);
					$conex=conectar();
					if (count($condiciones) > 2){
						$valor=$condiciones[0];
					$consulta = consulta($tabla,'SELECT', CAMPO_NO_REPEAT, '=', $valor, '', '','and id != '.$condiciones[2] . ' and id_apartado = ' . $condiciones[1]);
					}
					else{
						$valor=$condiciones[0];
					$consulta = consulta($tabla,'SELECT', CAMPO_NO_REPEAT, '=', $valor, '', '',' and id_apartado = ' . $condiciones[1]);
					}
				$resultado=mysql_query($consulta,$conex);
				$numf=mysql_num_rows($resultado);
				if ($numf > 0){
					$mensaje = "El campo " . $nombre ." ya existe, pruebe otro";
					break;
				}
				else{
					$mensaje = 1;
				}
				/*if (strlen($valor) < 6 || strlen($valor) > 15){
					$mensaje = "El campo " . $nombre ." debe tener como minimo 6 caracteres y como maximo 15";
					break;
				}
				else{
					$mensaje = 1;
				}*/
				if (CAMPO_NO_REPEAT != "nombre" && CAMPO_NO_REPEAT != "referencia"){
				if (ereg ("([*,/,-,+,&,%,#,?,¿,{,},!,\,<,>,(,),\",\.,;,:, ,])", $valor)){
					$mensaje = "El campo " . $nombre ." no puede tener esos caracteres";
					break;
					}
					else{
					$mensaje=1;
					}
				}
			}
		break;

	}
	return $mensaje;
		
}
function generacodigo($length){
						 $miabc = "1234567890abcdefghijklmnopqrstuvwxyz";
						 for($i=0;$i<$length;$i++)
						 {
						 $private .= $miabc{rand(0,35)};
						 }
					   return $private;
}
function subirarchivo($nombre,$nombre2,$tamano,$antiguo='a'){
	if ($nombre!="") {
					$vacio="no";
					$extension=explode(".",$nombre2);
					$num=count($extension)-1;
					$num2=count($extension)-2;
					$ext=strtolower($extension[$num]);
					$nom=strtolower($extension[$num2]);
					$i=$nom;
					$tiempo=time();
					if(($ext=='jpg')||($ext=='gif')||($ext=='bmp')) {
					if($tamano<5000000) {
						$imag=$tiempo . $i . "." . $ext;
						if ($antiguo == ''){
							$antiguo='a';
						}
						$rutantes="../images/" . $imag;
						$ruta= "../images/" . $imag;
					if (!file_exists($rutantes)){
						rename($nombre,$ruta);
					}
					else{
						unlink($rutantes);
						rename ($nombre, $ruta);
					}
					return $imag;
					}
					else { 
					$error ="1 Error tamaño. Este archivo tiene $tamano y el maximo es 5 MB";
					
					return $error;
					} 
				} else { 
					$error= "1 Error extension Este archivo tiene extension .$ext y las permitidas son .jpg, .gif, .bmp";
					
					return $error;
				}
		}
}
function subirarchivo2($nombre,$nombre2,$tamano,$antiguo='a'){
	if ($nombre!="") {
					$vacio="no";
					$extension=explode(".",$nombre2);
					$num=count($extension)-1;
					$num2=count($extension)-2;
					$ext=strtolower($extension[$num]);
					$nom=strtolower($extension[$num2]);
					$i=$nom;			
					$tiempo=time();
					if(($ext=='doc')||($ext=='xls')||($ext=='txt')||($ext=='pdf')) {
					if($tamano<5000000) {
						$imag=$tiempo . $i.".".$ext;
						if ($antiguo == ''){
							$antiguo='a';
						}
						$rutantes="../descargas/" . $imag;
						$ruta= "../descargas/" . $imag;
					if (!file_exists($rutantes)){
						rename($nombre,$ruta);
					}
					else{
						$imag="1 Error " . $imag . " ya existe";
					}
					return $imag;
					}
					else { 
					$error ="1 Error tamaño. Este archivo tiene $tamano y el maximo es 5 MB";
					
					return $error;
					} 
				} else { 
					$error= "1 Error extension Este archivo tiene extension .$ext y las permitidas son .doc, .xls, .txt, .pdf";
					
					return $error;
				}
		}
}
function subirarchivo3($nombre,$nombre2,$tamano,$antiguo='a'){
	if ($nombre!="") {
					$vacio="no";
					$extension=explode(".",$nombre2);
					$num=count($extension)-1;
					$num2=count($extension)-2;
					$ext=strtolower($extension[$num]);
					$nom=strtolower($extension[$num2]);
					$i=$nom;			
					if(($ext=='jpg')||($ext=='gif')||($ext=='bmp')||($ext=='swf')) {
					if($tamano<5000000) {
						$imag="cabecera.".$ext;
						if ($antiguo == ''){
							$antiguo='a';
						}
						$rutantes="imagenes/" . $imag;
						$ruta= "imagenes/" . $imag;
					if (!file_exists($rutantes)){
						rename($nombre,$ruta);
					}
					else{
						unlink($ruta);
						rename($nombre,$ruta);
					}
					return $imag;
					}
					else { 
					$error ="1 Error tamaño. Este archivo tiene $tamano y el maximo es 5 MB";
					
					return $error;
					} 
				} else { 
					$error= "1 Error extension Este archivo tiene extension .$ext y las permitidas son .jpg, .gif, .bmp, .swf";
					
					return $error;
				}
		}
}
function subirarchivo4($nombre,$nombre2,$tamano,$antiguo='a'){
	if ($nombre!="") {
					$vacio="no";
					$extension=explode(".",$nombre2);
					$num=count($extension)-1;
					$num2=count($extension)-2;
					$ext=strtolower($extension[$num]);
					$nom=strtolower($extension[$num2]);
					$i=$nom;			
					if(($ext=='jpg')||($ext=='gif')||($ext=='bmp')||($ext=='swf')) {
					if($tamano<5000000) {
						$imag="cabecera.".$ext;
						if ($antiguo == ''){
							$antiguo='a';
						}
						$rutantes="../images/" . $imag;
						$ruta= "../images/" . $imag;
					if (!file_exists($rutantes)){
						rename($nombre,$ruta);
					}
					else{
						unlink($ruta);
						rename($nombre,$ruta);
					}
					return $imag;
					}
					else { 
					$error ="1 Error tamaño. Este archivo tiene $tamano y el maximo es 5 MB";
					
					return $error;
					} 
				} else { 
					$error= "1 Error extension Este archivo tiene extension .$ext y las permitidas son .jpg, .gif, .bmp, .swf";
					
					return $error;
				}
		}
}
function borrararchivo($archivo){
unlink($archivo);
}
function formateafecha($valor){ //fechas de tipo date
	$array_fecha2=split('-',$valor);
	$afecha=$array_fecha2[2] . "-" . $array_fecha2[1] . "-" . $array_fecha2[0];
	$afecha=str_replace("'","",$afecha);
	return($afecha);
}

function formateafecha2($valor){//fechas de tipo datetime
	$array_fecha=split(' ',$valor);

	//primero la fecha
	$array_fecha2=split('-',$array_fecha[0]);
	$afecha=$array_fecha2[2] . "-" . $array_fecha2[1] . "-" . $array_fecha2[0];
	$afecha=str_replace("'","",$afecha);

	//concateno la hora
	$afecha .= " " . $array_fecha[1];
	return($afecha);
}

function permisos($pagina){
	//spliteo el parametro pasado para recoger solo la pagina
	$array_paginas=split('/',$pagina);
	//spliteo para saber si es 2 la terminacion
	$termino=substr($array_paginas[1], strlen($array_paginas[1]) - 1,1);
	if ($termino != "2" && $pagina != "imprimir" ){
		$conex=conectar();
		$consulta="SELECT * from permisos where id_grupo=". $_SESSION['cat'] . " and permiso = '" . $array_paginas[1] . "'";
		$resultado=mysql_query($consulta,$conex);
		if (mysql_num_rows($resultado) > 0){
			$valor=1;
		}
		else{
			$valor = 0;
		}
	}
	else{
		$valor=1;
	}
	return $valor;
}
function traduce($texto){
	$acentuadas = array("á", "é", "í", "ó", "ú", "Á", "É", "Í", "Ó", "Ú");
	$sin_acentuadas=array("%a", "%e", "%i", "%o", "%u", "%A", "%E", "%I", "%O", "%U");

	$acentuadas2 = array("&aacute;", "&eacute;", "&iacute;", "&oacute;", "&uacute;", "&Aacute;", "&Eacute;", "&Iacute;", "&Oacute;", "&Uacute;");
	$sin_acentuadas2=array("%a", "%e", "%i", "%o", "%u", "%A", "%E", "%I", "%O", "%U");

	$etiquetas = array("<","</");
	$sin_etiquetas=array("@","@&");

	$enye= array("&ntilde;","&Ntilde;");
	$sin_enye= array("%n","%N");
	
	$texto = str_replace($sin_acentuadas, $acentuadas, $texto);
	$texto = str_replace($sin_acentuadas2, $acentuadas2, $texto);
	$texto = str_replace($sin_enye, $enye, $texto);
	$texto = str_replace($sin_etiquetas, $etiquetas, $texto);

	return $texto;
}
function buscando($archivo){
	//echo $archivo;
	$conex=conectar();
	switch ($archivo){
		case "categorias":
			$consulta="SELECT * from categorias";
		break;
		case "apartados":
			$consulta="SELECT * from categorias";
		break;
		case "productos":
			$consulta="SELECT * from productos";
		break;
		case "descargas":
			$consulta="SELECT * from descargas";
		break;
		case "productos_amplia":
			$consulta="SELECT * from productos";			
		break;
		case "foro":
			$consulta="SELECT * from foro";
		break;
		case "foro_amplia":
			$consulta="SELECT * from foro";
		break;
		default:
			$devuelta=1;
		break;
	}
	$resultado=mysql_query($consulta,$conex);
			while ($fila=mysql_fetch_row($resultado)){
				$devuelta .= $fila[0] . ";";
			}
			$devuelta = substr($devuelta,0,strlen($devuelta) -1);
			mysql_free_result($resultado);
	return $devuelta;

}
function formatea_resultado($resultado, $frase){
	$buscadas=split(" " , $frase);

	$etiquetas = array("<","</",">");
	$sin_etiquetas=array(" "," "," ");
	$resultado = str_replace($etiquetas, $sin_etiquetas, $resultado);

	for ($i=0;$i<count($buscadas);$i++){
		$resultado = str_replace($buscadas[$i], "<b>" . $buscadas[$i] . "</b>" , $resultado);
	}
	return $resultado;
}

function validaaparicion($frase,$posicion,$palabra){
	//lo primero que voy a validar va a ser la palabra, voy a descartar letras sueltas y pronombres
	$censurados= array ("a","b","c","d","e","f","g","h","i","j","k","l","ll","m","n","ñ","o","p","q","r","s","t","u","v","w","x","y","z");
	$censura2= array("el","la","lo","que","le","mi","me","te","tus","tu","ti","de","en","por","si","sin","so","tras","con","href");
	for ($i=0;$i<count($censura2) && $valido == 0;$i++){
		if ($palabra != $censura2[$i]){
			$valido =0;
		}
		else{
			$valido=1;
		}
	}
	if ($valido == 0){
		$longitud=strlen($frase);
		$valido = 0;
		$fin=0;
		$i=$posicion;
		//Con esto valido que no esté dentro de una etiqueta
		while ($i<$longitud && $fin == 0 && $valido == 0){
			$ch=substr($frase,$i,1);
			if($ch != ">") {
				if ($ch == "<"){
					$fin=1;
				}
				$valido=0;
			}
			else{
				$valido=1;
			}
			//echo $ch . "<br>";
			$i++;
		}

		if ($valido == 0){
			$i=$posicion;
			$inicio=$posicion -1;
			$fin=$posicion + strlen($palabra);
			//Ahora valido que no sea parte de una palabra
			
			for ($i=0;$i<count($censurados) && $valido == 0;$i++){
				if (substr($frase,$inicio,1) != $censurados[$i]){
					$valido=0;
				}
				else{
					$valido=1;
				}
			}
			for ($i=0;$i<count($censurados) && $valido == 0;$i++){
				if (substr($frase,$fin,1) != $censurados[$i]){
					$valido=0;
				}
				else{
					$valido=1;
				}
			}
			/*if ((substr($frase,$inicio,1) == "" || substr($frase,$inicio,1) == " " || substr($frase,$inicio,1) == "." || substr($frase,$inicio,1) == "," || substr($frase,$inicio,1) == ":" || substr($frase,$inicio,1) == ";" || substr($frase,$inicio,1) == ")"|| substr($frase,$inicio,1) == ".") && (substr($frase,$fin,1) == "" || substr($frase,$fin,1) == " ")){
				$valido = 0;
			}
			else{
				$valido = 1;
			}*/
		}
	}
	return $valido;
	//echo $valido;
}
function obtener_rank($resultado,$frase){
	if ($resultado >= 100){
		$devuelta="Resultado exacto: 100%";
	}
	else{
		$buscadas=split(" " , $frase);
		$cuantas=count($buscadas);
		$valor=($resultado*100) / $cuantas;
		$valor=($valor * 2)/10;
		$devuelta="Resultado relativo: " . $valor . "%";
	}
	return $devuelta;
}

function activa_tienda(){
	$f1=fopen("includes/carro.php","r");	
	while (!feof($f1)) {
		$array_datos[] = fgets($f1, 1024);		 
	}
	fclose($f1);

	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if ($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores_f=split(",",$array_datos2[$i]);
						
			$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
			if ($valores_f[0] == '"ESTADO"'){
				$comprar=$valores_f[1];
			}
		}
	}
	return $comprar;
}

function activa_precios(){
	$f1=fopen("includes/carro.php","r");
	while (!feof($f1)) {
		$array_datos[] = fgets($f1, 1024);
	}
	fclose($f1);

	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if ($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores_f=split(",",$array_datos2[$i]);
			//$titulo=str_replace("_"," de ",$valores[0]);
			//$lon=strlen($titulo);
			//$fin=$lon -2;
			$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
			if ($valores_f[0] == '"PRECIOS"'){
				$precios_act=$valores_f[1];
			}
		}
	}
	return $precios_act;
}

function activo_foro(){
	$f1=fopen("includes/foro.php","r");
	while (!feof($f1)) {
		$array_datos[] = fgets($f1, 1024);
	}
	fclose($f1);

	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if ($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores_f=split(",",$array_datos2[$i]);
			//$titulo=str_replace("_"," de ",$valores[0]);
			//$lon=strlen($titulo);
			//$fin=$lon -2;
			$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
			if ($valores_f[0] == '"ESTADO"'){
				$forear=$valores_f[1];
			}
		}
	}
	return $forear;
}

function crea_archivo_pasat($id){
	$conex=conectar();
	$consulta="SELECT * from pedidos where id = " . $id;
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	/*****************************************
	* Algoritmo de creación del archivo pedido
	* por PASAT INTERNET (traducción registro
	* base de datos)
	*****************************************/
$total=$fila[3] * 100;

$fila_arch = "M978" . $total . "\r\n";

	$productos=split(";",$fila[2]);
$numero_productos=count($productos);
$fila_arch .= $numero_productos . "\r\n";

	for ($i=0;$i<count($productos);$i++){
		$n_items=split("%",$productos[$i]); //$n_items[0] -> nºitems //$n_items[1] -> producto(referencia):precio
		$n_precio=split(":",$n_items[1]); // $n_precio[1] ->precio //$n_precio[0] -> producto(referencia)
		$n_referencia=split("/",$n_precio[0]); //$n_referencia[0] -> producto //$n_referencia[1] -> referencia)

		//*********************
		$numero=$n_items[0];
		$referencia=str_replace(")","",$n_referencia[1]);
		$referencia=str_replace("(","",$referencia);
		
		$descripcion=$n_referencia[0];
		$precio=$n_precio[1] * 100;
		$fila_arch .= $referencia . "\r\n";
		$fila_arch .= $descripcion . "\r\n";
		$fila_arch .= $numero . "\r\n";
		$fila_arch .= $precio . "\r\n";
	}
	$f1=fopen("temp/temp.html","w");
	fwrite($f1,$fila_arch);
	fclose($f1);
	
	
}

function quitaetiquetas($texto){
	for ($i=0;$i < strlen($texto);$i++){
		$stop=0;
		$ch=substr($texto,$i,1);
		if($ch == "<") {
			$t=0;
			for ($j=$i;$stop == 0;$j++){
				$ch2=substr($texto,$j,1);
				if ($ch2 == ">" || $j >= strlen($texto)){
					$array_quitar[] = substr($texto,$i,$t+1);
					$stop = 1;
				}
				$t++;
			}
		}
	}
	for ($z=0;$z<count($array_quitar);$z++){
		$texto = str_replace($array_quitar[$z], "", $texto);
	}
	return $texto;
}

function recogemetas($pagina,$id){
	$meta1=$pagina . "_" . $id;
	//echo $meta1;
	$f1=fopen("includes/metatags.php","r");
	while (!feof($f1)) {
		$array_datos[] = fgets($f1, 1024);		
	}
	fclose($f1);
	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if ($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores_f=split(",",$array_datos2[$i]);
			$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
			//echo $valores_f[0] . " -> " . $valores_f[1] . "<br>";
			if ($valores_f[0] == '"' . $meta1 . '"'){
				$metas=split(";",$valores_f[1]);
				$metatags = "<title>" . comas($metas[2],0) . "</title>" . "\r\n";
				$metatags .= "<META name='description' content='" . comas($metas[0],0) . "'>" . "\r\n";
				$metatags .= "<META name='keywords' content='" . comas($metas[1],0) . "'>" . "\r\n";
			}
		}
	}
	return $metatags;
}

function comas($texto,$opc){
	switch ($opc){
		case 0: //pone comas
			$devuelta = str_replace("%",",",$texto);
		break;
		case 1: //quita comas
			$devuelta = str_replace(",","%",$texto);
		break;
	}
return $devuelta;
}
function p($array, $title = ''){
	echo "<div style=\"float:left;text-align:left;background:#FFFF00;color:balck;border:1px solid black;margin:5;padding:5;\"><pre><strong>{$title}</strong>\n";
	print_r($array);
	echo "</div>";		
}

function d($array,$title = ''){
	echo "<div style=\"float:left;text-align:left;background:black;color:white;border:1px solid white;margin:5;padding:5;\"><pre><strong>{$title}</strong>\n";
	var_dump($array);
	echo "</div>";
}
?>