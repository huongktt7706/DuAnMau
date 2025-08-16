<?php
session_start();
include_once "./Views/layout_header.php";
if(isset($_GET['ctrl']) && isset($_GET['act'])){
    $ctrlName = ucfirst($_GET['ctrl']).'Controller';
    include_once "./Controller/$ctrlName.php";
    if(class_exists($ctrlName)){
        $ctrl = new $ctrlName();
        $act = $_GET['act'];
        $args = array_splice($_GET,2,count($_GET) - 2);
        if(method_exists($ctrl, $act)){
            $ctrl->$act(...$args);
        }else{
            echo "<h2>Không tìm thấy action $act trong controller $ctrlName</h2>";
        }
    }else{
        echo "<h2>Không tìm thấy controller $ctrlName</h2>";
    }
}else{
    include_once "./Controller/PageController.php";
    $ctrl = new PageController();
    $ctrl->home();
}
include_once "./Views/layout_footer.php";
