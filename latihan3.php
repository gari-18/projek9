<!DOCTYPE html>
  <html>
    <head>
        <title>Test Penyisipan PHP pada HTML</title>
</head>
</body>
Kapal Asing,Silahkan identifikasi Diri Anda! <br>
<?php
$namad = "Bejo";
$namat = "Noto";
$namab = "Negoro";
?>
<b>Ini adalah kapal federasi planet USS Enterprise. <br>
<?php
    print("saya $namad,$namat,$namab,kapten kapal.</b>");
    print $namat
echo "<br>";
echo "saya", $namad,$namat, $namab;
?>
</body>
</html>

//masalah nya di print tidak bisa menyebut banyak nama hanya bisa satu