<?php include("../header.php");
include("../includes/connection.php");
session_start();
if($_SESSION['user_type']!='employee')
    {   
header('location:../');
}
$requested_no = $db->query("select count(*) req_count from orderr where orderr_status='requesting'");
$accepted_no = $db->query("select count(*) req_count from orderr where orderr_status='accepted'");
$declined_no = $db->query("select count(*) req_count from orderr where orderr_status='declined'");
$reached_no = $db->query("select count(*) req_count from orderr where orderr_status='reached'");
?> 
    <div style="height: 100px;"></div>
    <!-- creat Section -->
    <section class="creat" id="creat">
      <div class="creat-section">
        <h4>صفحة الموظف</h4> 
		
        <div class="newAccount">
          <div class="account">
           <i class="fas fa-bell"></i>
            <h3> الطلبات الواردة </h3>
            <p><?php echo $requested_no->fetchObject()->req_count ?></p>
            <button class="btn"><a href="manage-order.php"> ادارة الطلبات </a></button>
          </div>
          <div class="account">
            <i class="fas fa-check"></i>
            <h3> الطلبات المقبولة</h3>
            <p><?php echo $accepted_no->fetchObject()->req_count ?></p>
            <form action="show-order.php" method="post">
              <input type="hidden" name="order_type" value="accepted">
              <button class="btn"><a href="">عرض</a></button>
            </form>          
          </div>
          <div class="account">
            <i class="fas fa-ban"></i>
            <h3> الطلبات المرفوضة</h3>
            <p><?php echo $declined_no->fetchObject()->req_count ?></p>
            <form action="show-order.php" method="post">
              <input type="hidden" name="order_type" value="declined">
              <button class="btn"><a href="">عرض</a></button>
            </form>
          </div>
          <div class="account">
            <i class="fas fa-truck"></i>
            <h3>  تم التوصيل</h3>
            <p><?php $no=$reached_no->fetchObject()->req_count; echo $no;?></p>
            <form action="show-order.php" method="post">
              <input type="hidden" name="order_type" value="reached">
              <button class="btn"><a href="">عرض</a></button>
            </form>
          </div>
          <div class="account">
            <i class="fas fa-eye"></i>
            <h3> تتبع طلب</h3>
            <p> _</p>
            <form action="track-order.php" method="post">
              <input type="hidden" name="order_type" value="reached">
              <button class="btn"><a href="">عرض</a></button>
            </form>
          </div>
         
        </div>
		 <button class="but"><a href="../login-all.php"> رجوع </a></button>
      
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