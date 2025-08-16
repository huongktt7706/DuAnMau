<?php
// quan li cac trang k lq
class PageController{
    function home(){
        include_once "./Models/Product.php";
        $productModel = new Product();
        $productList =  $productModel->getNew();
        include_once "./Views/page_home.php";
    }
    function contact(){
        include_once"./Views/page_contact.php";
    }
    function about(){}
}

?>