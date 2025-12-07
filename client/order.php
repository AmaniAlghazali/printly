<?php


include('../includes/connection.php');
$order_no = $db->query("select max(orderr_no) max_order from orderr");
$new_order=$order_no->fetchObject()->max_order+1;

if(isset($_POST['order'])){
    session_start();
    $col_names="(";
    $values="(";
    foreach($_POST as $key=>$value){
        if($_POST['order']!=$value) {
        $col_names=$col_names.$key.',';
        $values=$values."'".$value."',";
    }}
    $col_names=$col_names."orderr_no,employee_no,reprsentative_no,clinet_no,orderr_status,orderr_date,copies_number)";
    $values=$values."null,null,null,".$_SESSION['user_no'].",'requesting','".date("Y-m-d")."',1)";
    $query="insert into orderr ".$col_names." values".$values;
    //print $query;
    $db->query($query);
    
}

?>

<head>
    <link rel="stylesheet" href="./style.css">

</head>
<?php

include("./header.php");
$uploadpath = '../upload/';      // directory to store the uploaded files
$max_size = 10000;          // maximum file size, in KiloBytes
$alwidth = 900;            // maximum allowed width, in pixels
$alheight = 800;           // maximum allowed height, in pixels
$allowtype = array('bmp', 'jpg', 'jpe', 'png', 'pdf');        // allowed extensions

if (isset($_FILES['fileup']) && strlen($_FILES['fileup']['name']) > 1) {
    $sepext = explode('.', strtolower($_FILES['fileup']['name']));
    $type = end($sepext);       // gets extension
    $uploadpath = $uploadpath.''.$new_order.'.'.$type;       // gets the file name
    list($width, $height) = getimagesize($_FILES['fileup']['tmp_name']);     // gets image width and height
    $err = '';         // to store the errors

    // Checks if the file has allowed type, size, width and height (for images)
    if (!in_array($type, $allowtype)) $err .= 'The file: <b>' . $_FILES['fileup']['name'] . '</b> not has the allowed extension type.';
    if ($_FILES['fileup']['size'] > $max_size * 1000) $err .= '<br/>Maximum file size must be: ' . $max_size . ' KB.';
    if (isset($width) && isset($height) && ($width >= $alwidth || $height >= $alheight)) $err .= '<br/>The maximum Width x Height must be: ' . $alwidth . ' x ' . $alheight;

    // If no errors, upload the image, else, output the errors
    if ($err == '') {
        if (move_uploaded_file($_FILES['fileup']['tmp_name'], $uploadpath)) {
            echo 'File: <b>' . basename($_FILES['fileup']['name']) . '</b> successfully uploaded:';
            echo '<br/>File type: <b>' . $_FILES['fileup']['type'] . '</b>';
            echo '<br />Size: <b>' . number_format($_FILES['fileup']['size'] / 1024, 3, '.', '') . '</b> KB';
            if (isset($width) && isset($height)) echo '<br/>Image Width x Height: ' . $width . ' x ' . $height;
        } else echo '<b>Unable to upload the file.</b>';
    }
}
?>
<html>

