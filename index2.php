<?php
$buah = array("Apel","Mangga","Jeruk","Pisang", "Anggur");

echo "<h2>1. Daftar Buah </h2>";
echo"<ul>";
foreach($buah as $NamaBuah){
    echo"<li>".$NamaBuah."</li>";
}
echo "</ul>";

echo"<h2>2. Informasi Variabel</h2>";
echo "<ul>";
    $Nama = "Nama : SITI APRIANI";
    echo $Nama;
    echo"<br>";

    $Umur = "Umur : 17";
    echo $Umur  . "Tahun";
    echo"<br>";

    $Tinggi_Badan ="Tinggi : 152";
    echo $Tinggi_Badan. "cm";
    echo"<br>";

    $Sudah_Sarapan = "Sudah Sarapan : Sudah";
    echo $Sudah_Sarapan;
    
    $Hobi  = array("Masak","Menulis","Jajan");
    echo"<h4>Hobi  : </h4>"; 
    echo "<ul>";
    foreach($Hobi as $Hobi){
    echo"<li>".$Hobi."</li>";
    echo"<br>";

}
echo "</ul>";
echo"</ul>";
 ?>



