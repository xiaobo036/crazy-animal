<?php

require_once __DIR__ . "/../../config/_config.php";

// 检查账号是否注册
$check_user = $DB->prepare("
    SELECT *
    FROM user_info
    WHERE name = :name
");
$check_user->bindValue(':name', $data['account']);

if (!$check_user->execute()) {
    throw new exception('errorinfo');
} else if ($check_user->rowCount() == 0) {
    echo json_encode([
        'code' => 401,
        'message' => 'Your account has not register'
    ]);
}