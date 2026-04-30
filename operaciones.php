<?
if($op){
	switch($op){
		case 'quitarcarrito';
			if(!empty($item)){	// elimina un item del carrito
				$nombre=$_SESSION[carrito][$item-1][nombre];				
				unset($_SESSION[carrito][$item-1]);
				$alerta="El producto <b>{$nombre}</b> se ha quitado de la cesta";				
			}
			break;	
		case 'agregarcarrito':
			$dataprod=sql::read("select * from productos where id = {$idprod}",1);			
			if($dataprod){

				$existe=0;
				$llave=0;
				// checqueo si existe ese producto en el carrito
				if($_SESSION[carrito]){
					foreach($_SESSION[carrito] as $k => $carro){
						if($carro[data][id]==$dataprod[id]){
							$llave=$k;
							$existe=1;
						}
					}
				}		
				if($existe){ // existe, le aviso al usuario que cambie la cantidad
					$alerta='El producto <b>'.$dataprod[nombre].'</b> ya se ha agregado a la cesta. <br>
					<form name="actualiza_carrito" action="?pag='.$pag.'&op=cambiacarrito" method="post">					
					<input type="hidden" name="indice_carrito" value='.$llave.'>
					<select name="cant_prod_cambiar">';
					$cantidad=$_SESSION[carrito][$llave][cant];
						for($i=0;$i < 11;$i++){
							$sel=$i==$cantidad?" selected":"";
							$alerta.="<option value={$i}{$sel}>{$i}";							
						}					
						$alerta.='<input type="submit" value="Actualizar cesta">
					</form>';
					
				} else { // no existe, lo agrego con cant 1
					$l=count($_SESSION[carrito]);
					$_SESSION[carrito][$l][cant]=1;
					$_SESSION[carrito][$l][data]=$dataprod;	
					$alerta="El producto <b>{$dataprod[nombre]}</b> se ha agregado a la cesta";
				}
			} else {
				$alerta="No existe ese producto";
			}
			break;
		case 'desconectar':
			if(empty($_SESSION[id_usuario])){
				break;
			}
			unset($_SESSION[id_usuario]);
			unset($_SESSION[nombre_usuario]);
			unset($_SESSION[apellido_usuario]);						
			unset($_SESSION[carrito]);			
			$alerta='Su sesion se ha cerrado correctamente';
			break;
			
		case 'cambiacarrito':
		
			if($_SESSION[carrito]){
				$_SESSION[carrito][$indice_carrito][cant]=$cant_prod_cambiar;
				$alerta="Se modifico la cantidad del producto";
			}
			break;
	}
}
?>