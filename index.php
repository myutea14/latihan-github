<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>portal informasi kampus</h1>
    <p>selamat datang pada halaman utama</p>
    <h2>perkenalkan saya <?php echo "myuteaa"; ?></h2>
</body>
</html>

<?php
//  pemanggilan
echo "hari ini adalah hari kamis";
echo "<br><br>";
print "hari ini kita akan belajar php dasar";
echo "<br><br>";
var_dump(123456789);
$namaMahasiswa = "Myuteaa";
var_dump($namaMahasiswa);

// variabel
$namaMahasiswa1 = "Syahrul";
echo "<br><br>";
echo $namaMahasiswa1;
echo "<br>";

// tipe data
$jurusan = "teknik informatika";   //string
$smt = 7;   //integer
$ipk = 3.85;   //float
$isActive = true;   //boolean

echo "nama saya $namaMahasiswa1, saya dari jurusan $jurusan, semester $smt, dengan ipk $ipk, status aktif: $isActive";
echo "<br><br>";
echo "<br><br>";

// percabangan if
$kehadiran = 85;
if ($kehadiran >= 88){
    echo "kehadiran anda baik";
}elseif ($kehadiran >= 68){
    echo "kehadiran cukup";
}else{
    echo "kehadiran kurang";
}
echo "<br><br>";

// switch case
$hari = "kamis";
switch ($hari){
    case "senin":
        echo "jadwal mata kuliah algoritma dan pemrograman";
        break;
     case "selasa":
        echo "jadwal mata kuliah pbo";
        break; 
    case "rabu":
        echo "jadwal mata kuliah web1";
        break;
    default:
        echo "tidak ada jadwal mata kuliah";
        break;       
}

echo "<br><br>";
echo "<br><br>";

// perulangan while
$x=1;
while ($x <= 5){
    echo "pertemuan ke-$x <br>";
    $x++;
}

echo "<br><br>";
echo "<br><br>";

// perulangan do while
$y=1;
do{
    echo "praktikum ke-$y <br>";
    $y++;
}while($y <=8);
echo "<br><br>";
echo "<br><br>";

// perulangan for
for ($z=10; $z <=15; $z++){
    echo "tugas minggu ke-$z sudah di kumpulkan <br>";
}
echo "<br><br>";
echo "<br><br>";

// array index
$matkul=["algoritma dan pemrograman", "pbo", "web", "basda"];
echo "<br>";
echo "mata kuliah kesukaan saya adalah $matkul[2]";
echo "<br><br>";
echo "<br><br>";

// foreach
foreach ($matkul as $mk){
    echo "mata kuliah yang saya ambil adalah $mk <br>";
}
echo "<br><br>";
echo "<br><br>";

// array asosiatif
$dosen = [
    "nama" => "Dr Bate",
    "mata_kuliah" => "teknik informatika",
    "ruang_kuliah" => "labkom2"
];

echo "dosen saya $dosen[nama] mengajar mata kuliah $dosen[mata_kuliah] di $dosen[ruang_kuliah] di ruangan $dosen[ruang_kuliah]";
echo "<br><br>";

// array multidimensi
$dosen=[
    [
        "nama" => "Dr Bate",
        "mata_kuliah" => "teknik informatika",
        "ruang_kuliah" => "labkom2"
    ],
    [
        "nama" => "Dr nando",
        "mata_kuliah" => "sistem digital",
        "ruang_kuliah" => "labkom1"
    ]
];
echo "nama dosen 2 adalah ".$dosen[1]["nama"]." dengan mata kuliah ".$dosen[1]["mata_kuliah"];
echo "<br><br>";

foreach ($dosen as $d){
    echo "nama dosen: ".$d["nama"]." dengan mata kuliah ".$d["mata_kuliah"]."<br>";
}