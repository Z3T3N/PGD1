TUGAS LOGIKA PEMROGRAMAN
<br> <br>
<?php
// 1. kondisi positif
$nilairatarata = 95;
if ($nilairatarata > 90) {
    echo "Akreditas A";
}
?>  
<br> <br>
<?php
/// 2. kondisi negatif
$nilairatarata = 65;    
if ($nilairatarata < 70) {
    echo "Tidak lulus";
}
?>
<br> <br>
<?php
// 3. 2 kondisi 
$nilairatarata = 85;
if ($nilairatarata > 75) {
    echo "Lulus";
} else {
    echo "Tidak lulus";
}
?>      
<br> <br>
<?php   
// 4. lebih dari 2 kondisi
$nilairatarata = 67;
if ($nilairatarata >= 90 && $nilairatarata <= 100) {
    echo "Tingkat A";
} elseif ($nilairatarata >= 80 && $nilairatarata < 90) {
    echo "Tingkat B";
} elseif ($nilairatarata >= 70 && $nilairatarata < 80) {
    echo "Tingkat C";
} elseif ($nilairatarata >= 60 && $nilairatarata < 70) {
    echo "Tingkat D";
} elseif ($nilairatarata < 60) {
    echo "Tingkat E";
} else {
    echo "tidak terdefinisi";
}
?>  
<br> <br>
<?php
// 5. kondisi bersarang
$matapelajaran = "Bahasa Inggris";
$nilai = 87;    
if ($matapelajaran == "Matematika") {
    if ($nilai >= 85 && $nilai <= 100) {
        echo "Sangat Baik";
    } elseif ($nilai >= 75 && $nilai < 85) {
        echo "Baik";
    } elseif ($nilai < 75) {
        echo "Perlu belajar lagi";
    }
} elseif ($matapelajaran == "Bahasa Inggris") {
    if ($nilai > 90 && $nilai <= 100) {
        echo "Sangat Baik";
    } elseif ($nilai >= 80 && $nilai <= 90) {
        echo "Baik";
    } elseif ($nilai < 80) {
        echo "Perlu belajar lagi";}
} else {
    echo "Mata pelajaran tidak dikenali"; 
}
?>  
<br> <br>
<?php
// 6. di dalam pengkondisian menggunakan syarat DAN
$nilai = 74;
$kehadiran = 60;
if ($nilai >=75 && $nilai <= 100 && $kehadiran > 80) {
    echo "Lulus";
} elseif ($nilai >= 75 && $nilai <= 100 && $kehadiran <= 80) {
    echo "Lulus bersyarat";
} elseif ($nilai < 75 && $kehadiran > 80) {
    echo "Remedial";
} elseif ($nilai < 75 && $kehadiran <= 80) {
    echo "Tidak lulus";}
    else {
    echo "Tidak dapat ditentukan";}
?>
<br> <br>
<?php
// 7. di dalam pengkondisian menggunakan syarat ATAU
// Input variabel
$jenisSekolah = "Unggulan"; // Bisa diubah ke "Biasa"
$nilaiRataRata = 67;
$ikutLomba = false;
$kegiatanLain = false;

// Logika Pengkondisian
// Menggunakan operator || (OR) untuk mengecek apakah salah satu syarat terpenuhi
$memenuhiSyarat = ($nilaiRataRata > 90 || $ikutLomba || $kegiatanLain);

if ($jenisSekolah == "Unggulan") {
    if ($memenuhiSyarat) {
        echo "Status: Siswa Biasa di sekolah unggulan.";
    } else {
        echo "Status: Siswa di sekolah unggulan (belum memenuhi syarat).";
    }
} else {
    // Jika bukan sekolah unggulan
    if ($memenuhiSyarat) {
        echo "Status: Siswa Berprestasi di sekolah umum.";
    } else {
        echo "Status: Siswa biasa di sekolah umum.";
    }
}
?>
