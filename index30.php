<?php
// 30. Divisores de um número
$n=28;
echo "Divisores de $n:\n<br>";
for($i=1;$i<=$n;$i++){
    if($n%$i==0) echo "$i\n<br>";
}
?>
