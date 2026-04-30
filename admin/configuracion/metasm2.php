<?
include ("includes/configure.php");
$idu=$_GET['idu'];
$filam=$_POST['filam'] ? $_POST['filam'] : null ;

$vista='edit';

if($_POST[que]){
	$vista='new';
}
if ($vista=='edit'){
	//Para sacar el nombre del apartado, categoria o producto del cual estamos cambiando las metatgas
	$obj=split("_", $idu);
	$consulta="SELECT * from ".$obj[0]." where id = " . $obj[1];	
	$resultado=mysql_query($consulta,$conex);	
	$fila=mysql_fetch_row($resultado);
	
	$titulo = "Modificando los metatags del " . ucfirst($obj[0]) . " : ";	
	
	if ($obj[0]=='apartados'){
		$titulo .= $fila[1];
	}	else{
		$titulo .= $fila[2];		
	}	
	
	mysql_free_result($resultado);
	
	//Abro el fichero metas.php
	//$f1=fopen("../includes/metatags.php","r");
	$f1=fopen("../includes/metatags.php","r");
	
	while (!feof($f1)){
		$array_datos[] = fgets($f1,5600);//Omito longitud porque asi alcanza hasta el final de linea		
	}
	fclose($f1);
	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores_f=split(",",$array_datos2[$i]);
			$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
			if ($valores_f[0]=='"'.$idu.'"'){
				$metas=split(";",$valores_f[1]);
				$description=comas($metas[0],0);
				$keywords=comas($metas[1],0);
				$title=comas($metas[2],0);
				$fila_modificar=$i;
			}
		}
	}
} else {
	//d($desc,"desc\n");
	$desc=comas($_POST['desc'],1);
	$keyw=comas($_POST['keyw'],1);
	$tit=comas($_POST['tit'],1);
	$que=$_POST['que'];
	$f1=fopen("../includes/metatags.php","r");
	while (!feof($f1)){
		$array_datos[] = fgets($f1,5600); //Omito longitud porque asi alcanza hasta el final de linea
	}
	fclose($f1);
	$escribo = "<?" . "\r\n";
	$existe=0;
	for ($i=0;$i < count($array_datos);$i++){
		$lon=strlen($array_datos[$i]);
		$fin=$lon - 12;
		if ($fin > 0){
			$array_datos2[$i]=substr($array_datos[$i],8,$fin);
			$valores_f=split(",",$array_datos2[$i]);
			$valores_f[1]=substr($valores_f[1],1,strlen($valores_f[1]) - 2);
			if ($valores_f[0] == '"' . $que . '"'){
				$existe=1;
				$escribo .= "define (\"" . $que . "\",\"" . $desc . ";" . $keyw . ";" . $tit . "\");";
				$escribo .= "\r\n";
			}
			else{
				$escribo .= $array_datos[$i];
			}
		}
	}		
	if(!$existe){
	  $escribo .= "define (\"" . $que . "\",\"" . $desc . ";" . $keyw . ";" . $tit . "\");\n";	  
	}
	
	$escribo .= "?>";
	

}

if ($vista=='edit'){
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
	<tr><td class='normal' colspan=2><?=$titulo;?></td></tr>
	<tr><td height=10></td></tr>
		<form name='formu' method='post' action='?pag=configuracion/metasm2'>
			<tr><td class='normal' valign=top width=100>Meta Description</td><td><TEXTAREA name='desc' cols=25 rows=5><?=$description;?></textarea></td></tr>
			<tr><td class='normal' valign=top width=100>Meta Keywords</td><td><TEXTAREA name='keyw' cols=25 rows=5><?=$keywords;?></textarea></td></tr>
			<tr><td class='normal' valign=top width=100>Title</td><td><TEXTAREA name='tit' cols=25 rows=5><?=$title;?></textarea></td></tr>
			<tr><td height=10></td></tr>
			<tr><td colspan=2 align='right'><?//d($fila_modificar);?>
				<input type='hidden' name='que' value='<?=$idu;?>'>
				<input type='hidden' name='filam' value=<?=$fila_modificar;?>>
				<a href='?pag=configuracion/metas' class='normal'>
				<img src='imagenes/cancelar.gif' border=0></a>&nbsp;<a href='#' onClick='document.formu.submit()'><img src='imagenes/aceptar.gif' border=0></a></td></tr>
		</form>
</table>
<?
} else {
	$f1=fopen("../includes/metatags.php","w");
	fwrite($f1,$escribo);
	fclose($f1);
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<tr><td class='normal'>Se ha modificado correctamente<script language=javascript>setTimeout("document.location.href='?pag=configuracion/metas'",5000);</script></td></tr>
</table>
<? 
}
?>