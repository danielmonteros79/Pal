<?
	$conex=mysql_connect(SERVIDOR,USUARIO,PASSWORD) or die ("No se pudo conectar al host");			
	mysql_select_db("pal",$conex);
?>