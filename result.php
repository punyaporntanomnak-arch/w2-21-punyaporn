<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณ</title>

    <style>
        body{
            font-family: Arial;
            background-color: #f4f6f9;
        }

        .container{
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            text-align: center;
        }

        a{
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        a:hover{
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="container">

<?php
$student_name = $_POST["student_name"] ?? "";
$radius = $_POST["radius"] ?? 0;

// สูตรปริมาตรทรงกลม
$volume = (4/3) * pi() * pow($radius, 3);

echo "<h2>ผลการคำนวณ</h2>";
echo "<p>ชื่อนักศึกษา : $student_name</p>";
echo "<p>รัศมีทรงกลม : $radius</p>";
echo "<p><b>ปริมาตรทรงกลม : " . number_format($volume, 2) . "</b></p>";
?>

<a href="index.php">กลับหน้าแรก</a>

</div>

</body>
</html>