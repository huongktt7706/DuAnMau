<div class="checkout-container">
        <div class="cart-summary">
          <h3>Sản phẩm trong giỏ hàng</h3>
          <table>
            <thead>
              <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Tổng</th>
              </tr>
            </thead>
            <tbody>
               <?php foreach($cart as $it): ?>
            <tr>
              <td><?=$it['name'] ?></td>
              <td>
                <?= $it['quantity'] ?>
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
            </tr>
            <?php endforeach; ?>

              <tr>
                <td colspan="3"><strong>Tổng tiền:</strong></td>
                <td><strong> <?= number_format( $totalMoney) ?>VND</strong></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="payment-info">
          <h3>Thông tin thanh toán</h3>
          <form action="?ctrl=cart&act=payment" method="POST">
            <label for="user_name">Họ và tên:</label>
            <input type="text" id="user_name" name="user_name"value="<?= isset($_SESSION['user'])? $_SESSION['user']['name']:'' ?>" required />

            <label for="user_address">Địa chỉ giao hàng:</label>
            <input type="text" id="user_address" name="user_address" value="<?= isset($_SESSION['user'])? $_SESSION['user']['address']:'' ?>" required />

            <label for="user_phone">Số điện thoại:</label>
            <input type="text" id="user_phone" name="user_phone" value="<?= isset($_SESSION['user'])? $_SESSION['user']['phone']:'' ?>" required />

            <label for="payment_method">Phương thức thanh toán:</label>
            <select id="payment_method" name="payment_method" required>
              <option value="CoD">Thanh toán khi nhận hàng (COD)</option>
              <option value="Online">Chuyển khoản ngân hàng</option>
            </select>
            <label for="note">Ghi chu don hang:</label>

            <textarea name="note" id="note"></textarea>

            <button type="submit">Thanh toán</button>
          </form>
        </div>
      </div>