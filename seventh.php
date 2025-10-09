<?php
    function BubbleSort(array $arr): array{
        if(count($arr) <= 1){
            return $arr;
        }

        for($i = 0; $i < count($arr); $i++){
            for($j = $i + 1; $j < count($arr); $j++){
                if($arr[$j] < $arr[$i]){
                    $temp = $arr[$i];
                    $arr[$i] = $arr[$j];
                    $arr[$j] = $temp;
                }
            }
        }
        return $arr;
    }

    $arr = [6, 4, 7, 9, 1, 3];
    $result = BubbleSort($arr);
    var_dump($result);
?>