<?
	$direccion = "<font class='navegacion'><a href='index2.php' class='navegacion'>" . Inicio . "</a>";

	if ($pag != ''){
		$pagina=$pag;
		$array_direccion= split ("/" , $pagina);
		$direccion .= " > <a href='?pag=" . $array_direccion[0] . "/" . $array_direccion[0] . "' class=navegacion>" . ucfirst($array_direccion[0]) . "</a>";

		//ahora saco a ver en que pagina estoy
		$longitud= strlen($array_direccion[1]);
		$terminacion=substr($array_direccion[1], $longitud -1, 1);
		if ($terminacion == "2"){
			$terminacion = substr($array_direccion[1], $longitud -2, 1);
			$estoy= substr($array_direccion[1], 0, $longitud - 2);
		}
		else{
			if ($terminacion == 'a' || $terminacion == 'm' || $terminacion == 'b' || $terminacion == 'd'){
				$estoy= substr($array_direccion[1], 0, $longitud - 1);
			}
			else{
				$estoy = $array_direccion[1];
			}
		}
		include ($estoy . ".php");
		
		switch ($terminacion){
			case "a" :
				$direccion .= " > Añadir ";
			break;
			case "b" :
				$direccion .= " > Eliminar ";
			break;
			case "m" :
				$direccion .= " > Modificar ";
			break;
			case d:
				$direccion .= " > Detalles ";
			break;
			default :
				$direccion .= " > ";
			break;		
		}

		$direccion .=  ESTOY . "</font>";
	}
	echo $direccion;


	
?>