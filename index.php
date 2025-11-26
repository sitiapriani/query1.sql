<!DOCTYPE html>
<html> 
    <head>
        <title>Belajar cara memasukan kode PHP</title>
</head>
<body>
    <p>Belajar</p>
   
        <?php

        $nama ="siti apriani";
        $alamat="martapura";
        $umur=17;
        $tanggal_tahun="25 04 2008";
    
        echo $nama;
        echo "<br>";
        echo $alamat;
        echo "<br>";
        echo $umur."tahun";
        echo "<br>";
        echo $tanggal_tahun;
        echo "<br>";
        $teks ="Variabel dengan angka integer,operasi matematis";
        echo $teks;
        echo "<br>";
        $a=14;
        $b=16;
        $c= $a + $b;
        echo $c; //30
        echo "<br>";

        $d=$a * $b;
        echo $d; //224
        echo "<br>";



        $angka_desimal= 31;
   $angka_heksadesimal=0x1F; 
 
   echo $angka_desimal; 
   echo "<br />";
   echo $angka_heksadesimal;
   echo "<br>";  

   $angka_desimal= 511;
   $angka_oktal=0777; //777 oktal = 511 desimal
 
   echo $angka_desimal; //511
   echo "<br />";
   echo $angka_oktal; //511
    
        ?>

    </body>
    </html>