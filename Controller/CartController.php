<?php
class CartController{
    function list(){
        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }
        $cart= $_SESSION['cart'];
        include_once "./Models/Product.php";
        $productModel= new Product();
        $totalMoney= 0;
        foreach($cart as &$item){
           $info =  $productModel->getById($item['id']);
           $item['name']= $info['name'];
           $item['price']= $info['price'];
           $item['sale_price']= $info['sale_price'];
           $item['total'] = $item['quantity'] * (isset($item['sale_price'])? $item['sale_price'] : $item['price']);
           $totalMoney += $item['total'];
        }
        $_SESSION['cart'] = $cart;
        $_SESSION['total_money'] = $totalMoney;

        include_once "./Views/cart_list.php";
    }
    function checkout(){
        $cart= $_SESSION['cart'];
        $totalMoney= $_SESSION['total_money'];
        include_once "./Views/cart_checkout.php";
    }
    function payment(){
        $user_id = isset($_SESSION['user']) ? $_SESSION['user']['id'] : null;
        $user_name = $_POST['user_name'] ?? '';
        $user_address = $_POST['user_address'] ?? '';
        $user_phone = $_POST['user_phone'] ?? '';
        $totalMoney = $_SESSION['total_money'] ?? 0;
        $payment_method = $_POST['payment_method'] ?? 'CoD';
        $note = $_POST['note'] ?? '';
        include_once "./Models/Order.php";
        $orderModel = new Order();
        // Lưu đơn hàng vào database
        $order_id = $orderModel->create($user_id, $user_name, $user_address, $user_phone, $totalMoney, $payment_method, $note);
        $cart = $_SESSION['cart'];
        // Lưu chi tiết đơn hàng
        foreach($cart as $item){
            $price = isset($item['sale_price']) && $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
            $orderModel->insertItem($order_id, $item['id'], $item['quantity'], $price);
        }
        $_SESSION['info'] = "Đơn hàng của bạn đã được ghi nhận! Mã đơn hàng: #" . $order_id;
        unset($_SESSION['cart']);
        header("Location: ?ctrl=cart&act=done");

    }
    function done(){
        include_once "./Views/cart_done.php";
    }
    function add($id){
        if (!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }
        $inCart=false;
        foreach($_SESSION['cart'] as &$item){
            if($item['id']==$id){
                $item['quantity']++;
                $inCart=true;
                break;
            }
        }
        if(!$inCart){
            array_push($_SESSION['cart'],[
                "id"=>$id,
                "quantity"=> 1,

            ]);
        }
        $_SESSION['info'] = "Da Them San Pham Vao Gio Hang";
        header("Location: ?ctrl=product&act=detail&id=$id");
    }
    function decrease ($id){
        foreach($_SESSION['cart'] as &$item){
            if($item['id']== $id){
                $item['quantity'] --;
                $item['quantity'] = max(1,$item['quantity']);
                break;

            }
        }
        header ('location: ?ctrl=cart&act=list');

    }
    function increase ($id){
        foreach($_SESSION['cart'] as &$item){
            if($item['id']== $id){
                $item['quantity']++;
                break;
            }
        }
        header ('location: ?ctrl=cart&act=list');
        
    }
    function remove ($id){
        foreach($_SESSION['cart'] as $index=>&$item){
            if($item['id']== $id){
                array_splice($_SESSION['cart'],$index,1);
                break;
            }
        }
        header ('location: ?ctrl=cart&act=list');
        
        
    }
}