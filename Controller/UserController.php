<?php
class UserController{
    function register(){
        include_once "./Views/user_register.php";
    }
    function submitRegister(){
        include_once "./Models/User.php";
        $userModel = new User();
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $rePassword = $_POST['rePassword'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $role = 'user';
        // Kiểm tra mật khẩu xác nhận
        if($password !== $rePassword){
            $_SESSION['info'] = "Mật khẩu xác nhận chưa đúng";
            header("location: ?ctrl=user&act=register");
            exit;
        }
        // Kiểm tra email trùng
        $user = $userModel->checkEmail($email);
        if($user){
            $_SESSION['info'] = "Email đã tồn tại, không thể đăng ký";
            header("location: ?ctrl=user&act=register");
            exit;
        }
        // Đăng ký tài khoản
        $password_md5 = md5($password);
        $result = $userModel->register($name, $email, $password_md5, $phone, $address, $role);
        if($result){
            $_SESSION['info'] = "Đăng ký thành công. Vui lòng đăng nhập.";
            header("location: ?ctrl=user&act=login");
            exit;
        }else{
            $_SESSION['info'] = "Có lỗi khi đăng ký. Vui lòng thử lại.";
            header("location: ?ctrl=user&act=register");
            exit;
        }
    }
    function login(){
        include_once "./Views/user_login.php";
    }
    function submitLogin(){
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        include_once "./Models/User.php";
        $userModel = new User();
        $user = $userModel->login($email, $password);
        if($user){
            $_SESSION['user'] = $user;
            $_SESSION['info'] = "Đăng nhập thành công";
            header("location: ?ctrl=page&act=home");
            exit;
        }else{
            $_SESSION['info'] = "Email hoặc mật khẩu không đúng";
            header("location: ?ctrl=user&act=login");
            exit;
        }
    }
    function logout(){
    unset($_SESSION['user']);
    session_destroy();
    $_SESSION['info'] = "Bạn đã đăng xuất thành công.";
    header("Location: ?ctrl=user&act=login");
    exit;
    }
    function forgotPassword(){
        include_once "./Views/user_forgot_password.php";
    }
    function resetPassword(){
        include_once "./Views/user_reset_password.php";
    }
}
        $rePassword=$_POST['rePassword'];
        //kiem tra mk trung
        if($password != $rePassword){
            $_SESSION['info'] = "Mat Khau Xac Nhan Chua Dung";
            header("location: ?ctrl=user&act=register");
            return;
        
        }