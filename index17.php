<?php
// 17. Ano bissexto
$ano=2024;
echo ($ano%4==0 && ($ano%100!=0 || $ano%400==0))?"Bissexto\n<br>":"Não bissexto\n<br>";
?>
