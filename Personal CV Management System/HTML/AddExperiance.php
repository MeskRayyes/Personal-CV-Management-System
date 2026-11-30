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
    </head>
    <body>
    <?php
        include 'connect.php';
        $sql="create table ExperianceInfo(
            ID int (5) unsigned auto_increment primary key,
            category text not null,
            title text not null,
            Startmonth text not null,
            endmonth text not null,
            Institution text not null,
            Description text not null)
            ;commit;";
        // if(mysqli_query($con,$sql)){
        //     echo "table created successfully";
        // }

        if($_SERVER["REQUEST_METHOD"]=="POST"){
        // if (isset($_POST['SaveE'])) {
            $category=$_POST['experianceCategory'];
            $title=$_POST['Add-Number-of-Hours'];
            $start=$_POST['Add-Start-Date'];
            $end=$_POST['Add-End-Date'];
            $Institution=$_POST['Add-Institution'];
            $Description=$_POST['Add-Notes'];
            $sql="insert into `ExperianceInfo` (category,title,Startmonth,endmonth,Institution,Description) 
            values('$category','$title','$start','$end','$Institution',' $Description')";
            $result=mysqli_query($con,$sql);
            if($result){
                // echo "data inserted successfully";
                header ('location:ViewExperience.php');
            }
            else{
                die(mysqli_error($con));
            }
          }
        // // }
        
        ?>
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
                <li class="color">
                    <a href="AddExperiance.php">Add experiance</a>
                </li>
                   <li>
                    <img src="../Images/Azhar_WHITE_LOGO .png" width="40px" height="40px" class="icon">
                </li>
            </ul>
        </div>
        <div class="space2">
        <form  method="post">
            <table>
            
                <tr>
                    <td> <p>Experiance category:</p></td> 
                    <td class="padd"><p ><select name="experianceCategory" class="Select" >
                        <?php 
                        $sql="select name from `CourseInfo` ";
                        $result=mysqli_query($con,$sql);
                        if($result){
                            while ($row=mysqli_fetch_assoc($result)) {
                               
                                $name=$row['name'];
                                echo'<option>'.$name.'</option>';
                            }
                           
                        }
                        ?>
                        
                        <!-- <option value="job">job</option> -->
                        <!-- <option value="selfStudy">Self-Study</option> -->
                        </select></p></td><div ><img src="../Images/experience.png" align="right" height="431px" width="431px" class="experianceProfile"></div>
                    </tr>
                <tr>
                    <td><p>Experiance Title:</p></td> 
                    <td class="padd"><p><input type="text" name="Add-Number-of-Hours"/></p></td>
                    </tr>
                <tr>
                    <td> <p>Start Month:</p></td>
                    <td class="padd"><p><input type="month" name="Add-Start-Date" class="date"/></p></td>
                    </tr>
                <tr>
                    <td><p>End Month:</p></td>
                    <td class="padd"><p><input type="month" name="Add-End-Date" class="date"/></p></td>
                    </tr>
                <tr>
                    <td><p>Institution:</p></td> 
                    <td class="padd"><p><input type="text" name="Add-Institution" /></p></td>
                    </tr>
                <td><p class="note">Description:</p> </td>
                <td><p class="padd"><textarea name="Add-Notes" rows="7" cols="50"></textarea></p></td>
           </table>
        <input type="submit" name="SaveE" value="Save" class="save" /> &emsp;  <input type="reset" name="ResetE" value="Reset" class="reset" />
        
            </form>
        </div>
    </body>
</html>