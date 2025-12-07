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
if(!(isset($_SESSION['user_to_delete'])||isset($_POST['user_to_delete'])))
    header("location:./manage-system.php");
if(!isset($_SESSION['user_to_delete'])){
    $_SESSION['user_to_delete']=$_POST['user_to_delete'];
}

$table=$_SESSION["user_to_delete"];

if(isset($_POST['client_no'])){
    $id=$_POST['client_no'];
    $sql = "delete from $table  WHERE ".$table."_no=$id";
    $query = $db->query($sql);

    // header("Location:./edit-or-delete-adv.php");
}
include("../header.php");
?>
<div style="height: 100px;"></div>
<section class="features" id="" >
    <div class="features-section">
    <h4>صفحة حذف عميل</h4>
    <table>
        <tr>
            <?php
        $sql="SELECT * from $table";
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
        $count=0;
        $current_id=0;
        foreach($result as $item){
            if($count==0)
            $current_id=$item;
            echo "<td>$item</td>";
            $count++;
        } 
        ?>
        <td>
            <form action="" method="post" onclick="return confirm('Are You Sure You want to DELETE?')">
                <input type="hidden" name="client_no" value="<?php echo $current_id; ?>">
                <button>Delete</button>
            </form>
        </td>
    <?php
        echo "</tr>";
    }   
        ?>



</table>
<button class="but"><a href="./manage-system.php"> تراجع </a></button>
</div>
</section>
<?php include("../includes/footer.php"); ?>
