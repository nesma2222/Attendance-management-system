<?php include("nav.php"); ?>
<?php
$con = new mysqli("localhost","root","","ams");
if(isset($_POST['login']))
{
  $username=$_POST['username'];
  $user=$_POST['user'];
  $password=$_POST['password'];
  if($user=="admin")
  {
    $res=$con->query("SELECT * from admin  where user_id ='$username' and password='$password'");
    if($res->num_rows>0)
    {
      while($r=mysqli_fetch_array($res))
      {
        $username=$r['user_id'];
        $password=$r['password'];
        header("location:main.php");
      }
    }
    else{
      echo"No record found";
    }
  }
  else
  if($user=="teacher")
  {
    $res=$con->query("SELECT * from teacher  where user_id ='$username' and password='$password'");
    if($res->num_rows>0)
    {
      while($r=mysqli_fetch_array($res))
      {
        $username=$r['user_id'];
        $password=$r['password'];
        header("location:add.php");
      }
    }
    else{
      echo"No record found";
    }
  }
  else
  if($user=="student")
  {
    $res=$con->query("SELECT * from student  where reg_no ='$username' and password='$password'");
    if($res->num_rows>0)
    {
      while($r=mysqli_fetch_array($res))
      {
        $username=$r['reg_no'];
        $password=$r['password'];
        header("location:view.php");
      }
    }
    else{
      echo"No record found";
    }
  }

}
?>  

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
            background-image: url('./joanna-kosinska-1_CMoFsPfso-unsplash.jpg');
            background-size: cover;
            height: 600px;
            display: flex;
            justify-content: center;
        }
        /* Reset default margin and padding for the footer */
footer {
  margin: 0;
  padding: 20px 0;
  background-color: #f9f9f3;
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
  color: #0c0e03;
  text-decoration: none;
  font-size: 14px;
}

.footer-links a:hover {
  text-decoration: underline;
}
    </style>
    </head>

        <!-- Home start -->
        <div id="home">
           <div style="background-color: rgba(0, 0, 0, 0.579);width:100%;display:flex;justify-content:center">
            <div style="width:500px;position:relative;top:200px;text-align:center;color:white;font-size:18px">
                <h1>LOGIN</h1> <br>
                <label for="login"></label>
    
                <form action="" method="post">
                <select id="login" name="user" >
        <option value="admin">admin</option>
        <option value="teacher">teacher</option>
        <option value="student">student</option>
        </select><br><br>
                USERNAME <input type="text" name="username" required placeholder="Username"><br> <br>
                PASSWORD <input type="password" name="password" required placeholder="password" ><br> <br>
                    <button name="login"  type="submit" class="bt">
                        Submit
                    </button>
                 </form>
            </div>
           </div>
        </div>
        <!-- Home closed -->
        <?php include("footer.php");  ?>

 