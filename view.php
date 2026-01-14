<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance View</title>
    <style>
        #home
        {
            background-color:gray;
            background-size: cover;
            height: 600px;
            display: flex;
            justify-content: center;
        }
        
    </style>
</head>
<body>
<div id="home">
           <div style="background-color: rgba(0, 0, 0, 0.579);width:100%;display:flex;justify-content:center">
            <div style="width:500px;position:relative;top:200px;text-align:center;color:white;font-size:18px">
    <h1>Student Attendance View</h1>
    
    <label for="studentName">Select Student:</label>
    <select id="studentName">
        <option value="fathima">fathima kareem</option>
        <option value="aysha">aysha samad</option>
        <!-- Add more student options as needed -->
    </select>
    
    <label for="month">Select Month:</label>
    <input type="month" id="month">
    
    <button id="viewAttendance">View Attendance</button>
    
    <div id="attendanceTable"></div>

    <script>
        document.getElementById('viewAttendance').addEventListener('click', function() {
            var student = document.getElementById('studentName').value;
            var month = document.getElementById('month').value;
            
            
        });
    </script>
</body>
</html>

