<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	
	
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
	
	$consulta=consulta(TABLA_grupos, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	if ($nfilas >0){
		
		
	//////////////////////////////
		$campos=split(';', CAMPOS_grupos);
		$names=split(';', NAMES_grupos);
		$types=split(';', TYPES_grupos);
		$columnas=split(';', COLUMNAS_grupos);
		$validaciones=split(';',VALIDACIONES_grupos);
		$numero=count($campos);
		//$empiezo=1;//normalmente es 1 ya que el id no se cuenta, pero se sumara 1 por cada campo que no se liste en el formulario, y que pille por delante del campo que se necesita.
		
		//Dibujo la primera parte del formulario que es la correspondiente a los archivos

?>
<form name=formu method=post enctype="multipart/form-data" action='?pag=<? echo DIRECTORIO ."/" . PREFIJO_grupos ."m2"; ?>'>
<?
	//dibujo el formulario
	$salto=0;
	for ($i=0;$i<$numero;$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class=listador valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}
			echo $campos[$i] . "</td><td class=listador valign=top>";
			$dato=$columnas[$i];
			$valor="'" .$fila[$dato] . "'";
			//Voy a controlar si se quiere imprimir o no
				$caja=dibuja($names[$i],$types[$i],$valor);
				echo "$caja";

			
				echo "</td>";
				$salto++;
		}
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	}

	echo "<tr><td colspan=2 height=5></td></tr><tr><td colspan=2 class='listador'>&nbsp;PERMISOS</td></tr>";
		//Ahora dibujo la segunda parte del formulario
			$directorio=getcwd();
	$dir = $directorio;

// Abrir un directorio conocido, y proceder a leer sus contenidos
if (is_dir($dir))
 {
   if ($gd = opendir($dir)) 
   {
       while (($archivo = readdir($gd)) !== false) 
	   {
			if (is_dir($archivo))
			{
				if ($archivo != 'estilos' && $archivo != 'includes' && $archivo != '.' && $archivo != '..' && $archivo != 'archivos' && $archivo != 'editor' && $archivo != 'imagenes' && $archivo != 'archivos_tareas')
				{
					$ruta=$directorio . "\\" . $archivo;
					$array_directorios[]=$ruta;
				}
			}
       }
       closedir($gd);
   }
}
$salto=0;
for ($i=0;$i < count($array_directorios);$i++){
		if (is_dir($array_directorios[$i])) {
			 if ($gd = opendir($array_directorios[$i])) {
				 $mi_directorio=str_replace("\\", "/", $array_directorios[$i]);
				 $mi_adirectorio=split("/", $mi_directorio);
				 $tamano=count($mi_adirectorio);
				 
				 echo "<tr><td height='5px'></td></tr><tr><td class=normal bgcolor='#99BEDA' colspan='2'>&nbsp;" . ucfirst($mi_adirectorio[$tamano-1]) . "</td></tr><tr><td height='1px' bgcolor='#99BEDA' colspan='2'></td></tr>";
				while (($archivo = readdir($gd)) !== false) {
					if ($archivo != '.' && $archivo != '..' && $archivo != 'includes' && $archivo != 'clientesc.php' && $archivo != 'clientesc_amplia.php'){
						$array_archivo=split("\.",$archivo);
						$termino=substr($array_archivo[0], strlen($array_archivo[0]) - 1, 1);
						if ($termino != "2"){
							switch ($termino){
								case "a":
									$texto = "Añadir ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "a";
								break;
								case "b":
									$texto = "Eliminar ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "b";
								break;
								case "m":
									$texto = "Modificar ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "m";
								break;
								case "d":
									$texto = "Detalles ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "d";
								break;
								default:
									$texto = "";

									$estas=$array_archivo[0];
									$name=$estas;
								break;
							}
							//añado al texto el tipo de pagina
								if ($estas == "apartados"){
									$texto .= "Apartados";
								}
								if ($estas == "categorias"){
									$texto .= "Categorias";
								}
								if ($estas == "productos"){
									$texto .= "Productos";
								}
								if ($estas == "usuarios"){
									$texto .= "Usuarios";
								}
								if ($estas == "tareas"){
									$texto .= "Tareas";
								}
								if ($estas == "configuracion"){
									$texto .= "Configuracion";
								}
								if ($estas == "descargas"){
									$texto .= "Descargas";
								}
								if ($estas == "grupos"){
									$texto .= "Grupos";
								}
								if ($estas == "panel"){
									$texto .= "Panel";
								}
								if ($estas == "webs"){
									$texto .= "Web";
								}
								if ($estas == "websa"){
									$texto .= "Apartados de la web";
								}
								if ($estas == "websi"){
									$texto .= "Pagina de inicio de la web";
								}
								if ($estas == "foro"){
									$texto .= "Configuracion Foro";
								}
								if ($estas == "socios"){
									$texto .= "Socios";
								}
								if ($estas == "foros"){
									$texto .= "Foro";
								}
								if ($estas == "tiendasc"){
									$texto .= "Configuración Tienda";
								}
								if ($estas == "tiendasp"){
									$texto .= "Pedidos";
								}
								if ($estas == "tiendas"){
									$texto .= "Tienda on-line";
								}
								if ($estas == "tiendascp"){
									$texto .= "Configuracion modulos de pago";
								}

							if ($salto == 0){
								echo "<tr>";
							}
							if ($salto < 2){
								echo "<td class='normal'><input class='normal' type=checkbox name='" . $name . "'";
								$consulta3=consulta('permisos','SELECT','id_grupo','=', $idu,'','');
								$resultado3=mysql_query($consulta3,$conex);
								while ($fila3=mysql_fetch_row($resultado3)){

									if ($fila3[2] == $name){
										echo " checked";
									}
								
								}
								mysql_free_result($resultado3);
								echo ">&nbsp;" .  $texto . "</td>";
								$salto++;
							}
							if ($salto > 1){
								echo "</tr>";
								$salto=0;
							}
						}
						
					}
				}
				closedir($gd);
			 }
		}
}
	//Coloco los botones
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
	//Boton de cancelar
	echo "<td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO_grupos ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a>";
	//Boton de imprimir
	//Boton de aceptar
	echo "<a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr></table></td></tr></form>";
	}
	else{
		echo "<tr><td class=negrob>Error: No has indicado que quieres modificar.</td></tr>";
	}
			?>
	</table>