<?
session_start();
?>
<HTML>
<HEAD>
<?
/**************************************RGB(0x00,0x00,0x00)********
* Creacion automatica de metatags
* basandose en el archivo includes/metatags.php
**********************************************/
$pagina = $_GET['pag'];
$ide = $_GET['idu'];
$alerta='';
//Includes

include("includes/config_conex.php");
include("includes/config.php");
include("includes/conex.php");
include("includes/xml.php");
include ("includes/funciones.php");
include("lib/class.sql.php");
if(!sql::connect()){
	echo "error al cargar interface sql";
}
// script que ejecuta operaciones desde la linea de comando (op)
// cargamos alerta
include "operaciones.php";

if ($pagina == "productos_amplia"){
	$pagina= "productos";
}

$metas = recogemetas($pagina,$ide);

echo $metas;
?>
<link href="estilos/estilo.css" rel="stylesheet" type="text/css">
<script language=javascript src='js/fun.js'></script>
<script language=javascript src='js/pal.js'></script>

</HEAD>

<?
	include ("includes/errores.php");
	$gestor_errores_anterior = set_error_handler("miGestorErrores");
	include ("includes/global.php");
?>
<BODY bgcolor='#<?echo COLOR_PAGINA; ?>' marginheight="0" marginwidth="0" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<?

/***************************************
* Index.php v 1.0
* 
***************************************/

//llamo a la función que me indica la disponibilidad de la tienda
$comprar=activa_tienda();
if ($comprar == 'Activado'){	
$carro= "<td class='listador' align=right><a href='?pag=carro&idu=" . $idu . "' class=normal>Comprar</td>";

}
else{
$carro="";

}
//llamo a la función que me indica la visibilidad de los precios
$precios_act=activa_precios();
$forear=activo_foro();
$menu_lista="";
$enlaces_menu_lista="";
$pag=$_GET['pag'];
$consulta=consulta('apartados','SELECT','','','','id','asc');
$resultado=mysql_query($consulta,$conex);

while ($fila=mysql_fetch_row($resultado)){
	$menu_lista .= $fila[1]. ";";
	$enlaces_menu_lista .= $fila[0] . ";";
}
$menu_lista = substr($menu_lista,0,strlen($menu_lista) -1);

$enlaces_menu_lista = substr($enlaces_menu_lista,0,strlen($enlaces_menu_lista) -1);

	if (COLOCACION_MENU == "vertical"){
	
		$cabecera_colocacion = "<td colspan=2 align=center>";
		$menu = split(";",$menu_lista);
		$enlaces_menu = split(";",$enlaces_menu_lista);		
		$menu_colocacion = "<table border=0 cellspacing=0 cellpadding=0 width='100%' bgcolor='#" . COLOR_MENU ."'>";
		
		for ($i=0;$i < count($menu);$i++){
			$menu_colocacion .= "<tr>
													 <td><a href='?pag=apartados&idu=". $enlaces_menu[$i] ."' class='menu'>" . $menu[$i] . "</a></td>
													</tr>";
		}
		$menu_colocacion .= "</table></td>";
		$height=500;
		$ancho_contenido=615;		
	}
	else{
		$cabecera_colocacion = "<td align=center>";
		$menu = split(";",$menu_lista);
		$enlaces_menu = split(";",$enlaces_menu_lista);
		$menu_colocacion = "<table border=0 cellspacing=0 width=780 cellpadding=0 bgcolor='#" . COLOR_MENU ."'><tr>";
		for ($i=0;$i < count($menu);$i++){
 			$menu_colocacion .= "<td class='menu'><a href='?pag=apartados&idu=". $enlaces_menu[$i] ."' class='menu'>" . $menu[$i] .                                "</a></td>";
		}
		$menu_colocacion .= "</tr></table></td></tr><tr>";
		$height=0;
		$ancho_contenido=780; 
	}	
?>
<a href="/pal/login.php"></a>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>	
<!--cabecera-->
	<?
	//según COLOCACION_MENU
	echo $cabecera_colocacion;
?>
	<table border=0 cellspacing=0 cellpadding=0 width=100% bgcolor="#<?=COLOR_CABECERA;?>">
	<tr><td align='right' width='55%'>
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
</td><td width='10%'></td><td>
<?
include ("modulos/busca.php");
?>
</td></tr>
</table>
<!--fin cabecera-->	
	</td>
  </tr>
  <!-- texto para google -->
  <tr><td class='normal' align="center">
  	<table width="780" height="100%" border="0" cellpadding="0" cellspacing="0">
  		<tr>
  			<td class='normal'>MAQUINARIA, AUTOMATISMOS, PUERTAS, TREFILERIA, OCULTACION, ACERO INOXIDABLE, ACCESORIOS 		DE BAÑO, 		SEÑALITICA, LINEAS DE VIDA, PERNIOS, CERRADURA, PERNIOS, BARBACOA, RESINA EXPOSI...</td>  			
  			<!--<td nowrap><div align="center"><img src="images/cart_icon.gif">-->
			  </div>
  			<td nowrap>
  				<table border=1 style="font-size:smaller;">
  					<tr>
  						<td><? include "usuarios_estado.php";?></td>
  						<td><? include "carrito_estado.php";?></td>
  					</tr>
  				</table>
			  </td>
  		</tr>
  </table></td></tr>
  <!-- fin texto para google -->
  <tr>
    <td align="center"><table width="780" height="100%" border="0" cellpadding="0" cellspacing="0">
	  <tr>
	  
<!--menú izquierdo-->
        <td width='<?=ANCHO_MENU; ?>%' valign=top height=<?=$height;?> bgcolor='#<?= COLOR_MENU; ?>'>
<?
	echo $menu_colocacion;	
?>
<!--fin menú izquierdo-->

<!--cuerpo de página-->

        <td width="<?=$ancho_contenido;?>" valign="top">
        <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor='#<?= COLOR_CONTENIDO;  ?>'>          
          <tr height=500>
            <td width="20">&nbsp;</td>
            <td align="left" class="verdana_gris66" valign=top>
<?if(!empty($alerta)){
	?><div style="border:4px solid #333;background:#ff9;color:black;"><?=$alerta;?></div><?
}
?>            	
<?
		if (isset($pag)){
			 if (ereg ("([*,/,-,+,%,#,¿,{,},!,\,<,>,(,),\",\.,;,:, ,])", $pag)){					
					escribefichero($id,"caracteres indeseables en url");					
					echo "<script language=javascript>document.location.href='index.php';</script>";					
				}
				else{					
					include $pag.".php";					
				}
			}
			else {
					include "inicio.php";				
			}
			?>			
			</td>
            <td width="20">&nbsp;</td>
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
