<html>
<head>
<meta charset="utf-8">


<!-- Google Font : Prompt -->
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<title>Seven Data</title>
<style>
/* ใช้ฟอนต์ Prompt ทั้งหน้า */
* {
  font-family: 'Prompt', sans-serif;
}

body {
  background-color: #ff8234;
  background-image: url(information.gif);
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
  place-items: center;
  margin-top: 350px; /* เพิ่มระยะห่างจากแท็บด้านบน */
}

table{
  
  border-radius: 20px; /*ขอบโค้ง*/
  border-collapse: collapse;
  background: rgba(255, 255, 255, 0.3); /*พื้นหลังสีขาว-โปร่งใส่*/
  border: 1px solid #ffffff;
  backdrop-filter: blur(10px); /*เบลอกรอบ*/
  max-width: auto; /*จำกัดความกว้างสูง*/
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /*เพิ่มเงา*/
}

th{
  padding: .9rem 1rem;
  background: rgba(255, 255, 255, 0.74);
  border: none;
  font-size: 20px;
  color: #405a2b;
}

td{
  padding: 14px;
  max-height: 80%;
  border: none;
  font-size: 17px;
  color: #000000;
}

button{
  background: #c9521e;
  border: none;
  font-size: 24px;
  padding: 5px 10px ;
  border-radius: 10px;
  color: #ffffff;
  transition: all 0.3s ease; /*เคลื่อนไหวนุ่มนวล */
}

button:hover{
  background-color: #c9511ec4;
}

</style>
</head>

<body>

<?php
$host = "localhost";
$user = "root";
$pass = "12345678";
$dbname = "Student";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("ไม่สามารถติดต่อฐานข้อมูล MySQL ได้");
}
mysqli_set_charset($conn, "utf8");

$sql = "SELECT * FROM dress";
$result = mysqli_query($conn, $sql);
?>

<div class="center">
  <button onclick="window.location.href='addDress.html';">เพิ่มข้อมูลการเช่าชุด</button>
  </select>
  </div>
</div>

<br>

<table align="center" width="80%">
  <tr align="center">
    <th>ID</th>
    <th>ชื่อลูกค้า</th>
    <th>เบอร์โทร</th>
    <th>ที่อยู่</th>
    <th>ประเภทชุด</th>
    <th>วันคืนชุด</th>
    <th>สถานะ</th>
    <th>แก้ไข</th>
    <th>ลบ</th>
  </tr>

<?php
while ($data = mysqli_fetch_assoc($result)) {
?>
  <tr align="center">
    <td><?= $data['SID']; ?></td>
    <td align="left"><?= $data['CNAME']; ?></td>
    <td align="center"><?= $data['CPHONE']; ?></td>
    <td align="left"><?= $data['CADD']; ?></td>
    <td align="center"><?= $data['CTYPE']; ?></td>
    <td align="center"><?= $data['CDATE']; ?></td>
    <td align="center">
      <?php
       if ($data['CAVA'] == 'คืนแล้ว') {
      echo '<span style="background-color: #405a2b; color: white; text-align: center; border-radius: 10px; padding: 5px 10px ; ">' . $data['CAVA'] . '</span>';
      } else {
      echo '<span style="background-color: #c9521e; color: white; text-align: center; border-radius: 10px; padding: 5px 10px ; ">' . $data['CAVA'] . '</span>';
      }
      ?>
<td>
  <a href="editDress.php?sid=<?= $data['SID']; ?>" 
     style="background-color: #c9521e; color: white; padding: 5px 10px; border-radius: 10px; text-decoration: none; cursor: pointer;">
     แก้ไข
  </a> 
</td>
<td>
  <a href="delDress.php?sid=<?= $data['SID']; ?>"
     onclick="return confirm('ต้องการจะลบข้อมูลหรือไม่ ?');"
     style="background-color: #ffffff; color: #c9521e; padding: 5px 10px; border-radius: 10px; text-decoration: none; cursor: pointer;">
     X
  </a>
</td>

  </tr>
<?php
}
mysqli_close($conn);
?>
</table>

</body>
</html>
