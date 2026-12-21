<?php
declare(strict_types=1);
// ปัญหาที่ 1 แต้มสะสมเทียบไม่ตรง
// ไฟล์ตั้งต้น: โค้ดนี้มีปัญหา ให้หาสาเหตุและแก้ตามโจทย์ในสไลด์

// ---------- ส่วนที่ 1 ทำนายก่อนรัน ----------
// เขียนคำทำนายของตนลงในหมายเหตุ "ทำนาย:" ก่อน แล้วจึงรันดูผลจริง
var_dump(65 / 2);            // ทำนาย: float 32.5         ผลจริง: float(32.5)
var_dump("10" == 10);        // ทำนาย: true              ผลจริง: bool(true)
var_dump("10" === 10);       // ทำนาย: false             ผลจริง: bool(false)
var_dump(strlen('ลาเต้'));   // ทำนาย: จำนวน byte         ผลจริง: int(15)
echo "<hr/>";

// ---------- ส่วนที่ 2 ระบบสะสมแต้ม ----------
$points = "120";             // ค่าที่รับมาจากฟอร์มเป็นข้อความเสมอ
//var_dump($points);
$points = (int)$points;
//var_dump($points);
if ($points === 120) {
    echo "ได้รับรางวัล: เครื่องดื่มฟรี 1 แก้ว\n";
} else {
    echo "แต้มยังไม่พอ\n";
}
echo "<hr/>";
// ---------- ส่วนที่ 3 ใบเสร็จของร้าน ITM Coffee ----------
$latte    = 55.0;
$espresso = 45.0;
$mocha    = 60.0;


const VAT_RATE = 0.07;
define("shop_name","ร้าน ITM Coffee/n");

echo shop_name;
echo "\nลาเต้ รวม VAT: "     . ($latte + $latte * VAT_RATE) . "\n";
echo "เอสเพรสโซ รวม VAT: " . ($espresso + $espresso * VAT_RATE) . "\n";
echo "มอคค่า รวม VAT: "    . ($mocha + $mocha * VAT_RATE) . "\n";
echo "VAT ของลาเต้: "      . ($latte * VAT_RATE) . "\n";
echo "อัตรา VAT: "          . (VAT_RATE * 100) . "%\n";

// อธิบาย:
// "120" เป็น string ส่วน 120 เป็น integer จึงมีค่าเท่ากันได้กับ == แต่ ===
// เทียบทั้งค่าและชนิดข้อมูล จึงเป็น false หากยังไม่แปลงชนิดข้อมูล

