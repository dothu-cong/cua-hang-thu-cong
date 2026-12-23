{**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to https://devdocs.prestashop.com/ for more information.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}

{include file='_partials/helpers.tpl'}

<!doctype html>
<html lang="{$language.locale}">

  <head>
    {block name='head'}
      {include file='_partials/head.tpl'}
    {/block}
  </head>

  <body id="{$page.page_name}" class="{$page.body_classes|classnames}">

    {block name='hook_after_body_opening_tag'}
      {hook h='displayAfterBodyOpeningTag'}
    {/block}

    <main>
      {block name='product_activation'}
        {include file='catalog/_partials/product-activation.tpl'}
      {/block}

      <header id="header">
        {block name='header'}
          {include file='_partials/header.tpl'}
        {/block}
      </header>

      <section id="wrapper">
        {block name='notifications'}
          {include file='_partials/notifications.tpl'}
        {/block}

        {hook h="displayWrapperTop"}
        <div class="container">
          {block name='breadcrumb'}
            {include file='_partials/breadcrumb.tpl'}
          {/block}

          <div class="row">
            {block name="left_column"}
              <div id="left-column" class="col-xs-12 col-md-4 col-lg-3">
                {if $page.page_name == 'product'}
                  {hook h='displayLeftColumnProduct' product=$product category=$category}
                {else}
                  {hook h="displayLeftColumn"}
                {/if}
              </div>
            {/block}

            {block name="content_wrapper"}
              <div id="content-wrapper" class="js-content-wrapper left-column right-column col-md-4 col-lg-3">
                {hook h="displayContentWrapperTop"}
                {block name="content"}
                  <p>Hello world! This is HTML5 Boilerplate.</p>
                {/block}
                {hook h="displayContentWrapperBottom"}
              </div>
            {/block}

            {block name="right_column"}
              <div id="right-column" class="col-xs-12 col-md-4 col-lg-3">
                {if $page.page_name == 'product'}
                  {hook h='displayRightColumnProduct'}
                {else}
                  {hook h="displayRightColumn"}
                {/if}
              </div>
            {/block}
          </div>
        </div>
        {hook h="displayWrapperBottom"}
      </section>

      <footer id="footer" class="js-footer">
        {block name="footer"}
          {include file="_partials/footer.tpl"}
        {/block}
      </footer>

    </main>

    {block name='javascript_bottom'}
      {include file="_partials/password-policy-template.tpl"}
      {include file="_partials/javascript.tpl" javascript=$javascript.bottom}
    {/block}

    {block name='hook_before_body_closing_tag'}
      {hook h='displayBeforeBodyClosingTag'}
    {/block}

    {literal}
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
    <script>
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
    </script>
    {/literal}
  </body>

</html>
