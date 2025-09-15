<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['userid'])==0)
 { header("Location: logout.php"); }
 else{ 

    if(isset($_POST['update']))
{
  $name=$_POST['name'];
  $mobnum=$_POST['mobnum'];
  $companyaddress=$_POST['companyaddress'];
  $companyType=$_POST['companyType']; 
  $uid=$_SESSION['userid'];
  
  $sql="update tbluser set Name=:name,MobileNumber=:mobnum,Address=:companyaddress,companyType=:companyType where ID=:uid";
  $query=$dbh->prepare($sql);
  $query->bindParam(':name',$name,PDO::PARAM_STR);
  $query->bindParam(':mobnum',$mobnum,PDO::PARAM_STR);
  $query->bindParam(':companyaddress',$companyaddress,PDO::PARAM_STR);
  $query->bindParam(':companyType',$companyType,PDO::PARAM_STR); 
  $query->bindParam(':uid',$uid,PDO::PARAM_STR);

  $query->execute();

  echo '<script>alert("Profile has been updated")</script>';
}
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
<style>
    input[readonly], .readonly-field {
        background-color: #e9ecef !important; 
        color: #6c757d !important;
        border: 1px solid #ced4da !important;
        cursor: not-allowed;
    }
    
    input:not([readonly]), 
    textarea:not([readonly]),
    input:not(.readonly-field), 
    textarea:not(.readonly-field) {
        background-color: #f8f9fa !important; 
        border: 1px solid #ced4da !important;
        color: #000 !important;
    }
</style>

</style>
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
				<li>บัญชีของฉัน</li>
			</ul>
		</div>
	</div>

	<div class="mail">
		<div class="container">

<?php include_once('includes/my-account.php');?>


			
<?php $uid=$_SESSION['userid'];
    $sql ="SELECT * FROM tbluser WHERE (ID=:uid)";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':uid', $uid, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
  foreach($results as $row){ ?>
<div class="col-md-12">
<hr style="border-top: 1px solid red;">
</div>
<div class="col-md-12 wthree_contact_left">
    <h4><?php echo htmlentities($row->Name);?> ข้อมูลส่วนตัว</h4>
    
	<form action="#" method="post">
        <div class="col-md-12 wthree_contact_left_grid">
            <strong>ชื่อ-นามสกุล </strong>
            <input type="text" name="name" value="<?php echo htmlentities($row->Name);?>" required="true">
        </div>

        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
            <strong>Email: <small style="color:red"> (ไม่สามารถแก้ไขได้)</small></strong>
            <input type="email" name="email" id="emailid" value="<?php echo htmlentities($row->Email);?>" readonly="true" class="readonly-field">
        </div>

        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
            <strong>เบอร์โทรศัพท์มือถือ </strong>
            <input type="text" name="mobnum" placeholder="Mobile Number*" required="true" maxlength="10" pattern="[0-9]+" value="<?php 
    $phone = htmlentities($row->MobileNumber);
  
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?>">
        </div>

        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>ชื่อบริษัท <small style="color:red"></small></strong>
    <input type="text" name="companyname" placeholder="Company Name" value="<?php echo htmlentities($row->CompanyName);?>" readonly="true" class="readonly-field">
</div>

<div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
    <strong>เลขทะเบียนบริษัท <small style="color:red"></small></strong>
    <input type="text" name="companyRegNum" placeholder="Company Registration Number" value="<?php echo htmlentities($row->companyRegNum);?>" readonly="true" class="readonly-field">
</div>
        
       
        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
            <strong>ประเภทบริษัท </strong>
            <input type="text" name="companyType" placeholder="Company Type" value="<?php echo htmlentities($row->companyType);?>">
        </div>

        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
            <strong>ที่อยู่บริษัท </strong>
            <textarea name="companyaddress" placeholder="Company Address" rows="3" style="width: 100%;"><?php echo htmlentities($row->Address);?></textarea>
        </div>

        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
            <strong>วันที่สมัครสมาชิก </strong>
            <input type="text" value="<?php echo htmlentities($row->RegDate);?>" readonly="true" class="readonly-field">
        </div>

        <div class="col-md-12 wthree_contact_left_grid" style="padding-top: 20px">
            <input type="submit" value="อัปเดต" name="update" id="Update">
            <input type="reset" value="ล้าง">
        </div>
    </form>
</div>
<style>
  input[readonly] {
    background-color:rgb(223, 226, 230) !important;  
    color: #6c757d !important;            
    border: 1px solid #ced4da !important; 
    cursor: not-allowed;                   
}

</style>
	<?php } ?>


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