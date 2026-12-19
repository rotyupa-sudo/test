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

/* รับค่า SID */
$SID = $_GET["sid"];

/* คำสั่ง DELETE */
$sql = "DELETE FROM dress WHERE SID = '$SID'";

/* ประมวลผล */
mysqli_query($conn, $sql);

/* ปิดการเชื่อมต่อ */
mysqli_close($conn);

/* กลับไปหน้าแสดงข้อมูล */
header("Location: listDress.php");
exit;
?>
