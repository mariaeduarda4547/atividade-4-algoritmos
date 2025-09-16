<?php
// 36. Contar pares no array
$num=[4,7,1,9,3,10];
$pares=0;
foreach($num as $n){ if($n%2==0) $pares++; }
echo "Pares= $pares\n<br>";
?>
