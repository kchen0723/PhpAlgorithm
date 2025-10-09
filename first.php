<?php
function IterationArray(array $items): void {
    for($i = 0; $i < count($items); $i++){
        print($items[$i]);
        print(" ");
        print($i);
        print("\n");
    }
}

function addNumber(int $a, int $b): int{
    return $a + $b;
}

function greetUser(string $name, bool $formal=false): string{
    if($formal){
        return "Hello, Mr./Ms. $name";
    } else {
        return "hi, $name!";
    }
}

$d = greetUser("chen");
print($d);
$d = greetUser("chen", true);
print($d);

$c = addNumber(4, 9);
print($c);
print("\n");
$a = array(10, 9, 8, 7, 6);
print($a["2"]);
print("\n");
IterationArray($a);

RecursiveArray($a);
function RecursiveArray(array $items): void {
    echo("RecursiveArray");
    RecursiveArrayHelp($items, 0);
}

function RecursiveArrayHelp(array $items, int $index): void {
    if($index >= 0 && $index < count($items)){
        print($items[$index]);
        print (" ");
        RecursiveArrayHelp($items, $index + 1);
    }
}
?>