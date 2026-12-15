<head>
<meta charset=utf-8>
</head>
<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "kkk";

// 创建连接
$conn = mysqli_connect($servername, $username, $password);
$conn2 = mysqli_connect($servername, $username, $password, $dbname);

// 检测连接
if (!$conn) {
    die("连接失败: " . mysqli_connect_error());
}else{
    // echo "数据连接成功</br>";
    if(mysqli_connect($servername, $username, $password, $dbname)){
    // // echo "数据库表已经存在";
    // $conn2 = mysqli_connect($servername, $username, $password, $dbname);
    }else{
    echo "开始自动创建数据库</br>";
    $sql = "create DATABASE ".$dbname;
    mysqli_query($conn, $sql);
    echo "数据库创建成功</br>";
    $createtbl="CREATE TABLE IF NOT EXISTS `kkk_tbl`(
        `id` INT UNSIGNED AUTO_INCREMENT,
        `user` VARCHAR(10) NOT NULL,
        `pass` VARCHAR(10) NOT NULL,
        `phone` VARCHAR(11) NOT NULL,
        `file` VARCHAR(30) ,
        PRIMARY KEY ( `id` )
     )ENGINE=InnoDB DEFAULT CHARSET=utf8;";
     $conn2 = mysqli_connect($servername, $username, $password, $dbname);
     mysqli_query($conn2, $createtbl);
     echo "数据表创建成功</br>";
    }
}

// mysqli_close($conn);
?>