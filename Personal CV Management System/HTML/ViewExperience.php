<!DOCTYPE html>
<html>
    <head>
          <meta charset="UTF-8">
        <meta http-equiv="X-UA-compatible"content="IE=edge">
       <meta name="keyword" content ="HTML">
         <meta name="description" content ="dgh">
         <meta name="auther" content ="">
         <meta http-equiv="refersh" content ="60">
         <link rel="stylesheet" href="../CSS/MyStyle.css" type="text/css"/>
        <link rel="stylesheet" href="http://fonts.cdnfonts.com/css/unispace"/>
          <link rel="stylesheet" href="https://allfont.net/allfont.css?fonts=comic-sans-ms-bold"  />
          <?php
include 'connect.php'; 
?>
    </head>
    <body>
        <div>
            <ul class="NavFont">
                 <li class="color">
                     <a href="Home.php">Personal Information</a>
                 </li>&emsp;
                 <li >
                     <a href="ViewCourses.php">Courses Information</a>
                 </li>&emsp;
                 <li >
                     <a href="ViewExperience.php">Experiance Information</a>
                 </li>&emsp;
                 <li >
                     <a  href="AddCourse.php">Add Course</a>
                 </li>&emsp;
                 <li >
                     <a href="AddExperiance.php">Add experiance</a>
                 </li>
                    <li>
                     <img src="../Images/Azhar_WHITE_LOGO .png" width="40px" height="40px" class="icon">
                 </li>
             </ul>
             
         </div>
        <div class="space">
            
        <h1>All Experiances Information</h1>
        <?php
            $sql="select * from `ExperianceInfo` ";
            $result=mysqli_query($con,$sql);
            if($result){
                while ($row=mysqli_fetch_assoc($result)) {
                    $id=$row['ID'];
                    $category=$row['category'];
                    $title=$row['title'];
                    $start=$row['Startmonth'];
                    $end=$row['endmonth'];
                    $Institution=$row['Institution'];
                    $Desc=$row['Description'];
        echo '<h3>'.$title.'<sub >'.$Institution.'/'.$category.'</sub></h3>';
        echo'<b>from '.$start.' to '.$end.'</b>';
        echo'<p> '.$Desc.' </p>';
        echo '<br>';
        // echo'<h3>'.$title.' <sub> '.$Institution.'/'.$category.'</sub></h3>';
        // echo'<b >from'.$start.' to '.$end.'</b>';
        // echo'<p> '.$Desc.'</p>';
        // echo'<br>';
        // echo'<h3>'.$title.' <sub>'.$Institution.'/'.$category.'</sub></h3>';
        // echo '<b >from '.$start.' to '.$end.'</b>';
        // echo '<p>'.$Desc.'</p>';
                }
            }?>
        </div>
    </body>
</html>