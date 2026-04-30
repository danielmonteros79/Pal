
function abrir(nombre,ancho,alto){
	window.open(nombre, 'miventana', 'width='+ancho+',height='+alto+',menubar=no,toolbar=no,location=no,resizable=no,scrollbars=yes,status=no,bgcolor=#C0C0C0');
}
function abrir2(nombre){
	window.open(nombre, 'miimagen','menubar=no,toolbar=no,location=no,resizable=no,scrollbars=no,status=no,bgcolor=#C0C0C0');
}
function archivo(documento){
	//alert(documento);
	var enlace="descargas_amplia.php?archivo=" + documento +""
	document.location.href=enlace
		//window.open (enlace,'descarga','width=1,height=1,menubar=no,toolbar=no,location=no,resizable=no,scrollbars=yes,status=no,bgcolor=#C0C0C0');

}
function continua(pagina){
	var enlace="?pag=" + pagina +""
	document.location.href=enlace
}
