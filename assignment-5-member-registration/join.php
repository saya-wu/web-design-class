<?php
header('Content-Type: text/html; charset=utf-8');

$filename = 'users.txt';

$userid = trim($_POST['userid'] ?? '');
$password = $_POST['password'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$gender = $_POST['gender'] ?? '';
$city = $_POST['city'] ?? '';
$interests = isset($_POST['interests']) ? implode('|', $_POST['interests']) : '';

if (empty($userid) || empty($password) || empty($username) || empty($email) || empty($gender) || empty($city)) {
    die('錯誤：所有必填欄位都必須填寫！<br><a href="join.html">返回</a>');
}

$userExists = false;
if (file_exists($filename)) {
    $file = fopen($filename, 'r');
    while (($line = fgets($file)) !== false) {
        $data = str_getcsv($line);
        if (!empty($data[0]) && $data[0] === $userid) {
            $userExists = true;
            break;
        }
    }
    fclose($file);
}

if ($userExists) {
    echo '<!DOCTYPE html>
    <html lang="zh-TW">
    <head>
        <meta charset="UTF-8">
        <title>註冊失敗</title>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                max-width: 600px; 
                margin: 50px auto; 
                padding: 20px; 
                background-image: url(\'background.jpg\');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
                min-height: 100vh;
            }
            .error { 
                background-color: rgba(255, 255, 255, 0.95); 
                border: 3px solid #A4A583; 
                padding: 30px; 
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                backdrop-filter: blur(10px);
            }
            .error h2 { 
                color: #8E9775; 
                margin-top: 0;
            }
            .error p {
                color: #555;
                line-height: 1.6;
            }
            a { 
                display: inline-block; 
                margin-top: 15px; 
                padding: 12px 25px; 
                background-color: #8E9775; 
                color: white; 
                text-decoration: none; 
                border-radius: 4px;
                font-weight: bold;
                transition: all 0.3s;
            }
            a:hover { 
                background-color: #7A8464;
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            }
        </style>
    </head>
    <body>
        <div class="error">
            <h2>⚠ 註冊失敗</h2>
            <p>User ID "<strong>' . htmlspecialchars($userid) . '</strong>" 已被使用，請使用不同的 ID。</p>
            <a href="join.html">返回註冊頁面</a>
        </div>
    </body>
    </html>';
    exit;
}

$newUser = [$userid, $password, $username, $email, $gender, $city, $interests];
$file = fopen($filename, 'a');
fputcsv($file, $newUser);
fclose($file);
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>註冊成功</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-image: url('background.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        .success-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-top: 4px solid #8E9775;
            backdrop-filter: blur(10px);
        }
        h2 {
            color: #8E9775;
            text-align: center;
            margin-bottom: 10px;
        }
        .success-message {
            text-align: center;
            color: #A4A583;
            margin-bottom: 25px;
            font-size: 16px;
        }
        .info-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .info-table th {
            background-color: #8E9775;
            color: white;
            padding: 12px;
            text-align: left;
            width: 30%;
            font-weight: bold;
        }
        .info-table td {
            padding: 12px;
            border-bottom: 1px solid #C7C8A8;
            color: #555;
            background-color: rgba(255, 255, 255, 0.7);
        }
        .info-table tr:last-child td {
            border-bottom: none;
        }
        .info-table tr:nth-child(even) td {
            background-color: rgba(234, 231, 220, 0.5);
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background-color: #8E9775;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .back-link:hover {
            background-color: #7A8464;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <h2>✓ 註冊成功！</h2>
        <p class="success-message">您的會員資料已成功建立</p>

        <table class="info-table">
            <tr>
                <th>User ID</th>
                <td><?php echo htmlspecialchars($userid); ?></td>
            </tr>
            <tr>
                <th>姓名</th>
                <td><?php echo htmlspecialchars($username); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <th>性別</th>
                <td><?php echo htmlspecialchars($gender); ?></td>
            </tr>
            <tr>
                <th>居住城市</th>
                <td><?php echo htmlspecialchars($city); ?></td>
            </tr>
            <tr>
                <th>興趣</th>
                <td><?php echo !empty($interests) ? htmlspecialchars(str_replace('|', ', ', $interests)) : '無'; ?></td>
            </tr>
        </table>

        <a href="join.html" class="back-link">返回註冊頁面</a>
    </div>
</body>
</html>
