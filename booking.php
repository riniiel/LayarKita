<?php
$jadwal = [
    ['id'=>1,'film'=>'Spider-Man: No Way Home','jam'=>'14:00'],
    ['id'=>2,'film'=>'Spider-Man: No Way Home','jam'=>'19:00'],
    ['id'=>3,'film'=>'The Batman','jam'=>'16:00'],
    ['id'=>4,'film'=>'Encanto','jam'=>'10:00']
];

$kursi = ['A1 (Reguler)','A2 (Reguler)','B1 (VIP)','B2 (VIP)'];

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $film = $jadwal[$_POST['id_jadwal']-1]['film'];
    $jam = $jadwal[$_POST['id_jadwal']-1]['jam'];
    $kursi_pilih = $_POST['kursi'];
    $message = "Booking berhasil untuk $nama! Film: $film - $jam, Kursi: $kursi_pilih 🎉";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Tiket</title>
    <style>
        body { 
            font-family: Arial; 
            background: url("bg_booking.jpg") no-repeat center center fixed; 
            background-size: cover;
            text-align:center; 
            margin:0; 
            padding:0; 
            color:white; 
        }

        h2 { 
            color:white; 
            margin-top:30px; 
            text-shadow:1px 1px 3px rgba(0,0,0,0.7); 
        }

        form { 
            background: rgba(255,255,255,0.9); 
            color:black;
            display:inline-block; 
            padding:20px; 
            margin-top:20px; 
            border-radius:10px; 
            box-shadow:0 4px 6px rgba(0,0,0,0.2); 
        }

        input, select { 
            padding:10px; 
            margin:10px 0; 
            width:200px; 
            border-radius:5px;
            border:1px solid #ccc;
        }

        input[type=submit] { 
            background:white; 
            color:black; 
            border:none; 
            cursor:pointer; 
            width:auto; 
            font-weight:bold;
            box-shadow:0 4px 6px rgba(0,0,0,0.2);
            transition:0.3s;
        }

        input[type=submit]:hover { 
            background:#f0f0f0; 
            transform:translateY(-3px);
        }

        p { 
            font-weight:bold; 
            text-align:center; 
            margin-top:20px;
            text-shadow:1px 1px 3px rgba(0,0,0,0.8);
        }

        a { 
            display:inline-block; 
            margin-top:20px; 
            text-decoration:none; 
            background:white; 
            color:black; 
            padding:10px 20px;
            border-radius:8px;
            font-weight:bold;
            box-shadow:0 4px 6px rgba(0,0,0,0.2);
            transition:0.3s;
        }

        a:hover { 
            background:#f0f0f0; 
            transform:translateY(-3px);
        }
    </style>
</head>
<body>

<h2>Booking Tiket</h2>

<?php if(isset($message)) echo "<p>$message</p>"; ?>

<form method="POST">
    Nama: <br><input type="text" name="nama" required><br>
    Pilih Film & Jadwal: <br>
    <select name="id_jadwal">
        <?php foreach($jadwal as $j){ ?>
        <option value="<?php echo $j['id']; ?>"><?php echo $j['film']." - ".$j['jam']; ?></option>
        <?php } ?>
    </select><br>
    Pilih Kursi: <br>
    <select name="kursi">
        <?php foreach($kursi as $k){ ?>
        <option value="<?php echo $k; ?>"><?php echo $k; ?></option>
        <?php } ?>
    </select><br>
    <input type="submit" name="submit" value="Booking">
</form>

<div style="text-align:center;">
    <a href="index.php">Kembali ke Menu</a>
</div>

</body>
</html>
