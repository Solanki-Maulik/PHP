<?php 

require 'wordobe.php';

if(isset($_POST['sub'])){
    $fsname=$_POST['fname'];
    $laname=$_POST['lname'];
    $dobs=$_POST['dob'];
    $radio=$_POST['radio'] ?? '';
    $phone=$_POST['phone'];
    $email=$_POST['email'];
    //hashing
    $hashpwd=password_hash($_POST['pwd'],PASSWORD_DEFAULT);
    
    $giturl=$_POST['giturl'];
    $role=$_POST['role'];
    $hobby=$_POST['hobbies'];


if(isset($_POST['hobbies'])){
    $hobby = implode(", ",$_POST['hobbies']);
}else{
    $hobby= "None";
}

$stmt=$conn->prepare("INSERT INTO forums(firstname,lastname,dob,gender,phone,email,passwords,github,roles,hobbies) VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssssss",$fsname,$laname,$dobs,$radio,$phone,$email,$hashpwd,$giturl,$role,$hobby);


if($stmt->execute()) {
    header("Location:login.php");
}else{
    echo $stmt->error;
}

}

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Maulik Solanki | HTML CSS Developer</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta charset="UTF-8">
        <link rel="stylesheet" href="registration.css">
       
        
    </head>
<body>
   
    <div class="page-content-intro">
        
        
       
        <div class="form" class="form">
        <form action="" method="POST">
            
            <h4>Registration Form</h4>
            
            <label for="fname" >Firstname: </label>
            <input type="text" id="fname" name="fname" required><br><br>
            <label for="username" >Lastname: </label>
            <input type="text" id="lname" name="lname" required><br><br>
            <label for="dob" >Date of Birth: </label>
            <input type="date" id="dob" name="dob" required><br><br>
            <label for="gender">Gender:</label> Male 
            <input type="radio" id="male-btn" name="radio" value="Male"> Female
            <input type="radio" id="female-btn" name="radio" value="Female"><br><br>
            <label for="phone" >Phone Number: </label>
            <input type="tel" id="phone" name="phone" pattern="[0-9]{10}"  maxlength="10" inputmode="tel" required><br><br>
            <label for="email" >Email: </label>
            <input type="email" id="email" name="email" required><br><br>
            <label for="email" >Set Password: </label>
            <input type="password" id="pwd" name="pwd" required><br><br>
            
            <label for="giturl">Github:</label>
            <input type="url" id="giturl" name="giturl" required><br><br>
            
            
            <label for="Roles">Role:</label>
            <select name="role">
                
                <option value="webdev">Website Developer</option>
                <option value="mbdev">Mobile Developer</option>
                <option value="softdev">Software Developer</option>
                <option value="netdev">.Net Developer</option>
            </select><br><br>

            <label for="hobby">Hobbies:</label><br><br>
            <label for="Music">Music:</label>
            <input type="checkbox" id="music" name="hobbies[]" value="Music">
            <label for="Gaming">Walking:</label>
            <input type="checkbox" id="walking" name="hobbies[]" value="Walk">
            <label for="Reading">Reading:</label>
            <input type="checkbox" id="reading" name="hobbies[]" value="Read"><br><br>

            <input type="submit" id="sub-btn" value="Submit" name="sub">
            <input type="reset" id="rt-btn" value="Reset">

            <div id="plots" style="width:100%;max-width:500px;"></div>



        </form>
       
        
       
    </div>

  
   

     





        


   
</body>
</html>