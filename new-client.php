<head>
    <link rel="stylesheet" href="style2.css">
</head>
<?php include("./header.php");?>
<?php
     function CheckNumber($number){
        if (!preg_match("/^\s*-?[0-9]{1,10}\s*$/",$number)) {
            return true;
          }
          else {
            return false;
          }
    }
      session_start();
      require './includes/connection.php';
      $msg='';
      if($_SERVER['REQUEST_METHOD']=='POST'){
 
        // $Client_No         = @$_POST['Client_No'];
        $client_Fname      = @$_POST['client_Fname'];
        $client_Lname      = @$_POST['client_Lname'];
        $client_DoB        = @$_POST['client_DoB'] ;
        $Email             = @$_POST['Email'];
        $client_pass       = @$_POST['client_pass'];
        $phone_no          = @$_POST['phone_no'];
        $City              = @$_POST['City'];
        $District          = @$_POST['District'];
        $building_no       = @$_POST['building_no'];
        echo "Test";
        if(CheckNumber($phone_no)){
            echo "'<script src='sweetalert.min.js'></script>'
            <script type='text/javascript'>
                  swal({
                        title: 'فشل انشاء الحساب',
                        text:'يجب ان يكون رقم الهاتف 10 ارقام فقط',
                        icon:'error'}).then(
                        function(){
                        }
                    
                    );</script>";
        }
        else {
if(isset($_POST['create'])){        
        $sql="INSERT INTO client(Client_No,client_Fname,client_Lname,client_DoB,Email,client_pass,phone_no,City,District,building_no)
                    VALUES
                    (NULL,:client_Fname ,:client_Lname ,:client_DoB , :Email , :client_pass , :phone_no , :City , :District , :building_no )";

 $query = $db->prepare($sql);   
 $postData = array(
    //'Client_No'      =>$Client_No,
    'client_Fname'   =>$client_Fname,
    'client_Lname'   =>$client_Lname,
    'client_DoB'     =>$client_DoB,
    'Email'          =>$Email,
    'client_pass'    =>$client_pass,
    'phone_no'       =>$phone_no,
    'City'           =>$City,
    'District'       =>$District,
    'building_no'    =>$building_no,
    );
    
 $query->execute($postData);
 if($query->rowCount()>0){
    // action='./client/index.php
   // $msg = '<center><h4>تم الإدخال</h4></center>';
    echo "'<script src='sweetalert.min.js'></script>'
    <script type='text/javascript'>
          swal({
                title: 'تم بنجاح',
                text:'الإدخال',
                icon:'success'}).then(
                function(){
                    window.location.href = 'user-login.php';
                }
            
            );</script>";
  //$Client_No        ='';
    $client_Fname     ='';
    $client_Lname     ='';
    $client_DoB       ='';
    $Email            ='';
    $client_pass      ='';
    $phone_no         ='';
    $City             ='';
    $District         ='';
    $building_no      ='';

        
 }
 else{
    echo "'<script src='sweetalert.min.js'></script>'
    <script type='text/javascript'>
          swal({
                title: 'الرجاء الإدخال',
                text:'مرةثانية',
                icon:'error'});</script>";
 }


// }elseif(isset($_POST['search'])){
//     $sql =  "SELECT * FROM client where Client_No=?";
//     $query=$db->prepare($sql );
//     $query->execute(array($Client_No));
//     //$query->execute();
//     $info=$query->fetch();

//     if($query->rowCount()>0){
//     $Client_No        =$info['Client_No'];
//     $client_Fname     =$info['client_Fname'];
//     $client_Lname     =$info['client_Lname'];
//     $client_DoB       =$info['client_DoB'];
//     $Email            =$info['Email'];
//     $client_pass      =$info['client_pass'];
//     $phone_no         =$info['phone_no'];
//     $City             =$info['City'];
//     $District         =$info['District'];
//     $building_no      =$info['building_no'];
    
//     $client_DoBtxt       =date("Y-m-d",$client_DoB);
    
// }else{
//     $Client_No        ='';
//     $client_Fname     ='';
//     $client_Lname     ='';
//     $client_DoB       ='';
//     $Email            ='';
//     $client_pass      ='';
//     $phone_no         ='';
//     $City             ='';
//     $District         ='';
//     $building_no      ='';
    
//     $client_DoBtxt       ='';

//     $msg = '<center><h4>غير موجود</h4></center>';

//     }
//  }elseif(isset($_POST['Edit'])){
//     $sql="UPDATE client
//            SET
//            Client_No=?,client_Fname=?,client_Lname=?,client_DoB=?,Email=?,client_pass=?,phone_no=?,City=?,District=?,building_no=?
//            WHERE Client_No=?";
//    $query=$db->prepare($sql);
//    $query->execute(array($Client_No,$client_Fname,$client_Lname,$client_DoB,$Email,$client_pass,$phone_no,$City,$District,$building_no,$Client_No));
//    if($query->rowcount()>0){
//     echo "<script>alert('Update Successfully...');</script>";
//    }
  }
 
}
      }
 
?>

<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة تسجيل حساب جديد</h4>
    <!-- <?=@$msg?> -->
    <center>
    <form class="login" method="post" > 
        
        <img src= "/Printly/Printlylogo.jpg" width="100" height="100"  >
        <fieldset>
            <table>
            
                <tr>
                    <td>الاسم الأول: </td>
                    <td><input type="text" name='client_Fname' placeholder="الاسم الأول" value = "<?=@$client_Fname;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>الاسم الأخير:</td>
                    <td><input type="text" name='client_Lname' placeholder="الاسم الأخير" value = "<?=@$client_Lname;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>تاريخ الميلاد:</td>
                    <td><input type="date" name='client_DoB' id='client_DoB' value ="<?=@$client_DoBtxt;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>البريد الإلكتروني: </td>
                    <td><input type="email" name='Email' placeholder="البريد الإلكتروني" value = "<?=@$Email;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>كلمة المرور</td>
                    <td><input type="password" name='client_pass' placeholder="كلمة المرور" value = "<?=@$client_pass;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>رقم الهاتف:</td>
                    <td><input type="tel" name='phone_no' placeholder=" رقم الهاتف" value = "<?=@$phone_no;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>المدينة: </td>
                    <td><input type="text" name='City' placeholder="المدينة" value = "<?=@$City;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>المنطقة:</td>
                    <td><input type="text" name='District' placeholder="المنطقة" value = "<?=@$District;?>" autocomplete="off" required></td>
                </tr>
                <tr>
                    <td>رقم المبنى:</td>
                    <td><input type="number" name='building_no' placeholder="رقم المبنى" value = "<?=@$building_no;?>" autocomplete="off" required></td>
                </tr>
            </table>
         
            <div class="container">

            <input type="submit" style="margin-right:20%;"   name="create"  value="إنشاء حساب">
        </fieldset>
    </form>
    </center>
    </div>
</section>
<?php include("./includes/footer.php"); ?>
