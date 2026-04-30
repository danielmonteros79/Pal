<?
function conectar(){
	$conex=mysql_connect(SERVIDOR,USUARIO,PASSWORD) or die ("No se pudo conectar al host");
	mysql_select_db("pal",$conex);
	return $conex;
}

function consulta ($tabla, $accion, $campol, $condicionl, $valorl, $campoo, $orden, $segundacondicion='', $innerjoin='', $distinct='',$nombre='', $imagen=''){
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
		$sql .= " " . $tabla . " SET " . $campoo ." " . $campol . "".$nombre."" ;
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
			$dibujo = "<input type=password name=\"" . $nombre . "\" size=20";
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
				//$valor=str_replace("'","",$valor);//RCR mirar mañana
				$valor=substr($valor,1,strlen($valor) - 2);
			$dibujo .= $valor;
			}
			$dibujo .= "</textarea>";
			break;
		case 4:
			$dibujo = "<input type=file name=" .$nombre . " size=20";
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
		case 11:
		/*
			include("editor/fckeditor.php") ;
			$dibujo2 = $oFCKeditor = new FCKeditor($nombre) ;
			//$dibujo2 .= $oFCKeditor->ToolbarSet = 'MyToolbar';
			//$dibujo2 .= $oFCKeditor->BasePath = '/mgwit/admin/editor/' ;

			$oFCKeditor->BasePath = '/mgwit/admin/editor/' ;
			
			if ($valor !=''){
				$valor=substr($valor,1,strlen($valor) - 2);
			}
			//var_dump($valor);
			$oFCKeditor->BasePath=
			$dibujo2 = $oFCKeditor->Value		= $valor ;
			$dibujo = $oFCKeditor->Create() ;
			*/
			break;
		case 12:
			$conex=conectar();
			$consulta_dibu="SELECT * from iconos";
			$resultado_dibu=mysql_query($consulta_dibu,$conex);
			$dibujo = "<table border=0>";
			$salto_dibu=0;
			while ($fila_dibu=mysql_fetch_row($resultado_dibu)){
				if ($salto_dibu == 0){
					$dibujo .= "<tr>";
				}
				if ($salto_dibu <= 1){
					$dibujo .= "<td><img src='../images/" . $fila_dibu[2] . "' border=0 width=60 alt='" . $fila_dibu[1] . "'><input type=radio name=" . $nombre ." value=" . $fila_dibu[0];
					if ($valor == "'" .$fila_dibu[2] . "'"){
						$dibujo .= " checked";	
					}
					$dibujo .= "></td>";
					$salto_dibu ++;
				}
				if ($salto_dibu > 1){
					$salto_dibu=0;
					$dibujo .= "</tr>";
				}
			}
			if ($salto_dibu != 0){
				$dibujo .= "</tr>";
			}
			$dibujo .= "</table>";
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
		case 7:
			if (strlen($valor) < 9){
				$mensaje = "El campo " . $nombre ." no es correcto";
				break;
			}
			if(ereg("([0-9]{8})([A-Za-z]{1})", $nif, $regs) ) { //Is a NIF?
				$resto = $regs[1]%23;
				$clave= 'TRWAGMYFPDXBNJZSQVHLCKET';
				if(strtoupper($regs[2])!=$clave[$resto]){
					$mensaje = "El campo " . $nombre ." no es correcto";
					break;
				}
			}
		else if(ereg("([A-HK-NP-S]{1})([0-9]{7})([A-J0-9]{1})", $nif, $regs) ){
		  //Maybe it's a CIF
		  $sumapar = $regs[2][1]+$regs[2][3]+$regs[2][5];
		  $sumaimpar = 0;
		  for($ind=0 ; $ind<=6 ; $ind+=2){
			$dobledig = 2 * $regs[2][$ind];
			if($dobledig>=10){ //Suma de los dos dígitos del número
			  $dobledig = 1 + $dobledig-10;
			}
			$sumaimpar += $dobledig;
		  }
		  $sumaTotal = $sumapar + $sumaimpar;
		  $resto = $sumaTotal%10;
		  $resto = 10 - $resto;
		  if(is_numeric($regs[3])){
			if($resto == 10){ //Si resto = 10 el digito de control es 0.
			  $resto = 0;
			}
			if($regs[3] != $resto){
	      	  $mensaje = "El campo " . $nombre ." no es correcto";
			  break;
			}
		  }else{
			$letras = 'ABCDEFGHIJ';
			if($letras[$resto-1]!=$regs[3]){
	      	  $mensaje = "El campo " . $nombre ." no es correcto";
			  break;
			}
		  }
		}
		$mensaje=1;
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
p($archivo);
}
function formateafecha($valor){
	$array_fecha2=split('-',$valor);
	$afecha=$array_fecha2[2] . "-" . $array_fecha2[1] . "-" . $array_fecha2[0];
	$afecha=str_replace("'","",$afecha);
	return($afecha);
}
function formateafecha2($valor){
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

	$scripts = array("<script","</script");
	$sin_scripts = array("(script","(/script");
	
	//$texto = str_replace($sin_acentuadas, $acentuadas, $texto);
	//$texto = str_replace($sin_acentuadas2, $acentuadas2, $texto);
	//$texto = str_replace($sin_enye, $enye, $texto);
	$texto = str_replace($etiquetas, $sin_etiquetas, $texto);
	$texto = str_replace($scripts, $sin_scripts, $texto);

	return $texto;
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