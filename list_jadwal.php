<?php
$jadwal = [
    ['film'=>'Spider-Man: No Way Home','jam'=>'14:00','harga'=>50000],
    ['film'=>'Spider-Man: No Way Home','jam'=>'19:00','harga'=>60000],
    ['film'=>'The Batman','jam'=>'16:00','harga'=>55000],
    ['film'=>'Encanto','jam'=>'10:00','harga'=>40000]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal & Harga Tiket</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; text-align:center; margin:0; padding:0; }
        h2 { color:#ff4d4d; margin-top:30px; }
        ul { list-style:none; padding:0; }
        li { background:#fff; margin:10px auto; padding:15px; width:350px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
        a { display:inline-block; margin-top:20px; text-decoration:none; color:#ff4d4d; font-weight:bold; }
    </style>
</head>
<body>
<h2>Jadwal & Harga Tiket</h2>
<ul>
<?php foreach($jadwal as $j){ ?>
    <li><?php echo $j['film']." - ".$j['jam']." - Rp ".$j['harga']; ?></li>
<?php } ?>
</ul>
<a href="index.php">Kembali ke Menu</a>
</body>
</html>
