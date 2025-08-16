 <div class="product-detail">
        <img src="./uploads/img/<?=$product['image']?>" alt="<?=$product['name']?>" />
        <div class="product-info">
          <h2><?=$product['name']?></h2>
          <p>
            Mô tả: <?=$product['decription']?>
          </p>
           <?php if(isset($product['sale_price'])):?>
            <p>
              Gia Goc <del><?= number_format($product['price'])?></del> <br>
              Gia Giam:<p><?= number_format($product['sale_price'])?>VND</p>
            </p>
            <?php else: ?>
               <p> Gia:<?= number_format($product['price'])?></p>
          <?php endif; ?>
          <form action="?ctrl=cart&act=add&id=<?=$product['id'] ?>" method="post">
            <button  type="submit" >Mua ngay</button>
          </form>
        </div>
      </div>