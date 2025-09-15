<?php session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['userid'])==0)
 { header("Location: logout.php"); }
 else{ 


    if(isset($_POST['submit'])){ 
        $uid=$_SESSION['userid'];	
        $name=$_POST['name'];
        $mobnum=$_POST['mobnum'];
        $email=$_POST['email'];
        $location=$_POST['location'];
        $location_map=$_POST['location_map']; 
        $sloc=$_POST['slocation'];
        $slocation_map=$_POST['slocation_map']; 
        $sdate=$_POST['sdate'];
        $bitems=$_POST['bitems'];
        $items=$_POST['items'];
        $professional=$_POST['professional'];
        $notes=$_POST['notes']; 
        $truck_quantity=$_POST['truck_quantity'];
        $company=$_POST['company']; 
        $requestno=mt_rand(100000000,9999999999);
        
    
        if(!empty($location_map)) {
            $location = $location . ' [Map: ' . $location_map . ']';
        }
        
    
        if(!empty($slocation_map)) {
            $sloc = $sloc . ' [Map: ' . $slocation_map . ']';
        }
        
        $sql="insert into tblrequests(requestNo,UserId,Name,MobileNumber,Email,Location,ShiftingLoc,ShiftingDate,BreifItems,Items,Professional,notes,truck_quantity,company)values(:requestno,:uid,:name,:mobnum,:email,:location,:sloc,:sdate,:bitems,:items,:professional,:notes,:truck_quantity,:company)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':uid',$uid,PDO::PARAM_STR);
        $query->bindParam(':requestno',$requestno,PDO::PARAM_STR);
        $query->bindParam(':name',$name,PDO::PARAM_STR);
        $query->bindParam(':mobnum',$mobnum,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':location',$location,PDO::PARAM_STR);
        $query->bindParam(':sloc',$sloc,PDO::PARAM_STR);
        $query->bindParam(':sdate',$sdate,PDO::PARAM_STR);
        $query->bindParam(':bitems',$bitems,PDO::PARAM_STR);
        $query->bindParam(':items',$items,PDO::PARAM_STR);
        $query->bindParam(':professional',$professional,PDO::PARAM_STR);
        $query->bindParam(':notes',$notes,PDO::PARAM_STR); 
        $query->bindParam(':truck_quantity',$truck_quantity,PDO::PARAM_INT);
        $query->bindParam(':company',$company,PDO::PARAM_STR); 


 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("คำขอของคุณได้ถูกส่งแล้ว เราจะติดต่อคุณกลับในเร็วๆ นี้")</script>';
echo "<script>window.location.href ='my-requests.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }

  
}

?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: แบบฟอร์มจองรถบรรทุกขนส่งสินค้า</title>


<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>

<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
<link href='//fonts.googleapis.com/css?family=Lato:400,100,100italic,300,300italic,400italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>
</head>
	
<body>

	<?php include_once('includes/header.php');?>

	<div class="banner1">
		<div class="container">
		</div>
	</div>

	<div class="services-breadcrumb">
		<div class="container">
			<ul>
				<li><a href="index.php">หน้าแรก</a><i>|</i></li>
				<li>แบบฟอร์มจองรถบรรทุกขนส่งสินค้า</li>
			</ul>
		</div>
	</div>

	<div class="mail">
		<div class="container">
			
<?php include_once('includes/my-account.php');?>
<div class="col-md-12">
<hr style="border-top: 1px solid red;">
</div>

			<div class="col-md-12 wthree_contact_left">
				<h4>แบบฟอร์มจองรถบรรทุกขนส่งสินค้า</h4>


<?php $uid=$_SESSION['userid'];
    $sql ="SELECT * FROM tbluser WHERE (ID=:uid)";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':uid', $uid, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
  foreach($results as $row){ ?>
  



  <form action="#" method="post">
    <div class="col-md-12 wthree_contact_left_grid">
        <strong>ชื่อบริษัท</strong>
        <input type="text" name="company" value="<?php echo htmlentities($row->CompanyName);?>" readonly="true" class="readonly-field">
    </div>

    <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
        <strong>ชื่อ-นามสกุล </strong>
        <input type="text" name="name" value="<?php echo htmlentities($row->Name);?>" readonly="true" class="readonly-field">
    </div>

						<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>Email:</strong>
						<input type="email" name="email" value="<?php echo htmlentities($row->Email);?>" readonly="true" class="readonly-field">
					</div>
					<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
						<strong>เบอร์โทรศัพท์มือถือ </strong><input type="text" name="mobnum" value="<?php 
    $phone = htmlentities($row->MobileNumber);
  
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?>" >
					</div>
<?php } ?>
<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>ประเภทรถที่ต้องการ</strong>
    <select name="bitems" required style="width: 100%; padding: 8px; margin-top: 5px;">
        <option value="">ตัวเลือก.......</option>
        <?php
        
        if ($dbh) {
            
            $sql = "SELECT * FROM tblservices WHERE status = 1 AND delete_flag = 0 ORDER BY name ASC";
            $stmt = $dbh->prepare($sql); 
            $stmt->execute(); 

            
            if ($stmt->rowCount() > 0) {
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    
                    echo "<option value='" . $row['ID'] . "'>" . $row['name'] . "</option>";
                }
            } else {
                echo "<option value=''>ไม่มีข้อมูลประเภทรถ</option>"; 
            }
        } else {
            echo "<option value=''>ไม่สามารถเชื่อมต่อฐานข้อมูล</option>"; 
        }
        ?>
    </select>
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>จำนวนรถที่ต้องการ</strong>
    <select name="truck_quantity" required style="width: 100%; padding: 8px; margin-top: 5px;">
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "<option value='" . $i . "'>" . $i . " คัน</option>";
        }
        ?>
    </select>
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>วันที่เข้ารับสินค้า</strong>
    <input type="date" name="sdate" id="sdate" required style="width: 100%; padding: 8px; margin-top: 5px;">
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>จุดรับสินค้า</strong>
    <input type="text" name="location" placeholder="กรุณากรอกสถานที่รับสินค้า" required>
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>ลิงก์แผนที่จุดรับสินค้า (Google Maps)</strong>
    <input type="text" name="location_map" placeholder="กรุณากรอกลิงก์ Google Maps จุดรับสินค้า">
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>จุดส่งสินค้า</strong>
    <input type="text" name="slocation" placeholder="กรุณากรอกสถานที่ส่งสินค้า" required>
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>ลิงก์แผนที่จุดส่งสินค้า (Google Maps)</strong>
    <input type="text" name="slocation_map" placeholder="กรุณากรอกลิงก์ Google Maps จุดส่งสินค้า">
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>รายละเอียดสินค้า</strong>
    <textarea name="items" 
        placeholder="กรอกรายละเอียดสินค้า..." 
        rows="3" style="height: 60px; resize: vertical; width: 100%;" 
        required></textarea>
