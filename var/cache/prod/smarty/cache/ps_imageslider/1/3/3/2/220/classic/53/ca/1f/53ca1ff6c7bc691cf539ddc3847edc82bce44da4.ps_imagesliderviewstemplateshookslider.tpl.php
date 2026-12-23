<?php
/* Smarty version 4.3.4, created on 2026-12-22 18:30:33
  from 'module:ps_imagesliderviewstemplateshookslider.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6b2a5f5948cff0_21215280',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6c2108a17c7103b6e203f4f0621d4645b56b0114' => 
    array (
      0 => 'module:ps_imagesliderviewstemplateshookslider.tpl',
      1 => 1738247700,
      2 => 'module',
    ),
  ),
  'cache_lifetime' => 31536000,
),true)) {
function content_6b2a5f5948cff0_21215280 (Smarty_Internal_Template $_smarty_tpl) {
?>
  <div id="carousel" data-ride="carousel" class="carousel slide" data-interval="5000" data-wrap="true" data-pause="hover" data-touch="true">
    <ol class="carousel-indicators">
            <li data-target="#carousel" data-slide-to="0" class="active"></li>
            <li data-target="#carousel" data-slide-to="1"></li>
            <li data-target="#carousel" data-slide-to="2"></li>
          </ol>
    <ul class="carousel-inner" role="listbox" aria-label="Khung chứa băng chuyền">
              <li class="carousel-item active" role="option" aria-hidden="false">
                      <figure>
              <img src="https://handmade.byethost7.com/modules/ps_imageslider/images/30ab5aca0a5179b98d7e30704239dbd4474db00e_Gemini_Generated_Image_eyt4t1eyt4t1eyt4.png" alt="" loading="lazy" width="1110" height="340">
                          </figure>
                  </li>
              <li class="carousel-item " role="option" aria-hidden="true">
                      <figure>
              <img src="https://handmade.byethost7.com/modules/ps_imageslider/images/3428c38ff033c97d498117fa9293c2bf2ceee911_Gemini_Generated_Image (3).png" alt="" loading="lazy" width="1110" height="340">
                          </figure>
                  </li>
              <li class="carousel-item " role="option" aria-hidden="true">
                      <figure>
              <img src="https://handmade.byethost7.com/modules/ps_imageslider/images/3e80180c19fef54b8a5917b382a40484332ae402_Gemini_Generated_Image (6).png" alt="" loading="lazy" width="1110" height="340">
                          </figure>
                  </li>
          </ul>
    <div class="direction" aria-label="Nút Carousel">
      <a class="left carousel-control" href="#carousel" role="button" data-slide="prev" aria-label="Về trước">
        <span class="icon-prev hidden-xs" aria-hidden="true">
          <i class="material-icons">&#xE5CB;</i>
        </span>
      </a>
      <a class="right carousel-control" href="#carousel" role="button" data-slide="next" aria-label="Tiếp">
        <span class="icon-next" aria-hidden="true">
          <i class="material-icons">&#xE5CC;</i>
        </span>
      </a>
    </div>
  </div>
<?php }
}
