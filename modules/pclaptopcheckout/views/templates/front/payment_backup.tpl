{* Payment page for the bank already selected during checkout. *}
<link rel="stylesheet" href="{$urls.base_url|escape:'htmlall':'UTF-8'}modules/pclaptopcheckout/views/css/front.css?v=2.3.1" type="text/css" media="all">

<div class="pc-bank-page pc-bank-page--{$bank_key|escape:'htmlall':'UTF-8'}">
  <main class="pc-bank-shell">
    <header class="pc-bank-head">
      <div class="pc-bank-brand pc-bank-brand--with-logo">
        {if !empty($shop.logo)}
          <img class="pc-bank-brand__logo" src="{$shop.logo|escape:'htmlall':'UTF-8'}" alt="HT SHOP" />
        {/if}
        <div class="pc-bank-brand__text">
          <span class="pc-bank-brand__name">HT SHOP</span>
          <span class="pc-bank-brand__caption">CỔNG THANH TOÁN ĐƠN HÀNG</span>
        </div>
      </div>
      <span class="pc-bank-secure"><i aria-hidden="true"></i> THANH TOÁN MÔ PHỎNG</span>
    </header>

    {if $result == 'failed' || $result == 'error'}
      <div class="pc-bank-error" role="alert">Chưa thể hoàn tất thao tác. Vui lòng kiểm tra lại đơn hàng.</div>
    {/if}

    <section class="pc-bank-titlebar">
      <div>
        <span class="pc-bank-kicker">THÔNG TIN THANH TOÁN</span>
        <h1>Thanh toán qua {$bank.name|escape:'htmlall':'UTF-8'}</h1>
        <p>Vui lòng kiểm tra thông tin đơn hàng trước khi xác nhận.</p>
      </div>
      <div class="pc-bank-selected">
        <span class="pc-bank-mark">{$bank.short|escape:'htmlall':'UTF-8'}</span>
        <span><small>Ngân hàng đã chọn</small><strong>{$bank.name|escape:'htmlall':'UTF-8'}</strong></span>
      </div>
    </section>

    <div class="pc-bank-detail">
      <section class="pc-bank-info-card">
        <div class="pc-bank-card-heading">
          <span class="pc-bank-heading-icon">01</span>
          <div>
            <h2>Thông tin chuyển khoản</h2>
            <p>Thông tin minh họa cho đơn hàng của bạn</p>
          </div>
        </div>

        <div class="pc-bank-row">
          <span>Ngân hàng</span>
          <b>{$bank.name|escape:'htmlall':'UTF-8'}</b>
        </div>

        <div class="pc-bank-row">
          <span>Chủ tài khoản</span>
          <b>{$bank_owner|escape:'htmlall':'UTF-8'}</b>
        </div>

        <div class="pc-bank-row pc-bank-account">
          <span>Số tài khoản minh họa</span>
          <div class="pc-bank-copy-group">
            <b id="ht-copy-acc">{$bank.account|escape:'htmlall':'UTF-8'}</b>
            <button type="button" class="pc-copy-btn" data-copy-target="ht-copy-acc" title="Sao chép số tài khoản">Sao chép</button>
          </div>
        </div>

        <div class="pc-bank-row">
          <span>Chi nhánh</span>
          <b>{$bank_branch|escape:'htmlall':'UTF-8'}</b>
        </div>

        <div class="pc-bank-row pc-bank-ref-row">
          <span>Mã tham chiếu</span>
          <div class="pc-bank-copy-group">
            <b id="ht-copy-ref" class="pc-ref-badge">{$reference|escape:'htmlall':'UTF-8'}</b>
            <button type="button" class="pc-copy-btn" data-copy-target="ht-copy-ref" title="Sao chép mã tham chiếu">Sao chép</button>
          </div>
        </div>

        <div class="pc-bank-total">
          <span>Tổng thanh toán</span>
          <div class="pc-bank-copy-group">
            <strong id="ht-copy-amt">{$amount|escape:'htmlall':'UTF-8'}</strong>
            <button type="button" class="pc-copy-btn pc-copy-btn--total" data-copy-target="ht-copy-amt" title="Sao chép số tiền">Sao chép</button>
          </div>
        </div>

        <div class="pc-bank-info-foot">
          <span class="pc-bank-info-foot__icon">i</span> Vui lòng đối chiếu số tiền và mã tham chiếu trước khi tiếp tục.
        </div>
      </section>

      <section class="pc-bank-qr-card">
        <div class="pc-bank-card-heading">
          <span class="pc-bank-heading-icon">02</span>
          <div>
            <h2>Mã QR xác nhận đơn hàng</h2>
            <p>Quét mã để mở trang xác nhận của cửa hàng</p>
          </div>
        </div>

        {if $qr_data}
          <div class="pc-bank-qr-frame">
            <img src="{$qr_data|escape:'htmlall':'UTF-8'}" alt="Mã QR xác nhận đơn hàng mô phỏng" />
          </div>
          <span class="pc-bank-qr-status"><i aria-hidden="true"></i> MÃ QR ĐƠN HÀNG</span>
          <p class="pc-bank-qr-caption">Mã QR này chỉ mở trang xác nhận đơn hàng của website.</p>
        {else}
          <div class="pc-bank-qr-unavailable">
            <strong>Chưa tạo được mã QR</strong>
            <span>Bạn vẫn có thể tiếp tục bằng nút xác nhận bên dưới.</span>
          </div>
        {/if}
      </section>
    </div>

    <div class="pc-bank-disclaimer">
      <strong>Lưu ý về bản mô phỏng:</strong> Đây là giao diện phục vụ đồ án. Số tài khoản là dữ liệu mẫu; mã QR không phải QR chuyển khoản ngân hàng, không kết nối ngân hàng và không nhận tiền thật.
    </div>

    <form class="pc-bank-confirm-form" method="post" action="{$action|escape:'htmlall':'UTF-8'}">
      <button class="pc-bank-submit" type="submit" name="demo_success" value="1">
        <span>Xác nhận đơn hàng</span><b aria-hidden="true">→</b>
      </button>
    </form>

    <a class="pc-bank-back" href="{$back|escape:'htmlall':'UTF-8'}">← Quay lại bước chọn phương thức thanh toán</a>

    <footer class="pc-bank-footer">
      <span>HT SHOP</span>
      <span>Thông tin thanh toán mô phỏng · Không phát sinh giao dịch ngân hàng</span>
    </footer>
  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var buttons = document.querySelectorAll('.pc-copy-btn');
  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-copy-target');
      var targetEl = document.getElementById(targetId);
      if (!targetEl) return;
      var textToCopy = targetEl.textContent.trim();
      if (targetId === 'ht-copy-amt') {
        textToCopy = textToCopy.replace(/[^\d]/g, '');
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(textToCopy);
      } else {
        var temp = document.createElement('textarea');
        temp.value = textToCopy;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
      }
      var oldText = btn.textContent;
      btn.textContent = '✓ Đã chép';
      btn.classList.add('is-copied');
      setTimeout(function () {
        btn.textContent = oldText;
        btn.classList.remove('is-copied');
      }, 1600);
    });
  });
});
</script>
