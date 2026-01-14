
<?php
$con = new mysqli("localhost","root","","tester");
if(isset($_POST['register']))
{
  $name=$_POST['fullname'];
  $email=$_POST['email_address'];
  $mobile=$_POST['mobile'];
  $gender=$_POST['gender'];
  $res = $con->query("INSERT INTO `register`(`name`, `email`, `mobile`, `gender`) VALUES ('$name','$email','$mobile','$gender')");

}




$sel=$con->query("select * from register where email='farezan@gmail.com'");
if($sel->num_rows>0)
{
  while($r=mysqli_fetch_array($sel))
  {
    echo "Name: ".$r["name"]."<br>";
    echo "email: ".$r["email"]."<br>";
    echo "mobile: ".$r["mobile"]."<br>";
    echo "gender: ".$r["gender"]."<br>";
    echo " +++++++++++++++++++++++++++++++++++++++++++++++";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register</title>
        <style>
        *{
            margin: 0px;
        }
        #navbar
        {
            width: 100%;
            display: flex;
            background-color: rgb(61, 61, 61);
            color: white;
            padding: 20px;
        }
        #nav1{
width: 50%;
font-size: 25px;
padding-left: 50px;
        }
        #nav2{
            width: 50%;
            display: flex;
            justify-content: space-evenly;
        }
        .nav-link
        {
            color:white;
            text-decoration: none;
            text-transform: capitalize;
            font-weight: bold;
            font-family: monospace;
            font-size: 18px;
        }

        #home
        {
            background-image: url('./patrick-tomasso-QMDap1TAu0g-unsplash.jpg');
            background-size: cover;
            height: 600px;
            display: flex;
            justify-content: center;
        }
        /* Reset default margin and padding for the footer */
footer {
  margin: 0;
  padding: 20px 0;
  background-color: #aea8a8;
  text-align: center;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
}

/* Style the footer text */
p {
  font-size: 14px;
}

/* Style the footer links */
.footer-links {
  list-style: none;
  padding: 0;
  margin-top: 10px;
}

.footer-links li {
  display: inline-block;
  margin-right: 20px;
}

.footer-links li:last-child {
  margin-right: 0;
}

.footer-links a {
  color: #333;
  text-decoration: none;
  font-size: 14px;
}
.bt:hover{
  background-color: gray;
}

.footer-links a:hover {
  text-decoration: underline;
}
.a{
color: black;
border-radius: 10px;
padding: 5px;
background-color: #feffff;
}
    </style>
    </head>
    <body>
        <!-- Navbar opening -->
        <div id="navbar">
            <div id="nav1">REGISTER</div>
            <div id="nav2">
                <a class="nav-link" href="index.html">home</a>
                <a class="nav-link" href="about.html">about</a>
                <a class="nav-link" href="contact.html">contact</a>
                <a class="nav-link" href="register.html">Register</a>
                <a class="nav-link" href="login.html">login</a>
            </div>
        </div>
        <!-- Navbar closed -->
        <!-- Home start -->
        <div id="home">
           <div style="background-color: rgba(0, 0, 0, 0.579);width:100%;display:flex;justify-content:center">
            <div style="width:500px;position:relative;top:200px;text-align:center;color:white;font-size:18px">
                <h1>REGISTER</h1> <br>
                <form action="" method="post">
                    NAME  <input type="text" name="fullname" required class="a" placeholder="Full name">  <br><br>
                    EMAIL  <input type="email" name="email_address" required class="a" placeholder="email id"> <br><br>
                    PHONE  <input type="number" name="mobile" required class="a" placeholder="phone no"> <br><br>
                    GENDER <br>
                    male <input type="radio" name="gender" value="male">
                    female <input type="radio" name="gender" value="female">
                    <br><br>
                    <button name="register" type="submit" class="bt">
                        Submit
                    </button>
                 </form>
            </div>
           </div>
        </div>
        <!-- Home closed -->
        <div>
            <footer>
                <div class="container">
                  <p>REGISTER &copy; 2023</p>
                  <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                  </ul>
                </div>
              </footer>
        </div>

    </body>
</html>
