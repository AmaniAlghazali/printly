<?php include("./header.php");
session_start();
session_destroy();
?>

    <!-- Features Section -->
    <div style="height: 100px;"></div>
    <section class="features" id="" >
      <div class="features-section">
        <h4>صفحة تسجيل الدخول</h4>
        <div class="qualities">
          <div class="quality">
         <i class="fas fa-user"></i>
            <h3>تسجيل الدخول </h3>
            <p> للعميل</p>
            <form action="user-login.php" method="post">
              <input type="hidden" name="user_type" value="client">
              <button class="btn"><a href="user-login.php"> انقر هنا </a></button>
            </form>          </div>
          <div class="quality">
           <i class="fas fa-truck"></i>
            <h3>تسجيل الدخول</h3>
            <p>للمندوب</p>
            <form action="user-login.php" method="post">
              <input type="hidden" name="user_type" value="reprsentative">
              <button class="btn"><a href="user-login.php"> انقر هنا </a></button>
            </form>          </div>
          <div class="quality">
             <i class="fas fa-users"></i>
            <h3>تسجيل الدخول</h3>
            <p> للموظف  </p>
            <form action="user-login.php" method="post">
              <input type="hidden" name="user_type" value="employee">
              <button class="btn"><a href="user-login.php"> انقر هنا </a></button>
            </form>
          </div>
          <div class="quality">
          <i class="fa-sharp fas fa-cogs"></i>
            <h3>تسجل الدخول </h3>
            <p>لمدير النظام</p>
            <form action="user-login.php" method="post">
              <input type="hidden" name="user_type" value="admin">
              <button class="btn"><a href="user-login.php"> انقر هنا </a></button>
            </form>          
          </div>
        </div>
		 <button class="but"><a href="newAccount.html"> لا املك حساب  </a></button>
      </div>
    </section>
    
    
    <!-- Footer -->
 <?php include("./includes/footer.php"); ?>