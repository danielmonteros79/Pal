<div class="ttl">Detalles de mi carrito</div>
<?

if(empty($_SESSION[carrito])){
	echo "<table width=\"500px\" border=0>	
					<tr><td colspan=6>su carrito esta vacio</td>
						<tr></tr>
			</table>";
} else {
	$total=0;
	echo "<table width=\"500px\" border=0>
				<tr>
						<th>Imagen</th>
						<th>Nombre</th>
						<th>Descripcion</th>
						<th>Precio</th>
						<th>Cantidad</th>
						<th>Total</th>
						<th>Acciones</th>						
			<tr>";	
	foreach($_SESSION[carrito] as $key => $item){
		$total+=$item[data][precio]*$item[cant];
		echo "<tr>
						<td><img src=\"images/{$item[imagen1]}\" border=1></td>
						<td>{$item[data][nombre]}</td>
						<td>{$item[data][descripcion]}</td>
						<td>{$item[data][precio]} &euro;</td><td></td>
						<td>";
						

		$combo = "<select name=cant_prod_cambiar onchange=cambiar_cant_carrito(this.value,{$key},'{$pag}')>";
		
		for($i=0;$i<11;$i++){
			$sel=$item[cant]==$i?" selected":"";
			$combo.="<option value={$i}{$sel}>{$i}";
		}
		$combo.="</select>";
			echo $combo;					
							echo "</td><td></td>
						<td><a href=?pag=carrito&op=quitarcarrito&item=".($key+1).">Quitar</a></td>
				</tr>";
	}
	echo "<tr>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					<td> {$total}&euro;</td>
				</tr>
			</table><a href=?pag=comprar>finalizar compra</a>";			
}
?>
