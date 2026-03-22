<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
</head>
<body>
    <h2>User Registration</h2>
    
    <form method="POST" action="">
        <div>
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>
        
        <div>
            <label>Password:</label>
            <input type="password" name="password" value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>">
        </div>
        
        <div>
            <label>Credit Card:</label>
            <input type="text" name="creditcard" value="<?php echo isset($_POST['creditcard']) ? htmlspecialchars($_POST['creditcard']) : ''; ?>">
            <small>Format: XXXX-XXXX-XXXX-XXXX (16 digits)</small>
        </div>
        
        <button type="submit" name="submit">Submit</button>
    </form>
    
    <?php
    if (isset($_POST['submit'])) {
        // 获取表单数据
        $name = trim($_POST['name']);
        $password = trim($_POST['password']);
        $creditcard = trim($_POST['creditcard']);
        
        // 初始化错误数组
        $errors = [];
        
        // 1. 检查非空
        if (empty($name)) {
            $errors[] = "Name cannot be empty.";
        }
        
        if (empty($password)) {
            $errors[] = "Password cannot be empty.";
        }
        
        if (empty($creditcard)) {
            $errors[] = "Credit card cannot be empty.";
        }
        
        // 2. 验证密码 (至少6个字符，不包含空格)
        if (!empty($password)) {
            if (strlen($password) < 6) {
                $errors[] = "Password must be at least 6 characters long.";
            }
            if (strpos($password, ' ') !== false) {
                $errors[] = "Password cannot contain spaces.";
            }
        }
        
        // 3. 验证信用卡格式
        if (!empty($creditcard)) {
            // 移除所有连字符
            $cleaned_cc = str_replace('-', '', $creditcard);
            
            // 检查是否只包含数字
            if (!ctype_digit($cleaned_cc)) {
                $errors[] = "Credit card must contain only numbers and hyphens.";
            }
            
            // 检查是否为16位数字
            if (strlen($cleaned_cc) != 16) {
                $errors[] = "Credit card must be 16 digits.";
            }
            
            // 检查原始格式是否为正确的XXXX-XXXX-XXXX-XXXX
            $pattern = '/^\d{4}-\d{4}-\d{4}-\d{4}$/';
            if (!preg_match($pattern, $creditcard)) {
                $errors[] = "Credit card format must be XXXX-XXXX-XXXX-XXXX.";
            }
        }
        
        // 显示结果
        echo "<div style='margin-top: 20px; padding: 10px; border: 1px solid #ccc;'>";
        
        if (empty($errors)) {
            // 验证成功
            echo "<h3 style='color: green;'>Successful.</h3>";
            echo "<p>";
            echo htmlspecialchars($name) . ", ";
            echo str_repeat("*", strlen($password)) . ", ";
            echo htmlspecialchars($creditcard);
            echo "</p>";
        } else {
            // 验证失败
            echo "<h3 style='color: red;'>Denied! Invalid data.</h3>";
            echo "<p>";
            echo htmlspecialchars($name) . ", ";
            echo str_repeat("*", strlen($password)) . ", ";
            echo htmlspecialchars($creditcard);
            echo "</p>";
            
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li style='color: red;'>$error</li>";
            }
            echo "</ul>";
        }
        
        echo "</div>";
    }
    ?>
</body>
</html>