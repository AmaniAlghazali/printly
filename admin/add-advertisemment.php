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
$advertisemment_name=$_POST['advertisemment_name'];
$date=$_POST['date'];
$advertisement_content=$_POST['advertisement_content'];
$sql="INSERT INTO advertisemment VALUES(NULL,:admin_no,:advertisemment_name,:date,:advertisement_content)";
$query = $db->prepare($sql);
$query->bindParam(':admin_no',$admin_no,PDO::PARAM_INT);
$query->bindParam(':advertisemment_name',$advertisemment_name,PDO::PARAM_STR);
$query->bindParam(':date',$date,PDO::PARAM_STR);
$query->bindParam(':advertisement_content',$advertisement_content,PDO::PARAM_STR);
$query->execute();

echo "<script>alert('Created Successfully...')</script>";

}
?>

<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة إضافة إعلان</h4>
    <center>
    <form action="" method="post">
    <img src= "/Printly/Printlylogo.jpg" width="100" height="100"  >
        <fieldset>
            <table>
                <tr>
                    <td>الاسم</td>
                    <td><input type="text" name='advertisemment_name' autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>تاريخ الاعلان: </td>
                    <td><input type="date" name='date' autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>محتوى الإعلان:</td>
                    <td><textarea type="text" name='advertisement_content' cols="40" rows="10"  required></textarea></td>
                    <!-- cols="90" rows="10" -->
                </tr>
            </table>
            <input type="submit" name="create" value="إضافة">
        </fieldset>
    </form>
    <button class="but"><a href="./"> تراجع </a></button>
    </center>
    </div>
</section>
<?php include("../includes/footer.php"); ?>