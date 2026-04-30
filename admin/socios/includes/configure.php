<?
define ('LISTADO_CAMPOS_CON', 'Usuario;E-mail;Nombre;Nif/Cif');
define ('ORDEN_X_DEFECTO', 'id');
define ('LISTADO_MUESTRA_CAMPOS_CON', '1;5;3;4');
define('LIMITE', 10);
define('TABLA', 'socios');

define('DIRECTORIO', 'socios');
define('PREFIJO', 'socios');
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
 define('CAMPOS2','Estado');
 define('NAMES2', 'estado');
 define('VALORES2', ' onChange=document.formu1.submit()');
 define('TYPES2', '2');
 //Formulario listar
 define('CAMPOS','Usuario;E-mail;Contraseña;Repite contraseña;Nombre;Nif;Pais;Ciudad;C.Postal;Dirección;Telefono');
 define('NAMES', 'usuario;email;password;password2;nombre;nif;id_pais;ciudad;cod_postal;direccion;telefono');
 define('TYPES', '0;0;1;1;0;0;2;0;0;0;0');
 define('COLUMNAS','1;5;2;2;3;4;6;7;8;9;10');

 //Voy a necesitar 2 tipos diferentes de estructuras campoides

 define('CAMPOS3','Usuario;E-mail;Contraseña;Repite contraseña;Nombre;Nif;Pais;Ciudad;C.Postal;Dirección;Telefono;Estado');
 define('NAMES3', 'usuario;email;password;password2;nombre;nif;id_pais;ciudad;cod_postal;direccion;telefono;validado');
 define('TYPES3', '0;0;1;1;0;0;2;0;0;0;0;7');
 define('COLUMNAS3','1;5;2;2;3;4;6;7;8;9;10;12');

 //define('VALORES', '2;2;0;3;0;0');
//define('CAMPOS_2','Contacto;Contratos;Tareas Realizadas;Tareas Pendientes;');

 define('INSERTS', 'usuario;email;password;nombre;nif;id_pais;ciudad;cod_postal;direccion;telefono;codigo;validado');
 define('VALIDACIONES', '4;0;1;1;1;7;0;0;0;0;0');

 define('CAMPO_NO_REPEAT', 'usuario');


 //Para las propiedades

?>