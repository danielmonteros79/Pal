<?
define ("CONSULTA","SELECT * from foro where identificador = 0 or identificador = -1 order by ult_respuesta DESC, fecha DESC");
define ("CAMPOS","idu;autor;titulo;fecha;ult_respuesta;respuestas;identificador");
define ("VALORES","0;1;2;4;7;5;6");
?>