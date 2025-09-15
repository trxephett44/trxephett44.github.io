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
				<li>คำขอของฉัน</li>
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
				<h4>คำขอของฉัน</h4>
			
	 <table class="table table-bordered">
    <thead>
      <tr>
      	<th>#</th>
      	<th>หมายเลขคำขอ</th>
        <th>ชื่อบริษัท</th>
        <th>เบอร์โทรศัพท์</th>
        <th>Email</th>
        <th>วันที่เข้ารับสินค้า</th>
        <th>วันที่ส่งคำขอ</th>
        <th>สถานะ</th>
      </tr>
    </thead>
    <tbody>
<?php $uid=$_SESSION['userid'];
    $sql = "SELECT * FROM tblrequests WHERE (UserId=:uid) ORDER BY RequestDate DESC";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':uid', $uid, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
  if($query->rowCount() > 0)
  {
  	$cnt=1;
  foreach($results as $row){ ?>


      <tr>
        <td><?php echo htmlentities($cnt);?></td>
        <td><?php echo htmlentities($row->requestNo);?></td>
        <td><?php echo htmlentities($row->company);?></td>
        <td><?php 
    $phone = htmlentities($row->MobileNumber);

    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
        <td><?php echo htmlentities($row->Email);?></td>
        <td><?php echo htmlentities($row->ShiftingDate);?></td>
        <td><?php echo htmlentities($row->RequestDate);?></td>
        <td><a href="request-details.php?rid=<?php echo htmlentities($row->ID);?>" class="btn btn-primary btn-sm">ดู</a></td>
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