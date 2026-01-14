<?php include("nav.php");  ?>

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
            background-image: url('./julian-hochgesang-psGV5KhidlY-unsplash.jpg');
            background-size: cover;
            height: 600px;
            display: flex;
            justify-content: center;
        }
        /* Reset default margin and padding for the footer */
footer {
  margin: 0;
  padding: 20px 0;
  background-color: #322929;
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
  color: #f6f3f3;
  text-decoration: none;
  font-size: 14px;
}

.footer-links a:hover {
  text-decoration: underline;
}
    </style>

        <!-- Home start -->
        <div id="home">
           <div style="background-color: rgba(0, 0, 0, 0.579);width:100%;display:flex;justify-content:center">
            <div style="width:500px;position:relative;top:200px;text-align:center;color:white;font-size:18px">
                <h1>CONTACT</h1><br><br><br><br>
                <h4>Head of department:Sandhya Rajesh</h4>
                <h4>Contact:1234567890</h4>
            </div>
           </div>
        </div>
        <!-- Home closed -->
        <?php include("footer.php");  ?>
