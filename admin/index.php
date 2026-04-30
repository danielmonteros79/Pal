<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE>  </TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link href="estilos/estilo.css" rel="stylesheet" type="text/css">
</HEAD>

<BODY>
<table border=0 cellspacing=0 cellpadding=0 width=100%><tr>
<?
include ("includes/global.php");
include ("includes/config.php");
	//según COLOCACION_MENU	
	echo $cabecera_colocacion;	
?>
	<table border=0 cellspacing=0 cellpadding=0 width=100% bgcolor="<?=COLOR_CABECERA;?>">
	<tr><td align='center' colspan=3>
<? 
	$tipo_cabecera=split(".", CABECERA_IMAGEN);
	if ($tipo_cabecera[1] == "swf"){
?>
		<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,29,0">
			  <param name="movie" value="<? echo DIR_IMAGENES .'/' . CABECERA_IMAGEN; ?>">
			  <param name="quality" value="high">
			  <embed src="<? echo DIR_IMAGENES . '/' . CABECERA_IMAGEN; ?>" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash">
		</object>
<?
	}
	else{
?>
		<img src="<? echo DIR_IMAGENES . '/' . CABECERA_IMAGEN; ?>" border=0>
<?
	}
?>
</td></tr>

	<? 
	$error="";
	include("../includes/config_conex.php");
	 include("includes/conex.php"); //Conecto con la base de datos correspondiente
				 $user=$_POST["usuario"];
				 $passwd=$_POST["password"];				
				 if (isset($user)){
					 if (isset($passwd)){
						 //Si hay usuario y contraseña, hacemos la consulta
							$user=trim($user);
							$passwd=trim($passwd);
							$passwd=md5($passwd);
							$consulta="SELECT * from gestores where usuario = '$user' and password = '$passwd'";			
							$resultado=mysql_query($consulta,$conex);
							$numres=mysql_num_rows($resultado);
								//Vemos si es correcto
								if ($numres > 0){
									$fila=mysql_fetch_row($resultado);
									//Para securizar esto, he generado al meter los usuarios un codigo de 8 digitos que es el que pasamos ahora
									echo "<form name=formu method=post action='index2.php'><input type=hidden name=id value=$fila[0]><input type=hidden name=codigo value=$fila[5]></form>";
									echo "<script language=javascript>document.formu.submit()</script>";
								}
								else{
									$error = $error . "El usuario o la contraseña es incorrecta <br>";
								}
					 }
					 else{
						 $error = $error . "La contraseña está vacia <br>";
					 }
					 
				 }
	?>
	<tr><td colspan=3 height=60>&nbsp;</td></tr>
<tr><td width=100>&nbsp;</td><td align=center><form name=formu1 method=post action='index.php'>
<table border=0 cellspacing=0 cellpadding=0 bgcolor='#99BEDA' width=400><tr><td colspan=2 bgcolor='#108AC6' class=normal>Acceso usuarios</td></tr>
<tr><td colspan=2 height=20>&nbsp;</td></tr>
<tr><td class=normal>Usuario</td><td><input type=text class=normal name='usuario'></td></tr>
<tr><td class=normal>Contraseña</td><td><input type=password class=normal name='password'></td></tr>
<tr><td colspan=2 align=right><input type=submit value='Entrar'></td></tr>
<tr><td colspan=2 bgcolor='#99BEDA' class=normal><?= $error; ?></td></tr> 
</table>
</form></td><td width=100>&nbsp;</td></tr></table>
</BODY>
</HTML>
