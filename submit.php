<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submitted Data</title>

    <style>
        body {
            font-family: Arial;
            background: #e6e6e6;
            padding: 30px;
        }
        .box {
            width: 450px;
            background: white;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #555;
        }
        h2 {
            text-align: center;
        }
        .data {
            font-size: 18px;
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Registration Details</h2>

    <div class="data"><span class="label">Name:</span> <?php echo $_POST['name']; ?></div>
    <div class="data"><span class="label">Email:</span> <?php echo $_POST['email']; ?></div>
    <div class="data"><span class="label">Phone:</span> <?php echo $_POST['phone']; ?></div>
    <div class="data"><span class="label">Course:</span> <?php echo $_POST['course']; ?></div>
</div>

</body>
</html>