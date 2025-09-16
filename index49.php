<?php
// 49. Soma elementos matriz 3x3
$m=[[1,2,3],[4,5,6],[7,8,9]];
$soma=0;
foreach($m as $linha) foreach($linha as $v) $soma+=$v;
echo "Soma= $soma\n<br>";
?>
