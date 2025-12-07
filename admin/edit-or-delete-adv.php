<head>
    <style>
        table{
            border-collapse: collapse;
        }
        th{
            background-color: lightblue;
        }
        td,th{
            font-size: large;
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
if($_SESSION['user_type']!='admin')
    {   
header('location:../');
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
        $sql="SELECT * from advertisemment";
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
            echo "<td>$item</td>";
        } 
        echo "<td><a class='' href='editing-deleting-adv.php?adv_no=".$result->Advertisemment_No."'>Edit</a>";
        ?>
         <a class='' href="editing-deleting-adv.php?del_adv_no=<?php echo $result->Advertisemment_No ?>" onclick="return confirm('Are You Sure You want to DELETE?')">Delete</a></td>
    <?php
        echo "</tr>";
    }   
        ?>



</table>
<button class="but"><a href="./"> تراجع </a></button>
</div>
</section>
<?php include("../includes/footer.php"); ?>
