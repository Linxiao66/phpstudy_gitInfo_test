<head>
<meta charset="utf-8">
</head>

<?php
include("conn.php");

$name=$_POST['name'];
$password1=$_POST['password1'];
$password2=$_POST['password2'];
$shouji=$_POST['shouji'];
$tupian=$_FILES['tupian'];
$tupianname=$_FILES['tupian']['name'];

// echo $name,$password1,$password2,$shouji,$tupian;
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($name) || 
    empty($password1) ||
    empty($password2) ||
    empty($shouji)){
        $ERR="账号密码、手机号码不能为空";
 //密码长度8位,密码两次输入一致
//密码验证
//手机11位
//文件上传jpg
    }elseif(strlen($password1)<8){
        $ERR="密码长度不足八位";
    }elseif($password1!=$password2){
        $ERR="两次输入密码不一致";
    }elseif(strlen($shouji)!="11"){
        $ERR="手机号码格式有问题";
    }else{
        // echo $_FILES["tupian"]["name"];
        if (file_exists("tupian/" . $_FILES["tupian"]["name"])){
            echo $_FILES["tupian"]["name"] . " 文件已经存在。 ";
        }else{
            // 如果 upload 目录不存在该文件则将文件上传到 upload 目录下
            move_uploaded_file($_FILES["tupian"]["tmp_name"], "tupian/" . $_FILES["tupian"]["name"]);
            // echo "文件存储在: " . "tupian/" . $_FILES["tupian"]["name"];
        }
        $sqlinsert="insert into kkk_tbl(user,pass,phone,file) 
            value('$name','$password1','$shouji','$tupianname');";
        var_dump($conn2);
        if(mysqli_query($conn2, $sqlinsert)){
            $ERR="注册成功</br>";
        }else{
            $ERR="注册失败</br>";
        }; 
    }
}


?>
<form action="" method="post" enctype="multipart/form-data" > 
名字：
<input type="text" name="name" > <br> 
密码：
<input type="password" name="password1" ><br> 
重新输入密码：
<input type="password" name="password2" ><br> 
请输入手机号码：
<input type="passwrd" name="shouji" ><br> 
上传头像：
<input type="file" name="tupian" ><br> 
<input type="submit" value="提交">

</form>
<?php
 echo $ERR;
 echo "你注册的用户为：".$name."</br>";
 echo "你注册的手机号码：".$shouji."</br>";
         
?>

<img src="<?php echo "tupian/".$_FILES["tupian"]["name"]; ?>">



