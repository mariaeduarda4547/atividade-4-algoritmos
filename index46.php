<?php
// 46. Contar vogais string
function vogais($s){
    $cont=0;
    foreach(str_split(strtolower($s)) as $l){
        if(in_array($l,["a","e","i","o","u"])) $cont++;
    }
    return $cont;
}
echo "Vogais= ".vogais("Programacao")."\n<br>";
?>
