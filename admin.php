<?php
include('nav.php');
$con =new mysqli("localhost","root","","ams");
if(isset($_GET['login']))
{

    $username=$_GET['username'];
    $password=$_GET['password'];
    $photo=$_FILES['image']['name'];
    $temp=$_FILES['image']['tmp_name'];
    $image=time().$photo;
    move_uploaded_file($temp,"uploads/$image");
    $res=$con->query("INSERT into login ('username','password') values ('$username','$password')");
}

if(isset($_GET['update']))
{
    $update=$_GET['update'];
   
    $username=$_GET['username'];
    $password=$_GET['password'];
    $res=$con->query("UPDATE login set username='$username',password='$password' where username='$username'");
    if($res)
    {
        echo "updated";
    }
    else
    {
        echo mysqli_error($con);
    }
}
if(isset($_GET['delete']))
{
    $username=$_GET['delete'];
   
    $res=$con->query("DELETE from login where username='$username'");
}

?>
<style>
    table , td{
        border:1px solid red;
        border-collapse:collapse;

    }
    td{
        padding:20px;
    }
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
            background-image: url('./philip-strong-iOBTE2xsYko-unsplash.jpg');
            background-size: cover;
            height: 600px;
            display: flex;
            justify-content: center;
        }
</style>
<form action="" method="post" enctype='multipart/form-data'>
<input type="text" username="username" placeholder="username" required>
<input type="text" password="password" placeholder="password" required>
<input type="file" name="image" >

<button type="submit" name="login">ADD student</button>

</form>
<br>
<br>
<form action="" method="post">
<input type="text" name="username" placeholder="username" required>
<button type="submit" name="search">Search</button>
</form>
<br>
<br>
<table>
    <tr>
        <td></td>
        <td>username</td>
        <td>password</td>
    </tr>
    <?php
    if(isset($_GET['search']))
    {
        $boat_number=$_GET['username'];
        $sel=$con->query("SELECT * FROM login where username='$username'");
    
    
    }
    else{

        $sel=$con->query("SELECT * FROM login");
    }
if($sel->num_rows>0)
{
    while($r=mysqli_fetch_array($sel))
    {
        $username=$r['username'];
        $password=$r['password'];
        $image=$r['photo'];

      echo "  <tr>
      
      <td><img src='uploads/$image' style='width:10rem;'></td>
        <td><form action=''  method='post'>$username</td>
        <td><input type='text' password='password' value='$password' required></td>
        <td><button name='update' type='submit' value='$username'>update</button> </form></td>
        <td><form action=''  method='post'><button name='delete' type='submit' value='$username'>Delete</button> </form></td>
    </tr> ";

    }

}
else
{
    echo "no datas available";
}

   
    ?>
</table>