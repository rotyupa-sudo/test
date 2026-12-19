<html>
<head>
<meta charset="utf-8">

<!-- Google Font : Prompt -->
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<title>Seven Edit</title>
<style>
/* ใช้ฟอนต์ Prompt ทั้งหน้า */
* {
  font-family: 'Prompt', sans-serif;
}


body {
  background-color: #ff8234;
  background-image: url(edit\ information.gif);
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
  place-items: center;
  margin-top: 300px; /* เพิ่มระยะห่างจากแท็บด้านบน */
}

div {
  background: rgba(255, 255, 255, 0.27); /*พื้นหลังสีขาว-โปร่งใส่*/
  border: 1px solid #ffffff;
  border-radius: 20px; /*ขอบโค้ง*/
  backdrop-filter: blur(10px); /*เบลอกรอบ*/
  padding: 50px; /*เพิ่มระยะห่างขอบ*/
  max-width: 450px; /*จำกัดความกว้างสูง*/
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /*เพิ่มเงา*/
  font-weight: bold;
  font-size: 17px;
  font-weight: 400;
}

input[type=text], select, input[type=date],input[type=number] {
  width: 100%; /*ความกว้าง*/
  padding: 12px 30px;
  margin: 6px 0;
  display: inline-block;
  border: 1px solid #ffffff;
  border-radius: 8px;
  box-sizing: border-box;
  background-color: rgb(255, 255, 255, 0.8);
  color: #747474;
  font-size: 14px;
  border-radius: 20px;
}

input[type=submit] {
  width: 100%;
  background-color: #405a2b; /* Soft pinkish button */
  color: white;
  padding: 14px;
  border: none;
  margin: 15px 0;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  border-radius: 20px;
}

input[type=submit]:hover { /*ทำให้กระพริบตอนกด*/
  background-color: #597641;
}

input[type=reset] {
  text-align: center;
  width: 100%;
  background-color: #c9521e;
  color: #ffffff;
  padding: 14px;
  border: none;
  margin: 0px 0;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
  border-radius: 20px;
  transition: all 0.3s ease; /* เคลื่อนไหวนุ่มนวล */
}

input[type=reset]:hover { /*ทำให้กระพริบตอนกด*/
  background-color: #e57341;
}

a{
  color: #20370c;
  padding: 13px; /*เพิ่มระยะห่างขอบ*/
}

label{
  color: #20370c;
  padding: 13px; /*เพิ่มระยะห่างขอบ*/
}

#selectedImage {
        width: 200px; /* กำหนดขนาดภาพ */
        height: 200px; /* กำหนดขนาดภาพ */
        border-radius: 15px; /* มุมมน */
        border: 5px solid #ddd; /* กรอบรอบๆ ภาพ */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* เงา */
        transition: transform 0.3s ease; /* เพิ่มการเคลื่อนไหว */
    }

    #selectedImage:hover {
        transform: scale(1.1); /* ขยายภาพเล็กน้อยเมื่อ hover */
    }

</style>
</head>

<body>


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

/* ดึงข้อมูลนักเรียน */
$sql = "SELECT * FROM dress WHERE SID = '$SID'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<div>
<form id="frmStudent" name="frmStudent" method="post" action="postEditDress.php">

<a>รหัสลูกค้า - ID</a>
<input name="txtSID" type="number" id="txtSID" maxlength="10"
       value="<?= $data['SID']; ?>" readonly />

<a>ชื่อลูกค้า - Name</a>
<input name="txtCNAME" type="text" id="txtCNAME" maxlength="50"
       value="<?= $data['CNAME']; ?>" />

<a>เบอร์โทร - Phone</a>
<input name="txtCPHONE" type="text" id="txtCPHONE" maxlength="10"
       value="<?= $data['CPHONE']; ?>" />

<a>ที่อยู่ - Address</a>
<input name="txtCADD" type="text" id="txtCADD" maxlength="200"
       value="<?= $data['CADD']; ?>" />

<a>ประเภทชุด - Type</a>
<select name="txtCTYPE" id="txtCTYPE">
    <option value="">เลือกประเภทชุด</option>
    <option value="ชุดA" data-img="1.jpg">ชุดเจ้าสาว</option>
    <option value="ชุดB" data-img="2.jpg">ชุดเจ้าบ่าว</option>
    <option value="ชุดC" data-img="3.jpg">ชุดเพื่อนเจ้าสาว</option>
    <option value="ชุดC" data-img="4.jpg">ชุดเพื่อนเจ้าบ่าว</option>
    <option value="ชุดC" data-img="5.jpg">ชุดไทย ญ.</option>
    <option value="ชุดC" data-img="6.jpg">ชุดไทย ช.</option>
</select>

<!-- พื้นที่แสดงรูปภาพ -->
<img id="selectedImage" src="" alt="Selected Type Image" style="width: 100px; height: 100px; display: none;" />

<script>
    // ฟังก์ชั่นในการแสดงภาพเมื่อเลือก option
    document.getElementById('txtCTYPE').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const imagePath = selectedOption.getAttribute('data-img');
        
        // ตรวจสอบว่าผู้ใช้เลือกอะไร
        if (imagePath) {
            // ถ้ามีการเลือกประเภทชุด, ให้แสดงรูป
            const imgElement = document.getElementById('selectedImage');
            imgElement.src = imagePath;
            imgElement.style.display = 'block'; // แสดงภาพ
        } else {
            // ถ้าไม่มีการเลือกประเภทชุด, ซ่อนรูป
            const imgElement = document.getElementById('selectedImage');
            imgElement.style.display = 'none'; // ซ่อนภาพ
        }
    });
</script>

<a>วันคืนชุด - Return</a>
<input name="txtCDATE" type="date" id="txtCDATE" maxlength="50"
       value="<?= $data['CDATE']; ?>" />

      <label for="txtCAVA">สถานะ - Status</label>
      <select id="txtCAVA" name="txtCAVA">
      <option value="คืนแล้ว">คืนแล้ว</option>
      <option value="ยังไม่คืน">ยังไม่คืน</option>
      </select>

<input type="submit" value="แก้ไขข้อมูล"
       onclick="return confirm('ยืนยันที่จะแก้ไขข้อมูลหรือไม่ ?');">
<input type="reset" value="ยกเลิก" onclick="window.location.href='listDress.php'; return false;">

</form>
</div>

<?php mysqli_close($conn); ?>

</body>
</html>
