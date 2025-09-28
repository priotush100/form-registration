<?php
        $errors =[];
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $gender = $_POST['gender'];
            $country = $_POST['country'];
            if(empty($name)){
                $errors['name'] = "Name is required";
            }
            // if(strlen($name) <= 3){
            //     $errors['name'] = 'Length is must be upper 3 letter.';
            // }
            if(empty($email)){
                $errors['email'] = "Email is required";
            }
            // if(is_numeric($password)){
            //     $errors['password'] = 'Mobile number must be Number type. Not Others';
            // }
            if(empty($password)){
                $errors['password'] = "Password is required";
            }
            if(empty($gender)){
                $errors['gender'] = "Gender is required";
            }
            if(empty($country)){
                $errors['country'] = "Country is required";
            }
        }
    ?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="student-form">
        <h2>Create Account</h2>
        <form action="" method="post">
            <label for="name">Full Name</label><br>
            <input type="text" id="name" name="name" class="form-style"><br><br>

            <label for="email">Email Address</label><br>
            <input type="email" id="email" name="email" class="form-style"><br><br>

            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" class="form-style"><br><br>

            <label for="gender">Gender</label><br><br>
            <input type="radio" id="male" name="gender" value="Male">
            <label for="male">Male</label><br>

            <input type="radio" id="female" name="gender" value="Female">
            <label for="female">Female</label><br>

            <input type="radio" id="other" name="gender" value="Other">
            <label for="other">Other</label><br><br>

            <label for="country">Country</label><br>
            <select name="country" id="country" class="form-style">
                <option value="Bangladesh">Bangladesh</option>
                <option value="India">India</option>
                <option value="Pakistan">Pakistan</option>
                <option value="Canada">Canada</option>
                <option value="USA">USA</option>
                <option value="UK">UK</option>
                <option value="Germany">Germany</option>
            </select>



            <br><br><br><br>
            <input type="submit" value="Submit" class="form-btn">

        </form>

        <?php
            echo '<br><br>';

            if(!empty($name) && !empty($email) && !empty($password) && !empty($gender) && !empty($country)){
                echo 'Name: '. $name. '<br>';
                echo 'Email: '. $email. '<br>';
                echo'Password: '. $password. '<br>';
                echo'Gender: '. $gender. '<br>';
                echo'Country: '. $country. '<br>';
            }
        ?>
    </div>
</body>
</html>