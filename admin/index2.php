<?
		session_start();
		include("../includes/config_conex.php");
		include("includes/conex.php");
		include("includes/funciones.php");
		//include("includes/configure.php");
		
	  // verifica que el usuario y contraseña sean correctas
	  
		if (!isset($_SESSION['valor'])){
				$id=$_POST["id"];
				$codigo=$_POST["codigo"];
				$sql="SELECT * from gestores where id=$id and codigo='$codigo'";	
				$rsql=mysql_query($sql,$conex);
				$nf=mysql_num_rows($rsql);
				$f=mysql_fetch_row($rsql);
				
				if ($nf > 0){
						$_SESSION['valor']=session_id();
						$_SESSION['id']=$f[0];
						$_SESSION['cat']=$f[1];
						$_SESSION['nombre']=$f[2];
				}
				else{
						$intruso=1;
				}
			mysql_free_result($rsql);
}
else{
		$id=$_POST["id"];
		$codigo=$_POST["codigo"];	
		if (isset($id)){			
				if ($_SESSION['id'] != $id){
					
					$mensaje = "he vuelto a entrar y a crearme por que id = $id";
					$sql="SELECT * from gestores where id=$id and codigo='$codigo'";
					$rsql=mysql_query($sql,$conex);
					$nf=mysql_num_rows($rsql);
					$f=mysql_fetch_row($rsql);
					
					if ($nf > 0){
							$_SESSION['valor']=session_id();
							$_SESSION['id']=$f[0];
							$_SESSION['cat']=$f[1];
							$_SESSION['nombre']=$f[2];
					}
					else{
							$intruso=1;
					}
						mysql_free_result($rsql);
				}
		}
	}
?>
<HTML>
<HEAD><TITLE></TITLE>
<link href="estilos/estilo.css" rel="stylesheet" type="text/css">
<script language=javascript>
function abrir(nombre,ancho,alto){
	window.open(nombre, 'miventana', 'width='+ancho+',height='+alto+',menubar=no,toolbar=no,location=no,resizable=no,scrollbars=yes,status=no,bgcolor=#C0C0C0');
}
function abrir2(nombre){
	window.open(nombre, 'miimagen','menubar=no,toolbar=no,location=no,resizable=no,scrollbars=no,status=no,bgcolor=#C0C0C0');
}
</script>
</HEAD>

<?
	include ("includes/global.php");
?>
<BODY bgcolor='#<?echo COLOR_PAGINA; ?>' marginheight="0" marginwidth="0" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<?
/***************************************
* Index.php v 1.0
* 
***************************************/

//Includes
	include ("includes/config.php");
//
	if (isset($intruso)){
			echo "<script language=javascript>document.location.href='index.php'</script>";
	}
	$pag=$_GET['pag'];

	if (COLOCACION_MENU == "vertical"){
			$cabecera_colocacion = "<td colspan=2 align=center>";
			$menu = split(";",MENU);
			$enlaces_menu = split(";",ENLACES_MENU);
			$menu_colocacion = "<table border=0 cellspacing=0 cellpadding=0 width='100%' bgcolor='#" . COLOR_MENU ."'>";
			
			for ($i=0;$i < count($menu);$i++){
				$menu_colocacion .= "<tr><td><a href='?pag=". $enlaces_menu[$i] ."' class='menu'>" . $menu[$i] . "</a></td></tr>";
				
		}
			$menu_colocacion .= "</table></td>";
			$height=500;
			$ancho_contenido=615;
	}
	else{
			$cabecera_colocacion = "<td align=center>";
			$menu = split(";",MENU);
			$enlaces_menu = split(";",ENLACES_MENU);
			$menu_colocacion = "<table border=0 cellspacing=0 width=780 cellpadding=0 bgcolor='#" . COLOR_MENU ."'><tr>";
			
			for ($i=0;$i < count($menu);$i++){
						$menu_colocacion .= "<td class='menu'><a href='?pag=". $enlaces_menu[$i] ."' class='menu'>" . $menu[$i] . "</a></td>";
			}
			$menu_colocacion .= "</tr></table></td></tr><tr>";
			$height=0;
			$ancho_contenido=780;
	}
?>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
	
<!--cabecera-->
	<?
	//según COLOCACION_MENU
	echo $cabecera_colocacion;
?>
	<table border=0 cellspacing=0 cellpadding=0 width=100% bgcolor="#<?=COLOR_CABECERA;?>">
	<tr><td align=center>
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
<tr><td class=normal align=center>
<?
	if (isset($_SESSION['id'])){
		echo "Bienvenid@ " . $_SESSION['nombre'] . "&nbsp;&nbsp;<a href='salir.php' class='amarillo'>Cerrar Sesion</a>&nbsp;&nbsp;";
	}
?>
<? echo date("j-n-Y");?>&nbsp;&nbsp;</td></tr>
</table>

<!--fin cabecera-->
	
	</td>
  </tr>
  <tr>
    <td align="center"><table width="1000" height="100%" border="0" cellpadding="0" cellspacing="0">
	  <tr>
	  
<!--menú izquierdo-->
        <td width='<?=ANCHO_MENU; ?>%' valign=top height=<?=$height;?> bgcolor='#<?= COLOR_MENU; ?>'>
<?
	echo $menu_colocacion;
	
?>
<!--fin menú izquierdo-->

<!--cuerpo de página <td width="<?=$ancho_contenido?>"-->

        <td width="100%" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor='#<?= COLOR_CONTENIDO; ?>'>
          <tr><td width="20">&nbsp;</td><td colspan=2>
			<?	
			include ("includes/navegacion.php");
			?>
		</td></tr>
          <tr height=500>
            <td width="20">&nbsp;</td>
            <td align="left" class="verdana_gris66" valign=top>
<?
	if (isset($pag)){
		$valor=permisos($pag);
		if ($valor == 1){
			include ($pag .'.php');			
		}
		else{
			include("error.php");
		}
	}
	else{
		include("apartados/apartados.php");
	}
?>
			
			</td>
            <td width="20">&nbsp;</td>
          </tr>
        </table></td>
<!--fin cuerpo de página-->
		
      </tr>
      <tr>
        <td background="images/menu_fondo.gif">&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
