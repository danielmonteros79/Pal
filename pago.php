<table border=0 cellspacing=0 cellpadding=0 width=100%>
<?
/****************************************************
* Pagina que muestra el pago cuando se ha realizado
* correctamente.
*
****************************************************/
include ("includes/carro.php");

//recojo el dato que necesito que es result

$result=$_GET['result'];
if ($result != ''){
	if ($result == 0){
		$consulta="UPDATE pedidos set pagado=1 where sesion = '" . $_SESSION['cod_ped'] . "'";
		$resultado=mysql_query($consulta,$conex);
	}
	else{
		$consulta="UPDATE pedidos set pagado=0 where sesion = '" . $_SESSION['cod_ped'] . "'";
		$resultado=mysql_query($consulta,$conex);
	}
}
?>
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>
<?
	echo "<tr><td>";
	include ("includes/navegacion.php");
	echo "</td><td align=right>";
	echo "</td></tr><tr><td height=10></td></tr>";
?>
<tr><td class='titulo'>Datos del Pedido</td><td></td></tr>
<?
echo "<tr><td colspan=2><table border=0 cellspacing=0 cellpadding=0>";
echo "<tr><td class='normal'><b>Producto</b></td><td class='normal'><b>Cantidad</b></td><td class='normal'><b>Precio U.</b></td><td class='normal'><b>Total</b></td></tr>";
$consulta="SELECT * from pedidos where sesion = '" . $_SESSION['cod_ped'] . "'";
$resultado=mysql_query($consulta,$conex);
$fila=mysql_fetch_row($resultado);
$productos=split(";",$fila[2]);
$palcorreo = "<tr><td class='normal'><b>Producto</b></td><td class='normal'><b>Unidades</b></td><td class='normal'><b>Precio.U</b></td><td class='normal'>Total</td></tr><tr><td height=10></td></tr>";
for ($i=0;$i<count($productos);$i++){
	$productos2=split('%',$productos[$i]);
	$productos3=split(':',$productos2[1]);
	$total= $productos2[0] * $productos3[1];
	if ($precios_act == 'Visibles'){
		$precios_texto= "<td class='normal'>" . $productos3[1] . "</td><td class='normal'>" . $total . "</td>";
	}
	else{
		$precios_texto="";
	}
	echo "<tr><td class='normal'>" . $productos3[0] . "</td><td class='normal'>" . $productos2[0] . "</td>". $precios_texto ."</tr>";
	$palcorreo .= "<tr><td class='normal'>" . $productos3[0] . "</td><td class='normal'>" . $productos2[0] . "</td><td class='normal'>" . $productos3[1] . "</td><td class='normal'>" . $total . "</td></tr>";
}
if ($precios_act == 'Visibles'){
	$precios_texto= "Total: " . $fila[3];
}
else{
	$precios_texto="";
}
echo "<tr><td height=10></td></tr><tr><td colspan=4 align=right class='normal'>". $precios_texto ."</td></tr>";

$consulta2="SELECT * from modulos_pago where id = " . $fila[5];
$resultado2=mysql_query($consulta2,$conex);
$fila2=mysql_fetch_row($resultado2);
echo "<tr><td height=10></td></tr><tr><td class='normal'>Metodo de pago: </td><td class='normal'>" . $fila2[1] . "</td></tr>";
echo "<tr><td height=10></td></tr>";
mysql_free_result($resultado2);

$consulta2="SELECT * from socios where id=" . $fila[1];
$resultado2=mysql_query($consulta2,$conex);
$fila2=mysql_fetch_row($resultado2);
echo "<tr><td class='normal'>Nombre: </td><td class='normal'>" . $fila2[3] . "</td></tr>";
echo "<tr><td class='normal'>Nif / Cif: </td><td class='normal'>" . $fila2[4] . "</td></tr>";
echo "<tr><td class='normal'>E-mail: </td><td class='normal'>" . $fila2[5] . "</td></tr>";
echo "<tr><td class='normal'>Dirección: </td><td class='normal'>" . $fila2[9] . "<br>" . $fila2[7] . "<br>" . $fila2[8];
	$consulta_paises="SELECT * FROM paises where id=" . $fila2[6];
	$resultado_paises=mysql_query($consulta_paises,$conex);
	$fila_paises=mysql_fetch_row($resultado_paises);
