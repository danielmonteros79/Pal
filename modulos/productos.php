<?
$cont=0;
	$productos .= "<table border=0 cellspacing=0 cellpadding=0";
	if (POSICION_PRODUCTOS == 'abajo'){
		$productos .= " width='100%'";
		$productos .= " bgcolor='#" . COLOR_MODULO_PRODUCTOS ."'><tr><td class=titulo bgcolor='#" . COLOR_CABECERA_MODULO_PRODUCTOS ."' colspan=2><b>Productos</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='?pag=productos&idu=" . $idu . "' class='paginado' align=right>(Listado)</a></td></tr><tr><td height=10></td></tr>";
	}
	else{
		$productos .= " width='100%'";
		$productos .= " bgcolor='#" . COLOR_MODULO_PRODUCTOS ."'><tr><td class=normal bgcolor='#" . COLOR_CABECERA_MODULO_PRODUCTOS ."'><b>Productos</b></td></tr>";
	}
	$consulta2="SELECT * from productos where id_categoria = " . $idu;
	$resultado2=mysql_query($consulta2,$conex);
	if (mysql_num_rows($resultado2) > 0){
		while ($fila2=mysql_fetch_row($resultado2)){
			if (POSICION_PRODUCTOS == 'abajo'){
				if ($fila2[4] != ''){
					$ruta= DIR_IMAGENES . "/" . $fila2[4];
					list($width, $height) = getimagesize($ruta);
					if ($width < 150){
						$ancho = $width;
					}
					else{
						$ancho = 150;
					}
					$imagen = "<img src='" . $ruta . "' border=0 width='" . $ancho . "' alt='" . $fila2[2] . "' title='" . $fila2[2] . "' name='" . $fila2[2] . "'></a>";
				}
				$descrip = substr($fila2[5],0,100);
				$descrip = quitaetiquetas($descrip);
				$productos .= "<tr><td class='normal'><a href='?pag=productos_amplia&idu=" . $fila2[0] ."' class='normal'>" . $imagen . "</a></td>";
				$productos .= "<td class='normal'><b>" . $fila2[2] . "</b><p>" . $descrip . "</p><p align='right'><a href='?pag=productos_amplia&idu=" . $fila2[0] ."' class='normal'> Más información del producto </a></p></td></tr>";
				$productos .= "<tr><td height=10></td></tr><tr><td colspan=2><hr></td></tr><tr><td height=10></td></tr>";

			}
			else{
				if ($cont < 10){
					$productos .= "<tr><td class='normal'><a href='?pag=productos_amplia&idu=" . $fila2[0] ."' class='normal'>" . $fila2[2] . "</a></td></tr>";
				}
				$cont++;
			}
		}
		if (POSICION_PRODUCTOS != 'abajo'){
			$productos .= "<tr><td class='paginado'><a href='?pag=productos&idu=" . $idu . "' class='paginado'>Ver todos</td></tr>";
		}
	}
	else{
		$productos .= "<tr><td class=normal>No hay productos</td></tr>";
	}
	$productos .= "</table>";
//echo $productos;

?>