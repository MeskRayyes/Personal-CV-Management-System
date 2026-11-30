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
        <h1>All Courses Information</h1>
        <table border="1px"  cellspacing="0" width="1300px"  >
         <thead>
         
                
             <tr align="middle" bgcolor="#606060" >
                 <td rowspan="2" width="35px"   class="borderleft">#</td>
                 <td rowspan="2"  >Course Name</td>
                 <td rowspan="2" >Total Hours</td>
                 <td colspan="2" width="180px">Date</td>
                 <td rowspan="2"   >Institution</td>
                 <td rowspan="2" >Attachment</td>
                 <td rowspan="2"  class="borderright" width="225px"  >Notes</td>
             </tr>
             <tr align="middle" bgcolor="606060">
             <td>From</td>
             <td>To</td>
             </tr>
            </thead>
            <tbody>
            <?php
            $sql="select * from `CourseInfo` ";
            $result=mysqli_query($con,$sql);
            if($result){
                while ($row=mysqli_fetch_assoc($result)) {
                    $id=$row['ID'];
                    $name=$row['name'];
                    $numberOfHour=$row['numberOfHour'];
                    $StartDate=$row['StartDate'];
                    $endDate=$row['endDate'];
                    $Institution=$row['Institution'];
                    $URL=$row['URL'];
                    $file=$row['file'];
                    $Notes=$row['Notes'];


                echo'<tr bgcolor="E5E5E5"  height="80px" >
                         <td align="center"><b>'.$id.'</b></td>
                    <td class="tdMargin">'.$name.'</td>
                    <td align="center">'.$numberOfHour.'</td>
                    <td align="center">'.$StartDate.'</td>
                    <td align="center">'.$endDate.'</td>
                    <td align="center">'.$Institution.'</td>
                    <td align="center"><a href="Course_1View.php">view</a></td>
                    <td>'.$Notes.'</td>
                    
                </tr>';
                }}?>
                <!-- // <tr  height="80px" >
                //    <td align="center"><b>2</b></td>
                //     <td class="tdMargin">Delf A1</td>
                //     <td align="center">120</td>
                //     <td align="center">1/12/2015</td>
                //     <td align="center">14/4/2016</td>
                //     <td align="center">Rosary Sister School</td>
                //     <td align="center"><a href="Course_1View.html">view</a></td>
                //     <td>the course help you for Practicing French well</td>
                    
                // </tr>
                // <tr bgcolor="E5E5E5"  height="80px"> 
                //      <td align="center"><b>3</b></td>
                //     <td class="tdMargin">Advanced Java Language</td>
                //     <td align="center">40</td>
                //     <td align="center">1/8/2021</td>
                //     <td align="center">23/9/2021</td>
                //     <td align="center">Top Tech Company</td>
                //     <td align="center"><a href="Course_2View.html">view</a></td>
                //     <td></td>
                    
                // </tr>
                // <tr  height="80px">
                //     <td align="center" class="bottomleft"><b>4</b></td>
                //     <td class="tdMargin">IOS</td>
                //     <td align="center" >60</td>
                //     <td align="center">1/8/2022</td>
                //     <td align="center">23/10/2022</td>
                //     <td align="center">Vision Plus </td>
                //     <td align="center"><a href="">view</a></td>
                //     <td  class="bottomright"></td>
                // </tr> -->
             
            </tbody>
            <tfoot></tfoot>
        </table>
            </div>
    </body>
</html>