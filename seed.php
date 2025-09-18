<?php
include "config.php";

// =================== FILMS ===================
$films = [
    ['Spider-Man: No Way Home', 148, 'Action', 'Peter Parker menghadapi konsekuensi identitasnya.'],
    ['The Batman', 175, 'Action/Crime', 'Bruce Wayne melawan kejahatan di Gotham.'],
    ['Encanto', 102, 'Animation', 'Keluarga Madrigal dan keajaiban rumah mereka.']
];

foreach($films as $f){
    $judul = $f[0];
    $durasi = $f[1];
    $genre = $f[2];
    $sinopsis = $f[3];
    $conn->query("INSERT INTO films (judul, durasi, genre, sinopsis) 
                  VALUES ('$judul','$durasi','$genre','$sinopsis')");
}

// =================== JADWAL ===================
$jadwal = [
    [1, '14:00:00', 50000],
    [1, '19:00:00', 60000],
    [2, '16:00:00', 55000],
    [3, '10:00:00', 40000]
];

foreach($jadwal as $j){
    $id_film = $j[0];
    $jam = $j[1];
    $harga = $j[2];
    $conn->query("INSERT INTO jadwal (id_film, jam_tayang, harga_tiket)
                  VALUES ('$id_film','$jam','$harga')");
}

// =================== KURSI ===================
$kursi = [
    ['A1','Reguler'], ['A2','Reguler'], ['B1','VIP'], ['B2','VIP']
];

foreach($kursi as $k){
    $no = $k[0];
    $tipe = $k[1];
    $conn->query("INSERT INTO kursi (no_kursi, tipe) VALUES ('$no','$tipe')");
}

echo "<h2>Data dummy berhasil dimasukkan! 🎉</h2>";
echo "<p>Silahkan buka <a href='index.php'>Index LayarKita</a> untuk cek.</p>";
?>