<body>
    <table style="width:100%">
        <tr width="100%">
            <td>
                <div class="options">
                    <div>
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">
                            رفع ملف: <input type="file" name="fileup" /><br />
                            <input type="submit" name='submit' value="Upload" />
                        </form>
                    </div>
                    <form action="" method="post">

                        <div>
                            <p>حجم الورق:</p>
                            <br>
                            <input type="hidden" id='A0' value="A0">
                            <li class='but' id='liA0' onclick="page_size('A0','liA0')">A0</li>
                            <input type="hidden" id='A1' value="A1">
                            <li class='but' id='liA1' onclick="page_size('A1','liA1')">A1</li>
                            <input type="hidden" id='A2' value="A2">
                            <li class='but' id='liA2' onclick="page_size('A2','liA2')">A2</li>
                            <input type="hidden" id='A3' value="A3">
                            <li class='but' id='liA3' onclick="page_size('A3','liA3')">A3</li>
                            <input type="hidden" id='A4' name="page_size" value="A4">
                            <li class='but' id='liA4' name="selected" onclick="page_size('A4','liA4')">A4</li>
                            <input type="hidden" id='A5' value="A5">
                            <li class='but' id='liA5' onclick="page_size('A5','liA5')">A5</li>
                            <br>
                            <br>
                        </div>
                        <div>
                            <p>نوع الورق:</p>
                            <br>
                            <input type="hidden" id='Type1' name="paper_type" value="عادي">
                            <li class='but' id='liType1' name="selected_type" onclick="paper_type('Type1','liType1')">عادي</li>
                            <input type="hidden" id='Type2' value="لماع">
                            <li class='but' id='liType2' onclick="paper_type('Type2','liType2')">لماع</li>
                            <input type="hidden" id='Type3' value="لاصق">
                            <li class='but' id='liType3' onclick="paper_type('Type3','liType3')">لاصق</li>
                            <input type="hidden" id='Type4' value="مقوى">
                            <li class='but' id='liType4' onclick="paper_type('Type4','liType4')">مقوى</li>
                            <br>
                            <br>
                        </div>

                        <div>
                            <p>لون الطباعة:</p>
                            <br>
                            <input type="hidden" id='color1' name="printing_color" value="اسود">
                            <li class='but' id='licolor1' name="selected_color" onclick="printing_color('color1','licolor1')">أسود</li>
                            <input type="hidden" id='color2' value="ملون">
                            <li class='but' id='licolor2' onclick="printing_color('color2','licolor2')">ملون</li>
                            <br>
                            <br>
                        </div>
                        <div>
                            <p>جوانب الطباعة:</p>
                            <br>
                            <input type="hidden" id='side1' name="printing_side" value="1">
                            <li class='but' id='liside1' name="selected_side" onclick="printing_side('side1','liside1')">وجه واحد</li>
                            <input type="hidden" id='side2' value="2">
                            <li class='but' id='liside2' onclick="printing_side('side2','liside2')">وجهين</li>
                            <br>
                            <br>
                        </div>
                        <div>
                            <p>تخطيط الصفحة:</p>
                            <br>
                            <input type="hidden" id='layout1' name="printing_layout" value="1">
                            <figure onclick="printing_layout('layout1','caption1')">
                                <img src="../includes/images/16.png" />
                                <figcaption name="caption_selected" id="caption1"> 1 </figcaption>
                            </figure>
                            <input type="hidden" id='layout2' value="2">
                            <figure onclick="printing_layout('layout2','caption2')">
                                <img src="../includes/images/12.png" />
                                <figcaption id="caption2">2</figcaption>
                            </figure>
                            <input type="hidden" id='layout3' value="3">
                            <figure onclick="printing_layout('layout3','caption3')">
                                <img src="../includes/images/13.png" />
                                <figcaption id="caption3">4</figcaption>
                            </figure>
                            <input type="hidden" id='layout4' value="4">
                            <figure onclick="printing_layout('layout4','caption4')">
                                <img src="../includes/images/14.png" />
                                <figcaption id="caption4">2</figcaption>
                            </figure>
                            <input type="hidden" id='layout5' value="5">
                            <figure onclick="printing_layout('layout5','caption5')">
                                <img src="../includes/images/15.png" />
                                <figcaption id="caption5">4</figcaption>
                            </figure>
                            <br>
                            <br>
                        </div>
                        <div>
                            <p>خيارات التغليف:</p>
                            <br>
                            <input type="hidden" id='binding1' name="binding_option" value="بدون تغليف">
                            <figure onclick="binding_option('binding1','caption_binding1')">
                                <img src="../includes/images/1.png" />
                                <figcaption name="caption_binding_selected" id="caption_binding1">بدون تغليف</figcaption>
                            </figure>
                            <input type="hidden" id='binding2' value="كيس شفاف">
                            <figure onclick="binding_option('binding2','caption_binding2')">
                                <img src="../includes/images/2.png" />
                                <figcaption id="caption_binding2">كيس شفاف</figcaption>
                            </figure>
                            <input type="hidden" id='binding3' value="تدبيس ركن">
                            <figure onclick="binding_option('binding3','caption_binding3')">
                                <img src="../includes/images/3.png" />
                                <figcaption id="caption_binding3">تدبيس ركن</figcaption>
                            </figure>
                            <input type="hidden" id='binding4' value="تدبيس جانبي">
                            <figure onclick="binding_option('binding4','caption_binding4')">
                                <img src="../includes/images/4.png" />
                                <figcaption id="caption_binding4">تدبيس جانبي</figcaption>
                            </figure>
                            <input type="hidden" id='binding5' value="سلك">
                            <figure onclick="binding_option('binding5','caption_binding5')">
                                <img src="../includes/images/5.png" />
                                <figcaption id="caption_binding5">سلك</figcaption>
                            </figure>
                            <input type="hidden" id='binding6' vlue="بلاستك حلزوني">
                            <figure onclick="binding_option('binding6','caption_binding6')">
                                <img src="../includes/images/6.png" />
                                <figcaption id="caption_binding6">بلاستك حلزوني</figcaption>
                            </figure>
                            <input type="hidden" id='binding7' value="كعب مسمار">
                            <figure onclick="binding_option('binding7','caption_binding7')">
                                <img src="../includes/images/7.png" />
                                <figcaption id="caption_binding7">كعب مسمار</figcaption>
                            </figure>
                            <input type="hidden" id='binding8' value="كعب حراري">
                            <figure onclick="binding_option('binding8','caption_binding8')">
                                <img src="../includes/images/8.png" />
                                <figcaption id="caption_binding8">كعب حراري</figcaption>
                            </figure>
                            <input type="hidden" id='binding9' value="ملف خرمين">
                            <figure onclick="binding_option('binding9','caption_binding9')">
                                <img src="../includes/images/9.png" />
                                <figcaption id="caption_binding9">ملف خرمين</figcaption>
                            </figure>
                            <input type="hidden" id='binding10' value="ملف 3 أخرام">
                            <figure onclick="binding_option('binding10','caption_binding10')">
                                <img src="../includes/images/1.png" />
                                <figcaption id="caption_binding10">ملف 3 أخرام</figcaption>
                            </figure>
                            
                            <br>
                            <br>
                        </div>

                        <button type="submit" style=" width: 150px;
    font-size: 25px;
    background-color: #6247db;
    margin-bottom: 20px;
    border: none;" name="order"><a href="index.php" style="text-decoration: none; color: white; "> تقديم الطلب</a></button>
                    </form>
                </div>
            </td>
            <td width="50%">
                <?php if($uploadpath!='../upload/'){?>
                    <iframe id="iframe" src="<?php echo $uploadpath ?>" width="100%" height="650px"></iframe>
                    <?php }else{?>
                        <p id="message"> الرجاء رفع الملف المراد طباعته وتحديد خيارات التنسيق والطباعة </p>
                    <?php } ?>
            </td>

        </tr>

    </table>
    <script>
        function page_size(id, liId) {
            document.getElementsByName('page_size')[0].setAttribute('name', '');
            document.getElementById(id).setAttribute('name', 'page_size');
            document.getElementsByName('selected')[0].setAttribute('name', '');
            document.getElementById(liId).setAttribute('name', 'selected');
        }

        function binding_option(id, liId) {
            document.getElementsByName('binding_option')[0].setAttribute('name', '');
            document.getElementById(id).setAttribute('name', 'binding_option');
            document.getElementsByName('caption_binding_selected')[0].setAttribute('name', '');
            document.getElementById(liId).setAttribute('name', 'caption_binding_selected');
        }
        function printing_layout(id, liId) {
            document.getElementsByName('printing_layout')[0].setAttribute('name', '');
            document.getElementById(id).setAttribute('name', 'printing_layout');
            document.getElementsByName('caption_selected')[0].setAttribute('name', '');
            document.getElementById(liId).setAttribute('name', 'caption_selected');
        }

        function paper_type(id, liId) {
            document.getElementsByName('paper_type')[0].setAttribute('name', '');
            document.getElementById(id).setAttribute('name', 'paper_type');
            document.getElementsByName('selected_type')[0].setAttribute('name', '');
            document.getElementById(liId).setAttribute('name', 'selected_type');
        }

        function printing_side(id, liId) {
            document.getElementsByName('printing_side')[0].setAttribute('name', '');
            document.getElementById(id).setAttribute('name', 'printing_side');
            document.getElementsByName('selected_side')[0].setAttribute('name', '');
            document.getElementById(liId).setAttribute('name', 'selected_side');
        }

        function printing_color(id, liId) {
            document.getElementsByName('printing_color')[0].setAttribute('name', '');
            document.getElementById(id).setAttribute('name', 'printing_color');
            document.getElementsByName('selected_color')[0].setAttribute('name', '');
            document.getElementById(liId).setAttribute('name', 'selected_color');
            document.getElementsByTagName('iframe')[0].classList.toggle('black');
        }
    </script>
</body>

</html>