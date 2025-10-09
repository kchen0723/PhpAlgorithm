<?php
    function GetCombinationFromUniqueArray(array $items, int $length): array{
        $result = [];
        if(count($items) == 0 || $length <= 0 || $length > count($items)){
            return $result;
        }
        
        $candidate = [];
        GetCombinationFromUniqueArrayHelp($items, $length, 0, $candidate, $result); 
        return $result;
    }

    function GetCombinationFromUniqueArrayHelp(array $items, int $length, int $index, array &$candidate, array &$result): void {
        if(count($candidate) == $length){
            array_push($result, $candidate);
            return;
        }

        for($i = $index; $i < count($items); $i++){
            array_push($candidate, $items[$i]);

            GetCombinationFromUniqueArrayHelp($items, $length, $i + 1, $candidate, $result);

            array_pop($candidate);
        }
    }

    $nums =[1, 2, 3];
    $result = GetCombinationFromUniqueArray($nums, 2);
    // var_dump($result);
    print_r($result);
?>