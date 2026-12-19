<?php
$host = "localhost";
$user = "root";
$pass = "12345678";
$dbname = "Student";

/* เชื่อมต่อฐานข้อมูล */
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("ไม่สามารถติดต่อฐานข้อมูล MySQL ได้");
}

/* ตั้งค่า charset */
mysqli_set_charset($conn, "utf8");

/* รับค่าจากฟอร์ม */
$SID    = $_POST["txtSID"];
$CNAME   = $_POST["txtCNAME"];
$CPHONE    = $_POST["txtCPHONE"];
$CADD    = $_POST["txtCADD"];
$CTYPE    = $_POST["txtCTYPE"];
$CDATE    = $_POST["txtCDATE"];
$CAVA    = $_POST["txtCAVA"];

/* คำสั่ง UPDATE */
$sql = "UPDATE dress 
        SET CNAME='$CNAME',
            CPHONE='$CPHONE',
            CADD='$CADD',
            CTYPE='$CTYPE',
            CDATE='$CDATE',
            CAVA='$CAVA'
        WHERE SID='$SID'";

/* ประมวลผล */
mysqli_query($conn, $sql);

/* ปิดการเชื่อมต่อ */
mysqli_close($conn);

/* กลับไปหน้าแสดงข้อมูล */
header("Location: listDress.php");
exit;
?>
