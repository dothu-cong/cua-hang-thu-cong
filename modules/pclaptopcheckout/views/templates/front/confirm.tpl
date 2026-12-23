<link rel="stylesheet" href="{$urls.base_url|escape:'htmlall':'UTF-8'}modules/pclaptopcheckout/views/css/front.css">
<div class="vcb-page vcb-confirm-page">
  <main class="vcb-shell vcb-confirm-shell">
    <header class="vcb-header">
      <div class="vcb-brand"><div class="vcb-logo"><span>BANK</span></div><div class="vcb-brand-copy"><strong>{$qr_bank_name|escape:'htmlall':'UTF-8'}</strong><span>HT SHOP</span></div></div>
      <div class="vcb-header-tag"><span class="vcb-dot"></span> XÁC NHẬN ĐƠN HÀNG</div>
    </header>
    {if !$qr_valid}
      <div class="vcb-alert vcb-alert-error"><strong>Mã QR không hợp lệ hoặc đã hết hạn</strong><p>Vui lòng quay lại trang thanh toán để tạo mã QR mới.</p></div>
    {elseif $qr_already_paid}
      <div class="vcb-alert vcb-alert-success"><strong>Đơn hàng đã được xác nhận</strong><p>Đơn hàng cho mã tham chiếu này đã được ghi nhận trước đó.</p></div>
    {else}
      {if $qr_result == 'failed'}<div class="vcb-alert vcb-alert-error"><strong>Giao dịch chưa hoàn tất</strong><p>Đơn hàng chưa được ghi nhận là đã thanh toán.</p></div>{/if}
      <section class="vcb-heading vcb-confirm-heading"><span class="vcb-eyebrow">XÁC NHẬN THANH TOÁN</span><h1>Kiểm tra đơn hàng</h1><p>Vui lòng kiểm tra thông tin bên dưới trước khi xác nhận.</p></section>
      <section class="vcb-card vcb-confirm-details">
        <div class="vcb-info-row"><span>Đơn vị nhận</span><strong>HT SHOP</strong></div>
        <div class="vcb-info-row"><span>Mã tham chiếu</span><strong>{$qr_reference|escape:'htmlall':'UTF-8'}</strong></div>
        <div class="vcb-info-row vcb-confirm-amount"><span>Tổng thanh toán</span><strong>{$qr_amount|escape:'htmlall':'UTF-8'}</strong></div>
      </section>
      <div class="vcb-confirm-note">Đây là bước xác nhận minh họa trong website đồ án, không thực hiện chuyển tiền qua ngân hàng.</div>
      <form class="vcb-confirm-form" method="post" action="{$qr_action|escape:'htmlall':'UTF-8'}">
        <button class="vcb-btn vcb-btn-primary" type="submit" name="demo_phone_success" value="1">Xác nhận đơn hàng <span>→</span></button>
        <button class="vcb-btn vcb-btn-secondary" type="submit" name="demo_phone_failure" value="1">Không thể hoàn tất giao dịch</button>
      </form>
    {/if}
    <footer class="vcb-footer"><strong>HT SHOP</strong><span>Giao diện xác nhận thanh toán minh họa phục vụ đồ án.</span></footer>
  </main>
</div>
