<?
define ("CONSULTA","SELECT * from cesta inner join productos on cesta.id_producto = productos.id WHERE cesta.sesion = '" . $_SESSION['valor2'] . "'");
define ("CAMPOS","idu;nombre;referencia;imagen1;precio");
define ("VALORES","0;6;7;8;10");
?>