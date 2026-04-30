
<HTML>
<HEAD>
<TITLE></TITLE>
<script language=javascript>
	function dimensiono(){
	ancho=document.foto.width;
	largo=document.foto.height;

	window.resizeTo(ancho+6,largo+31);
	
}
</script>
</HEAD>

<BODY leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 onLoad= "dimensiono();">
<?php
$foto=$_GET['foto'];

echo "<IMG SRC='../templates/" . $foto . "' BORDER=1 name=foto>";

?>
	

</body>
</HTML>
