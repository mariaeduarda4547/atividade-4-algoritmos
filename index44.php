<?php
// 44. Função fatorial
function fatorial($n){ return ($n<=1)?1:$n*fatorial($n-1); }
echo "Fat= ".fatorial(6)."\n<br>";
?>
