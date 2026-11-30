<!DOCTYPE html>
<html>
    <head>
          <meta charset="UTF-8">
        <meta http-equiv="X-UA-compatible"content="IE=edge">
       <meta name="keyword" content ="HTML">
         <meta name="description" content ="dgh">
         <meta name="auther" content ="">
        <title>Document</title>
         <meta http-equiv="refersh" content ="60">
  <link rel="stylesheet" href="../CSS/MyStyle.css" type="text/css"/>
         <link rel="stylesheet" href="http://fonts.cdnfonts.com/css/unispace"/>
          <link rel="stylesheet" href="https://allfont.net/allfont.css?fonts=comic-sans-ms-bold"  />
        
    </head>
    <body>
    <?php
        include 'connect.php';
        $sql="create table CourseInfo(
            ID int (5) unsigned auto_increment primary key,
            name text not null,
            numberOfHour text not null,
            StartDate text not null,
            endDate text not null,
            Institution text not null,
            URL text not null,
            file longtext,
            Notes text not null);commit;";
        // if(mysqli_query($con,$sql)){
        //     echo "table created successfully";
        // }

        if($_SERVER["REQUEST_METHOD"]=="POST"){
            
            $name=$_POST['Course-Name'];
            $number=$_POST['Number'];
            $start=$_POST['Start-Date'];
            $end=$_POST['End-Date'];
            $Institution=$_POST['Institution'];
            if(isset($_POST['URL'])){
                $URL=$_POST['URL'];
            }else{
                $URL=null;
            }
            // if (isset($_FILES['file']['tmp_name']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
            //             $file= file_get_contents($_FILES['file']['tmp_name']);
            // }else{
            //     $file=null;
            // }
        //     if (isset($_FILES['file'])) {
        //         $uploadDir = 'uploads/'; 
        //         $file = $_FILES['file'];
        //         $fileName = $file['name'];
        //         $fileTmpPath = $file['tmp_name'];
        //      $fileSize = $file['size'];
        //        $fileError = $file['error'];
        //     if ($fileError === UPLOAD_ERR_OK) {
                
        //         $fileData = file_get_contents($fileTmpPath);
        //     }
        // }
        $headerImage = $_FILES['file'];
        $headerImagePath = '';
    
    
        if ($headerImage['error'] === 0) {
            $uploadDir = '../Images/'; 
            $headerImageName = $headerImage['name'];
            $headerImagePath = $uploadDir . $headerImageName;
            move_uploaded_file($headerImage['tmp-name'], $headerImagePath);
        }
            $Notes=$_POST['Notes'];
            // $v = implode(',', $file);
            $sql="insert into `CourseInfo` (name,numberOfHour,StartDate,endDate,Institution,URL,file,Notes) 
            values('$name','$number','$start','$end',' $Institution','$URL','$headerImagePath','$Notes')";
            $result=mysqli_query($con,$sql);
            if($result){
                // echo "data inserted successfully";
                header ('location:ViewCourses.php');
            }
            else{
                die(mysqli_error($con));
            }
        
        }
        
        
        ?>

         <div >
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
                <li class="color">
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
        <div class="space2">
        <form method="post"   action="" enctype="multipart/form-data"> 
            <table>
            <tr >
                <td> <p>Course Name:</p></td>
               <td class="padd"> <p><input type="text" name="Course-Name" /></p></td> <img src="../Images/course.png" height="570px" width="600px" align="right" class="CourseProfile">
                </tr>
            <tr>
                <td> <p>Number of Hours:</p></td>
               <td class="padd"> <p><input type="number" name="Number" / ></p></td>
                </tr>
            <tr>
            <td><p>Start Date:</p></td>
                <td class="padd"><p ><input type="date" name="Start-Date" class="date" /></p></td>
                </tr>
            <tr>
                <td> <p>End Date:</p></td>
                <td class="padd"><p><input type="date" name="End-Date" class="date"/></p></td>
                </tr>
            <tr>
                <td> <p>Institution:</p></td>
                <td class="padd"><p><input type="text" name="Institution" /></p></td>
                </tr>
            <tr>
                <td> <p>Attachment:</p></td>
                <td class="padd"><p><input type="radio" name="att1" value="file" />File &emsp;<input type="radio" name="att2" value="URL"/>URL</p></td>
                </tr>
            <tr>
                <td><p>URL:</p></td>  
                <td class="padd" ><p><input type="URL" name="URL" /></p></td>
                </tr>
            <tr>
                <td>  <p>File:</p></td>
                <td class="padd"><p><input type="file" name="file" class="file" /></p></td>
                </tr>
        
            <tr>
            <td ><p class="note">Notes:</p> </td>
                <td class="padd"><p><textarea name="Notes" rows="6" cols="23" ></textarea></p></td>
                </tr>
         
           </table>
        <input type="submit" name="Save" value="Save" class="save"/> &emsp;  <input type="reset" name="Reset" value="Reset" class="reset" />
        <!-- <a href="Course_1View.php?courseid='.$id.'" > -->
           
            
            </form>
           </div>
    </body>
</html>