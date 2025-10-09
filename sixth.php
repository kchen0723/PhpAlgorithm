<?php
    function GetMinCover(string $source, string $target): string {
        if(strlen($source) == 0 || strlen($target) == 0 || strlen($target) > strlen($source)){
            return "";
        }
        $left = 0;
        $right = 0;
        $start = 0;
        $matchCount = 0;
        $window = [];
        $length = strlen($source);
        $targetDictionary = buildDictionary($target);
        for(; $right < strlen($source); $right++){
            $item = $source[$right];
            if(array_key_exists($item, $targetDictionary)){
                if(array_key_exists($item, $window)){
                    $window[$item] = $window[$item] + 1;
                } else {
                    $window[$item] = 1;
                }
                if($window[$item] == $targetDictionary[$item]){
                    $matchCount++;
                }
            }

            while($matchCount == count($targetDictionary)){
                if($right - $left + 1 < $length){
                    $start = $left;
                    $length = $right - $left + 1;
                }

                $removeCandidate = $source[$left];
                $left++;
                if(array_key_exists($removeCandidate, $window)){
                    if($window[$removeCandidate] == $targetDictionary[$removeCandidate]){
                        $matchCount--;
                    }
                    $window[$removeCandidate] -=1;
                }
            }
        }

        if($length < strlen($source)){
            return substr($source, $start, $length);
        }
        return "";
    }

    function buildDictionary($target): array{
        $result = [];
        for($i = 0; $i < strlen($target); $i++){
            if(array_key_exists($target[$i], $result)){
                $result[$target[$i]] = $result[$target[$i]] + 1;
            } else {
                $result[$target[$i]] = 1;
            }
        }
        return $result;
    }

    $actual = GetMinCover("GetMinCovMnier", "MM");
    print($actual);
?>