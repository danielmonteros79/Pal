<?php
class sql{

	function connect(){
		//$conn=@mysql_connect(SQL_HOST,SQL_USER,SQL_PWD);
		$conn=@mysql_connect(SQL_HOST,SQL_USER,SQL_PWD);
		if($conn){
			@mysql_select_db(SQL_DB);
		} else {
			die("No se cargó correctamente la interfaz sql.");
		}
		return $conn;
	}

  function read($query, $type, $field = 0, $verbose = 0){

  	if($verbose){
  		p($query);
  	}

		$result = @mysql_query($query);
		
    switch($type){
    	
	    case 0:
	    
				$fullresult = array();
		    while($row = @mysql_fetch_assoc($result)){
		    	array_push($fullresult,$row);
		    }
		    $rs = $fullresult;
				break;
				
	    case 1:
	    
	    	$rs = @mysql_fetch_assoc($result);
	    	break;
	    	
	    case 2:
	    
	    	if(@mysql_num_rows($result) && @mysql_num_fields($result) > $field){
	    		$rs = @mysql_result($result,0,$field);
	    	} else {
	    		$rs = false;
	    	}
	    	
	    	break;
    }

    return $rs;
  }

	// Operaciones INSERT / UPDATE
	function write($query, $verbose = 0){
		
  	if($verbose){
  		p($query);
  	}
  	
		$cmd = strtoupper(substr($query,0,2));
		$result = mysql_query($query);
		
		if($cmd == "IN" || $cmd == "UP"){
			return mysql_insert_id();
		}
		
		if(mysql_affected_rows()){
			return true;
		}
		
		return $result;
	}
	
	/*
	
		a: nombre tabla
		b : id
		c : campos y valores
		decide entre insert o update
	*/
	function save($a,$b,$c){
		
		$sql = '';
		
		if(isset($b) && $b){
			$sql = "UPDATE {$a} SET {$c} WHERE id={$b}";
		} else {
			$sql = "INSERT INTO {$a} SET {$c}";
		}

		return sql::write($sql,1);
	}
	
/*
	a: pairs
	b: post
	c: files
*/

	function values($a,$b,$c){
		$tmp = array();
		
		foreach($a as $field){

			$field_type = $field{0};
						
			if(!isset($b[$field]) && !isset($c[$field]) && $field_type != 'f'){
				continue;
			}
			
			$value = trim($b[$field]);
			$continue = true;
			
			switch($field_type){
			
				case 'p':				// password
					
					// comparo con la calve original para no encodear dos veces
					if($value == $b[$field."_ref"]){
						$continue = false;
					} else {
						$value = "Password('{$value}')";
					}
					
					break;

				case 't':
					$value = html_entity_decode(mysql_real_escape_string($value));
					$value = "'{$value}'";					
					break;				
					
				case 'c':				// cadena, enum, text, blob
				case 'e':
				case 'b':
					
					$value = utf8_decode(mysql_real_escape_string($value));
					$value = "'{$value}'";
					
				break;
				
				case 'd';				// decimal
				
					if(!$value){
						$continue = false;
					}
					
					break;
				
				case 'n';				// entero
				
					if(!$value){
						$continue = false;
					}
					
					break;
				
				case 'f':
					
					if($field == 'fmodif'){
						$value = date("Y-m-d H:i:s",time());
						$value = "'{$value}'";
					}
					
					break;
				
			}
			
			if(isset($c[$field])){
				if($c[$field][size]){
					$value = "'{$c[$field][name]}'";
				} else {
					$continue = false;
				}
			}
			
			if($continue){
				$tmp[] = "{$field}={$value}";
			}
		}
		
		return $tmp;
	}
}
?>