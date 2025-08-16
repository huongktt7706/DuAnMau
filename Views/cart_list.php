<div class="cart-container">
        <h2>Giỏ hàng của bạn</h2>
        <table>
          <thead>
            <tr>
              <th>Sản phẩm</th>
              <th>Số lượng</th>
              <th>Giá</th>
              <th>Tổng</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($cart as $it): ?>
            <tr>
              <td><?=$it['name'] ?></td>
              <td>
                <a href="?ctrl=cart&act=decrease&id=<?=$it['id']?>" class="btn">-</a>
                <?= $it['quantity'] ?>
                <a href="?ctrl=cart&act=increase&id=<?=$it['id']?>" class="btn">+</a>
              </td>
              <td>
                <?php if(isset($it['sale_price'])): ?>
                  <?= number_format($it['sale_price'] )?>VND
                  <del><?= number_format( $it['price']) ?></del>
                  <?php else: ?>
                    <?= number_format($it['price']) ?>
                    <?php endif; ?>
              </td>
              <td><?=number_format( $it['total'] )?>VNĐ</td>
              <td><a href="?ctrl=cart&act=remove&id=<?=$it['id']?>" class="btn remove">Xóa</a></td>
            </tr>
            <?php endforeach; ?>

          </tbody>
        </table>
        <p><strong>Tổng tiền: <?= number_format( $totalMoney) ?>VND</strong></p>
        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        <a href="?ctrl=cart&act=checkout" class="btn checkout">Thanh toán</a>
        <?php  endif; ?>
      </div>