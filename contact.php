<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

    if(isset($_POST['submit']))
  {


 $name=$_POST['name'];
  $telephone=$_POST['telephone'];
 $email=$_POST['email'];
 $subject=$_POST['subject'];
 $message=$_POST['message'];
 
$sql="insert into tblcontact(Name,Telephone,Email,Subject,Message)values(:name,:telephone,:email,:subject,:message)";
$query=$dbh->prepare($sql);
$query->bindParam(':name',$name,PDO::PARAM_STR);
$query->bindParam(':telephone',$telephone,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':subject',$subject,PDO::PARAM_STR);
$query->bindParam(':message',$message,PDO::PARAM_STR);

 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("ข้อความของคุณได้ถูกส่งแล้ว เราจะติดต่อคุณกลับในเร็วๆ นี้")</script>';
echo "<script>window.location.href ='contact.php'</script>";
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
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: ติดต่อเรา</title>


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
				<li>ติดต่อเรา</li>
			</ul>
		</div>
	</div>

	<div class="mail">
		<div class="container">
		
			<div class="col-md-4 wthree_contact_left">
				<?php
$sql="SELECT * from tblpage where PageType='contactus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>

				<h4>ที่อยู่</h4>
				<p><?php  echo htmlentities($row->PageDescription);?></p>
				<ul>
					<li><span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>เบอร์โทรศัพท์ <?php 
    $phone = htmlentities($row->MobileNumber);
   
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></li>
					<li><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span><?php  echo htmlentities($row->Email);?></li>
				</ul>
			</div>
			<?php $cnt=$cnt+1;}} ?>
			<div class="col-md-8 wthree_contact_left">
				<h4>แบบฟอร์มติดต่อ</h4>
				<form action="#" method="post">
					<div class="col-md-6 wthree_contact_left_grid">
						<input type="text" name="name" value="ชื่อ-นามสกุล" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'ชื่อ-นามสกุล';}" required="true">
						<input type="email" name="email" value="Email" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Email';}" required="true">
					</div>
					<div class="col-md-6 wthree_contact_left_grid">
						<input type="text" name="telephone" value="เบอร์โทรศัพท์มือถือ" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'เบอร์โทรศัพท์มือถือ';}" required="true" maxlength="10" pattern="[0-9]+">
						<input type="text" name="subject" value="หัวข้อ" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'หัวข้อ';}" required="true">
					</div>
					<div class="clearfix"> </div>
					<textarea  name="message" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'ข้อความ...';}" required="true">ข้อความ...</textarea>
					<input type="submit" value="ยืนยัน" name="submit">
					<input type="reset" value="ล้าง">
				</form>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>

<?php include_once('includes/footer.php');?>

	<script src="js/bootstrap.js"></script>

</body>
</html>