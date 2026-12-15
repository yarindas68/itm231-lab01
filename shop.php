<?php
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Asia/Bangkok');

$featured = 'กาแฟลาเต้';
$price = 149;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ร้านกาแฟ ITM231</title>
</head>
<body>
    <h1>สินค้าข้อเสนอ</h1>
    <p>สินค้าแนะนำ: <?php echo htmlspecialchars($featured, ENT_QUOTES, 'UTF-8'); ?></p>
    <p>ราคา: <?php echo number_format($price); ?> บาท</p>
    <p>เวลาปัจจุบัน (ไทย): <?php echo date('d/m/Y H:i:s'); ?></p>
</body>
</html>