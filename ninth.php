<?php
    function GetStepCount(int $n): int{
        if($n <= 0 ){
            return 0;
        }
        $arr = array_fill(0, $n, 0);
        if($n >= 1){
            $arr[0] = 1;
        }
        if($n >= 2) {
            $arr[1] = 2;
        }

        for($i = 3; $i <= $n; $i++){
            $arr[$i - 1] = $arr[$i - 2] + $arr[$i - 3];
        }
        var_dump($arr);
        return $arr[$n - 1];
    }

    $result = GetStepCount(6);
    print($result);
?>