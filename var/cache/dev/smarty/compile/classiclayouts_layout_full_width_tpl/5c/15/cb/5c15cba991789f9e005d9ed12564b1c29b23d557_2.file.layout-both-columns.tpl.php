<?php
/* Smarty version 4.3.4, created on 2026-12-21 00:33:20
  from '/home/vol9_5/byethost7.com/b7_43490999/htdocs/themes/classic/templates/layouts/layout-both-columns.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6b281160acb2c9_26102010',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5c15cba991789f9e005d9ed12564b1c29b23d557' => 
    array (
      0 => '/home/vol9_5/byethost7.com/b7_43490999/htdocs/themes/classic/templates/layouts/layout-both-columns.tpl',
      1 => 1797782063,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:_partials/helpers.tpl' => 1,
    'file:_partials/head.tpl' => 1,
    'file:catalog/_partials/product-activation.tpl' => 1,
    'file:_partials/header.tpl' => 1,
    'file:_partials/notifications.tpl' => 1,
    'file:_partials/breadcrumb.tpl' => 1,
    'file:_partials/footer.tpl' => 1,
    'file:_partials/password-policy-template.tpl' => 1,
    'file:_partials/javascript.tpl' => 1,
  ),
),false)) {
function content_6b281160acb2c9_26102010 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>

<?php $_smarty_tpl->_subTemplateRender('file:_partials/helpers.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<!doctype html>
<html lang="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['language']->value['locale'], ENT_QUOTES, 'UTF-8');?>
">

  <head>
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16564059736b281160ab4032_30603275', 'head');
?>

  </head>

  <body id="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['page']->value['page_name'], ENT_QUOTES, 'UTF-8');?>
" class="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'classnames' ][ 0 ], array( $_smarty_tpl->tpl_vars['page']->value['body_classes'] )), ENT_QUOTES, 'UTF-8');?>
">

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_21063475176b281160ab6ed0_43649043', 'hook_after_body_opening_tag');
?>


    <main>
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13130591016b281160ab7d00_93284681', 'product_activation');
?>


      <header id="header">
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16660859706b281160ab8a92_86795891', 'header');
?>

      </header>

      <section id="wrapper">
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_434441026b281160aba1e0_49528711', 'notifications');
?>


        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayWrapperTop"),$_smarty_tpl ) );?>

        <div class="container">
          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15923284446b281160abb843_26225976', 'breadcrumb');
?>


          <div class="row">
            <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20122308946b281160abc733_31613773', "left_column");
?>


            <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2026829136b281160ac1294_50435559', "content_wrapper");
?>


            <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19973660416b281160ac3707_63164112', "right_column");
?>

          </div>
        </div>
        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayWrapperBottom"),$_smarty_tpl ) );?>

      </section>

      <footer id="footer" class="js-footer">
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11093644736b281160ac63c5_02005578', "footer");
?>

      </footer>

    </main>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14457037476b281160ac7323_72038880', 'javascript_bottom');
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1578315036b281160ac9149_61074645', 'hook_before_body_closing_tag');
?>


    
    <style>
/* ================= NÚT ADD TO CART MÀU HỒNG PASTEL (ÁP DỤNG TOÀN BỘ) ================= */
.add-to-cart,
button.add-to-cart,
a.add-to-cart,
button[data-button-action="add-to-cart"],
.product-add-to-cart .btn,
.quickview .add-to-cart,
#add-to-cart-or-refresh .add-to-cart,
.modal .btn-primary[data-button-action="add-to-cart"],
.js-product-miniature .add-to-cart {
  background-color: #f4a7c1 !important;
  border-color: #f4a7c1 !important;
  color: #4a2c2a !important; /* Chữ nâu trầm dễ đọc trên hồng pastel; đổi #ffffff nếu muốn chữ trắng */
}

.add-to-cart:hover,
.add-to-cart:focus,
button.add-to-cart:hover,
a.add-to-cart:hover,
button[data-button-action="add-to-cart"]:hover,
.product-add-to-cart .btn:hover,
.quickview .add-to-cart:hover,
#add-to-cart-or-refresh .add-to-cart:hover {
  background-color: #e589a9 !important;
  border-color: #e589a9 !important;
  color: #ffffff !important;
}

