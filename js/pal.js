function desconectar(){
		if(confirm('Desea abandonar la sesion? si tiene productos en su carro los perdera.')){
			location='?op=desconectar';
	}
}	
cambiar_cant_carrito=function(cant,llave,pag){
	location.href='?pag='+pag+'&op=cambiacarrito&indice_carrito='+llave+'&cant_prod_cambiar='+cant;
}