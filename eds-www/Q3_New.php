<html>
<head>
    <title>Grades</title>
    <style>
        label {
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
            color: white;
            min-width: 100px;
            display: inline-block;
            margin: 5px;
            border:  blue 2px solid;
            background-color: cornflowerblue;
            border-radius: 2px;
        }
        input {
            border:  blue 2px solid;
            background-color: cornflowerblue;
            border-radius: 2px;
        }
        input[type='submit'] {
            margin-left: 220px;
            border:  blue 2px solid;
            background-color: cornflowerblue;
            border-radius: 5px;
            color: white;
            padding: 5px;

        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="error">
        <?php echo (isset($_GET['error']) ? $_GET['error'] : "") ?>
    </div>
    <form method="POST" action="">
        <fieldset>
            <label>Name</label>
            <input type="text" name="name"></br> 

            <label>Password</label>
            <input type="text" name="pw">   </br>

            <label>ID number</label> 
            <input type="text" name="IDnumber">   </br> 

            <button type="submit" name="submit">Submit</button>
        </fieldset>
    </form>

    <?php

    if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $pwd =  trim($_POST['pw']);
    $idNumber =  trim($_POST['IDnumber']);

    $successful = true;
    if(empty($name) || empty($pwd) || empty($idNumber) ) {
        $successful = false;
    }

    $nameNumCheck = preg_match('/[0-9]/i', $name);
    if($nameNumCheck) {
        $successful = false;
    }
    $isNumAndAlphaPassword = preg_match('/[A-Za-z_]/', $pwd) && preg_match('/[0-9]/', $pwd);
    if(!$isNumAndAlphaPassword || strlen($pwd) < 10) {
        $successful = false;
    }

    $isIdIsHypened =  preg_match("/^.*([0-9]{3})-([0-9]{3})-([0-9]{3})-([0-9]{3})$/", $idNumber);
    // var_dump($isIdIsHypened);
    $isIdJustNumber =  preg_match("/^.*([0-9]{3})([0-9]{3})([0-9]{3})([0-9]{3})$/", $idNumber);
    // var_dump($isIdJustNumber);
    $isIdisSpaced =  preg_match("/^.*([0-9]{3}) ([0-9]{3}) ([0-9]{3}) ([0-9]{3})$/", $idNumber);
    // var_dump($isIdisSpaced);

    if($isIdIsHypened || $isIdJustNumber || $isIdisSpaced) {
        $successful = true;
    } else {
        $successful = false;
    }

    echo "<div style='margin-top: 20px; padding: 10px; border: 1px solid #ccc;'>";
        
    if ($successful) {

        echo "<h3 style='color: green;'>Successful.</h3>";
        echo "<p>";
        echo htmlspecialchars($name) . ", ";
        echo str_repeat("*", strlen($pwd)) . ", ";
        echo htmlspecialchars($idNumber);
        echo "</p>";
    } else {

        echo "<h3 style='color: red;'>Denied! Invalid data.</h3>";
        echo "<p>";
        echo htmlspecialchars($name) . ", ";
        echo str_repeat("*", strlen($pwd)) . ", ";
        echo htmlspecialchars($idNumber);
        echo "</p>";
    }
        
    echo "</div>";
    }

    ?>
</body>
</html>