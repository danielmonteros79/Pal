
<table border=0 cellspacing=5 cellpadding=0 width=100%><tr><td height=10></td></tr>
<?
echo "<tr><td>";
include ("includes/navegacion.php");
/*echo "</td><td align=right>";
include ("modulos/busca.php");*/

echo "</td></tr><tr><td height=10></td></tr>";
?>
<!--busqueda-->
<?
//Recojo los valores 
//$opc=$_POST['opc'];
$metodo= "_" . $_SERVER['REQUEST_METHOD']; //Sacamos el metodo por el que se han enviado los datos
$access=${$metodo}['access'];
$acceso=$access;

$access=str_replace("@","&",$access);

if (!isset($opc)){
	echo "<tr><td class='titulo'>Acceso Socios Registrados</td></tr><tr><td height=10></td></tr>";
	echo "<form name=formu method=post action='?pag=login'><tr><td class='normal'><b>Usuario:</b></td><td><input type=text name='usuario' class='normal'></td></tr>";
	echo "<tr><td class='normal'><b>Contraseña:</b></td><td><input type=password name='password' class='normal'></td></tr>";
	echo "<tr><td colspan=2 align=right><input type=hidden name=opc value=1><input type=hidden name=access value=$access><input type=submit value='Entrar'></td></tr></form>";
	echo "<tr><td height=20></td></tr><tr><td class='normal' colspan=2><form name=formix method=post action='?pag=login'><input type=hidden name=opc value=2><input type=hidden name=access value=$access><a href='#' onClick='document.formix.submit()' class='normal'>Aún no dispongo de cuenta y deseo crear una</a></form></td></tr>";	
}
if ($opc == 1){
	$user=$_POST["usuario"];
	$passwd=$_POST["password"];
	$access=$_POST['access'];
	if (isset($user)){
		if (isset($passwd)){
			//Si hay usuario y contraseña, hacemos la consulta
			$user=trim($user);
			$passwd=trim($passwd);
			$passwd=md5($passwd);
			$consulta="SELECT * from socios where usuario = '$user' and password = '$passwd'";			
			$resultado=mysql_query($consulta,$conex);
			$numres=mysql_num_rows($resultado);
			//Vemos si es correcto
			if ($numres > 0){
				$fila=mysql_fetch_row($resultado);
				//Para securizar esto, he generado al meter los usuarios un codigo de 8 digitos que es el que pasamos ahora
				echo "<form name='formu_log' method='post' action='?pag=login'><input type=hidden name=access value=$access><input type=hidden name=opc value=3><input type=hidden name=id value=$fila[0]><input type=hidden name=codigo value=$fila[11]></form>";
				echo "<script language='javascript'>document.formu_log.submit();</script>";
			}
			else{
				$error = $error . "El usuario o la contraseña es incorrecta <br>";
			}
		}
		else{
			$error = $error . "La contraseña está vacia <br>";
		}			 
	}
	echo "<tr><td class='titulo'>Acceso Socios Registrados</td></tr><tr><td height=10></td></tr>";
	echo "<tr><td class='normal'>" . $error . "</td></tr>";
	echo "<tr><td><form name=formu method=post action='?pag=login'><input type=hidden name=access value=$access><input type=submit value='Volver'></form></td></tr>";
}
if ($opc == 2){
	$a=$HTTP_POST_VARS;
	$t=0;
		foreach($a as $k => $v) {
			$array_nombres[$t]=$k;
			$array_valores[$t]=trim($v);
			if ($array_nombres[$t] == 'usuario'){
				$usuario=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'nombre'){
				$nombre=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'nif'){
				$nif=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'email'){
				$email=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'ciudad'){
				$ciudad=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'cpostal'){
				$cpostal=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'direccion2'){
				$direccion2=$array_valores[$t];
			}
			if ($array_nombres[$t] == 'telefono'){
				$telefono=$array_valores[$t];
			}
			$t++;

		}
	echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
	echo "<form name=formu method=post action='?pag=login'><tr><td class='normal'><b>* Usuario:</b></td><td><input type=text name='usuario' class='normal'";
		if (isset($usuario)){
			echo " value='" . $usuario . "'";
		}
	
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>* Contraseña:</b></td><td><input type=password name='password' class='normal'></td></tr>";
	echo "<tr><td class='normal'><b>* Repite contraseña:</b></td><td><input type=password name='password2' class='normal'></td></tr>";
	echo "<tr><td class='normal'><b>* Nombre Completo:</b></td><td><input type=text name='nombre' class='normal'";
		if (isset($nombre)){
			echo " value='" . $nombre . "'";
		}
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>* NIF/CIF:</b></td><td><input type=text name='nif' class='normal'";
		if (isset($nif)){
			echo " value='" . $nif . "'";
		}
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>E-mail:</b></td><td><input type=text name='email' class='normal'";
		if (isset($email)){
			echo " value='" . $email . "'";
		}
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>Pais:</b></td><td><select name=pais class='normal'>";
		$consulta="SELECT * from paises order by nombre ASC";
		$resultado=mysql_query($consulta,$conex);
		while ($fila=mysql_fetch_row($resultado)){
			echo "<option value=" . $fila[0];
				if ($fila[1] == "España"){
					echo " selected";
				}
			echo ">" . $fila[1] . "</option>";
		}
	
	echo "</select></td></tr>";
	echo "<tr><td class='normal'><b>Ciudad:</b></td><td><input type=text name='ciudad' class='normal'";
		if (isset($ciudad)){
			echo " value='" . $ciudad . "'";
		}
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>C.Postal:</b></td><td><input type=text name='cpostal' class='normal'";
		if (isset($cpostal)){
			echo " value='" . $cpostal . "'";
		}
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>Direccion:</b></td><td><input type=text name='direccion2' class='normal'";
		if (isset($direccion2)){
			echo " value='" . $direccion2 . "'";
		}
	echo "></td></tr>";
	echo "<tr><td class='normal'><b>Telefono:</b></td><td><input type=text name='telefono' class='normal'";
		if (isset($telefono)){
			echo " value='" . $telefono . "'";
		}
	echo "></td></tr>";
	echo "<tr><td colspan=2 align=right><input type=hidden name=opc value=4><input type=hidden name=access value='" . $acceso . "'><input type=submit value='Aceptar'></td></tr></form>";
}
if ($opc == 3){
	$id=$_POST["id"];
	$codigo=$_POST["codigo"];	
	//$access=$_POST['access'];
	if ($access == ''){
		$access='foro';
	}
	if (isset($id)){
		$sql="SELECT * from socios where id=$id and codigo='$codigo'";
		$rsql=mysql_query($sql,$conex);
		$nf=mysql_num_rows($rsql);
		$f=mysql_fetch_row($rsql);
		if ($nf > 0){
			if ($f[12] == 2){
				$_SESSION[id_sesion]=session_id();
				$_SESSION[id_usuario]=$f[0];
				$_SESSION[nombre_usuario]=$f[1];
				echo "<script language=javascript>document.location.href='?pag=$access';</script>";
			}
			else{
				echo "<script language=javascript>alert('El usuario todavía no está activado por el administrador');document.location.href='?pag=login';</script>";
			}
		}
		else{
			echo "<script language=javascript>document.location.href='?pag=login';</script>";
			//echo "eres un intruso";
		}
		mysql_free_result($rsql);
	}
}
if ($opc == 4){
	$usuario=$_POST['usuario'];
	$password= $_POST['password'];
	$password2= $_POST['password2'];
	$email= $_POST['email'];
	$pais= $_POST['pais'];
	$ciudad= $_POST['ciudad'];
	$cpostal= $_POST['cpostal'];
	$direccion2= $_POST['direccion2'];
	$telefono= $_POST['telefono'];
	$nombre = $_POST['nombre'];
	$nif = $_POST['nif'];

	$error=0;
	//Hago la validacion de los datos
	function checknif($nif){
		if (strlen($nif) < 9 ){
			$error=6;
			return $error;
		}
		if(ereg("([0-9]{8})([A-Za-z]{1})", $nif, $regs) ) { //Is a NIF?
		 $resto = $regs[1]%23;
		 $clave= 'TRWAGMYFPDXBNJZSQVHLCKET';
			if(strtoupper($regs[2])!=$clave[$resto]){
				$error=6;
			 return $error;
			}
		}
		else if(ereg("([A-HK-NP-S]{1})([0-9]{7})([A-J0-9]{1})", $nif, $regs) ){
		  //Maybe it's a CIF
		  $sumapar = $regs[2][1]+$regs[2][3]+$regs[2][5];
		  $sumaimpar = 0;
		  for($ind=0 ; $ind<=6 ; $ind+=2){
			$dobledig = 2 * $regs[2][$ind];
			if($dobledig>=10){ //Suma de los dos dígitos del número
			  $dobledig = 1 + $dobledig-10;
			}
			$sumaimpar += $dobledig;
		  }
		  $sumaTotal = $sumapar + $sumaimpar;
		  $resto = $sumaTotal%10;
		  $resto = 10 - $resto;
		  if(is_numeric($regs[3])){
			if($resto == 10){ //Si resto = 10 el digito de control es 0.
			  $resto = 0;
			}
			if($regs[3] != $resto){
	      	  $error = 6;
              //$messageStack->add('create_account', 'El digito de control esta mal ha de ser ' . $resto);
	       return $error;
			}
		  }else{
			$letras = 'ABCDEFGHIJ';
			if($letras[$resto-1]!=$regs[3]){
	      	  $error = 6;
		//$messageStack->add('create_account', 'El digito de control ha de ser ' . $letras[$resto - 1]);
		return $error;
			}
		  }
		}
		//echo $error;
		return $error;
	 }


	if ($usuario != ''){
		$consulta="SELECT * from socios where usuario = '" . $usuario . "'";
		$resultado=mysql_query($consulta,$conex);
		$nfilas=mysql_num_rows($resultado);
		if ($nfilas > 0){
			$error=2;
		}
	}
	else{
		$error=1;
	}
	if ($nombre == ''){
		$error=5;
	}
	if ($error == 0){
		if ($password != ''){
			if ($password != $password2){
				$error=4;
			}
		}
		else{
			$error=3;
		}
	}
	if ($error == 0){
		$error=checknif($nif);
		//echo $error;
	}
	switch ($error){
		case 0:
			$password=md5($password);
			$codigo=generacodigo(8);
			if ($telefono == ''){
				$telefono=0;
			}
			if ($cpostal == ''){
				$cpostal=0;
			}
			$consulta="INSERT INTO socios (usuario,password,nombre,nif,email,id_pais,ciudad,cod_postal,direccion,telefono,codigo,validado) VALUES ('" . $usuario . "','" . $password . "','" . $nombre . "','" . $nif ."','" . $email . "'," . $pais .",'" . $ciudad . "'," . $cpostal . ",'" . $direccion2 . "', " . $telefono . ", '" . $codigo ."',1)";
			//echo $consulta;
			if ($resultado=mysql_query($consulta,$conex)){
				echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
				echo "<tr><td class='normal'>Se ha creado el usuario correctamente</td></tr>";
				echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
				echo "<input type=hidden name=access value='" . $acceso . "'><input type=submit value='Aceptar'></form></td></tr>";
			}
		break;
		case 1:
			echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
			echo "<tr><td class='normal'>El campo Usuario no puede estar vacio</td></tr>";
			echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
			echo "<input type=hidden name=usuario value='" . $usuario . "'><input type=hidden name=email value='" . $email . "'><input type=hidden name=pais value='" . $pais . "'><input type=hidden name=ciudad value='" . $ciudad . "'><input type=hidden name=cpostal value='" . $cpostal . "'><input type=hidden name=telefono value='" . $telefono . "'><input type=hidden name=nombre value='" . $nombre . "'><input type=hidden name=direccion2 value='" . $direccion2 . "'><input type=hidden name=nif value='" . $nif . "'>";
			echo "<input type=hidden name=access value='" . $acceso . "'><input type=hidden name=opc value=2><input type=submit value='Aceptar'></form></td></tr>";
		break;
		case 2:
			echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
			echo "<tr><td class='normal'>El usuario " . $usuario ." ya existe, pruebe otro.</td></tr>";
			echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
			echo "<input type=hidden name=usuario value='" . $usuario . "'><input type=hidden name=email value='" . $email . "'><input type=hidden name=pais value='" . $pais . "'><input type=hidden name=ciudad value='" . $ciudad . "'><input type=hidden name=cpostal value='" . $cpostal . "'><input type=hidden name=telefono value='" . $telefono . "'><input type=hidden name=nombre value='" . $nombre . "'><input type=hidden name=direccion2 value='" . $direccion2 . "'><input type=hidden name=nif value='" . $nif . "'>";
			echo "<input type=hidden name=access value='" . $acceso . "'><input type=hidden name=opc value=2><input type=submit value='Aceptar'></form></td></tr>";
		break;
		case 3:
			echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
			echo "<tr><td class='normal'>El campo Contraseña no puede estar vacio</td></tr>";
			echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
			echo "<input type=hidden name=usuario value='" . $usuario . "'><input type=hidden name=email value='" . $email . "'><input type=hidden name=pais value='" . $pais . "'><input type=hidden name=ciudad value='" . $ciudad . "'><input type=hidden name=cpostal value='" . $cpostal . "'><input type=hidden name=telefono value='" . $telefono . "'><input type=hidden name=nombre value='" . $nombre . "'><input type=hidden name=direccion2 value='" . $direccion2 . "'><input type=hidden name=nif value='" . $nif . "'>";
			echo "<input type=hidden name=access value='" . $acceso . "'><input type=hidden name=opc value=2><input type=submit value='Aceptar'></form></td></tr>";
		break;
		case 4:
			echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
			echo "<tr><td class='normal'>Las contraseñas deben ser iguales</td></tr>";
			echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
			echo "<input type=hidden name=usuario value='" . $usuario . "'><input type=hidden name=email value='" . $email . "'><input type=hidden name=pais value='" . $pais . "'><input type=hidden name=ciudad value='" . $ciudad . "'><input type=hidden name=cpostal value='" . $cpostal . "'><input type=hidden name=telefono value='" . $telefono . "'><input type=hidden name=nombre value='" . $nombre . "'><input type=hidden name=direccion2 value='" . $direccion2 . "'><input type=hidden name=nif value='" . $nif . "'>";
			echo "<input type=hidden name=access value='" . $acceso . "'><input type=hidden name=opc value=2><input type=submit value='Aceptar'></form></td></tr>";
		break;
		case 5:
			echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
			echo "<tr><td class='normal'>El campo nombre, no puede estar vacio</td></tr>";
			echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
			echo "<input type=hidden name=usuario value='" . $usuario . "'><input type=hidden name=email value='" . $email . "'><input type=hidden name=pais value='" . $pais . "'><input type=hidden name=ciudad value='" . $ciudad . "'><input type=hidden name=cpostal value='" . $cpostal . "'><input type=hidden name=telefono value='" . $telefono . "'><input type=hidden name=nombre value='" . $nombre . "'><input type=hidden name=direccion2 value='" . $direccion2 . "'><input type=hidden name=nif value='" . $nif . "'>";
			echo "<input type=hidden name=access value='" . $acceso . "'><input type=hidden name=opc value=2><input type=submit value='Aceptar'></form></td></tr>";
		break;
		case 6:
			echo "<tr><td class='titulo'>Formulario Nuevo Socio</td></tr><tr><td height=10></td></tr>";
			echo "<tr><td class='normal'>El formato del campo NIF/CIF es incorrecto</td></tr>";
			echo "<tr><td class='normal'><form name=formu method=post action='?pag=login'>";
			echo "<input type=hidden name=usuario value='" . $usuario . "'><input type=hidden name=email value='" . $email . "'><input type=hidden name=pais value='" . $pais . "'><input type=hidden name=ciudad value='" . $ciudad . "'><input type=hidden name=cpostal value='" . $cpostal . "'><input type=hidden name=telefono value='" . $telefono . "'><input type=hidden name=nombre value='" . $nombre . "'><input type=hidden name=direccion2 value='" . $direccion2 . "'><input type=hidden name=nif value='" . $nif . "'>";
			echo "<input type=hidden name=access value='" . $acceso . "'><input type=hidden name=opc value=2><input type=submit value='Aceptar'></form></td></tr>";
		break;
	}
}
echo "</table>";
?>