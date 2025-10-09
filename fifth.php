<?php
function Calculate(string $str) : float {
    if(strlen($str) == 0){
        return 0;
    }
    $chars = str_split($str);
    return CalculateHelp($chars);
}
function CalculateHelp(array &$chars) : float {
    $stack = [];
    $tokens = [];
    $num = 0;
    $sign = "+";

    while(count($chars) > 0){
        $token = $chars[0];
        array_shift($chars);
        if(($token >= "0" && $token <= "9") || $token == "."){
            $tokens[] = $token;
        }
        if($token == "(" || $token == ")" || $token == "+" || $token == "-" || $token == "*" || $token == "/" || count($chars) == 0){
            if(count($tokens) > 0){
                $numString = implode("", $tokens);
                $num = (float)$numString;
                $tokens = [];
            }
            if($token == "("){
                $num = CalculateHelp($chars);
            }
            switch($sign){
                case "+":
                    $stack[] = $num;
                    break;
                case "-":
                    $item = 0 - $num;
                    $stack[] = $item;
                    break;
                case "*":
                    $item = array_pop($stack) * $num;
                    $stack[] = $item;
                    break;
                case "/":
                    $item = array_pop($stack) / $num;
                    $stack[] = $item;
                    break;
            }
            if($token == ")"){
                break;
            }
            $sign = $token;
        }
    }
    return array_sum($stack);
}

$str = "1+((9-3)*4-10)/(6-4)+1";
$result =Calculate($str);
print($result);
?>