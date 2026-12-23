<?php
/* Smarty version 4.3.4, created on 2026-12-21 00:32:23
  from 'module:pclaptopcheckoutviewstemplatesfrontpayment_option.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6b28112768bc78_27437467',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ece5200a2c97576b2d2ba1d5475a01e861dbe2c8' => 
    array (
      0 => 'module:pclaptopcheckoutviewstemplatesfrontpayment_option.tpl',
      1 => 1797708018,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b28112768bc78_27437467 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- begin /home/vol9_5/byethost7.com/b7_43490999/htdocs/modules/pclaptopcheckout/views/templates/front/payment_option.tpl --><div class="pc-checkout-bank" data-pc-bank-selector>
  <div class="pc-checkout-bank__intro">
    <strong>Chọn ngân hàng thanh toán</strong>
    <span>Vui lòng chọn ngân hàng. Thông tin tài khoản và mã QR sẽ hiển thị ở bước tiếp theo sau khi đặt hàng.</span>
  </div>
  <div class="pc-checkout-bank__cards" role="group" aria-label="Chọn ngân hàng">
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['pc_banks']->value, 'b', false, 'k');
$_smarty_tpl->tpl_vars['b']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['b']->value) {
$_smarty_tpl->tpl_vars['b']->do_else = false;
?>
      <button type="button" class="pc-checkout-bank__card"
        data-bank="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['k']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
"
        aria-pressed="false">
        <?php if ($_smarty_tpl->tpl_vars['k']->value == 'vcb') {?>
          <img class="pc-checkout-bank__logo" src="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['urls']->value['base_url'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
modules/pclaptopcheckout/views/img/vietcombank.svg" alt="Vietcombank">
        <?php } elseif ($_smarty_tpl->tpl_vars['k']->value == 'mb') {?>
          <span class="pc-checkout-bank__wordmark pc-checkout-bank__wordmark--mb">MB <small>Bank</small></span>
        <?php } elseif ($_smarty_tpl->tpl_vars['k']->value == 'vietin') {?>
          <span class="pc-checkout-bank__wordmark pc-checkout-bank__wordmark--vietin">VietinBank</span>
        <?php } else { ?>
          <span class="pc-checkout-bank__wordmark pc-checkout-bank__wordmark--vp">VPBank</span>
        <?php }?>
        <span class="pc-checkout-bank__selected">✓ Đã chọn</span>
      </button>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
  </div>
  <input type="hidden" name="bank" value="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['pc_bank_default']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
" data-pc-bank-value>
  <p class="pc-checkout-bank__hint"><span aria-hidden="true">ⓘ</span> Sau khi nhấn <strong>Đặt hàng</strong>, website sẽ mở trang thanh toán của ngân hàng đã chọn.</p>
</div>
<!-- end /home/vol9_5/byethost7.com/b7_43490999/htdocs/modules/pclaptopcheckout/views/templates/front/payment_option.tpl --><?php }
}
