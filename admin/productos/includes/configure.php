<?
define ('LISTADO_CAMPOS_CON', 'Nombre;Categoria;Referencia');
define ('ORDEN_X_DEFECTO', 'id');
define ('LISTADO_MUESTRA_CAMPOS_CON', '2;1;3');
define('LIMITE', 10);
define('TABLA', 'productos');

define('DIRECTORIO', 'productos');
define('PREFIJO', 'productos');
define('DIR_IMAGENES','imagenes');

//Imagenes
 define('IMAGEN_M','lapiz.gif');
 define('IMAGEN_B','eliminar.gif');
 define('IMAGEN_A','anadir.gif');
 define('IMAGEN_ACEPTAR','aceptar.gif');
 define('IMAGEN_CANCELAR','cancelar.gif');
 define('IMAGEN_ATRAS','atras.gif');
 define('IMAGEN_SUBIR','subir.gif');
 define('IMAGEN_TIPOS','tipos_contrato.gif');
 define('IMAGEN_DESCARGAR','descargar.gif');
 define('IMAGEN_IMPRIMIR','imprimir.gif');


//Formulario listar
 define('CAMPOS2','Categoria');
 define('NAMES2', 'categoria');
 define('VALORES2', ' onChange=document.formu1.submit()');
 define('TYPES2', '2');
 //Formulario listar
 define('CAMPOS','Apartado;Categoria;Nombre;Referencia;Imagen 1;Precio;Descripcion');
 define('NAMES', 'id_apartado;id_categoria;nombre;referencia;imagen1;precio;descripcion');
 define('TYPES', '2;2;0;0;4;0;11');
 define('COLUMNAS','1;1;2;3;4;6;5');
 //define('VALORES', '2;2;0;3;0;0');
//define('CAMPOS_2','Contacto;Contratos;Tareas Realizadas;Tareas Pendientes;');

 define('INSERTS', 'id_categoria;nombre;referencia;precio;descripcion;imagen1');
 define('VALIDACIONES', '0;0;1;4;0;0;0');

 define('CAMPO_NO_REPEAT', 'referencia');


 //Para las propiedades

?>