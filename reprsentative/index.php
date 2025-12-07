<head>
    <link rel="stylesheet" href="../SStyles.css">
</head>
<?php
session_start();
include("../header.php");
include("../includes/connection.php");
if($_SESSION['user_type']!='reprsentative')
    {   
header('location:../');
}
$requested_no = $db->query("select count(*) req_count from orderr where orderr_status='accepting'");
?> 
    <div style="height: 100px;"></div>
    <!-- creat Section -->
    <section class="creat" id="creat">
      <div class="creat-section">
        <h4>صفحة المندوب</h4> 
		
        <div class="newAccount">
          <div class="account">
           <i class="fas fa-bell"></i>
            <h3> طلبات التوصيل </h3>
            <p><?php echo $requested_no->fetchObject()->req_count ?></p>
            <button class="btn"><a href="reprsentative-order.php">عرض الطلبات </a></button>
          </div>
          <div class="account">
            <i class="fas fa-eye"></i>
            <h3> تتبع طلب</h3>
            <p> _</p>
            <form action="track-order.php" method="post">
              <input type="hidden" name="order_type" value="reached">
              <button class="btn"><a href="track-order.php">اختيار</a></button>
            </form>
          </div>
         
        </div>
		 <button class="but"><a href="login-all.php"> رجوع </a></button>
      
      </div>
    </section>
    <!-- What's New Section -->
    
    <!-- Footer -->
    <footer>
      <div class="footer-section">
        <p>تواصل معنا </p>
        <div class="socials">
          <i class="fab fa-twitter"></i>
          <i class="fab fa-whatsapp"></i>
		  <i class="fab fa-email"></i>
       
        </div>
      </div>
    </footer>
    <script src="./script.js"></script>
  </body>
</html>