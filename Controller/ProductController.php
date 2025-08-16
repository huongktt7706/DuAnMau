<?php
class ProductController{
    function list($keyword='' , $sort='null' , $category_id='null'){
        include_once "./Models/Product.php";
        $productModel = new Product();
        $products = $productModel->getAll($keyword,$sort,$category_id);
        include_once "./Models/Category.php";
        $categoryModel= new Category();
        $categoryList=$categoryModel->getAll();
        include_once "./Views/product_list.php";
    }
    function detail($id){
        include_once "./Models/Product.php";
        $productModel = new Product();
        $product = $productModel->getById($id);
        print_r($product['name']);
        include_once "./Views/product_detail.php";
    }
    function search(){
        include_once "./Views/product_search.php";
    }
}
?>