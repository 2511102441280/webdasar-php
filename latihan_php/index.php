<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

// perintah dasar
echo "<h1>Latihan PHP</h1>";

// deklarasi variabel
$nama = "Vino";
$nim  = "251123";

echo "<h2>Nama : $nama </h2>"; //memanggil variabel
echo "<h2>Nim : $nim </h2>";

// operator
$x = 10;
$y = 5;

$hasil = $x + $y;

echo $hasil;

// percabangan
if($x > $y){
    echo "nilai x lebih besar dari y";
}else{
    echo "nilai x lebih kecil dari y";
}

// perulangan
for($i = 0; $i <= 10; $i++){
    echo "nilai $i";
}

// function
function tampilnama($nama){
    // blok program
    echo "nama : $nama";
}

// memanggil function
tampilnama("vino"); // argumen

function nilai($x, $y){
    return $x + $y;
}

echo nilai(10, 20);

?>

<h1><?php echo $nama ?></h1>
<h1><?php echo $nim ?></h1>
    
</body>
</html>