echo "<br>" . $fila_paises[1] . "</td></tr>";

echo "<tr><td class='normal' valign=top>Telefono:</b></td><td class='normal'>" . $fila2[10] . "</td></tr>";
echo "</table>";
echo "<tr><td class=normal><b>";
$fecha=formateafecha2($fila[7]);
switch($fila[5]){
	case 1:
		include("includes/pago/pago1.php");
		$correo="<b><u>Confirmación pedido realizado:</u></b><p><b>Metodo de pago elegido: </b> Transferencia bancaria.<br><b>Nº Pedido: </b> ". $fila[0] . "<br><b>Fecha: </b>" . $fecha . "<br><table border=0 cellspacing=10 cellpadding=0>" . $palcorreo . "</table><p>Para la tramitación de este pedido debe realizar la transferencia a la cuenta " . VALORES_MP;
		$mensaje="Este pedido queda a la espera de que se realice la transferencia bancaria";
		$correo .="<p><b>" . $mensaje . "</b>";
	break;
	case 2:
		$correo="<b><u>Confirmación pedido realizado:</u></b><p><b>Metodo de pago elegido: </b> Tarjeta de Credito.<br><b>Nº Pedido: </b> ". $fila[0] . "<br><b>Fecha: </b>" . $fecha . "<br><table border=0 cellspacing=10 cellpadding=0>" . $palcorreo . "</table><p>";
		if ($result == 0){
			$mensaje="Se ha realizado el pago correctamente";
		}
		else{
			$mensaje="No se ha podido realizar el pago";
		}
		$correo .="<p><b>" . $mensaje . "</b>";
	break;
	case 3:
		$correo="<b><u>Confirmación pedido realizado:</u></b><p><b>Metodo de pago elegido: </b> Pago fuera de linea.<br><b>Nº Pedido: </b> ". $fila[0] . "<br><b>Fecha: </b>" . $fecha . "<br><table border=0 cellspacing=10 cellpadding=0>" . $palcorreo . "</table><p>Nos pondremos en contacto con usted para la tramitación de este pedido.";
		$mensaje="Este pedido se tramitará fuera de linea";
		$correo .="<p><b>" . $mensaje . "</b>";
	break;
	case 4:
		$correo="<b><u>Confirmación presupuesto solicitado:</u></b><p><b>Nº Pedido: </b> ". $fila[0] . "<br><b>Fecha: </b>" . $fecha . "<br><table border=0 cellspacing=10 cellpadding=0>" . $palcorreo . "</table><p>";
		$mensaje="Este presupuesto ha sido generado automaticamente";
		$correo .="<p><b>" . $mensaje . "</b>";
	break;
}

// Para enviar correo HTML, la cabecera Content-type debe definirse
$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

// Cabeceras adicionales
$cabeceras .= 'To: ' . $fila2[3] . '<' . $fila2[5] .'>' . "\r\n";
$cabeceras .= 'From: ' . ADMINISTRADOR_TIENDA_TITULO . ' <' . ADMINISTRADOR_TIENDA_CORREO .'>' . "\r\n";


// Enviarlo al cliente
mail($fila2[5], TIENDA_ASUNTO, $correo, $cabeceras);
mail(ADMINISTRADOR_TIENDA_CORREO, TIENDA_ASUNTO, $correo, $cabeceras);

echo $mensaje . "</b></td></tr></table>";

$cod_ped=generacodigo(32);
$_SESSION['cod_ped']=$cod_ped;

?>
