<?		
if(!empty($_SESSION[carrito])){
	$nprod=0;
	$total=0;
	foreach($_SESSION[carrito] as $k => $v){
		$total+=$v[data][precio]*$v[cant];
		$nprod++;		
	}	
	echo "#productos :{$nprod} total: {$total} &euro;<br><a href=?pag=comprar><a href=?pag=carrito>ver carrito</a><br>";		
} elseif($_SESSION[id_usuario]){
	echo "su carrito no tiene productos.";
}

?>