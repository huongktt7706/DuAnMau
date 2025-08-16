
      <section class="new-products">
        <h2>Sản phẩm mới</h2>
        <?php foreach($productList as $product): ?>
        <div class="product">
          <img src="./uploads/img/<?= $product['image']?>" alt="<?= $product['name']?>" />
          <h3><?= $product['name']?></h3>
          <?php if(isset($product['sale_price'])):?>
            <p>
              Gia Goc <del><?= number_format($product['price'])?></del> <br>
              Gia Giam:<p><?= number_format($product['sale_price'])?>VND</p>
            </p>
            <?php else: ?>
               <p> Gia:<?= number_format($product['price'])?></p>
          <?php endif; ?>
          
          <a href="?ctrl=product&act=detail&id=<?=$product['id'] ?>" class="button">Mua ngay</a>
        </div>
        <?php endforeach; ?>
        <div class="clearfix"></div>
      </section>
       <section class="new-products">
        <h2>Sản phẩm ban chay</h2>
        <?php foreach($productList as $product): ?>
        <div class="product">
          <img src="./uploads/img/<?= $product['image']?>" alt="<?= $product['name']?>" />
          <h3><?= $product['name']?></h3>
          <?php if(isset($product['sale_price'])):?>
            <p>
              Gia Goc <del><?= number_format($product['price'])?></del> <br>
              Gia Giam:<p><?= number_format($product['sale_price'])?>VND</p>
            </p>
            <?php else: ?>
               <p> Gia:<?= number_format($product['price'])?></p>
          <?php endif; ?>
          
          <a href="?ctrl=product&act=detail&id=<?=$product['id'] ?>" class="button">Mua ngay</a>
        </div>
        <?php endforeach; ?>
        <div class="clearfix"></div>
      </section>