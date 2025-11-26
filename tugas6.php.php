<?php
echo "<h3>Pengkondisian<h3>";
echo "Bilanagan Ganjil (1-20):";
for ($i = 1; $i <= 20; $i++){
    if($i %2 !=  0) {//Bilangan Ganjil : Sisa bagia bukan 0
        echo $i ." ";
    }
}

        echo "<br>";

echo "Bilangan Genap (1-20)";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 ==0) {//Bilangan Genap : Sisa bagian adalah 0
        echo $i ." ";
    }
}
echo "<br>";

echo "<h3>Perulangan<h3>";
for ($i = 100; $i >= 0 ; $i--){
    echo $i;
    echo "<br>";
}

?> 