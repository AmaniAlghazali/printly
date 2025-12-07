<?php include('./objects.php')?>

<head>
    <style>
        table{
            border-collapse: collapse;
        }
        th{
            background-color: lightblue;
        }
        td,th{
            font-size: 15px;
            text-align: center;
            border: #eee 1px solid;
        }
        tr:nth-child(even){
            background-color: #f7fafa;
        }
        .search{
            width:20%;
            font-size: large;
            border-radius: 7px;
            margin: 2px;
            padding: 2px;
            font-size: large;            
        }
        form{
            text-align: center;
        }
        .search-btn{
            font-size: large;
            border-radius: 5px;
            margin: 2px;
            padding: 2px 6px;
            font-size: large; 
        }
        .message{
            font-size: large;
            margin-top: 15px;
        }
        p{
            margin: 4px;
        }
    </style>
</head>
<?php
session_start();
include('../includes/connection.php');
if($_SESSION['user_type']!='reprsentative')
    {   
        header('location:../');
}
if(isset($_POST['order_no'])){
    $order_no=$_POST['order_no'];
    $sql="SELECT Orderr_No,Employee_No,Clinet_No,Orderr_Date,Orderr_Status from orderr where orderr_no=".$order_no;
}else 
    $sql="SELECT Orderr_No,Employee_No,Clinet_No,Orderr_Date,Orderr_Status from orderr where reprsentative_no='".$_SESSION['user_no']."'";

    // $sql="SELECT * FROM book";
    $stmt = $db->query($sql);

include("../header.php");
?>
<div style="height: 100px;"></div>
<section class="creat" id="creat">
      <div class="creat-section">
    <h4>صفحة تتبع الطلبات </h4>
    <div>
        <form action="" method="post">
            <input type="number" class="search" name="order_no" min="1">
            <button class="search-btn">بحث</button>
        </form>
    </div>
    <div class="newAccount">
    <?php 
        if(true){
            $notExist=true;
            foreach($stmt as $row){
                $notExist=false;
                $client=$db->query("select client_fname,client_lname from client where client_no=".$row[2]."")->fetchObject();
                ?>
            <div class="account">
                <i class="fas fa-<?php echo $icons[$row[4]]?>"></i>
                <h3>  <?php echo $translate["{$row[4]}"] ?></h3>
                <p>رقم الطلب: <?php echo $row[0]?></p>
                <p> رقم العميل: <?php echo $row[2]?></p>
                <p>اسم العميل: <?php echo $client->client_lname.' '.$client->client_lname?></p>
                <p> تاريخ الطلب: <?php echo $row[3]?></p>
                
            </div>
          <?php
        }}
        if($notExist){
            echo "<div class='message'> There are not order with this number... </div>";
        }
        
        ?>
      </div>
<button class="but"><a href="./" role="button"> تراجع </a></button>
</div>
</section>
    <script>
        
    </script>
<?php include("../includes/footer.php"); ?>
