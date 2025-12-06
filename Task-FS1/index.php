<?php
// Impor file conn.php untuk koneksi database 
require_once 'conn.php';

// Fungsi untuk mengonversi BLOB ke Hexadecimal
function blobToHex($blob) {
    return bin2hex($blob);
}

// Fungsi untuk mengonversi Hexadecimal ke Decimal menggunakan BCMath
function hexToDecimal($hex) {
    $decimal = '0';
    $length = strlen($hex);
    for ($i = 0; $i < $length; $i++) {
        $decimal = bcadd($decimal, bcmul(hexdec($hex[$i]), bcpow('16', $length - $i - 1)));
    }
    return $decimal;
}

// Generate BLOB acak 4096-bit (512 byte) 
$blob1 = random_bytes(512);
$blob2 = random_bytes(512);

// Mengonversi BLOB ke Hexadecimal
$hex1 = blobToHex($blob1);
$hex2 = blobToHex($blob2);

echo "Hexadecimal 1: $hex1\n";
echo "Hexadecimal 2: $hex2\n";

// Mengonversi hexadecimal ke angka desimal menggunakan BCMath
$num1 = hexToDecimal($hex1);
$num2 = hexToDecimal($hex2);

// Operasi aritmatika pada data desimal menggunakan Bcmath
$sum = bcadd($num1, $num2);
$sub = bcsub($num1, $num2);
$mul = bcmul($num1, $num2);
$div = bcdiv($num1, $num2, 0);

echo "Penjumlahan: $sum\n";
echo "Pengurangan: $sub\n";
echo "Perkalian: $mul\n";
echo "Pembagian: $div\n";

// Menyimpan hasil operasi aritmatika ke database
try {
    $stmt = $pdo->prepare("INSERT INTO numbers (hex1, hex2, sum, sub, mul, div) VALUES (:hex1, :hex2, :sum, :sub, :mul, :div)");
    $stmt->bindParam(':hex1', $hex1);
    $stmt->bindParam(':hex2', $hex2);
    $stmt->bindParam(':sum', $sum);
    $stmt->bindParam(':sub', $sub);
    $stmt->bindParam(':mul', $mul);
    $stmt->bindParam(':div', $div);

    $stmt->execute();
    echo "Data berhasil disimpan ke database.";
} catch (PDOException $e) {
    echo "Kesalahan: " . $e->getMessage();
}

?>
