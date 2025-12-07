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
    <link rel="stylesheet" href="./SStyles.css" />
    <!-- <link rel="stylesheet" href="style2.css"> -->
    <title>تسجيل الدخول</title>
</head>
<body>
  <nav>
      <div class="logo"> <img  id="myimg"src= "/Printly/Printlylogo.jpg" >
    
        <h4>PRINTLY</h4>
      </div>
      <div class="bars-menu">
        <i class="fas fa-bars" onclick="menutoggle()"></i>
      </div>
      <ul class="nav-items" id="MenuItems">
        <li class="nav-item">
          <a href="index.php" class="nav-link" >الصفحة الرئيسية</a>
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
  <script>
      var MenuItems = document.getElementById("MenuItems");
      MenuItems.style.maxHeight = "0px";
      function menutoggle() {
        if (MenuItems.style.maxHeight == "0px") {
          MenuItems.style.maxHeight = "200px";
        } else {
          MenuItems.style.maxHeight = "0px";
        }
      }
    </script>
</body>
</html>