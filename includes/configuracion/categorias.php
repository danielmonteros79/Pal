<?
define ("CONSULTA","SELECT * from categorias inner join textos on categorias.id=textos.id_categoria where categorias.id=$id");
define ("CAMPOS","idu;nombre;imagen;fecha;texto");
define ("VALORES","0;2;8;4;7");
?>