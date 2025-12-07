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
    </style>
</head>
<?php
session_start();
include('../includes/connection.php');
if($_SESSION['user_type']!='employee')
    {   
header('location:../');
}
if(isset($_GET['accept_order_no'])){
    $id=$_GET['accept_order_no'];
    $db->query("update orderr set orderr_status='accepted', employee_no='{$_SESSION['user_no']}' where orderr_no=$id");
}
if(isset($_GET['decline_order_no'])){
    $id=$_GET['decline_order_no'];
    $db->query("update orderr set orderr_status='declined', employee_no='{$_SESSION['user_no']}' where orderr_no=$id");
}
include("../header.php");
?>
<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة تعديل</h4>
    <table>
        <tr>
            <?php
        $sql="SELECT * from orderr where orderr_status='requesting'";
        // $sql="SELECT * FROM book";
        $stmt = $db->query($sql);
        for ($i = 0; $i < $stmt->columnCount(); $i++) {
            if($i==1||$i==2) continue;
            $col = $stmt->getColumnMeta($i);
            // if($col['name']!='password')
             echo '<th>'.$col['name'].'</th>';
            //  else continue;
        }
        echo "<th>Actions</th>";
        ?>
    </tr>
    <?php 
    $query = $db -> prepare($sql);
    $query->execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    foreach($results as $result)
    {   
     echo "<tr>";
        foreach($result as $item){
            if($item=='') continue;
            echo "<td>$item</td>";
        } 
        echo "<td><a href='?accept_order_no=".$result->orderr_no."'>قبول</a>&nbsp;";
        
        echo "<a href='?decline_order_no=".$result->orderr_no."'>رفض</a></td>";
        ?>
    <?php
        echo "</tr>";
    }   
        ?>



</table>
<button class="but"><a href="./"> تراجع </a></button>
</div>
</section>
<?php include("../includes/footer.php"); ?>
