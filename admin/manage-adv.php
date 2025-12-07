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
    <title>إدارة الإعلانات</title>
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
        <h4>صفحة إدارة الإعلانات</h4> 
		
        <div class="newAccount">
          <div class="account">
           <i class="fas fa-plus"></i>
            <h3> إضافة إعلان </h3>
			 <button class="btn"><a href="add-advertisemment.php"> انقر هنا </a></button>
          </div>
          <div class="account">
           <i class="fas fa-edit"></i>
            <h3>تعديل أو حذف</h3>
			 <button class="btn"><a href="edit-or-delete-adv.php"> انقر هنا </a></button>
          </div>
         
        </div>
		 <button class="but"><a href="./"> تراجع </a></button>
      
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