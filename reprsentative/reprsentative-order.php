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
require '../includes/connection.php';

// include('../includes/connection.php');
if($_SESSION['user_type']!='reprsentative')
    {   
header('location:../');
}
if(isset($_GET['accept_order_no'])){
    $id=$_GET['accept_order_no'];
    $db->query("update orderr set orderr_status='reached', reprsentative_no='{$_SESSION['user_no']}' where orderr_no=$id");
}
include("../header.php");
?>
<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة عرض طلبات التوصيل</h4>
    <table>
        <tr>
            <?php
        $sql="SELECT o.orderr_no, concat(c.client_fname,' ',c.client_lname) Client_Name,c.phone_no,concat(c.city,'-',c.district,'-',c.building_no) as address  from orderr o,client c where o.orderr_status='accepted' and o.clinet_no=c.client_no";
        // $sql="SELECT * FROM book";
        $stmt = $db->query($sql);
        for ($i = 0; $i < $stmt->columnCount(); $i++) {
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
        echo "<td class='accept'><a href='?accept_order_no=".$result->orderr_no."'>قبول</a>";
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