.add-to-cart i,
button[data-button-action="add-to-cart"] i {
  color: currentColor !important;
}

      /* Giỏ hàng màu hồng */
      #header .blockcart,
      #header .blockcart .header,
      #header .blockcart a,
      #_desktop_cart .blockcart,
      #_desktop_cart .blockcart > div {
        background-color: #ec7fa9 !important;
        border-color: #ec7fa9 !important;
        color: #ffffff !important;
      }
      #header .blockcart:hover,
      #header .blockcart .header:hover,
      #_desktop_cart .blockcart:hover,
      #_desktop_cart .blockcart > div:hover {
        background-color: #d95d8d !important;
        border-color: #d95d8d !important;
      }
      #header .blockcart i,
      #header .blockcart .cart-products-count,
      #_desktop_cart .blockcart i,
      #_desktop_cart .blockcart .cart-products-count {
        color: #ffffff !important;
      }

      /* Lớp tuyết rơi dự phòng bằng CSS */
      body::after {
        content: "";
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 99998;
        background-image:
          radial-gradient(4px 4px at 10% 15%, rgba(214, 110, 150, 0.75) 50%, transparent 52%),
          radial-gradient(3px 3px at 30% 45%, rgba(214, 110, 150, 0.65) 50%, transparent 52%),
          radial-gradient(5px 5px at 55% 25%, rgba(214, 110, 150, 0.7) 50%, transparent 52%),
          radial-gradient(3px 3px at 75% 65%, rgba(214, 110, 150, 0.6) 50%, transparent 52%),
          radial-gradient(4px 4px at 90% 35%, rgba(214, 110, 150, 0.75) 50%, transparent 52%);
        background-size: 260px 260px;
        animation: psCssSnow 9s linear infinite;
      }
      @keyframes psCssSnow {
        0% { background-position: 0 0, 40px -60px, 80px -120px, 120px -40px, 160px -90px; }
        100% { background-position: 0 260px, 40px 200px, 80px 140px, 120px 220px, 160px 170px; }
      }

      /* Lớp tuyết rơi Canvas */
      #snow-canvas {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        pointer-events: none;
        z-index: 99999;
      }
    </style>
    <canvas id="snow-canvas"></canvas>
    <?php echo '<script'; ?>
>
      (function () {
        if (window.__psSnowReady) return;
        window.__psSnowReady = true;

        function startSnow() {
          var canvas = document.getElementById("snow-canvas");
          if (!canvas || !canvas.getContext) return;
          var ctx = canvas.getContext("2d");
          var flakes = [];

          function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
          }
          resize();
          window.addEventListener("resize", resize);

          for (var i = 0; i < 45; i++) {
            flakes.push({
              x: Math.random() * canvas.width,
              y: Math.random() * canvas.height,
              r: Math.random() * 3 + 1.5,
              s: Math.random() * 1.2 + 0.6,
              d: Math.random() * 0.8 - 0.4
            });
          }

          function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "rgba(214, 110, 150, 0.75)";
            ctx.beginPath();
            for (var i = 0; i < flakes.length; i++) {
              var f = flakes[i];
              ctx.moveTo(f.x, f.y);
              ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2, true);
            }
            ctx.fill();
            for (var i = 0; i < flakes.length; i++) {
              var f = flakes[i];
              f.y += f.s;
              f.x += f.d;
              if (f.y > canvas.height) {
                f.y = -5;
                f.x = Math.random() * canvas.width;
              }
            }
            requestAnimationFrame(draw);
          }
          draw();
        }

        if (document.readyState === "loading") {
          document.addEventListener("DOMContentLoaded", startSnow);
        } else {
          startSnow();
        }
      })();
    <?php echo '</script'; ?>
>
    
  </body>

