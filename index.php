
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
            background-image: url('./denny-muller-jLjfAWwHdB8-unsplash.jpg');
            background-size: cover;
            height: 600px;
            display: flex;
            justify-content: center;
        }
        /* Reset default margin and padding for the footer */
        footer {
  margin: 0;
  padding: 20px 0;
  background-color: #f5caa9;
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
  margin-bottom: 10px;
}

.footer-links li {
  display: inline-block;
  margin: 20px;
}

.footer-links li:last-child {
  margin: 0;
}

.footer-links a {
  color: #333;
  text-decoration: none;
  font-size: 14px;
}

.footer-links a:hover {
  text-decoration: underline;
}
    </style>
<?php include("nav.php");  ?>
        <!-- Home start -->
        <div id="home">
           <div style="background-color: rgba(0, 0, 0, 0.579);width:100%;display:flex;justify-content:center">
            <div style="width:500px;position:relative;top:200px;text-align:center;color:white;font-size:18px">
                <h1>STUDENTS ATTENDENCE REGISTER</h1>
           </div>
        </div>
        </div>
        <!-- Home closed -->
<?php include("footer.php");  ?>
      
        