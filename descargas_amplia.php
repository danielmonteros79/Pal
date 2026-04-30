<?
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$fichero=${$metodo}['archivo'];
	$idu=split("/",$fichero);
	//echo "<script language=javascript>alert(" . $fichero . ")</script>";
	$extension=split(".",$fichero);
	$type=$extension[1];
	
	switch ($type) {
		case "pdf": $ctype="application/pdf";
		break;
		case "zip": $ctype="application/zip"; 
		break;
		case "doc": $ctype="application/msword"; 
		break;
		case "xls": $ctype="application/vnd.ms-excel"; 
		break;
		case "ppt": $ctype="application/vnd.ms-powerpoint"; 
		break;
		case "gif": $ctype="image/gif"; 
		break;
		case "png": $ctype="image/png"; 
		break;
		case "jpe": case "jpeg":
		case "jpg": $ctype="image/jpg"; 
		break;
		default: $ctype="application/force-download";
	}

	
	
	header('Content-Description: File Transfer');
	//header("Content-type: application/force-download");
	header("Content-type: application/" . $ctype);
	header("Content-Disposition: attachment; filename=".$idu[1]);
	header ("Content-Length: ".filesize($fichero)); 
	readfile($fichero);
?>