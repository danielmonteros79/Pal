<?
	$direccion = "<font class='navegacion'><a href='index.php' class='navegacion'>" . Inicio . "</a> > ";
	//$direccion .= $pag;
	//include ("includes/" .$pag .".php");
	//$direccion .= " > " . ESTOY . " > " . $titulo;
	switch ($pag){
	
	case "apartados":
		$consulta_navegacion="SELECT * from apartados where id=" . $id_x_navegacion;
		$resultado_navegacion=mysql_query($consulta_navegacion,$conex);
		$fila_navegacion=mysql_fetch_row($resultado_navegacion);
		$direccion .= $fila_navegacion[1];
	break;
	case "categorias":
		$consulta_navegacion="SELECT * from categorias inner join apartados on categorias.id_apartado=apartados.id where categorias.id=" . $id_x_navegacion;
		$resultado_navegacion=mysql_query($consulta_navegacion,$conex);
		$fila_navegacion=mysql_fetch_row($resultado_navegacion);
		$direccion .= "<a href='?pag=apartados&idu=" . $fila_navegacion[5] ."' class='navegacion'>" . $fila_navegacion[6] . "</a> > " . $fila_navegacion[2];
	break;
	case "productos":
		$consulta_navegacion="SELECT * from categorias inner join apartados on categorias.id_apartado=apartados.id where categorias.id=" . $id_x_navegacion;
		$resultado_navegacion=mysql_query($consulta_navegacion,$conex);
		$fila_navegacion=mysql_fetch_row($resultado_navegacion);
		$direccion .= "<a href='?pag=apartados&idu=" . $fila_navegacion[5] ."' class='navegacion'>" . $fila_navegacion[6] . "</a> > <a href='?pag=categorias&idu=" . $fila_navegacion[0] ."' class='navegacion'>" . $fila_navegacion[2] . "</a> > Productos";
	break;
	case "productos_amplia":
		$consulta_navegacion="SELECT * from productos inner join (categorias inner join (apartados) on categorias.id_apartado = apartados.id ) on productos.id_categoria = categorias.id where productos.id = " . $id_x_navegacion;
		$resultado_navegacion=mysql_query($consulta_navegacion,$conex);
		$fila_navegacion=mysql_fetch_row($resultado_navegacion);
		$direccion .= "<a href='?pag=apartados&idu=" . $fila_navegacion[12] ."' class='navegacion'>" . $fila_navegacion[13] . "</a> > <a href='?pag=categorias&idu=" . $fila_navegacion[7] ."' class='navegacion'>" . $fila_navegacion[9] . "</a> > <a href='?pag=productos&idu=" . $fila_navegacion[7] ."' class='navegacion'> Productos</a> > " . $fila_navegacion[2];
	break;
	case "descargas":
		$consulta_navegacion="SELECT * from categorias inner join apartados on categorias.id_apartado=apartados.id where categorias.id=" . $id_x_navegacion;
		$resultado_navegacion=mysql_query($consulta_navegacion,$conex);
		$fila_navegacion=mysql_fetch_row($resultado_navegacion);
		$direccion .= "<a href='?pag=apartados&idu=" . $fila_navegacion[5] ."' class='navegacion'>" . $fila_navegacion[6] . "</a> > <a href='?pag=categorias&idu=" . $fila_navegacion[0] ."' class='navegacion'>" . $fila_navegacion[2] . "</a> > Descargas";
	break;
	case "foro":
		$direccion .= "<a href='?pag=foro' class='navegacion'> Foro</a>";
	break;
	case "foroa":
		$direccion .= "<a href='?pag=foro' class='navegacion'> Foro</a> > Añadir nuevo tema";
	break;
	case "foroa2":
		$direccion .= "<a href='?pag=foro' class='navegacion'> Foro</a> > Añadir nuevo tema";
	break;
	case "foro_amplia":
		$direccion .= "<a href='?pag=foro' class='navegacion'> Foro</a> > Leer tema";
	break;
	case "foror":
		$direccion .= "<a href='?pag=foro' class='navegacion'> Foro</a> > Responder tema";
	break;
	case "foror2":
		$direccion .= "<a href='?pag=foro' class='navegacion'> Foro</a> > Responder tema";
	break;
	case "login":
		$direccion .= " Login socios";
	break;
	case "carro":
		$direccion .= " Cesta de la Compra";
	break;
	case "pedido":
		$direccion .= " Realizar Pedido";
	break;
	case "pago":
		$direccion .= " Pedido realizado";
	break;
	}

	$direccion .= "</font>";
	echo $direccion ;

	
?>