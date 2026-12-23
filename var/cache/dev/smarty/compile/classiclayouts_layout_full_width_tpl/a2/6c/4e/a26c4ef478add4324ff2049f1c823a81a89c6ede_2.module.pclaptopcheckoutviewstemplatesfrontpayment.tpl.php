<?php
/* Smarty version 4.3.4, created on 2026-12-21 00:32:20
  from 'module:pclaptopcheckoutviewstemplatesfrontpayment.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6b281124305ee6_35102288',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a26c4ef478add4324ff2049f1c823a81a89c6ede' => 
    array (
      0 => 'module:pclaptopcheckoutviewstemplatesfrontpayment.tpl',
      1 => 1797699581,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b281124305ee6_35102288 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- begin /home/vol9_5/byethost7.com/b7_43490999/htdocs/modules/pclaptopcheckout/views/templates/front/payment.tpl --><link rel="stylesheet" href="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['urls']->value['base_url'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
modules/pclaptopcheckout/views/css/front.css?v=2.3.2" type="text/css" media="all">

<div class="pc-bank-page pc-bank-page--<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank_key']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
">
  <main class="pc-bank-shell">
    <header class="pc-bank-head">
      <div class="pc-bank-brand pc-bank-brand--with-logo">
        <?php if (!empty($_smarty_tpl->tpl_vars['shop']->value['logo'])) {?>
          <img class="pc-bank-brand__logo" src="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['shop']->value['logo'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
" alt="HT SHOP" />
        <?php }?>
        <div class="pc-bank-brand__text">
          <span class="pc-bank-brand__name">HT SHOP</span>
          <span class="pc-bank-brand__caption">CỔNG THANH TOÁN ĐƠN HÀNG</span>
        </div>
      </div>
      <span class="pc-bank-secure"><i aria-hidden="true"></i> THANH TOÁN TRỰC TUYẾN</span>
    </header>

    <?php if ($_smarty_tpl->tpl_vars['result']->value == 'failed' || $_smarty_tpl->tpl_vars['result']->value == 'error') {?>
      <div class="pc-bank-error" role="alert">Chưa thể hoàn tất thao tác. Vui lòng kiểm tra lại đơn hàng.</div>
    <?php }?>

    <section class="pc-bank-titlebar">
      <div>
        <span class="pc-bank-kicker">THÔNG TIN THANH TOÁN</span>
        <h1>Thanh toán qua <?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank']->value['name'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</h1>
        <p>Vui lòng chuyển khoản đúng thông tin đơn hàng bên dưới trước khi bấm xác nhận.</p>
      </div>
      <div class="pc-bank-selected">
        <span class="pc-bank-mark"><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank']->value['short'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</span>
        <span><small>Ngân hàng đã chọn</small><strong><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank']->value['name'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</strong></span>
      </div>
    </section>

    <div class="pc-bank-detail">
      <section class="pc-bank-info-card">
        <div class="pc-bank-card-heading">
          <span class="pc-bank-heading-icon">01</span>
          <div>
            <h2>Thông tin chuyển khoản</h2>
            <p>Thông tin tài khoản nhận thanh toán của cửa hàng</p>
          </div>
        </div>

        <div class="pc-bank-row">
          <span>Ngân hàng</span>
          <b><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank']->value['name'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</b>
        </div>

        <div class="pc-bank-row">
          <span>Chủ tài khoản</span>
          <b><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank_owner']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</b>
        </div>

        <div class="pc-bank-row pc-bank-account">
          <span>Số tài khoản</span>
          <div class="pc-bank-copy-group">
            <b id="ht-copy-acc"><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank']->value['account'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</b>
            <button type="button" class="pc-copy-btn" data-copy-target="ht-copy-acc" title="Sao chép số tài khoản">Sao chép</button>
          </div>
        </div>

        <div class="pc-bank-row">
          <span>Chi nhánh</span>
          <b><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['bank_branch']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</b>
        </div>

        <div class="pc-bank-row pc-bank-ref-row">
          <span>Mã tham chiếu</span>
          <div class="pc-bank-copy-group">
            <b id="ht-copy-ref" class="pc-ref-badge"><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['reference']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</b>
            <button type="button" class="pc-copy-btn" data-copy-target="ht-copy-ref" title="Sao chép mã tham chiếu">Sao chép</button>
          </div>
        </div>

        <div class="pc-bank-total">
          <span>Tổng thanh toán</span>
          <div class="pc-bank-copy-group">
            <strong id="ht-copy-amt"><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['amount']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</strong>
            <button type="button" class="pc-copy-btn pc-copy-btn--total" data-copy-target="ht-copy-amt" title="Sao chép số tiền">Sao chép</button>
          </div>
        </div>

        <div class="pc-bank-info-foot">
          <span class="pc-bank-info-foot__icon">i</span> Vui lòng đối chiếu chính xác số tiền và mã tham chiếu khi chuyển khoản.
        </div>
      </section>

      <section class="pc-bank-qr-card">
        <div class="pc-bank-card-heading">
          <span class="pc-bank-heading-icon">02</span>
          <div>
            <h2>Mã QR thanh toán đơn hàng</h2>
            <p>Quét mã để xác nhận nhanh đơn hàng của bạn</p>
          </div>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['qr_data']->value) {?>
          <div class="pc-bank-qr-frame">
            <img src="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['qr_data']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
" alt="Mã QR thanh toán đơn hàng HT SHOP" />
          </div>
          <span class="pc-bank-qr-status"><i aria-hidden="true"></i> MÃ QR ĐƠN HÀNG</span>
          <p class="pc-bank-qr-caption">Sử dụng camera hoặc ứng dụng hỗ trợ quét mã để xác nhận đơn hàng.</p>
        <?php } else { ?>
          <div class="pc-bank-qr-unavailable">
            <strong>Chưa tạo được mã QR</strong>
            <span>Bạn vẫn có thể hoàn tất bằng nút xác nhận bên dưới.</span>
          </div>
        <?php }?>
      </section>
    </div>

    <div class="pc-bank-disclaimer">
      <strong>Lưu ý thanh toán:</strong> Sau khi hoàn tất chuyển khoản với nội dung <strong><?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['reference']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
</strong>, quý khách vui lòng nhấn nút <strong>Xác nhận đơn hàng</strong> bên dưới để hệ thống ghi nhận và xử lý đơn hàng sớm nhất.
    </div>

    <form class="pc-bank-confirm-form" method="post" action="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['action']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
">
      <button class="pc-bank-submit" type="submit" name="demo_success" value="1">
        <span>Xác nhận đơn hàng</span><b aria-hidden="true">→</b>
      </button>
    </form>

    <a class="pc-bank-back" href="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['back']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
">← Quay lại bước chọn phương thức thanh toán</a>

    <footer class="pc-bank-footer">
      <span>HT SHOP</span>
      <span>Hệ thống thanh toán chuyển khoản ngân hàng trực tuyến</span>
    </footer>
  </main>
</div>

<?php echo '<script'; ?>
>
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
<?php echo '</script'; ?>
>
<!-- end /home/vol9_5/byethost7.com/b7_43490999/htdocs/modules/pclaptopcheckout/views/templates/front/payment.tpl --><?php }
}
