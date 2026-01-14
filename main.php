<!DOCTYPE html>
<html>
<head>
    <title>Attendance Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }
        header {
            background-color: #35424a;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        nav {
            background-color: #35424a;
        }
        nav ul {
            list-style-type: none;
            padding: 0;
            text-align: center;
        }
        nav li {
            display: inline;
            margin-right: 20px;
        }
        nav a {
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <h1>Attendance Management System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view_attendance.php">View Attendance</a></li>
            <li><a href="add.php">Add Attendance</a></li>
            <li><a href="generate_report.php">Generate Report</a></li>
        </ul>
    </nav>
    <div class="container">
        <h2>Welcome to the Attendance Management System</h2>
        <p>This system allows you to manage and track attendance for students.</p>
    </div>
</body>
</html>
