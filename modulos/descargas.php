<?
$cont=0;
	$descargas .= "<table border=0 cellspacing=0 cellpadding=0";
	if (POSICION_DESCARGAS == 'arriba' || POSICION_DESCARGAS == 'abajo'){
		$descargas .= " width='" . ANCHO_MODULOS . "%'";
	}
	else{
		$descargas .= " width='100%'";
	}
	$descargas .= " bgcolor='#" . COLOR_MODULO_DESCARGAS ."'><tr><td class=normal bgcolor='#" . COLOR_CABECERA_MODULO_DESCARGAS ."'><b>Descargas</b></td></tr>";
	$consulta2="SELECT * from descargas where id_categoria = " . $idu;
	$resultado2=mysql_query($consulta2,$conex);
	if (mysql_num_rows($resultado2) > 0){
		while ($fila2=mysql_fetch_row($resultado2)){
			if ($cont < 10){
				$ruta_descargas = "descargas/" . $fila2[3];
				$descargas .= "<tr><td class='normal'><a href='#' onClick=\"archivo('" . $ruta_descargas . "')\" class='normal'>" . $fila2[2] . "</a></td></tr>";
			}
			$cont++;
		}
		$descargas .= "<tr><td class='paginado'><a href='?pag=descargas&idu=" . $idu . "' class='paginado'>Ver todos</td></tr>";
	}
	else{
		$descargas .= "<tr><td class=normal>No hay descargas</td></tr>";
	}
	$descargas .= "</table>";
//echo $descargas;
?>