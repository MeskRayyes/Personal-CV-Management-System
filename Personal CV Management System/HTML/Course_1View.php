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
                <li >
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
        
      <?php
      $sql="select * from `CourseInfo`";
      $result=mysqli_query($con,$sql);
      if($result){
          while ($row=mysqli_fetch_assoc($result)){
         $index=$row['ID'];
          }}
        
            $sql="select * from `CourseInfo` where ID=$index";
            $result=mysqli_query($con,$sql);
            if($result){
                while ($row=mysqli_fetch_assoc($result)){
                $id=$row['ID'];
                    $name=$row['name'];
                    $numberOfHour=$row['numberOfHour'];
                    $StartDate=$row['StartDate'];
                    $endDate=$row['endDate'];
                    $Institution=$row['Institution'];
                    $URL=$row['URL'];
                    $file=$row['file'];
                    $Notes=$row['Notes'];

            
       echo'<h1>Course "'.$name.'"</h1>';
       
        echo' <p>
             from '.$StartDate.' to '.$endDate.',totally'.$numberOfHour.'  training hours</p>';
             
              echo'<p>  Institution was"'.$Institution.' " 
      
          </p>  ';
         echo'<figure>
             <div >
           

            <img src="'.$file.'" width="100%" height="500px" class="shadow">
            
            <!-- <img src="../Images/DELF.jpg" width="100%" height="500px" class="shadow"> -->
           
                 </div>
            <figcaption>
                Certificate File
            </figcaption>
        </figure>';
           } }?>
        </div>
        
    </body>
      
</html>