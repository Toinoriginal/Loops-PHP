<?php

$qia = readline("Ia's");
for($i = 1; $i <= $qia; $i++){
$qts = readline("Testes");
for($j = 1; $j <= $qts; $j++){
    $pont = readline("Pontuação");
    if($pont< 50){
        echo"Baixa";
    }
    if($pont >= 50 and $pont <= 79){
        echo"Moderada";
    }
    if($pont <= 80){
       echo"Alta"; 
    }
    if($pont > 100){
        echo"Pare de mentir viu???";
    }
}
}
?>