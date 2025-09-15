<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>ระบบจองรถบรรทุกขนส่งสินค้า  :: หน้าหลัก</title>

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>

<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />

<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>

<script>
	$(document).ready(function () {
		size_li = $("#myList li").size();
		x=1;
		$('#myList li:lt('+x+')').show();
		$('#loadMore').click(function () {
			x= (x+1 <= size_li) ? x+1 : size_li;
			$('#myList li:lt('+x+')').show();
		});
		$('#showLess').click(function () {
			x=(x-1<0) ? 1 : x-1;
			$('#myList li').not(':lt('+x+')').hide();
		});
	});
</script>

<link href='//fonts.googleapis.com/css?family=Lato:400,100,100italic,300,300italic,400italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>
<style>
    .company-info {
      margin-top: 40px;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .company-info h4 {
      font-size: 24px;
      color: #0066cc;
      margin-bottom: 15px;
    }
    .company-info p {
      font-size: 18px;
      color: #444;
      margin-bottom: 15px;
      line-height: 1.5;
    }
    .certification {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 30px;
    }
    .certification-text {
      text-align: left;
      padding-left: 20px;
    }
    .certification img {
      max-width: 150px;
    }
    .benefits {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      margin-top: 30px;
    }
    .benefit-item {
      width: 48%;
      margin-bottom: 20px;
      padding: 15px;
      background-color: #f0f8ff;
      border-radius: 6px;
    }
    .benefit-item h5 {
      font-size: 20px;
      color: #0066cc;
      margin-bottom: 10px;
    }
    .benefit-item p {
      font-size: 16px;
      color: #555;
    }
</style>
</head>
	
<body>

<?php include_once('includes/header.php');?>

	<div class="banner">
		<div class="container">
			<div class="w3ls_banner_info">
				<h2>LUMLUKKA PLASTIC AND TRANSPORT CO.,LTD.</h2>
	
				<div class="wthree_more">
					<a href="services.php" class="button--wayra button--border-thick button--text-upper button--size-s">บริการของเรา</a>
				</div>
			</div>
		</div>
	</div>






	<div class="testimonials">
		<div class="container">
			<h3>นโยบายคุณภาพ</h3>
			<p class="quia">ขนส่งด้วยใจ         สินค้าปลอดภัย
				
			                ถึงจุดหมายตรงเวลา   ในราคากันเอง</p>
			
      <div class="company-info">
        <h4>บริษัท ลำลูกกาพลาสติกและขนส่ง จำกัด</h4>
        
        
		<div class="certification">
  <img src="images/Q.jpg" alt="Q Mark Certification" width="100" height="100">
  <div class="certification-text">
    <h5>ผ่านการรับรองมาตรฐาน Q Mark</h5>
    <p>บริษัทลำลูกกาพลาสติกและขนส่งจำกัด ได้รับการรับรองมาตรฐาน Q Mark ซึ่งเป็นเครื่องหมายการรับรองมาตรฐานคุณภาพและบริการขนส่งด้วยรถบรรทุก</p>
  </div>
</div>

        
        <div class="benefits">
          <div class="benefit-item">
            <h5>ระบบติดตามสินค้าแบบเรียลไทม์</h5>
            <p>ลูกค้าสามารถติดตามสถานะสินค้าได้ตลอด 24 ชั่วโมง </p>
          </div>
          <div class="benefit-item">
            <h5>รับประกันความปลอดภัย</h5>
            <p>ทุกการขนส่งได้รับการคุ้มครองความเสียหายและมีประกันภัยสินค้าเต็มมูลค่า</p>
          </div>
          <div class="benefit-item">
            <h5>เครือข่ายครอบคลุมทั่วประเทศ</h5>
            <p>ด้วยเครือข่ายกว่า 77 จังหวัด ทำให้เราสามารถจัดส่งสินค้าได้รวดเร็วและตรงเวลา</p>
          </div>
          <div class="benefit-item">
            <h5>มาตรฐานการบรรจุภัณฑ์</h5>
            <p>ใช้บรรจุภัณฑ์ที่ได้มาตรฐานและเป็นมิตรกับสิ่งแวดล้อม เพื่อปกป้องสินค้าของคุณอย่างดีที่สุด</p>
          </div>
        </div>
      </div>
							
					<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" property="" />
					<script defer src="js/jquery.flexslider.js"></script>
					<script type="text/javascript">
					$(window).load(function(){
					  $('.flexslider').flexslider({
						animation: "slide",
						start: function(slider){
						  $('body').removeClass('loading');
						}
					  });
					});
				  </script>
				
			</div>
		</div>
	</div>

	<?php include_once('includes/footer.php');?>

	<script src="js/bootstrap.js"></script>

</body>
</html>