</div>


<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>หมายเหตุ</strong>
    <textarea name="notes" 
        placeholder="กรอกหมายเหตุ..." 
        rows="2" style="height: 60px; resize: vertical; width: 100%;" 
        required></textarea>
</div>

<input type="hidden" name="professional" value="ขนส่งสินค้า">

<div class="clearfix"></div>

					
					<input type="submit" value="ยืนยัน" name="submit">
					<input type="reset" value="ล้าง">
				</form>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
    <style>
    
    input[readonly] {
        background-color: #e9ecef !important; 
        color: #6c757d !important;
        border: 1px solid #ced4da !important;
        cursor: not-allowed;
    }
</style>

	<?php include_once('includes/footer.php');?>

	<script src="js/bootstrap.js"></script>
    <script>
        
var today = new Date();
var dd = String(today.getDate()).padStart(2, '0');
var mm = String(today.getMonth() + 1).padStart(2, '0'); 
var yyyy = today.getFullYear();

var currentDate = yyyy + '-' + mm + '-' + dd;
document.getElementById('sdate').setAttribute('min', currentDate);

document.getElementById('sdate').addEventListener('input', function() {
    var selectedDate = this.value;
    var today = new Date();
    today.setHours(0, 0, 0, 0); 
    
    var selectedDateTime = new Date(selectedDate);
    selectedDateTime.setHours(0, 0, 0, 0);

    if (selectedDateTime < today) {
        alert('กรุณาเลือกวันปัจจุบันหรือวันในอนาคตเท่านั้น');
        this.value = currentDate; 
    }
});
function getLocationForPickup() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var mapLink = "https://maps.google.com/?q=" + position.coords.latitude + "," + position.coords.longitude;
            document.getElementsByName('location_map')[0].value = mapLink;
        });
    } else {
        alert("เบราว์เซอร์ของคุณไม่รองรับการระบุตำแหน่ง");
    }
}

function getLocationForDestination() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var mapLink = "https://maps.google.com/?q=" + position.coords.latitude + "," + position.coords.longitude;
            document.getElementsByName('slocation_map')[0].value = mapLink;
        });
    } else {
        alert("เบราว์เซอร์ของคุณไม่รองรับการระบุตำแหน่ง");
    }
}
</script>
</body>
</html>
<?php } ?>