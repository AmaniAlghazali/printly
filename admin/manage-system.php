<?php 
    session_start();
    unset($_SESSION["user_to_delete"]);
    ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
      integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="SStyles.css" />
    <title>إدارة النظام</title>
  </head>
  <body>
    <!-- NAVBAR -->
    <nav>
      <div class="logo"> <img  id="myimg"src= "Printlylogo.jpg" >
       
        <h4>PRINTLY</h4>
      </div>
      <div class="bars-menu">
        <i class="fas fa-bars"></i>
      </div>
      <ul class="nav-items">
        <li class="nav-item">
          <a href="index.php" class="nav-link">الصفحة الرئيسية</a>
        </li>
        <li class="nav-item">
          <a href="index.php #features" class="nav-link">مميزاتنا</a>
        </li>
        <li class="nav-item">
          <a href="newAccount.html" class="nav-link"> انشاء حساب جديد</a>
        </li>
		 <li class="nav-item">
          <a href="login-all.php" class="nav-link"> تسجيل الدخول</a>
        </li>
      </ul>
    </nav>
   <br/>
<br/>

<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
    <!-- creat Section -->
    <section class="creat" id="creat">
      <div class="creat-section">
        <h4>إدارة النظام</h4> 
		
        <div class="newAccount">
          <div class="account">
           <i class="fas fa-address-card"></i>
            <h3> إضافة موظف </h3>
            <p> </p>
			 <button class="btn"><a href="./add-employee.php"> انقر هنا </a></button>
          </div>
          <div class="account">
           <i class="fas fa-trash"></i>
            <h3> حذف عميل </h3>
			 <!-- <button class="btn"><a href="delete-client.php"> انقر هنا </a></button> -->
             <form action="delete-user.php" method="post">
              <input type="hidden" name="user_to_delete" value="client">
              <button class="btn"><a href=""> انقر هنا </a></button>
            </form>
          </div>
         
          <div class="account">
           <i class="fas fa-trash"></i>
            <h3>حذف موظف</h3>
			 <!-- <button class="btn"><a href="delete-employee.php"> انقر هنا </a></button> -->
             <form action="delete-user.php" method="post">
              <input type="hidden" name="user_to_delete" value="employee">
              <button class="btn"><a href=""> انقر هنا </a></button>
            </form>
          </div>
         
          <div class="account">
           <i class="fas fa-trash"></i>
            <h3> حذف مندوب</h3>
			 <!-- <button class="btn"><a href="delete-reprsentative.php"> انقر هنا </a></button> -->
             <form action="delete-user.php" method="post">
              <input type="hidden" name="user_to_delete" value="reprsentative">
              <button class="btn"><a href=""> انقر هنا </a></button>
            </form>
          </div>
         
        </div>
		 <button class="but"><a href="./"> تراجع  </a></button>
      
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