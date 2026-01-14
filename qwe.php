<?php

$con = new mysqli("localhost","root","","ams");
if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];
    $res=$con->query("INSERT into login values ('$username','$password')");
}
if(isset($_GET['update']))
{
    $update=$_GET['update'];
   
    $username=$_GET['username'];
    $password=$_GET['password'];
    $res=$con->query("update login set username='$username',password='$password',where username ='$update'");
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
    $rollno=$_GET['delete'];
   
    $res=$con->query("delete from login where ro='$username'");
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
</style>
<form action="" method="get">
<input type="text" username="username" placeholder="username" required>
<input type="text" password="password" placeholder="password" required>

<button type="submit" name="login">LOGIN</button>

</form>
<br>
<br>
<form action="" method="get">
<input type="text" username="username" placeholder="username" required>
<button type="submit" name="search">Search</button>
</form>
<br>
<br>
<table>
    <tr>
        <td>username</td>
        <td>password</td>
    </tr>
    <?php
    if(isset($_POST['search']))
    {
        $username=$_POST['username'];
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

      echo "  <tr>
        <td><form action=''  method='post'>$username</td>
        <td><input type='text' name='name' value='$password' required></td>
        <td><button name='update' type='submit' value='$username'>update</button> </form></td>
        <td><form action=''  method='get'><button name='delete' type='submit' value='$username'>Delete</button> </form></td>
    </tr> ";

    }

}
else
{
    echo "no datas available";
}

   
    ?>
</table>


