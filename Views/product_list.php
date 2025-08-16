<?php
// Nếu controller truyền biến $products, đồng bộ sang $productList
if (isset($products) && is_array($products)) {
    $productList = $products;
}
if (!isset($productList) || !is_array($productList)) {
    echo "<p style='color:red'>Không có sản phẩm nào để hiển thị!</p>";
    $productList = [];
}
if (!isset($categoryList) || !is_array($categoryList)) {
    $categoryList = [];
}
if (!isset($category_id)) {
    $category_id = "null";
}
?>
<h2>Tất cả sản phẩm</h2>

<form method="GET" action="" class="filters">
    <input type="hidden" name="ctrl" value="product">
    <input type="hidden" name="act" value="list">
    <input type="search" name="keyword" placeholder="Tìm kiếm sản phẩm...">

    <select name="sort">
        <option value="null">Mac Dinh</option>
        <option value="price-asc" >Giá thap đến cao</option>
        <option value="price-desc">Giá cao đến thấp</option>
        <option value="name-asc">Tên A-Z</option>
        <option value="name-desc">Tên Z-A</option>
    </select>

    <select name="category_id">
        <option value="null">Tất cả danh mục</option>
        <?php foreach($categoryList as $cate):?>
        <option <?= $category_id == $cate['id'] ? 'selected' : '' ?> value="<?= $cate['id'] ?>"><?= $cate['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Lọc</button>
</form>

<section class="product-list">
    <?php if(count($productList) == 0): ?>
        <p>Không có sản phẩm nào để hiển thị!</p>
    <?php endif; ?>
    <?php foreach($productList as $product): ?>
    <div class="product">
        <img src="./uploads/img/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <?php if(isset($product['sale_price'])):?>
            <p>
                Giá Gốc <del><?= number_format($product['price']) ?></del> <br>
                Giá Giảm: <span><?= number_format($product['sale_price']) ?> VND</span>
            </p>
        <?php else: ?>
            <p>Giá: <?= number_format($product['price']) ?> VND</p>
        <?php endif; ?>
        <a href="?ctrl=product&act=detail&id=<?= $product['id'] ?>" class="button">Mua ngay</a>
    </div>
    <?php endforeach; ?>
    <div class="clearfix"></div>
</section>

<div class="pagination">
    <button>Trước</button>
    <span>1 / 5</span>
    <button>Tiếp</button>
</div>