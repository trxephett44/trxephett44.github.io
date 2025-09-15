<?php 
include('includes/dbconnection.php');

if(!empty($_POST["emailid"])) {
$uemail=$_POST["emailid"];
$sql ="SELECT Email FROM tbluser WHERE Email=:email";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $uemail, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
 
if($query -> rowCount() > 0){
echo "<span style='color:red'> อีเมลนี้มีอยู่แล้ว</span>";
 echo "<script>$('#submit').prop('disabled',true);</script>";
}else{
 echo "<span style='color:green'> อีเมลสามารถใช้ลงทะเบียนได้</span>";
  echo "<script>$('#submit').prop('disabled',false);</script>";
}
}

?>