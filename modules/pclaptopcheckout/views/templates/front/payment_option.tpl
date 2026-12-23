<div class="pc-checkout-bank" data-pc-bank-selector>
  <div class="pc-checkout-bank__intro">
    <strong>Chọn ngân hàng thanh toán</strong>
    <span>Vui lòng chọn ngân hàng. Thông tin tài khoản và mã QR sẽ hiển thị ở bước tiếp theo sau khi đặt hàng.</span>
  </div>
  <div class="pc-checkout-bank__cards" role="group" aria-label="Chọn ngân hàng">
    {foreach from=$pc_banks key=k item=b}
      <button type="button" class="pc-checkout-bank__card"
        data-bank="{$k|escape:'htmlall':'UTF-8'}"
        aria-pressed="false">
        {if $k == 'vcb'}
          <img class="pc-checkout-bank__logo" src="{$urls.base_url|escape:'htmlall':'UTF-8'}modules/pclaptopcheckout/views/img/vietcombank.svg" alt="Vietcombank">
        {elseif $k == 'mb'}
          <span class="pc-checkout-bank__wordmark pc-checkout-bank__wordmark--mb">MB <small>Bank</small></span>
        {elseif $k == 'vietin'}
          <span class="pc-checkout-bank__wordmark pc-checkout-bank__wordmark--vietin">VietinBank</span>
        {else}
          <span class="pc-checkout-bank__wordmark pc-checkout-bank__wordmark--vp">VPBank</span>
        {/if}
        <span class="pc-checkout-bank__selected">✓ Đã chọn</span>
      </button>
    {/foreach}
  </div>
  <input type="hidden" name="bank" value="{$pc_bank_default|escape:'htmlall':'UTF-8'}" data-pc-bank-value>
  <p class="pc-checkout-bank__hint"><span aria-hidden="true">ⓘ</span> Sau khi nhấn <strong>Đặt hàng</strong>, website sẽ mở trang thanh toán của ngân hàng đã chọn.</p>
</div>
