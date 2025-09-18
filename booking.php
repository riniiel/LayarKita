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
        body { font-family: Arial; background:#f5f5f5; text-align:center; margin:0; padding:0; }
        h2 { color:#ff4d4d; margin-top:30px; }
        form { background:#fff; display:inline-block; padding:20px; margin-top:20px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
        input, select { padding:10px; margin:10px 0; width:200px; }
        input[type=submit] { background:#ff4d4d; color:white; border:none; cursor:pointer; width:auto; }
        input[type=submit]:hover { background:#e60000; }
        p { color:green; font-weight:bold; }
        a { display:inline-block; margin-top:20px; text-decoration:none; color:#ff4d4d; font-weight:bold; }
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

<a href="index.php">Kembali ke Menu</a>

</body>
</html>
