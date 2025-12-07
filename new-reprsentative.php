<head>
    <link rel="stylesheet" href="style2.css">
    <link href="./build/css/demo.css" rel="stylesheet">
    <link href="./build/css/intlTelInput.css" rel="stylesheet">
    <link href="./build/css/intlTelInput.min.css" rel="stylesheet">
    
</head>
<?php include("./header.php");?>
<?php 
include('./includes/connection.php');

if(isset($_POST['create']))
{
$reprsentative_name      =$_POST['reprsentative_name'];
$Email                   =$_POST['Email'];
$reprsentative_pass      =$_POST['reprsentative_pass'];
$phone_no                =$_POST['phone_no'];
$Address                 =$_POST['Addresses'];

$sql="INSERT INTO reprsentative ( reprsentative_name, Email, phone_no,reprsentative_pass, `Addresses`)
 VALUES (:reprsentative_name,:Email,:phone_no,:reprsentative_pass,:Addresses)";


$dataPost = array (
    'reprsentative_name'=> $reprsentative_name,
    'Email'=> $Email,
    'reprsentative_pass'=> $reprsentative_pass,
    'phone_no'=> $phone_no,
    'Addresses'=> $Address,
);

$query = $db->prepare($sql);

$query->execute($dataPost);
if($query->rowCount()>0){
echo "'<script src='sweetalert.min.js'></script>'
<script type='text/javascript'>
      swal({
            title: 'تم بنجاح',
            text:'الإدخال',
            icon:'success'}).then(
                function(){
                    window.location.href='user-login.php';
              
                });</script>";
}else{
    echo "'<script src='sweetalert.min.js'></script>'
    <script type='text/javascript'>
          swal({
                title: 'الرجاء الإدخال',
                text:'مرةثانية',
                icon:'error'});</script>";
}}
?>

<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة إنشاء حساب</h4>
    <center>
        <!-- ./reprsentative/index.php -->
    <form action="" method="POST">
    <img src= "/Printly/Printlylogo.jpg" width="100" height="100"  >
        <fieldset>
            <table>
                <tr>
                    <td>الاسم: </td>
                    <td><input type="text" name='reprsentative_name'  placeholder="الاسم" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>البريد الإلكتروني: </td>
                    <td><input type="email" name='Email' placeholder="البريد الإلكتروني" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>كلمة المرور :</td>
                    <td><input type="password" name='reprsentative_pass' placeholder="كلمة المرور" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>رقم الهاتف:</td>
                    <td><input type="tel"  id="phone" name='phone_no' placeholder="رقم الهاتف" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>العنوان:</td>
                    <td><input type="text" name='Address' placeholder="العنوان" autocomplete="off" required></td>
                </tr>
            </table>
            <input type="submit" style="margin-right:30%;"  href='./client/index.php' name="create"  value="إنشاء حساب">
            <!-- <a href='./reprsentative/index.php '></a> -->
        </fieldset>
    </form>
    <script src="./build/js/intlTelInput.js"></script>
    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input,{});
    </script>
    </center>
    </div>
</section>
<?php include("./includes/footer.php"); ?>