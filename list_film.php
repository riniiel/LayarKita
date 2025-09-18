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
        body { 
            font-family: Arial; 
            background: url("bg_list_film.jpg") no-repeat center center fixed; 
            background-size: cover;
            text-align: center; 
            margin: 0; 
            padding: 0; 
            color: white; /* teks default putih */
        }

        h2 { 
            color: white; 
            margin-top: 30px; 
            text-shadow: 1px 1px 3px rgba(0,0,0,0.7); /* biar jelas di bg */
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
            width: 300px; 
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
<h2>List Film</h2>
<ul>
<?php foreach($films as $f){ ?>
    <li><?php echo $f['judul']." (".$f['genre'].", ".$f['durasi']." menit)"; ?></li>
<?php } ?>
</ul>
<a href="index.php">Kembali ke Menu</a>
</body>
</html>