</html>
<?php }
/* {block 'head'} */
class Block_16564059736b281160ab4032_30603275 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'head' => 
  array (
    0 => 'Block_16564059736b281160ab4032_30603275',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php $_smarty_tpl->_subTemplateRender('file:_partials/head.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <?php
}
}
/* {/block 'head'} */
/* {block 'hook_after_body_opening_tag'} */
class Block_21063475176b281160ab6ed0_43649043 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'hook_after_body_opening_tag' => 
  array (
    0 => 'Block_21063475176b281160ab6ed0_43649043',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayAfterBodyOpeningTag'),$_smarty_tpl ) );?>

    <?php
}
}
/* {/block 'hook_after_body_opening_tag'} */
/* {block 'product_activation'} */
class Block_13130591016b281160ab7d00_93284681 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_activation' => 
  array (
    0 => 'Block_13130591016b281160ab7d00_93284681',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <?php $_smarty_tpl->_subTemplateRender('file:catalog/_partials/product-activation.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
      <?php
}
}
/* {/block 'product_activation'} */
/* {block 'header'} */
class Block_16660859706b281160ab8a92_86795891 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'header' => 
  array (
    0 => 'Block_16660859706b281160ab8a92_86795891',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php $_smarty_tpl->_subTemplateRender('file:_partials/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
        <?php
}
}
/* {/block 'header'} */
/* {block 'notifications'} */
class Block_434441026b281160aba1e0_49528711 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'notifications' => 
  array (
    0 => 'Block_434441026b281160aba1e0_49528711',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php $_smarty_tpl->_subTemplateRender('file:_partials/notifications.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
        <?php
}
}
/* {/block 'notifications'} */
/* {block 'breadcrumb'} */
class Block_15923284446b281160abb843_26225976 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'breadcrumb' => 
  array (
    0 => 'Block_15923284446b281160abb843_26225976',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <?php $_smarty_tpl->_subTemplateRender('file:_partials/breadcrumb.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
          <?php
}
}
/* {/block 'breadcrumb'} */
/* {block "left_column"} */
class Block_20122308946b281160abc733_31613773 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'left_column' => 
  array (
    0 => 'Block_20122308946b281160abc733_31613773',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

              <div id="left-column" class="col-xs-12 col-md-4 col-lg-3">
                <?php if ($_smarty_tpl->tpl_vars['page']->value['page_name'] == 'product') {?>
                  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayLeftColumnProduct','product'=>$_smarty_tpl->tpl_vars['product']->value,'category'=>$_smarty_tpl->tpl_vars['category']->value),$_smarty_tpl ) );?>

                <?php } else { ?>
                  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayLeftColumn"),$_smarty_tpl ) );?>

                <?php }?>
              </div>
            <?php
}
}
/* {/block "left_column"} */
/* {block "content"} */
class Block_10181909586b281160ac2299_08863923 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                  <p>Hello world! This is HTML5 Boilerplate.</p>
                <?php
}
}
/* {/block "content"} */
/* {block "content_wrapper"} */
class Block_2026829136b281160ac1294_50435559 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content_wrapper' => 
  array (
    0 => 'Block_2026829136b281160ac1294_50435559',
  ),
  'content' => 
  array (
    0 => 'Block_10181909586b281160ac2299_08863923',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

              <div id="content-wrapper" class="js-content-wrapper left-column right-column col-md-4 col-lg-3">
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayContentWrapperTop"),$_smarty_tpl ) );?>

                <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10181909586b281160ac2299_08863923', "content", $this->tplIndex);
?>

                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayContentWrapperBottom"),$_smarty_tpl ) );?>

              </div>
            <?php
}
}
/* {/block "content_wrapper"} */
/* {block "right_column"} */
class Block_19973660416b281160ac3707_63164112 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'right_column' => 
  array (
    0 => 'Block_19973660416b281160ac3707_63164112',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

              <div id="right-column" class="col-xs-12 col-md-4 col-lg-3">
                <?php if ($_smarty_tpl->tpl_vars['page']->value['page_name'] == 'product') {?>
                  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayRightColumnProduct'),$_smarty_tpl ) );?>

                <?php } else { ?>
                  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayRightColumn"),$_smarty_tpl ) );?>

                <?php }?>
              </div>
            <?php
}
}
/* {/block "right_column"} */
/* {block "footer"} */
class Block_11093644736b281160ac63c5_02005578 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'footer' => 
  array (
    0 => 'Block_11093644736b281160ac63c5_02005578',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php $_smarty_tpl->_subTemplateRender("file:_partials/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
        <?php
}
}
/* {/block "footer"} */
/* {block 'javascript_bottom'} */
class Block_14457037476b281160ac7323_72038880 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'javascript_bottom' => 
  array (
    0 => 'Block_14457037476b281160ac7323_72038880',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php $_smarty_tpl->_subTemplateRender("file:_partials/password-policy-template.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
      <?php $_smarty_tpl->_subTemplateRender("file:_partials/javascript.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('javascript'=>$_smarty_tpl->tpl_vars['javascript']->value['bottom']), 0, false);
?>
    <?php
}
}
/* {/block 'javascript_bottom'} */
/* {block 'hook_before_body_closing_tag'} */
class Block_1578315036b281160ac9149_61074645 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'hook_before_body_closing_tag' => 
  array (
    0 => 'Block_1578315036b281160ac9149_61074645',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayBeforeBodyClosingTag'),$_smarty_tpl ) );?>

    <?php
}
}
/* {/block 'hook_before_body_closing_tag'} */
}
