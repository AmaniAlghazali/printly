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
    </style>
</head>
<?php
session_start();
include('../includes/connection.php');
if($_SESSION['user_type']!='employee')
    {   
header('location:../');
}
if(! isset($_POST['order_type']))
    header('location:./');
$order_type=$_POST['order_type'];
include("../header.php");
?>
<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة عرض الطلبات التي <?php echo $translate[$order_type] ?></h4>
    <table>
        <tr>
            <?php
        $sql="SELECT Orderr_No,Employee_No,Clinet_No,Orderr_Date from orderr where orderr_status='".$order_type."'";
        // $sql="SELECT * FROM book";
        $stmt = $db->query($sql);
        for ($i = 0; $i < $stmt->columnCount(); $i++) {
            $col = $stmt->getColumnMeta($i);
            // if($col['name']!='password')
             echo '<th>'.$col['name'].'</th>';
            //  else continue;
        }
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
        echo "</tr>";
    }   
        ?>



</table>
<button class="but"><a href="./"> تراجع </a></button>
</div>
</section>
<?php include("../includes/footer.php"); ?>
