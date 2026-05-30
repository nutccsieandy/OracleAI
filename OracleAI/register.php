<?php require_once __DIR__.'/includes/layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 if(!$name||!$email||!$pass){ flash('error','請完整填寫資料。'); }
 else{ try{ $stmt=$pdo->prepare('INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,"user","active")'); $stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); flash('success','註冊成功，請登入。'); header('Location: login.php'); exit; }catch(Exception $e){ flash('error','註冊失敗，Email 可能已存在。'); }}
}
render_header('註冊'); ?>
<main class="container"><form class="form-card" method="post"><h2>建立帳號</h2><label>姓名</label><input name="name"><label>Email</label><input name="email" type="email"><label>密碼</label><input name="password" type="password"><p><button>註冊</button></p></form></main><?php render_footer(); ?>
