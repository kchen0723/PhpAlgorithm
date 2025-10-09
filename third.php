<?php
    function GetPermutationFromUniqueArray(array $items, int $length): array{
        $result = [];
        if(count($items) <= 0 || $length <= 0 || $length > count($items)){
            return $result;
        }

        $selected = array_fill(0, count($items), false);
        $candidate = [];
        GetPermutationFromUniqueArrayHelp($items, $length, $selected, $candidate, $result);
        return $result;
    }

    function GetPermutationFromUniqueArrayHelp(array $items, int $length, array $selected, &$candidate, &$result): void {
        if(count($candidate) === $length){
            array_push($result, $candidate);
            return;
        }

        for($i = 0; $i < count($items); $i++){
            if($selected[$i]){
                continue;
            }

            $selected[$i] = true;
            array_push($candidate, $items[$i]);

            GetPermutationFromUniqueArrayHelp($items, $length, $selected, $candidate, $result);
            
            array_pop($candidate);
            $selected[$i] = false;
        }
    }

    $nums = [1, 2, 3];
    $result = GetPermutationFromUniqueArray($nums, 3);
    print_r($result);
?>