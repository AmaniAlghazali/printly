<head>
    <link rel="stylesheet" href="../style2.css">
</head>
<?php include("../header.php");?>
<?php 
include('../includes/connection.php');
session_start();

if(@$_SESSION['user_type']!="admin"){
    header("location:../login-all.php");
}
if(isset($_POST['create']))
{

$admin_no=$_SESSION['user_no'];
$employee_name=$_POST['employee_name'];
$Email=$_POST['Email'];
$employee_pass=$_POST['employee_pass'];
$phone_no=$_POST['phone_no'];
$address=$_POST['address'];
$sql="INSERT INTO employee VALUES(NULL,:admin_no,:employee_name,:Email,:phone_no,:employee_pass,:address)";
$query = $db->prepare($sql);
$query->bindParam(':admin_no',$admin_no,PDO::PARAM_INT);
$query->bindParam(':employee_name',$employee_name,PDO::PARAM_STR);
$query->bindParam(':Email',$Email,PDO::PARAM_STR);
$query->bindParam(':employee_pass',$employee_pass,PDO::PARAM_STR);
$query->bindParam(':address',$address,PDO::PARAM_STR);
$query->bindParam(':phone_no',$phone_no,PDO::PARAM_STR);
$query->execute();

echo "<script>alert('Created Successfully...')</script>";

}
?>

<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة إنشاء حساب للموظف</h4>
    <center>
    <form action="" method="post">
        <fieldset>
            <table>
                <tr>
                    <td>الاسم</td>
                    <td><input type="text" name='employee_name' autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>البريد الإلكتروني: </td>
                    <td><input type="email" name='Email' autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>كلمة المرور</td>
                    <td><input type="password" name='employee_pass' autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>رقم الهاتف:</td>
                    <td><input type="text" name='phone_no' autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>العنوان:</td>
                    <td><input type="text" name='address' autocomplete="off" required></td>
                </tr>
            </table>
            <input type="submit" name="create" value="إنشاء حساب">
        </fieldset>
    </form>
    </center>
    </div>
</section>
<?php include("../includes/footer.php"); ?>