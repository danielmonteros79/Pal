<table border=0 cellspacing=0 cellpadding=0 width=100%>
<?
/***************************************
* Carta de pedido con todos los datos
* 
***************************************/
$opc=$_POST['opc'];
$modif=$_POST['modif'];
$modif2=$_POST['modif2'];

$consulta="SELECT * from cesta where sesion = '" . $_SESSION['valor2'] . "'";
$resultado=mysql_query($consulta,$conex);
$cont=0;
while ($fila=mysql_fetch_row($resultado)){
	$limite=0;
	for ($i=0;$i<$cont && $limite == 0;$i++){
		if ($fila[2] == $array_productos[$i][0]){
			$array_productos[$i][1] ++;
			$limite=1;
		}
	}
	if ($limite == 0){
		$array_productos[$cont][0] = $fila[2];
		$array_productos[$cont][1] = 1;
		$cont++;
	}

}
?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>

<?
if ($opc == ''){
	echo "<tr><td>";
	include ("includes/navegacion.php");
	echo "</td><td align=right>";
	//include ("modulos/busca.php");
	echo "</tr><tr><td height=10></td></tr>";
	?>

	<!--busqueda-->
	<?
	//<img src='images/nuevo_foro.gif' border=0>
	echo "<tr><td class='titulo'>Carta de Pedido</td><td class='normal' align=right></td></tr><tr><td height=10></td></tr><tr><td colspan=2><table border=0 cellspacing=0 cellpadding=0 width=100%>";
	if ($precios_act == 'Visibles'){
		$precios_texto= "<td class='listador'><b>Precio Unidad</b></td>";
	}
	else{
		$precios_texto="";
	}
	echo "<tr><td class='listador'><b>Producto</b></td><td class='listador'><b>Cantidad</b></td>". $precios_texto ."</tr>";
	echo "<tr><td height=10></td></tr>";
	for ($i=0;$i<$cont;$i++){
		$consulta = "SELECT * from productos where id = " . $array_productos[$i][0];
		$resultado=mysql_query($consulta,$conex);
		$fila=mysql_fetch_row($resultado);
		$nombre=$fila[2] . "(" . $fila[3] . ")";
		$precio=$fila[6];
		$total_prod=$precio * $array_productos[$i][1];
		$total_pedido += $total_prod;
		if ($precios_act == 'Visibles'){
			$precios_texto= "<td class='listador'>" . $precio ."</td>";
		}
		else{
			$precios_texto="";
		}
		echo "<tr><td class='listador'>" . $nombre . "</td><td class='listador'>" . $array_productos[$i][1] . "</td>". $precios_texto ."</tr>";
		echo "<tr><td height=10></td></tr>";
	}
	if ($precios_act == 'Visibles'){
		$precios_texto= "<td class='listador'>Total: " . $total_pedido . "</td>";
	}
	else{
		$precios_texto="";
	}
	echo "<tr><td></td><td></td>" . $precios_texto ."</tr>";
	echo "<tr><td height=10></td></tr>";
	echo "<tr><td class='titulo' colspan=3>Opciones de pago</td></tr><tr><td height=10></td></tr>";
	echo "<form name=formu method=post action='?pag=pedido'>";
	$consulta="SELECT * from modulos_pago where estado='Activo'";
	$resultado=mysql_query($consulta,$conex);
	if (mysql_num_rows($resultado) > 0){
		while ($fila=mysql_fetch_row($resultado)){
			echo "<tr><td colspan=3 class='listador'><input type=radio name=opc value=" . $fila[0] . ">" . $fila[1] . "</td></tr>";
		}
	echo "<tr><td colspan=3 align=right><input type=button onClick='continua(\"carro\")' value='Cancelar'><input type=submit value='Pagar'></form></td></tr>";
	}
	else{
		echo "<tr><td colspan=3 class=listador>No hay metodos de pago activos, por lo que no se puede realizar el pedido.<br>Por favor comuniquelo al administrador</td></tr><tr><td colspan=3 align=right><input type=button onClick='continua(\"inicio\")' value='Cancelar'></form></td></tr>";
	}
	echo "</table>";
	echo "</td></tr>";
}
else{
	if ($modif2 != ''){
		$email= $_POST['email'];
		$pais= $_POST['pais'];
		$ciudad= $_POST['ciudad'];
		$cpostal= $_POST['cpostal'];
		$direccion= $_POST['direccion'];
		$telefono= $_POST['telefono'];
		$nombre = $_POST['nombre'];
		if ($telefono == ''){
			$telefono=0;
		}
		if ($cpostal == ''){
			$cpostal=0;
		}
		$consulta="UPDATE socios set nombre='" . $nombre . "', email='" . $email . "', id_pais=" . $pais . " , ciudad='" . $ciudad . "' , cod_postal=" . $cpostal . ", direccion='" . $direccion . "' , telefono=" . $telefono . " where id=" . $_SESSION['id2'];
		$resultado=mysql_query($consulta,$conex);
	}

	if ($modif == '' && $modif2 == ''){
		$pedido="";
		for ($i=0;$i < $cont;$i++){
			$consulta = "SELECT * from productos where id = " . $array_productos[$i][0];
			$resultado=mysql_query($consulta,$conex);
			$fila=mysql_fetch_row($resultado);
			$nombre=$fila[2] . "/(" . $fila[3] . "):" . $fila[6];
			$precio=$fila[6];
			$total_prod=$precio * $array_productos[$i][1];
			$total_pedido += $total_prod;
			$pedido .= $array_productos[$i][1] . "%" . $nombre . ";";	
		}
		$pedido=substr($pedido,0,strlen($pedido) - 1);
		//Ya en este paso lo que haremos será insertar el registro en la tabla pedidos, y eliminar los registros de la tabla cesta
		$consulta="DELETE from cesta where sesion = '" . $_SESSION['valor2'] . "'";
		$resultado=mysql_query($consulta,$conex);
		//Inserto los datos a la tabla pedidos
		$fecha=date("Y-m-d H:i");
		$cod_ped=generacodigo(32);
		$_SESSION['cod_ped']=$cod_ped;
		$consulta = "INSERT INTO pedidos (id_socio,pedido,total,pagado,id_modulo,sesion,fecha) VALUES (" . $_SESSION['id2'] . ",'" . $pedido . "'," . $total_pedido . ",0," . $opc . ",'" . $_SESSION['cod_ped'] . "', '" . $fecha ."')";
		$resultado=mysql_query($consulta,$conex);
		$_SESSION['total_pedido']=$total_pedido * 100;
	}
	// Ahora saco los datos de entrega del pedido, que son los datos que el cliente introdujo a la hora de darse de alta
	$consulta= "SELECT * from socios where id = " . $_SESSION['id2'];
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	echo "<tr><td>";
	include ("includes/navegacion.php");
	echo "</td><td align=right>";
	//include ("modulos/busca.php");
	echo "</tr><tr><td height=10></td></tr>";
	echo "<tr><td class='titulo'>Dirección de Entrega</td><td class='listador'></td></tr><tr><td height=10></td></tr><tr><td colspan=2><table border=0 cellspacing=0 cellpadding=0 width=100%>";
	if ($modif == ''){
		echo "<tr><td class='listador' valign=top><b>Nombre:</b></td><td class='listador'>" . $fila[3] . "</td></tr>";
		echo "<tr><td class='listador' valign=top><b>E-mail:</b></td><td class='listador'>" . $fila[5] . "</td></tr>";
		echo "<tr><td class='listador' valign=top><b>Dirección</b></td><td class='listador'>" . $fila[9] . "<br>" . $fila[7] . "<br>" . $fila[8];
			$consulta_paises="SELECT * FROM paises where id=" . $fila[6];
			$resultado_paises=mysql_query($consulta_paises,$conex);
			$fila_paises=mysql_fetch_row($resultado_paises);
		echo "<br>" . $fila_paises[1] . "</td></tr>";

		echo "<tr><td class='listador' valign=top><b>Telefono:</b></td><td class='listador'>" . $fila[10] . "</td></tr>";

		echo "<tr><td colspan=2 align=right><form name=formu2 method=post action='?pag=pedido'><input type=hidden name='modif' value=1><input type=hidden name=opc value=" . $opc . "><input type=submit value='Modificar Datos de Entrega'></form></td></tr>";
	}
	else{
		echo "<form name=formu3 method=post action='?pag=pedido'>";
		echo "<tr><td class='listador'><b>Nombre:</b></td><td class='listador'><input type=text class='listador' name='nombre' value='" . $fila[3] . "'></td></tr>";
		echo "<tr><td class='listador'><b>E-mail:</b></td><td class='listador'><input type=text class='listador' name='email' value='" . $fila[5] . "'></td></tr>";
		echo "<tr><td class='listador'><b>Dirección</b></td><td class='listador'><input type=text class='listador' name='direccion' value='" . $fila[9] . "'></td></tr>";
		echo "<tr><td class='listador'><b>Codigo Postal</b></td><td class='listador'><input type=text class='listador' name='cpostal' value=" . $fila[8] . "></td></tr>";
		echo "<tr><td class='listador'><b>Ciudad</b></td><td class='listador'><input type=text class='listador' name='ciudad' value='" . $fila[7] . "'></td></tr>";
		echo "<tr><td class='listador'><b>Pais</b></td><td class='listador'><select name='pais' class='listador'>";
			$consulta_paises="SELECT * FROM paises order by nombre ASC";
			$resultado_paises=mysql_query($consulta_paises,$conex);
			while ($fila_paises=mysql_fetch_row($resultado_paises)){
				echo "<option value=" . $fila_paises[0] . " ";
				if ($fila_paises[0] == $fila[6]){
					echo " selected";
				}
				echo ">" . $fila_paises[1] . "</option>";
			}
			
			echo "</select></td></tr>";

		echo "<tr><td class='listador'><b>Telefono:</b></td><td class='listador'><input type=text name='telefono' value='" . $fila[10] . "'></td></tr>";
		echo "<tr><td colspan=2 align=right><input type=hidden name='modif2' value=1><input type=hidden name=opc value=" . $opc . "><input type=submit value='Aceptar'></td></tr></form>";
	}
		echo "</table>";
//Incluyo el fichero del modulo correspondiente.
$consulta= "SELECT * from modulos_pago where id = " . $opc;
$resultado=mysql_query($consulta,$conex);
$fila=mysql_fetch_row($resultado);
//Para el caso del modulo tarjeta credito se hace la consulta a la tabla pedidos, esto no afecta para nada a los otros modulos de pago e incluso en un futuro puede ser necesario para otros modulos de pago desarrollados.
$consulta_pedido="SELECT * from pedidos where sesion = '" . $_SESSION['cod_ped'] . "'";
$resultado_pedido=mysql_query($consulta_pedido,$conex);
$fila_pedido=mysql_fetch_row($resultado_pedido);


crea_archivo_pasat($fila_pedido[0]);

	include ("includes/pago/" . $fila[2]);
	$campos=split(";",CAMPOS_MP);
	$valores=split(";",VALORES_MP);
	echo "<form name=formumanda method=post action='" . ENLACE . "'>";
	for ($i=0;$i<count($campos);$i++){
		echo "<input type=hidden name='" . $campos[$i] . "' value='" . $valores[$i]  . "'>";
	}
	echo "<input type=hidden name=precio value='" . $_SESSION['total_pedido'] . "'>";
	echo "<tr><td height=10></td></tr><tr><td colspan=2 align=right><input type=submit value='Realizar Pago'></td></tr></form>";


}
?>
</table>