<?php

require_once __DIR__ . "/../../config/_config.php";

// 核对账号密码是否正确
$check_password = $DB->prepare("
        SELECT *
        FROM user_info
        WHERE password = :password
        AND name = :name
    ");

$check_user->bindValue(':name', $data['account']);
$check_user->bindValue(':password', $data['password']);
if (!$check_password->execute()) {
    throw new exception('errorinfo');
} else if ($check_user->rowCount() < 0) {
    echo json_encode([
        'code' => 500,
        'message' => 'Your account or password was error'
    ]);
}

$new_id = $DB->lastInsertId();

echo json_encode([
    'id'=>$new_id,
    'code'=>200,
    'rowCount'=>$check_user->rowCount(),
    'time'=>date('Y-m-d H:i:s')
]);