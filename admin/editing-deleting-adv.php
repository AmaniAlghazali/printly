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

if(isset($_GET['del_adv_no'])){
    $id=$_GET['del_adv_no'];
    $sql = "delete from advertisemment  WHERE advertisemment_no=:id";
    $query = $db->prepare($sql);
    $query -> bindParam(':id',$id, PDO::PARAM_INT);
    $query -> execute();
    header("Location:./edit-or-delete-adv.php");
}

if(isset($_POST['edit']))
{

    $advertisemment_no=$_POST['advertisemment_no'];
    $advertisemment_name=$_POST['advertisemment_name'];
    $advertisemment_content=$_POST['advertisemment_content'];
    $advertisemment_date=$_POST['advertisemment_date'];

    $sql="UPDATE advertisemment set advertisemment_name=:advertisemment_name,advertisemment_content=:advertisemment_content,advertisemment_date=:advertisemment_date where advertisemment_no=:advertisemment_no";
    $query = $db->prepare($sql);
    $query->bindParam(':advertisemment_name',$advertisemment_name,PDO::PARAM_STR);
    $query->bindParam(':advertisemment_content',$advertisemment_content,PDO::PARAM_STR);
    $query->bindParam(':advertisemment_date',$advertisemment_date,PDO::PARAM_STR);
    $query->bindParam(':advertisemment_no',$advertisemment_no,PDO::PARAM_INT);

    $query->execute();
    header("location:./edit-or-delete-adv.php");

}
?>
<?php 
    $id=$_GET['adv_no'];
    $sql = "SELECT * FROM advertisemment WHERE advertisemment_no=:id";
    $query = $db -> prepare($sql);
    $query->bindParam(':id',$id,PDO::PARAM_INT);
    $query->execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    foreach($results as $result)
    {
    ?> 
<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة تعديل إعلان</h4>
    <center>
    <form action="" method="post">
        <input type="hidden" name="advertisemment_no" value="<?php echo $result->Advertisemment_No;?>">
        <fieldset>
            <table>
                <tr>
                    <td>الاسم</td>
                    <td><input type="text" name='advertisemment_name' value="<?php echo $result->Advertisemment_Name;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>تاريخ الاعلان: </td>
                    <td><input type="date" name='advertisemment_date' value="<?php echo $result->Advertisemment_Date;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>محتوى الإعلان:</td>
                    <td><textarea name='advertisemment_content' cols="90" rows="10" required><?php echo $result->Advertisemment_Content;?></textarea></td>
                </tr>
            </table>
            <input type="submit" name="edit" value="تعديل">
        </fieldset>
    </form>
    <button class="but"><a href="./"> تراجع </a></button>
    </center>
    </div>
</section>

<?php } include("../includes/footer.php"); ?>