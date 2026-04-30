<?
/******************************************************************
* Generador de XML v 1.0 rcalzado@infortelecom.es
*	Este archivo generará el xml de manera dinámica para cada 
*	apartado, para posteriormente ser atacado desde un archivo php
*	22/11/06 --Version Beta--
*
******************************************************************/

function genera_XML ($id,$tabla,$archivo){
	include ("includes/conex.php");
	include ("includes/configuracion/" . $archivo);
	//echo "includes/configuracion/" . $archivo;
	
	$arraydatos=split(';', $paginada);
		if ($archivo=='imagenes.php'){
			$consulta=CONSULTA2;
			$campos=split(";",CAMPOS2);
			$valores=split(";",VALORES2);
		}
		else{
			$consulta=CONSULTA;
			$campos=split(";",CAMPOS);
			$valores=split(";",VALORES);
		}
	$resultado=mysql_query($consulta,$conex);
	//echo $consulta;
	//Genero mi xml con la estructura a utilizar
	$estructura = "<?xml version=\"1.0\" encoding=\"ISO-8859-1\"?>";
	$estructura .= "<documento>";
	$acentuadas = array("á", "é", "í", "ó", "ú", "Á", "É", "Í", "Ó", "Ú");
	$sin_acentuadas=array("%a", "%e", "%i", "%o", "%u", "%A", "%E", "%I", "%O", "%U");
	
	$acentuadas2 = array("&aacute;", "&eacute;", "&iacute;", "&oacute;", "&uacute;", "&Aacute;", "&Eacute;", "&Iacute;", "&Oacute;", "&Uacute;");
	$sin_acentuadas2=array("%a", "%e", "%i", "%o", "%u", "%A", "%E", "%I", "%O", "%U");

	$enye= array("&ntilde;","&Ntilde;");
	$sin_enye= array("%n","%N");

	$etiquetas = array("<","</");
	$sin_etiquetas=array("@","@&");

	$scripts = array("<script","</script");
	$sin_scripts = array("(script","(/script");
	
		while ($fila=mysql_fetch_row($resultado)){
			$estructura .="<categoria>";
			for ($i=0;$i<count($campos);$i++){
				
				$dato=$valores[$i];
				if ($campos[$i] == 'texto' || $campos[$i] == 'descripcion' || $campos[$i] == 'mensaje' || $campos[$i] == 'titulo'){
					$fila[$dato] = str_replace($acentuadas, $sin_acentuadas, $fila[$dato]);
					$fila[$dato] = str_replace($acentuadas2, $sin_acentuadas2, $fila[$dato]);
					$fila[$dato] = str_replace($enye, $sin_enye, $fila[$dato]);
					$fila[$dato] = str_replace($scripts, $sin_scripts, $fila[$dato]);
					$fila[$dato] = str_replace($etiquetas, $sin_etiquetas, $fila[$dato]);

				}
				$estructura .= "<" . $campos[$i] . ">" . $fila[$dato] . "</" . $campos[$i] . ">";
			}
			$estructura .="</categoria>";
		}
	



	$estructura .= "</documento>";
	
//echo $estructura;
	//Una vez hecho esto escribo el fichero xml
	$ruta_xml="xml/xml". time() . ".xml";
	$f1=fopen($ruta_xml,"w");
	
	fwrite($f1,$estructura);

	#cerramos el fichero

	fclose($f1); 

	return $ruta_xml;

}

//Parseando el documento xml

//Analizo el documento y recojo sus datos
function analizar_documento($parser,$documento){
if (!($fp = fopen($documento, "r"))) {
   die("No se puede abrir el fichero xml");
}

while ($data = fread($fp, 4096)) {
   if (!xml_parse($parser, $data, feof($fp))) {
       die(sprintf("XML error: %s at line %d",
                   xml_error_string(xml_get_error_code($parser)),
                   xml_get_current_line_number($parser)));
   }
}
xml_parser_free($parser);
}

function inicio_elemento($parser,$etiqueta,$atributos){
	global $elemento_actual;
	$elemento_actual=$etiqueta;
}
function fin_elemento($parser,$etiqueta){
}

function datos ($parser, $dato){
	global $valores, $variables,$elemento_actual;
	//echo $elemento_actual . " --> " . $dato . "<br>";
	$variables[]=$elemento_actual;
	$valores[]=$dato;
}

function parsear_XML($documento){
	//aqui creo el parser de xml y defino sus metodos

	$parser=xml_parser_create();
			//defino opciones para este parser
			xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, 0);
			xml_parser_set_option($parser, XML_OPTION_TARGET_ENCODING, "ISO-8859-1");
			xml_parser_set_option($parser, XML_OPTION_SKIP_WHITE, 1);
	xml_set_element_handler($parser, "inicio_elemento", "fin_elemento");
	xml_set_character_data_handler($parser, "datos");


	analizar_documento($parser, $documento);
}

function eliminar_XML ($documento){
	unlink($documento);
}