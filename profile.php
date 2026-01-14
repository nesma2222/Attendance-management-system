<?php include("nav.php");  ?>
<?php
$con = new mysqli("localhost", "root", "", "tester");
if (isset($_POST['login'])) {
    $email = $_POST['username'];
    $password = $_POST['password'];

    $sel = $con->query("SELECT * from register where email='$email' and mobile='$password' ");
    if ($sel->num_rows > 0) {
        while ($r = mysqli_fetch_array($sel)) {


?>

            <style>
                * {
                    margin: 0px;
                }

                #navbar {
                    width: 100%;
                    display: flex;
                    background-color: rgb(61, 61, 61);
                    color: white;
                    padding: 20px;
                }

                #nav1 {
                    width: 50%;
                    font-size: 25px;
                    padding-left: 50px;
                }

                #nav2 {
                    width: 50%;
                    display: flex;
                    justify-content: space-evenly;
                }

                .nav-link {
                    color: white;
                    text-decoration: none;
                    text-transform: capitalize;
                    font-weight: bold;
                    font-family: monospace;
                    font-size: 18px;
                }

                #home {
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

                .bt:hover {
                    background-color: gray;
                }

                .footer-links a:hover {
                    text-decoration: underline;
                }

                .a {
                    color: black;
                    border-radius: 10px;
                    padding: 5px;
                    background-color: #feffff;
                }
            </style>

            <div>
                <h1>
                    Name : <?php echo $r['name']; ?>
                </h1>
                <h3>
                    Email : <?php echo $r['email']; ?>
                </h3>
                <h4>
                    Mobile : <?php echo $r['mobile']; ?>
                </h4>
                <h4>
                    Gender : <?php echo $r['gender']; ?>
                </h4>


            </div>
            <!-- Home closed -->
<?php
        }
    } else {
        echo "this is wrong password";
    }
}




?>
<?php include("footer.php");  ?>