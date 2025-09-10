<!-- Anggota Kelompok 4:
- Bagus Athallah              (24060123120002)
- Aulia Raffa Satria          (24060123140050)
- Agathan Khairy Bowo Laksono (24060123140129)
- Aura Cantika Nabila Amelia  (24060123140161) -->

<?php
session_start();

if (!isset($_SESSION['form_data'])) {
    header("Location: index.php");
    exit;
}

$formData = $_SESSION['form_data'];
$username = $formData['username'];
$email = $formData['email'];
$perguruanTinggi = $formData['perguruan_tinggi'];
$programStudi = $formData['program_studi'];
$hobi = $formData['hobi'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="detail-container">
            <h1>Detail Pendaftaran</h1>
            
            <div class="detail-card">
                <div class="detail-header">
                    <div class="profile-icon">
                        <?php echo strtoupper(substr($username, 0, 1)); ?>
                    </div>
                    <h2><?php echo htmlspecialchars($username); ?></h2>
                </div>
                
                <div class="detail-body">
                    <div class="detail-item">
                        <div class="detail-label">Username:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($username); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Email:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($email); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Perguruan Tinggi:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($perguruanTinggi); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Program Studi:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($programStudi); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Hobi:</div>
                        <div class="detail-value">
                            <?php if (empty($hobi)): ?>
                                <em>Tidak ada hobi yang dipilih</em>
                            <?php else: ?>
                                <ul class="hobi-list">
                                    <?php foreach ($hobi as $h): ?>
                                        <li><?php echo htmlspecialchars($h); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="detail-footer">
                    <a href="index.php" class="back-btn">Kembali ke Form</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>