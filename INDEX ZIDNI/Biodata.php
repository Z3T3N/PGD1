<?php
$nama_lengkap = "Zidni Hadi Ramadhan";
$nama_panggilan = "Zidni/Zeten/Om Zet";
$agama = "Islam";
$alamat = "Jl. Kyai Gilang Mangunharjo Rt. 2, Rw. 4, Kec. Tugu, Kota Semarang";
$gender = "Laki-laki";
$tahun_lahir = 2009;
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;

$hobi = ["Ngoding", "Main Game", "Dengerin Musik"];
$makanan = ["Sate Ayam", "Nasi Goreng", "Bakso"];
$minuman = ["Es Jeruk", "Kopi Hitam", "Susu Coklat"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata | <?php echo $nama_panggilan; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 30px;
            margin-top: 50px;
        }
        .profile-img {
            width: 180px; 
            height: 180px;
            object-fit: cover;
            object-position: top; 
            border-radius: 25%;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .marquee-box {
            background: #333;
            color: #00ff00;
            padding: 10px;
            border-radius: 10px;
            font-family: 'Courier New', Courier, monospace;
            margin-bottom: 20px;
        }
        .nav-pills .nav-link.active { background-color: #764ba2; }
        .nav-pills .nav-link.text-dark { background-color: #667eea; }
        ul.square-list { list-style-type: square; }
        ol.alpha-list { list-style-type: upper-alpha; }
    </style>
</head>
<body>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 glass-card text-center">
            
            <ul class="nav nav-pills justify-content-center mb-4">
                <li class="nav-item"><a class="nav-link active" href="Biodata.php"><i class="fas fa-user"></i> Biodata</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="Jadwal.php"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
            </ul>

            <div class="marquee-box">
                <marquee scrollamount="8">"Motto Hidup: Lebih baik mencoba lalu 404, daripada tidak mencoba sama sekali!"</marquee>
            </div>

            <img src="profil.jpg" alt="Foto Profil" class="profile-img mb-3">
            
            <h2 class="fw-bold"><?php echo $nama_lengkap; ?></h2>
            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo $alamat; ?></p>
            <hr>

            <div class="row text-start mt-4">
                <div class="col-md-6">
                    <h5><i class="fas fa-info-circle text-primary"></i> Info Dasar</h5>
                    <p><b>Panggilan:</b> <?php echo $nama_panggilan; ?><br>
                    <b>Agama:</b> <?php echo $agama; ?><br>
                    <b>Gender:</b> <?php echo $gender; ?><br>
                    <b>Umur Sekarang:</b> <?php echo $umur; ?> Tahun</p>
                    
                    <h5><i class="fas fa-rocket text-danger"></i> 1 Tahun Lagi</h5>
                    <p>Di tahun <b><?php echo $tahun_sekarang + 1; ?></b>, saya akan berusia <b><?php echo $umur + 1; ?></b> tahun. Saya akan menjadi <b>WNI</b></p>
                    <p><b>(Warga Negara Indonesia)</b>.</p>
                </div>
                
                <div class="col-md-6">
                    <h5><i class="fas fa-heart text-warning"></i> Hobi & Favorit</h5>
                    <p><b>Hobi (Ordered List):</b></p>
                    <ol>
                        <?php foreach($hobi as $h) echo "<li>$h</li>"; ?>
                    </ol>
                    <p><b>Makanan (Square List):</b></p>
                    <ul class="square-list">
                        <?php foreach($makanan as $m) echo "<li>$m</li>"; ?>
                    </ul>
                    <p><b>Minuman (Alpha List):</b></p>
                    <ol class="alpha-list">
                        <?php foreach($minuman as $min) echo "<li>$min</li>"; ?>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    console.log("Halaman Biodata Dimuat!");
</script>
</body>
</html>