<?
//defino la funcion escribefichero para guardar los logs de los errores

function escribefichero($id,$descripcion){
	$fecha=date("d/m/Y H:i");
	$ip = getenv("REMOTE_ADDR"); 
	$host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
	$linea= $id . " \t " . $descripcion . " \t " . $ip . " " . $host . " \t " . $fecha . "\r\n";
	//Compruebo el tamaño del archivo
	$tamano=filesize("_logs/logs.txt");
	$maximo=2000 * 1024; //2 Mb
	if ($tamano > $maximo){
		rename ("_logs/logs.txt","_logs/logs" . date("d_m_Y_H_i") .".txt");
		unlink ("_logs/logs.txt");
	}

		$f1=fopen("_logs/logs.txt" , "a");
		fwrite($f1,$linea);

		#cerramos el fichero

		fclose($f1); 

}


// definir el nivel de reporte de errores para este script
error_reporting(E_USER_ERROR | E_USER_WARNING | E_USER_NOTICE | E_WARNING | E_NOTICE);

// funcion de gestion de errores
function miGestorErrores($num_err, $cadena_err, $archivo_err, $linea_err)
{
	//echo $cadena_err . " " . $archivo_err . " " .$linea_err;
  switch ($num_err) {
  case E_USER_ERROR:
	$descripcion= "Mensaje de error generado por el usuario";
	escribefichero($cadena_err,$descripcion);
   break;
  case E_USER_WARNING:
   $descripcion= "Mensaje de advertencia generado por el usuario";
	escribefichero($cadena_err,$descripcion);
   break;
  case E_USER_NOTICE:
   $descripcion= "Mensaje de aviso generado por el usuario";
	escribefichero($cadena_err,$descripcion);
   break;
   case E_NOTICE:
	$descripcion= "Aviso en tiempo de ejecucion";
	escribefichero($cadena_err,$descripcion);
   break;
   case E_WARNING:
	   $existe=strpos($cadena_err,"No such file or directory");
	   if ($existe === false){
		echo "";
		$descripcion= "Advertencia en tiempo de ejecucion";
		escribefichero($cadena_err,$descripcion);
	   }
	   else{
		   $descripcion= "No existe fichero";
		   escribefichero($cadena_err,$descripcion);
		   echo "<script language=javascript>document.location.href='index.php?pag=error';</script>";
		   
	   }
   break;
  default:
   $descripcion= "Otros errores no definidos";
	escribefichero($cadena_err,$descripcion);
   //echo "<script language=javascript>document.location.href='index.php?id=error';</script>";
   break;
  }
}
?>