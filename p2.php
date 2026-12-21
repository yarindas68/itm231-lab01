<?php
declare(strict_types=1);

// ปัญหาที่ 2 ใบเสร็จยอดเพี้ยน
// ไฟล์ตั้งต้น: พนักงานเขียนไว้แบบนี้ ยอดบางบรรทัดมีทศนิยมยาว และถอด VAT ผิด

// ออเดอร์: ลาเต้เย็น 55 × 3 และครัวซองต์ 65 × 2
$latteQty     = 3;
$lattePrice   = 55.0;
$croissantQty = 2;
$croissantPrice = 65.0;

$subtotal = $lattePrice * $latteQty + $croissantPrice * $croissantQty;
$vat      = round($subtotal * 0.07, 2);
$total    = round($subtotal + $vat, 2);
echo "<hr/>";
echo "ยอดรวม: $subtotal\n"; 
echo "<br/>VAT 7%: " . number_format($vat, 2) . " บาท";
echo "<br/>ยอดสุทธิ: " . number_format($total, 2) . " บาท";
echo "<hr/>";

// ค่าที่เก็บไว้จริงก่อนบันทึกลงฐานข้อมูล
var_dump($vat, $total);

// ป้ายราคาเมล็ดกาแฟ 535 บาท (รวม VAT แล้ว)
$tagPrice = 535.0;
$tagVat   = round($tagPrice * 0.07, 2);
$before   = round($tagPrice - $tagVat, 2);

echo "<br/>ราคาก่อนภาษี: " . number_format($before, 2) . " บาท\n";
echo "<br/>ภาษี: " . number_format($tagVat, 2) . " บาท\n";


echo "<br/>แต้มสะสม: " . intdiv((int)$before,25) . "คะแนน";
