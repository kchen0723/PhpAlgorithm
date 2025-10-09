<?php
 //[7, 1, 5, 3, 6, 4]  return the max profit for stock price.

 //([)], is the express valid

 	function isValid(string $str): bool{
		$stack = [];
		
		for($i = 0; $i < strlen($str); $i++){
			if($str[$i] == "(" || $str[$i] == "[" || $str[$i] == "{" ){
				array_push($stack, $str[$i]);
			} else if($str[$i] == ")" || $str[$i] == "]" ||$str[$i] == "}"){
				if(count($stack) > 0){
                    $last = array_pop($stack);
                    switch($str[$i]){
                        case ")":
                            if($last != "("){
                                return false;
                            }
                            break;
                        case "]":
                            if($last != "["){
                                return false;
                            }
                            break;
                        case "}":
                            if($last != "{"){
                                return false;
                            }
                            break;    
                    }
				} else {
                    break;
                }
			}
		}
		
		if(count($stack) == 0){
			return true;
		}
		return false;
	}
	
	$str = "()()[]";
	// $str = "([)]";
	//([)] return false
	//()()[] return true
	
	//(
	$result = isValid($str);
	var_dump($result);

?>