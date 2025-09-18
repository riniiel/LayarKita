<?php
$films = [
    ['judul'=>'Spider-Man: No Way Home','durasi'=>148,'genre'=>'Action'],
    ['judul'=>'The Batman','durasi'=>175,'genre'=>'Action/Crime'],
    ['judul'=>'Encanto','durasi'=>102,'genre'=>'Animation']
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>List Film</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; text-align:center; margin:0; padding:0; }
        h2 { color:#ff4d4d; margin-top:30px; }
        ul { list-style:none; padding:0; }
        li { background:#fff; margin:10px auto; padding:15px; width:300px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
        a { display:inline-block; margin-top:20px; text-decoration:none; color:#ff4d4d; font-weight:bold; }
    </style>
</head>
<body>
<h2>List Film</h2>
<ul>
<?php foreach($films as $f){ ?>
    <li><?php echo $f['judul']." (".$f['genre'].", ".$f['durasi']." menit)"; ?></li>
<?php } ?>
</ul>
<a href="index.php">Kembali ke Menu</a>
</body>
</html>
