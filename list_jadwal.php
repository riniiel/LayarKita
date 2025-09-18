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
        body { 
            font-family: Arial; 
            background: url("bg_jadwal.jpg") no-repeat center center fixed; 
            background-size: cover;
            text-align: center; 
            margin: 0; 
            padding: 0; 
            color: white; /* teks default putih */
        }

        h2 { 
            color: white; 
            margin-top: 30px; 
            text-shadow: 1px 1px 3px rgba(0,0,0,0.7); 
        }

        ul { 
            list-style: none; 
            padding: 0; 
        }

        li { 
            background: rgba(255,255,255,0.85); /* putih transparan */
            color: black; 
            margin: 10px auto; 
            padding: 15px; 
            width: 350px; 
            border-radius: 10px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.2); 
            font-weight: bold;
        }

        a { 
            display: inline-block; 
            margin-top: 20px; 
            text-decoration: none; 
            background: white; 
            color: black; 
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.2); 
            transition: 0.3s;
        }

        a:hover { 
            background: #f0f0f0; 
            transform: translateY(-3px);
        }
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
