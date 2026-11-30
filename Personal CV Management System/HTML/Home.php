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
        $sql="create table information(
            ID int (5) unsigned auto_increment primary key,
            name text not null,
            gender text not null,
            dateOfBirth text not null,
            nationality text not null,
            placeOfBirth text not null,
            Job text not null,
            excYear text not null

        
        );commit;";
        // if(mysqli_query($con,$sql)){
        //     echo "table created successfully";
        // }
        $sql="insert into information(name,gender,dateOfBirth,nationality,placeOfBirth,Job,excYear) values(
            'Mesk Khaled Al-Rayyes','Female','22sec, June 2002','Palestinian','Gaza','Software Engineering','3 Years')";
        // if(mysqli_query($con,$sql)){
        //     echo "row created";
        // }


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
 <h1 >Personal Information</h1>
<table cellpadding="5"  >
<?php
        $sql="select * from `information` ";
        $result=mysqli_query($con,$sql);
        if($result){
            while ($row=mysqli_fetch_assoc($result)) {
                // $id=$row['ID'];
                $name=$row['name'];
                $gender=$row['gender'];
                $date=$row['dateOfBirth'];
                $nationality=$row['nationality'];
                $place=$row['placeOfBirth'];
                $Job=$row['Job'];
                $year=$row['excYear'];

        
        
    echo '<tr >
    <td><p>Full Name:</p></td><img src="../Images/attachment.png" align="right" class="profile" border="1px">
    <td><p><b> '.$name.'</b></p></td>
</tr>';
    echo'<tr>
   <td><p> Gender:</p></td>
   <td><p><b>'.$gender.'</b></p></td></tr>';
    echo'<tr>
    <td><p>BirthDate:</p></td>
    <td><p><b>'.$date.'</b></p></td></tr>';
    echo'<tr> 
        <td><p>Nationality:</p></td>
    <td><p><b>'.$nationality.'</b></p></td>
        </tr>';
    echo'<tr>
    <td><p>Place Of Birth:</p></td>
    <td><p><b>'.$place.'</b></p></td></tr>';
    echo'<tr>
    <td> <p>Job title:</p></td>
    <td><p><b>'.$Job.'</b></p></td></tr>';
    echo'<tr> 
        <td><p>Year Of Excperiance:</p></td>
   <td> <p><b>'.$year.'</b></p></td></tr>';
            }
        }
   ?>
</table>
 </div>  
  
    </body>
</html>
