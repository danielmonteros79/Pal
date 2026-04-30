<?
if(!empty($_SESSION[id_usuario])){
	?>usuario: <?=$_SESSION[nombre_usuario]?> <a href=javascript:desconectar()>desconectar</a>	
	<?
} else {
	?><a href="?pag=login"><img src="images/usuarios.gif" border="0"></a><a style="font-size:smaller;" href="?pag=login">Registrarse</a></p><?	
}
?>