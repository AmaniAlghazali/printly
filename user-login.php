<head>
    <link rel="stylesheet" href="style2.css">
</head>
<?php include("./header.php");
include("./includes/connection.php");
session_start();
if(!(isset($_SESSION['user_type'])||$_POST['user_type']))
    header("location:./login-all.php");
if(!isset($_SESSION['user_type'])){
    $_SESSION['user_type']=$_POST['user_type'];
}
$table=$_SESSION["user_type"];
if(isset($_POST['login'])){
    $c=mysqli_connect("localhost",'root','','printly');
    $sql="select ".$table."_no from ".$table." where Email='{$_POST['Email']}' and ".$table."_pass='{$_POST['client_pass']}'";
    $q=mysqli_query($c,$sql);
    if ($rows=mysqli_fetch_row($q)) {
        session_start();
        $_SESSION['user_no']=$rows[0];
        header("location:./".$_SESSION['user_type']);
    }
}
?>

<div style="height: 100px;"></div>
    <section class="features" id="" >
      <div class="features-section">
        <h4>صفحة تسجيل الدخول</h4>
        <center>
        <div id="form">

            <form action="" method="post">
            <img src= "/Printly/Printlylogo.jpg" width="100" height="100"  >
                <fieldset>

                    <table>
                    <tr>
                        <td>البريد الالكتروني</td>
                        <td><input type="text" name="Email" autocomplete="off" placeholder="البريد الالكتروني" required></td>
                    </tr >
                    <tr>
                        <td>كلمة المرور</td>
                        <td><input type="password" placeholder="كلمة المرور" name="client_pass" autocomplete="off" required></td>
                    </tr>
                </table>
                <br>
                
                <input type="submit" style="margin-right:25%;" name="login" value="تسجيل الدخول">
            </fieldset>
            </form>
        </div>
        </center>
        </div>
    </section>
    
<?php include("./includes/footer.php"); ?>
