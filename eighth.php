<?php
    function FindInSortedUniqueArray(array $arr, int $target) : int {
        if(count($arr) == 0) {
            return -1;
        }

        $start = 0;
        $end = count($arr) - 1;
        while($start < $end){
            $middle = $start + (int)(($end - $start) / 2);
            if ($arr[$middle] < $target){
                $start = $middle + 1;
            } else if($arr[$middle] == $target) {
                return $middle;
            } else if($arr[$middle] > $target) {
                $end = $middle - 1;
            }
        }
        return -1;
    }

    $arr = [3, 5, 7, 8, 10];
    $result = FindInSortedUniqueArray($arr, 8);
    print($result);
?>