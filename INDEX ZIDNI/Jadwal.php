<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran - X PPLG 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        body { background: #f8f9fa; padding-top: 50px; font-family: 'Segoe UI', sans-serif; }
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .highlight { background-color: #ffd700 !important; font-weight: bold; border-radius: 5px; }
        .header-section { border-left: 5px solid #764ba2; padding-left: 15px; margin-bottom: 20px; }
        .table thead { background-color: #764ba2; color: white; }
        .jam-col { background-color: #e9ecef; fw-bold; }
    </style>
</head>
<body>

<div class="container mb-5">
    <div class="text-center mb-4">
        <a href="Biodata.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Biodata</a>
    </div>

    <div class="table-container mb-4">
        <div class="header-section"><h3><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h3></div>
        <table class="table table-hover">
            <thead>
                <tr><th>Jenjang</th><th>Sekolah</th><th>Tahun</th></tr>
            </thead>
            <tbody>
                <tr><td>SD</td><td>SDN Mangunharjo Semarang</td><td>2016-2022</td></tr>
                <tr><td>SMP</td><td>SMP Negeri 28 Semarang</td><td>2022-2025</td></tr>
                <tr><td>SMK</td><td>SMK Negeri 8 Semarang</td><td>2025-Sekarang</td></tr>
            </tbody>
        </table>
    </div>

    <div class="table-container mb-4">
        <div class="header-section"><h3><i class="fas fa-calendar-alt"></i> Jadwal Pelajaran (X PPLG 1)</h3></div>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>Jam</th>
                        <th>Waktu</th>
                        <th>Senin</th>
                        <th>Selasa</th>
                        <th>Rabu</th>
                        <th>Kamis</th>
                        <th>Jumat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Array jadwal berdasarkan data PDF
                    $jadwal = [
                        1 => ["waktu" => "07:00-07:45", "Senin" => "BNG", "Selasa" => "MTK", "Rabu" => "PABP", "Kamis" => "BNG", "Jumat" => "IPAS"],
                        2 => ["waktu" => "07:45-08:30", "Senin" => "BNG", "Selasa" => "MTK", "Rabu" => "PABP", "Kamis" => "BNG", "Jumat" => "IPAS"],
                        3 => ["waktu" => "08:30-09:15", "Senin" => "INF", "Selasa" => "SNM", "Rabu" => "PABP", "Kamis" => "PGD2", "Jumat" => "MTK"],
                        4 => ["waktu" => "09:30-10:10", "Senin" => "INF", "Selasa" => "SNM", "Rabu" => "POR", "Kamis" => "PGD2", "Jumat" => "MTK"],
                        5 => ["waktu" => "10:15-11:00", "Senin" => "KKA", "Selasa" => "IPAS", "Rabu" => "POR", "Kamis" => "PGD2", "Jumat" => "PPS"],
                        6 => ["waktu" => "11:00-11:45", "Senin" => "KKA", "Selasa" => "IPAS", "Rabu" => "POR", "Kamis" => "PGD2", "Jumat" => "PPS"],
                        7 => ["waktu" => "12:30-13:15", "Senin" => "GIM", "Selasa" => "IPAS", "Rabu" => "BJW", "Kamis" => "PGD1", "Jumat" => "BIN"],
                        8 => ["waktu" => "13:15-14:00", "Senin" => "GIM", "Selasa" => "IPAS", "Rabu" => "BJW", "Kamis" => "PGD1", "Jumat" => "BIN"],
                        9 => ["waktu" => "14:00-14:40", "Senin" => "GIM", "Selasa" => "BIN", "Rabu" => "SJR", "Kamis" => "PGD1", "Jumat" => "-"],
                        10 => ["waktu" => "14:45-15:30", "Senin" => "GIM", "Selasa" => "BIN", "Rabu" => "SJR", "Kamis" => "PGD1", "Jumat" => "-"]
                    ];

                    foreach ($jadwal as $jam => $data) {
                        echo "<tr>";
                        echo "<td class='jam-col fw-bold'>$jam</td>";
                        echo "<td class='text-muted small'>{$data['waktu']}</td>";
                        echo "<td>{$data['Senin']}</td>";
                        echo "<td>{$data['Selasa']}</td>";
                        echo "<td>{$data['Rabu']}</td>";
                        echo "<td>{$data['Kamis']}</td>";
                        echo "<td>{$data['Jumat']}</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

   <div class="table-container">
        <div class="header-section"><h3><i class="fas fa-broom"></i> Jadwal Piket Kelas</h3></div>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-top">
                <thead>
                    <tr class="table-info text-dark">
                        <th width="20%">Senin</th>
                        <th width="20%">Selasa</th>
                        <th width="20%">Rabu</th>
                        <th width="20%">Kamis</th>
                        <th width="20%">Jumat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            fanezza<br>cahaya<br>aca<br>azka<br>rama<br>nafi'u<br>ridwan
                        </td>
                        <td>
                            Love<br>Dipa<br>Angel<br>Galuh<br>Teo<br>Syaarif<br>
                            <span class="highlight">zidni</span> </td>
                        <td>
                            ines<br>nashwa<br>oliv<br>Kirey<br>marta<br>Khoyru<br>Reizo
                        </td>
                        <td>
                            Jihan<br>Valen<br>Jason<br>Tata<br>Bunga<br>qais<br>gavian
                        </td>
                        <td>
                            Alin<br>Ihsan<br>virda<br>windy<br>nove<br>Ubay<br>Kael<br>leon
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>