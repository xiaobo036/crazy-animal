<?php

/** Configuration of the database **/
$cfg['db_user'] = 'root';
$cfg['db_password'] = 'Matrixva11+';
$cfg['db_host'] = 'localhost';
$cfg['db_port'] = '3306';
$cfg['db_name'] = 'xiaobo036';

try {
    $DB = new PDO("mysql:host=" . $cfg['db_host'] . ";dbname=" . $cfg['db_name'], $cfg["db_user"], $cfg['db_password']);
} catch (PDOException $e) {
    echo '<div class="alert alert-info" role="alert" style="margin-top: 10px;">To change the configuration above, please check the file <strong>eamic/config/config.inc.php</strong> and then refresh that page</div>';
    echo '<div class="alert alert-danger" role="alert">Error L253: '.$e->getMessage().' '.$e->getCode().'</div>';
    die();
}


// 用于请求参数处理
$data = [];

$data = $_REQUEST;