        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | PT. Hutan Rindang Banua</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f5f2;
        }
        .hero {
            background: linear-gradient(rgba(0, 90, 60, 0.7), rgba(0, 90, 60, 0.7)), 
                        url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .hero h1 {
            font-weight: 700;
            letter-spacing: 1px;
        }
        .section-title {
            color: #005a3c;
            font-weight: 600;
            border-left: 6px solid #007a52;
            padding-left: 10px;
            margin-top: 40px;
        }
        .content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: -40px;
            position: relative;
            z-index: 1;
        }
        .footer {
            background-color: #005a3c;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <div class="hero">
        <h1>PT. HUTAN RINDANG BANUA</h1>
        <p class="lead">Menjaga Alam, Membangun Kehidupan</p>
    </div>

    <!-- Content Section -->
    <div class="container content">
        <h3 class="section-title">Profil Perusahaan</h3>
        <p>
            <strong>PT. Hutan Rindang Banua</strong> adalah perusahaan yang bergerak di bidang pengelolaan sumber daya alam secara berkelanjutan.
            Fokus utama kami adalah kehutanan, pertanian, dan pengembangan lingkungan hijau yang produktif.
            Kami berkomitmen menjadi pionir dalam menciptakan harmoni antara alam dan kesejahteraan manusia.
        </p>

        <h3 class="section-title">Visi</h3>
        <p>
            Menjadi perusahaan terkemuka di bidang kehutanan dan agribisnis yang berorientasi pada keberlanjutan lingkungan dan kesejahteraan masyarakat.
        </p>

        <h3 class="section-title">Misi</h3>
        <ul>
            <li>Mengelola sumber daya alam dengan prinsip tanggung jawab dan keberlanjutan.</li>
            <li>Meningkatkan produktivitas sektor kehutanan dan pertanian berbasis teknologi hijau.</li>
            <li>Memberdayakan masyarakat lokal melalui pelatihan dan kemitraan.</li>
            <li>Berperan aktif dalam pelestarian alam Indonesia.</li>
        </ul>

        <h3 class="section-title">Kontak Kami</h3>
        <p>
            <strong>Alamat:</strong> Jl. Hutan Hijau No. 88, Banjarbaru, Kalimantan Selatan <br>
            <strong>Telepon:</strong> (0511) 888-9999 <br>
            <strong>Email:</strong> info@hutanrindangbanua.co.id
        </p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; <?php echo e(date('Y')); ?> PT. Hutan Rindang Banua. Semua Hak Dilindungi.</p>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\HRB\resources\views/welcome.blade.php ENDPATH**/ ?>