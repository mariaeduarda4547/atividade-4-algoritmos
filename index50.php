<?php
// 50. Soma diagonal principal
function somaDiag($m){
    $s=0;
    for($i=0;$i<3;$i++) $s+=$m[$i][$i];
    return $s;
}
$m=[[1,2,3],[4,5,6],[7,8,9]];
echo "Soma diagonal= ".somaDiag($m)."\n<br>";
?>
