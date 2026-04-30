<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	
	
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
	
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	
	
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	$idu_apartado=$fila[1];
	if ($nfilas >0){
				
	//////////////////////////////
		$campos=split(';', CAMPOS);
		$names=split(';', NAMES);
		$types=split(';', TYPES);
		$columnas=split(';', COLUMNAS);
		$validaciones=split(';',VALIDACIONES);
		$numero=count($campos);
		//$empiezo=1;//normalmente es 1 ya que el id no se cuenta, pero se sumara 1 por cada campo que no se liste en el formulario, y que pille por delante del campo que se necesita.
		
		//Dibujo la primera parte del formulario que es la correspondiente a los archivos

?>
<form name=formu method=post enctype="multipart/form-data" action='?pag=<? echo DIRECTORIO ."/tiendaspm2"; ?>'>
<?
	//dibujo el formulario
	$salto=0;
	for ($i=0;$i<$numero;$i++)
	{
		if ($salto == 0)
		{
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class=listador valign=top>";
			if ($validaciones[$i] != 0)
			{
				echo "*&nbsp;";
			}
			echo $campos[$i] . "</td><td class=listador valign=top>";

			$dato=$columnas[$i];
		
			$valor=$fila[$dato];
		
			
			//Voy a controlar si se quiere imprimir o no
			
			if ($names[$i] == 'pagado'){
				$caja=dibuja($names[$i],$types[$i],'');
			}
			else{
				$caja=dibuja($names[$i],$types[$i],$valor);
			}
				echo "$caja";
			
			if (substr($caja,1,6) == "select"){
				if ($names[$i] == "pagado"){
					echo "<option value=0";
					if ($valor == 0){
						echo " selected";
					}
					echo ">Sin pagar</option><option value=1";
					if ($valor == 1){
						echo " selected";
					}
					echo ">Pagado</option>";
				}
				echo "</select>";
			}
			
				echo "</td>";
				$salto++;
		}
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	}
		//Coloco los botones
		
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
	//Boton de cancelar
	
	echo "<td align='right'><a href='?pag=" . DIRECTORIO . "/tiendasp'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a>";
	//Boton de imprimir
	//Boton de aceptar
	echo "<a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr></table></td></tr></form>";
	echo "<tr><td height=10></td></tr>";
	echo "<tr><td class='normal' colspan=2><b>Pedido:</b> </td></tr>";
	
	$productos=split(";",$fila[2]);
	
	for ($i=0;$i<count($productos);$i++)
	{
		$productos2=split('%',$productos[$i]);
		$productos3=split(':',$productos2[1]);
		$total= $productos2[0] * $productos3[1];
		echo "<tr><td class='normal' colspan=2>" . $productos3[0] . " " . $productos2[0] . " x " . $productos3[1] ."=" . $total ."</td></tr>";
	}
	
	echo "<tr><td height=10></td></tr><tr><td colspan=2 class='normal'>Total: " . $fila[3] . "</td></tr>";

	$consulta2="SELECT * from modulos_pago where id = " . $fila[5];
	
	$resultado2=mysql_query($consulta2,$conex);
	$fila2=mysql_fetch_row($resultado2);
	
	echo "<tr><td height=10></td></tr><tr><td class='normal'><b>Metodo de pago:</b> " . $fila2[1] . "</td></tr>";
	echo "<tr><td height=10></td></tr>";
	mysql_free_result($resultado2);
	
	$consulta2= "SELECT * from socios where id=". $fila[1];
	
	$resultado2=mysql_query($consulta2,$conex);
	$fila2=mysql_fetch_row($resultado2);
	echo "<tr><td class='normal'><b>Nombre:</b> " . $fila2[3] . "</td></tr>";
	echo "<tr><td class='normal'><b>Nif / Cif:</b> " . $fila2[4] . "</td></tr>";
	echo "<tr><td class='normal'><b>E-mail:</b> " . $fila2[5] . "</td></tr>";
	echo "<tr><td class='normal'><b>Dirección:</b> " . $fila2[9] . "<br>" . $fila2[7] . "<br>" . $fila2[8];	
	
	$consulta_paises="SELECT * FROM paises where id=" . $fila2[6];
	
	$resultado_paises=mysql_query($consulta_paises,$conex);
	$fila_paises=mysql_fetch_row($resultado_paises);
	echo "<br>" . $fila_paises[1] . "</td></tr>";

	echo "<tr><td class='normal' valign=top><b>Telefono:</b>" . $fila2[10] . "</td></tr>";
	}
	else{
		echo "<tr><td class=negrob>Error: No has indicado que quieres modificar.</td></tr>";
	}
			?>
	</table>