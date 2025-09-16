<?php
// 28. Fibonacci até N termos
$n=10;
$a=0;$b=1;
echo "$a\n<br>$b\n<br>";
for($i=3;$i<=$n;$i++){
    $c=$a+$b;
    echo "$c\n<br>";
    $a=$b;$b=$c;
}
?>
