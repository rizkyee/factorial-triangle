<!doctype html>
<html>
<body>
<!--Form-->
<form method="post">
    Masukkan angka: <input type="number" name="number">
    <button type="submit">Submit</button>
</form>

<?php
//Mengecek request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Mengambil nilai input from menjadi number
    $number = intval($_POST["number"]);

    //Menghitung faktorial

    function factorial($n)
    {
        //Jika negatif tampilkan error
        if ($n < 0) {
            return "Faktorial tidak didefinisikan angka negatif.";
        }
        //Inisialisasi hasil faktorial dengan 1
        $result = 1;
        //Loop hitung hasil kali dari 1 hingga n
        for ($i = 1; $i <= $n; $i++) {
            $result *= $i; //kalikan $result dengan $i
        }
        //Kembalikan hasil faktorial
        return $result;
    }

    // menampilkan hasil faktorial dari input
    echo "Faktorial dari $number adalah: " . factorial($number) . "<br><br>";

    // menampilkan segitiga bintang berdasarkan tinggi sesuai input

    echo "Segitiga bintang dengan tinggi $number:<br>";

    //Loop untuk mencetak baris segitiga
    for ($i = 1; $i <= $number; $i++) {
        //str_repeat mengulangi '*' sebanyak $i kali
        echo str_repeat("*", $i) . "<br>";
    }
}
?>
</body>
</html>
