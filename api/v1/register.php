<?php

require_once __DIR__ . "/../../config/_config.php";

// 检查用户信息是否存在
$check = $DB->prepare("
    SELECT *
    FROM user_info
    WHERE user_info.name = :name
");

$check->bindValue(':name',$data['user_name']);
if(!$check->execute()){
    throw new exception('errorinfo');
}else if($check->rowCount() > 0){
     echo json_encode([
        'code'=>401,
        'message'=>'This user information has existed'
     ]);
     return;
}

// 模拟生成user_jwt
$user_jwt = uniqid();

// 使用内置函数对密码进行加密

$hash_password = password_hash($data['user_password'],PASSWORD_DEFAULT);

$register = $DB->prepare("
    INSERT INTO user_info(name,password,user_jwt,added_by,added_time)
    VALUES(:name,:password,:user_jwt,:user,:now)
");

$register->bindvalue(':name', $data['user_name']);
$register->bindvalue(':password',$hash_password);
$register->bindvalue(':user_jwt',$user_jwt);
$register->bindvalue(':user', $data['user_name']);
$register->bindvalue(':now', date('Y-m-d H:i:s'));

if (!$register->execute()) {
	throw new exception('errorinfo');
}

$new_id = $DB->lastInsertId();

echo json_encode([
    'id'=>$new_id,
    'code'=>200,
    'user_jwt'=>$user_jwt,
    'rowCount'=>$register->rowCount(),
    'time'=>date('Y-m-d H:i:s'),
    'message'=>'success'
]);