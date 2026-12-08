<?php
class UserController
{
    public function __construct(private PDO $pdo){}
    public function create(): void
    {
        require_admin();
        $errors=[];
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(!verify_csrf())$errors[]='Invalid security token.';
            $username=trim($_POST['username']??'');
            $email=trim($_POST['email']??'');
            $password=$_POST['password']??'';
            $role=$_POST['role']??'customer';
            if(!preg_match('/^[A-Za-z0-9_]{3,50}$/',$username))$errors[]='Username must be 3-50 letters, numbers, or underscores.';
            if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Valid email required.';
            if(strlen($password)<8)$errors[]='Password must be at least 8 characters.';
            if(!in_array($role,['customer','admin'],true))$errors[]='Invalid role.';
            if(!$errors){
                $check=$this->pdo->prepare('SELECT user_id FROM users WHERE username=? OR email=?');
                $check->execute([$username,$email]);
                if($check->fetch())$errors[]='Username or email already exists.';
                else{
                    $stmt=$this->pdo->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?)');
                    $stmt->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
                    flash('success','User created.');
                    redirect('users');
                }
            }
        }
        require __DIR__.'/../views/layout/header.php';
        require __DIR__.'/../views/users/form.php';
        require __DIR__.'/../views/layout/footer.php';
    }
    public function index(): void
    { require_admin();$users=$this->pdo->query('SELECT user_id,username,email,role,created_at FROM users ORDER BY user_id DESC')->fetchAll();require __DIR__.'/../views/layout/header.php';require __DIR__.'/../views/users/index.php';require __DIR__.'/../views/layout/footer.php';}
    public function edit(): void
    { require_admin();$id=filter_var($_GET['id']??0,FILTER_VALIDATE_INT);$stmt=$this->pdo->prepare('SELECT user_id,username,email,role FROM users WHERE user_id=?');$stmt->execute([$id]);$user=$stmt->fetch();if(!$user)redirect('users');$errors=[];if($_SERVER['REQUEST_METHOD']==='POST'){if(!verify_csrf())$errors[]='Invalid security token.';$username=trim($_POST['username']??'');$email=trim($_POST['email']??'');$role=$_POST['role']??'';if(!preg_match('/^[A-Za-z0-9_]{3,50}$/',$username)||!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($role,['customer','admin'],true))$errors[]='Valid user details required.';if(!$errors){$this->pdo->prepare('UPDATE users SET username=?,email=?,role=? WHERE user_id=?')->execute([$username,$email,$role,$id]);flash('success','User updated.');redirect('users');}}require __DIR__.'/../views/layout/header.php';require __DIR__.'/../views/users/form.php';require __DIR__.'/../views/layout/footer.php';}
    public function delete(): void
    { require_admin();if($_SERVER['REQUEST_METHOD']!=='POST'||!verify_csrf())redirect('users');$id=filter_var($_POST['id']??0,FILTER_VALIDATE_INT);if($id===(int)current_user()['user_id']){flash('error','You cannot delete your own account.');redirect('users');}try{$this->pdo->prepare('DELETE FROM users WHERE user_id=?')->execute([$id]);flash('success','User deleted.');}catch(PDOException $e){flash('error','User has linked rentals and cannot be deleted.');}redirect('users');}
}
