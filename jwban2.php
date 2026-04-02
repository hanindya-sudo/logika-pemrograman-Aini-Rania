<?php

// 1. Satu Kondisi Positif
echo "<h2>1. Satu Kondisi Positif</h2>";
$kondisi_lampu = "menyala";

if ($kondisi_lampu == "menyala"){
    echo "Ruangan menjadi terang.<br>";
}


// 2. Satu Kondisi Negatif
echo "<h2>2. Satu Kondisi Negatif</h2>";
$kondisi_lampu = "mati";

if ($kondisi_lampu != "menyala"){
    echo "Ruangan menjadi gelap.<br>";
}


// 3. Dua Kondisi
echo "<h2>3. Dua Kondisi</h2>";
$kondisi_lampu = "menyala";

if ($kondisi_lampu == "menyala"){
    echo "Ruangan menjadi terang.<br>";
} else {
    echo "Ruangan menjadi gelap.<br>";
}


// 4. Banyak Kondisi
echo "<h2>4. Banyak Kondisi</h2>";
$kondisi_lampu = "agak redup";

if ($kondisi_lampu == "menyala terang"){
    echo "Ruangan menjadi terang.<br>";
} elseif ($kondisi_lampu == "agak redup"){
    echo "Menyalakan lampu tambahan.<br>";
} elseif ($kondisi_lampu == "sangat redup"){
    echo "Mengganti lampu dengan yang lebih terang.<br>";
} elseif ($kondisi_lampu == "berkedip"){
    echo "Memeriksa lampu.<br>";
} elseif ($kondisi_lampu == "mati"){
    echo "Ruangan menjadi gelap.<br>";
} else {
    echo "Memeriksa saklar lampu terlebih dahulu.<br>";
}


// 5. Bersarang (Nested)
echo "<h2>5. Kondisi Bersarang</h2>";
$kondisi_lampu = "menyala";
$kegiatan = "belajar";

if ($kondisi_lampu == "menyala"){
    if ($kegiatan == "belajar"){
        echo "Belajar di meja.<br>";
    } elseif ($kegiatan == "membaca"){
        echo "Membaca dengan jelas.<br>";
    } elseif ($kegiatan == "menulis"){
        echo "Menulis tugas.<br>";
    }
} elseif ($kondisi_lampu == "mati"){
    if ($kegiatan == "belajar"){
        echo "Menyalakan lampu terlebih dahulu.<br>";
    } elseif ($kegiatan == "tidur"){
        echo "Bisa langsung tidur.<br>";
    }
} else {
    echo "Kondisi lampu tidak dikenali.<br>";
}


// 6. AND
echo "<h2>6. Menggunakan AND</h2>";
$kondisi_lampu = "menyala";
$kegiatan = "belajar";

if ($kondisi_lampu == "menyala" && $kegiatan == "belajar"){
    echo "Belajar di meja.<br>";
} elseif ($kondisi_lampu == "mati" && $kegiatan == "membaca"){
    echo "Menyalakan lampu terlebih dahulu.<br>";
} else {
    echo "Melakukan kegiatan seperti biasa.<br>";
}


// 7. OR
echo "<h2>7. Menggunakan OR</h2>";
$kondisi_lampu = "redup";

if ($kondisi_lampu == "mati" || $kondisi_lampu == "redup"){
    echo "Memperbaiki atau menyalakan lampu.<br>";
} elseif ($kondisi_lampu == "terang" || $kondisi_lampu == "sangat terang"){
    echo "Belajar dengan nyaman.<br>";
} else {
    echo "Kondisi lampu tidak diketahui.<br>";
}

?>