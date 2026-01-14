<!DOCTYPE html>
<html>
<head>
    <title>Attendance add</title>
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
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h1>Attendance</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Fathima kareem</td>
                <td>
                        <label><input type="radio" name="attendance[1]" value="Present"> Present</label>
                        <label><input type="radio" name="attendance[1]" value="Absent"> Absent</label>
                    </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Aysha samad</td>
                <td>
                        <label><input type="radio" name="attendance[2]" value="Present"> Present</label>
                        <label><input type="radio" name="attendance[2]" value="Absent"> Absent</label>
                    </td>
            </tr>
            <!-- Repeat rows as needed, or use PHP to generate dynamic rows -->
        </table>
    </div>
</body>
</html>
