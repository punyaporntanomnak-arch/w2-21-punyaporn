<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>คำนวณปริมาตรทรงกลม</title>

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
        }

        h2{
            text-align: center;
        }

        label{
            display:block;
            margin-top: 10px;
            font-weight: bold;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button{
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover{
            background: #218838;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>คำนวณปริมาตรทรงกลม</h2>

    <form action="result.php" method="post">

        <label>ชื่อนักศึกษา</label>
        <input type="text" name="student_name" required>

        <label>รัศมีทรงกลม</label>
        <input type="number" name="radius" step="any" required>

        <button type="submit">คำนวณ</button>

    </form>

</div>

</body>
</html>