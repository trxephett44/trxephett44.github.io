<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['userid'])==0)
 { header("Location: logout.php"); }
 else{ 

?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: บัญชีของฉัน</title>

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>

<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />

<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>

<link href='//fonts.googleapis.com/css?family=Lato:400,100,100italic,300,300italic,400italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>
</head>
<script>
function checkemailAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'emailid='+$("#emailid").val(),
type: "POST",
success:function(data){
$("#email-availability-status").html(data);
$("#loaderIcon").hide();
},
error:function (){}
});
}
</script>
	
<body>

	<?php include_once('includes/header.php');?>


	<div class="services-breadcrumb">
		<div class="container">
			<ul>
				<li><a href="index.php">หน้าแรก</a><i>|</i></li>
				<li>รายละเอียดคำขอ</li>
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
      <?php $uid=$_SESSION['userid'];
$rid=intval($_GET['rid']);
$sql ="SELECT r.*, s.name as service_name, u.CompanyName, u.Address 
       FROM tblrequests r 
       LEFT JOIN tblservices s ON r.BreifItems = s.ID 
       LEFT JOIN tbluser u ON r.UserId = u.ID
       WHERE (r.UserId=:uid && r.ID=:rid)";
$query= $dbh -> prepare($sql);
$query-> bindParam(':uid', $uid, PDO::PARAM_STR);
$query-> bindParam(':rid', $rid, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0)
{
  $cnt=1;
  foreach($results as $row){ ?>
  <h4># <?php echo htmlentities($row->requestNo);?> รายละเอียด</h4>

<table class="table table-bordered">
  <tbody>
    <tr>
      <th>หมายเลขคำขอ</th>
      <td><?php echo htmlentities($row->requestNo);?></td>
      <th>วันที่ส่งคำขอ</th>
      <td><?php echo htmlentities($row->RequestDate);?></td>
    </tr>
    <tr>
      <th>ชื่อ</th>
      <td><?php echo htmlentities($row->Name);?></td>
      <th>เบอร์โทรศัพท์มือถือ</th>
      <td><?php 
    $phone = htmlentities($row->MobileNumber);
  
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
    </tr>
    <tr>
      <th>Email</th>
      <td colspan="3"><?php echo htmlentities($row->Email);?></td>
    </tr>
    <tr>
      <th>ชื่อบริษัท</th>
      <td colspan="3"><?php echo htmlentities($row->CompanyName ? $row->CompanyName : 'ไม่ระบุ'); ?></td>
    </tr>
    <tr>
      <th>ที่อยู่</th>
      <td colspan="3"><?php echo htmlentities($row->Address ? $row->Address : 'ไม่ระบุ'); ?></td>
    </tr>
    <tr>
      <th>จุดรับสินค้า</th>
      <td><?php echo htmlentities($row->Location);?></td>
      <th>จุดส่งสินค้า</th>
      <td><?php echo htmlentities($row->ShiftingLoc);?></td>
    </tr>
    <tr>
  <th>วันที่เข้ารับสินค้า</th>
  <td><?php echo htmlentities($row->ShiftingDate);?></td>
  <th>ประเภทรถที่ต้องการ</th>
  <td><?php echo htmlentities($row->service_name);?></td>
</tr>
<tr>
  <th>จำนวนรถที่ต้องการ</th>
  <td><?php echo htmlentities($row->truck_quantity);?> คัน</td>
  <th>หมายเหตุ</th>
  <td><?php echo htmlentities($row->notes); ?></td>
</tr>
<tr>
  <th>รายละเอียดสินค้า</th>
  <td colspan="3"><?php echo htmlentities($row->Items); ?></td>
</tr>
<tr>
  <th>สถานะ</th>
  <td><?php $rstatus=$row->Status;
    if($rstatus==''): ?>
      <button class="btn btn-warning btn-xs">รออนุมัติ</button>
    <?php elseif($rstatus=='2'): ?>
      <button class="btn btn-danger btn-xs">ถูกปฏิเสธ</button>
    <?php elseif($rstatus=='1'): ?>
      <button class="btn btn-success btn-xs">อนุมัติแล้ว</button>
    <?php endif;?>
  </td>
  <th>หมายเหตุจากผู้ดูแลระบบ</th>
  <td><?php if($row->Remark==''): 
    echo "ยังไม่ได้อัปเดต";
    else:
    echo $row->Remark;
    endif; ?>
  </td>
</tr>

<?php if($rstatus=='1'): ?>
<tr>
  <th>ค่าขนส่ง</th>
  <td><?php echo number_format($row->transport_price, 2); ?> บาท</td>
  <th>ค่าใช้จ่ายเพิ่มเติม</th>
  <td><?php echo number_format($row->additional_price, 2); ?> บาท</td>
</tr>
<tr>
  <th>ราคารวมทั้งหมด</th>
  <td colspan="3"><?php echo number_format($row->total_price, 2); ?> บาท</td>
</tr>
<?php endif; ?>
    <tr>
      <th>วันที่อัปเดตล่าสุด</th>
      <td colspan="3"><?php echo ($row->UpdationDate); ?></td>
    </tr>
    <?php $cnt++; } } else { ?>
    <tr>
      <th colspan="5" style="color:red; font-size:18px;">ไม่พบข้อมูล</th>
    </tr>
    <?php } ?>	
  </tbody>
</table>


				</form>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>

	<?php include_once('includes/footer.php');?>


	<script src="js/bootstrap.js"></script>

</body>
</html>
<?php } ?>