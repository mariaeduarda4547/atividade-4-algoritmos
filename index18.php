<?php
// 18. Calculadora switch
$a=8;$b=2;$op="+";
switch($op){
    case "+": echo $a+$b;break;
    case "-": echo $a-$b;break;
    case "*": echo $a*$b;break;
    case "/": echo $a/$b;break;
    default: echo "Op inválida";
}
echo "\n<br>";
?>
