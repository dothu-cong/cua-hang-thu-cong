<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* __string_template__b7c681687a3828023c2f5d26f4084713 */
class __TwigTemplate_1ac0010d7e9860a0037688d88750ee68 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'stylesheets' => [$this, 'block_stylesheets'],
            'extra_stylesheets' => [$this, 'block_extra_stylesheets'],
            'content_header' => [$this, 'block_content_header'],
            'content' => [$this, 'block_content'],
            'content_footer' => [$this, 'block_content_footer'],
            'sidebar_right' => [$this, 'block_sidebar_right'],
            'javascripts' => [$this, 'block_javascripts'],
            'extra_javascripts' => [$this, 'block_extra_javascripts'],
            'translate_javascripts' => [$this, 'block_translate_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "__string_template__b7c681687a3828023c2f5d26f4084713"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "__string_template__b7c681687a3828023c2f5d26f4084713"));

        // line 1
        echo "<!DOCTYPE html>
<html lang=\"vn\">
<head>
  <meta charset=\"utf-8\">
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
<meta name=\"apple-mobile-web-app-capable\" content=\"yes\">
<meta name=\"robots\" content=\"NOFOLLOW, NOINDEX\">

<link rel=\"icon\" type=\"image/x-icon\" href=\"/img/favicon-admin.ico?v=1\" />
<link rel=\"apple-touch-icon\" href=\"/img/app_icon.png\" />

<title>Performances • Cửa hàng Handmade</title>

  <script type=\"text/javascript\">
    var help_class_name = 'AdminPerformance';
    var iso_user = 'vn';
    var lang_is_rtl = '0';
    var full_language_code = 'vi-vn';
    var full_cldr_language_code = 'vi-VN';
    var country_iso_code = 'VN';
    var _PS_VERSION_ = '8.2.1';
    var roundMode = 2;
    var youEditFieldFor = '';
        var new_order_msg = 'A new order has been placed on your store.';
    var order_number_msg = 'Số đơn hàng: ';
    var total_msg = 'Tổng cộng: ';
    var from_msg = 'Từ: ';
    var see_order_msg = 'Xem đơn hàng này';
    var new_customer_msg = 'A new customer registered on your store.';
    var customer_name_msg = 'Tên khách hàng: ';
    var new_msg = 'A new message was posted on your store.';
    var see_msg = 'Đọc tin nhắn này';
    var token = 'f820703dd1b77a5a458ca4879b8a6ddf';
    var currentIndex = 'index.php?controller=AdminPerformance';
    var employee_token = '415024d6fd8fdec0828a6c4717583310';
    var choose_language_translate = 'Chọn ngôn ngữ:';
    var default_language = '1';
    var admin_modules_link = '/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4';
    var admin_notification_get_link = '/admin215maemkvgadvcdvmub/index.php/common/notifications?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4';
    var admin_notification_push_link = adminNotificationPushLink = '/admin215maemkvgadvcdvmub/index.php/common/notifications/ack?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4';
    var tab_modules_list = '';
    ";
        // line 42
        echo "var update_success_msg = 'Cập nhật thành công';
    var search_product_msg = 'Tìm kiếm một sản phẩm';
  </script>



<link
      rel=\"preload\"
      href=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/2d8017489da689caedc1.preload..woff2\"
      as=\"font\"
      crossorigin
    >
      <link href=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/create_product_default_theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/chosen/jquery.chosen.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/fancybox/jquery.fancybox.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/blockwishlist/public/backoffice.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin215maemkvgadvcdvmub/themes/default/css/vendor/nv.d3.css\" rel=\"stylesheet\" type=\"text/css\"/>
  
  <script type=\"text/javascript\">
var baseAdminDir = \"\\/admin215maemkvgadvcdvmub\\/\";
var baseDir = \"\\/\";
var changeFormLanguageUrl = \"\\/admin215maemkvgadvcdvmub\\/index.php\\/configure\\/advanced\\/employees\\/change-form-language?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\";
var currency = {\"iso_code\":\"VND\",\"sign\":\"\\u20ab\",\"name\":\"\\u0110\\u1ed3ng Vi\\u1ec7t Nam\",\"format\":null};
var currency_specifications = {\"symbol\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"currencyCode\":\"VND\",\"currencySymbol\":\"\\u20ab\",\"numberSymbols\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.00\\u00a0\\u00a4\",\"negativePattern\":\"-#,##0.00\\u00a0\\u00a4\",\"maxFractionDigits\":0,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var number_specifications = {\"symbol\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"numberSymbols\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.###\",\"negativePattern\":\"-";
        // line 67
        echo "#,##0.###\",\"maxFractionDigits\":3,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var prestashop = {\"debug\":true};
var show_new_customers = \"1\";
var show_new_messages = \"1\";
var show_new_orders = \"1\";
</script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/main.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/jquery.chosen.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/fancybox/jquery.fancybox.js\"></script>
<script type=\"text/javascript\" src=\"/js/admin.js?v=8.2.1\"></script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/cldr.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/tools.js?v=8.2.1\"></script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/create_product.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/modules/blockwishlist/public/vendors.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_emailalerts/js/admin/ps_emailalerts.js\"></script>
<script type=\"text/javascript\" src=\"/js/vendor/d3.v3.min.js\"></script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/default/js/vendor/nv.d3.min.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/favico.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/ps_faviconnotificationbo.js\"></script>

  <script>
  if (undefined !== ps_faviconnotificationbo) {
    ps_faviconnotificationbo.initialize({
      backgroundColor: '#DF0067',
      textColor: '#FFFFFF',
      notificationGetUrl: '/admin215maemkvgadvcdvmub/index.php/common/notifications?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4',
      CHECKBOX_ORDER: 1,
      CHECKBOX_CUSTOMER: 1,
      CHECKBOX_MESSAGE: 1,
      timer: 120000, // Refresh every 2 minutes
    });
  }
</script>


";
        // line 102
        $this->displayBlock('stylesheets', $context, $blocks);
        $this->displayBlock('extra_stylesheets', $context, $blocks);
        echo "</head>";
        echo "

<body
  class=\"lang-vn adminperformance developer-mode\"
  data-base-url=\"/admin215maemkvgadvcdvmub/index.php\"  data-token=\"dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\">

  <header id=\"header\" class=\"d-print-none\">

    <nav id=\"header_infos\" class=\"main-header\">
      <button class=\"btn btn-primary-reverse onclick btn-lg unbind ajax-spinner\"></button>

            <i class=\"material-icons js-mobile-menu\">menu</i>
      <a id=\"header_logo\" class=\"logo float-left\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\"></a>
      <span id=\"shop_version\">8.2.1</span>

      <div class=\"component\" id=\"quick-access-container\">
        <div class=\"dropdown quick-accesses\">
  <button class=\"btn btn-link btn-sm dropdown-toggle\" type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" id=\"quick_select\">
    Truy cập nhanh
  </button>
  <div class=\"dropdown-menu\">
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Các mô-đun đã cài đặt\"
      >Các mô-đun đã cài đặt</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories/new?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Danh mục mới\"
      >Danh mục mới</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=7a704a7975b60b7ac04a08addbbe90bb\"
                 data-item=\"Phiếu giảm giá mới\"
      >Phiếu giảm giá mới</a>
          <a class=\"dropdown-item quick-row-link new-product-button\"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmu";
        // line 136
        echo "b/index.php/sell/catalog/products-v2/create?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Sản phẩm mới\"
      >Sản phẩm mới</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\"
                 data-item=\"Định giá danh mục\"
      >Định giá danh mục</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/orders?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Đơn hàng\"
      >Đơn hàng</a>
        <div class=\"dropdown-divider\"></div>
          <a id=\"quick-add-link\"
        class=\"dropdown-item js-quick-link\"
        href=\"#\"
        data-rand=\"17\"
        data-icon=\"icon-AdminAdvancedParameters\"
        data-method=\"add\"
        data-url=\"index.php/configure/advanced/performance/?-M4tc6TCStlU4\"
        data-post-link=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\"
        data-prompt-text=\"Vui lòng đặt tên phím tắt này:\"
        data-link=\"Performances - Dạng danh mục\"
      >
        <i class=\"material-icons\">add_circle</i>
        Add current page to Quick Access
      </a>
        <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\">
      <i class=\"material-icons\">settings</i>
      Manage your quick accesses
    </a>
  </div>
</div>
      </div>
      <div class=\"component component-search\" id=\"header-search-container\">
        <div class=\"component-search-body\">
          <div class=\"component-search-top\">
            <form id=\"header_search\"
      class=\"bo_search_form dropdown-form js-dropdown-form col";
        // line 173
        echo "lapsed\"
      method=\"post\"
      action=\"/admin215maemkvgadvcdvmub/index.php?controller=AdminSearch&amp;token=6b10af5a13a015f42cfff6f758e447b3\"
      role=\"search\">
  <input type=\"hidden\" name=\"bo_search_type\" id=\"bo_search_type\" class=\"js-search-type\" />
    <div class=\"input-group\">
    <input type=\"text\" class=\"form-control js-form-search\" id=\"bo_query\" name=\"bo_query\" value=\"\" placeholder=\"Tìm kiếm (ví dụ: tham chiếu sản phẩm, tên khách hàng...)\" aria-label=\"Searchbar\">
    <div class=\"input-group-append\">
      <button type=\"button\" class=\"btn btn-outline-secondary dropdown-toggle js-dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
        Mọi nơi
      </button>
      <div class=\"dropdown-menu js-items-list\">
        <a class=\"dropdown-item\" data-item=\"Mọi nơi\" href=\"#\" data-value=\"0\" data-placeholder=\"Bạn đang tìm kiếm thứ gì?\" data-icon=\"icon-search\"><i class=\"material-icons\">search</i> Mọi nơi</a>
        <div class=\"dropdown-divider\"></div>
        <a class=\"dropdown-item\" data-item=\"Danh mục\" href=\"#\" data-value=\"1\" data-placeholder=\"Product name, reference, etc.\" data-icon=\"icon-book\"><i class=\"material-icons\">store_mall_directory</i> Danh mục</a>
        <a class=\"dropdown-item\" data-item=\"Khách hàng bằng tên\" href=\"#\" data-value=\"2\" data-placeholder=\"Tên\" data-icon=\"icon-group\"><i class=\"material-icons\">group</i> Khách hàng bằng tên</a>
        <a class=\"dropdown-item\" data-item=\"Khách hàng bằng địa chỉ Ip\" href=\"#\" data-value=\"6\" data-placeholder=\"123.45.67.89\" data-icon=\"icon-desktop\"><i class=\"material-icons\">desktop_mac</i> Khách hàng theo địa chỉ IP</a>
        <a class=\"dropdown-item\" data-item=\"Đơn hàng\" href=\"#\" data-value=\"3\" data-placeholder=\"ID đơn đặt hàng\" data-icon=\"icon-credit-card\"><i class=\"material-icons\">shopping_basket</i> Đơn hàng</a>
        <a class=\"dropdown-item\" data-item=\"Biên nhận\" href=\"#\" data-value=\"4\" data-p";
        // line 191
        echo "laceholder=\"Số hóa đơn\" data-icon=\"icon-book\"><i class=\"material-icons\">book</i> Biên nhận</a>
        <a class=\"dropdown-item\" data-item=\"Giỏ hàng\" href=\"#\" data-value=\"5\" data-placeholder=\"Mã ID thẻ\" data-icon=\"icon-shopping-cart\"><i class=\"material-icons\">shopping_cart</i> Giỏ hàng</a>
        <a class=\"dropdown-item\" data-item=\"Các mô-đun\" href=\"#\" data-value=\"7\" data-placeholder=\"Tên module\" data-icon=\"icon-puzzle-piece\"><i class=\"material-icons\">extension</i> Các mô-đun</a>
      </div>
      <button class=\"btn btn-primary\" type=\"submit\"><span class=\"d-none\">TÌM KIẾM</span><i class=\"material-icons\">search</i></button>
    </div>
  </div>
</form>

<script type=\"text/javascript\">
 \$(document).ready(function(){
    \$('#bo_query').one('click', function() {
    \$(this).closest('form').removeClass('collapsed');
  });
});
</script>
            <button class=\"component-search-cancel d-none\">Hủy</button>
          </div>

          <div class=\"component-search-quickaccess d-none\">
  <p class=\"component-search-title\">Truy cập nhanh</p>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Các mô-đun đã cài đặt\"
    >Các mô-đun đã cài đặt</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories/new?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Danh mục mới\"
    >Danh mục mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=7a704a7975b60b7ac04a08addbbe90bb\"
             data-item=\"Phiếu giảm giá mới\"
    >Phiếu giảm giá mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.by";
        // line 225
        echo "ethost7.com/admin215maemkvgadvcdvmub/index.php/sell/catalog/products-v2/create?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Sản phẩm mới\"
    >Sản phẩm mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\"
             data-item=\"Định giá danh mục\"
    >Định giá danh mục</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/orders?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Đơn hàng\"
    >Đơn hàng</a>
    <div class=\"dropdown-divider\"></div>
      <a id=\"quick-add-link\"
      class=\"dropdown-item js-quick-link\"
      href=\"#\"
      data-rand=\"134\"
      data-icon=\"icon-AdminAdvancedParameters\"
      data-method=\"add\"
      data-url=\"index.php/configure/advanced/performance/?-M4tc6TCStlU4\"
      data-post-link=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\"
      data-prompt-text=\"Vui lòng đặt tên phím tắt này:\"
      data-link=\"Performances - Dạng danh mục\"
    >
      <i class=\"material-icons\">add_circle</i>
      Add current page to Quick Access
    </a>
    <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\">
    <i class=\"material-icons\">settings</i>
    Manage your quick accesses
  </a>
</div>
        </div>

        <div class=\"component-search-background d-none\"></div>
      </div>

              <div class=\"component hide-mobile-sm\" id=\"header-debug-mode-container\">
          <a class=\"link shop-state\"
             id=\"debug-mode\"
             data-toggle=\"pstooltip\"
             data-placement=\"bottom\"
       ";
        // line 266
        echo "      data-html=\"true\"
             title=\"<p class=&quot;text-left&quot;><strong>Your store is in debug mode.</strong></p><p class=&quot;text-left&quot;>Tất cả lỗi và tin nhắn PHP đều được hiển thị. Khi bạn không còn cần chúng nữa, &lt;strong&gt;hãy tắt&lt;/strong&gt; chế độ này.</p>\"
             href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"
          >
            <i class=\"material-icons\">bug_report</i>
            <span>Chế độ gỡ lỗi</span>
          </a>
        </div>
      
      
      <div class=\"header-right\">
                  <div class=\"component\" id=\"header-shop-list-container\">
              <div class=\"shop-list\">
    <a class=\"link\" id=\"header_shopname\" href=\"https://handmade.byethost7.com/\" target= \"_blank\">
      <i class=\"material-icons\">visibility</i>
      <span>View my store</span>
    </a>
  </div>
          </div>
                          <div class=\"component header-right-component\" id=\"header-notifications-container\">
            <div id=\"notif\" class=\"notification-center dropdown dropdown-clickable\">
  <button class=\"btn notification js-notification dropdown-toggle\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">notifications_none</i>
    <span id=\"notifications-total\" class=\"count hide\">0</span>
  </button>
  <div class=\"dropdown-menu dropdown-menu-right js-notifs_dropdown\">
    <div class=\"notifications\">
      <ul class=\"nav nav-tabs\" role=\"tablist\">
                          <li class=\"nav-item\">
            <a
              class=\"nav-link active\"
              id=\"orders-tab\"
              data-toggle=\"tab\"
              data-type=\"order\"
              href=\"#orders-notifications\"
              role=\"tab\"
            >
              Đơn hàng<span id=\"_nb_new_orders_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              cla";
        // line 308
        echo "ss=\"nav-link \"
              id=\"customers-tab\"
              data-toggle=\"tab\"
              data-type=\"customer\"
              href=\"#customers-notifications\"
              role=\"tab\"
            >
              Khách hàng<span id=\"_nb_new_customers_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              class=\"nav-link \"
              id=\"messages-tab\"
              data-toggle=\"tab\"
              data-type=\"customer_message\"
              href=\"#messages-notifications\"
              role=\"tab\"
            >
              Tin nhắn<span id=\"_nb_new_messages_\"></span>
            </a>
          </li>
                        </ul>

      <!-- Tab panes -->
      <div class=\"tab-content\">
                          <div class=\"tab-pane active empty\" id=\"orders-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Không có đơn hàng mới vào lúc này :(<br>
              Bạn đã kiểm tra <strong><a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarts&action=filterOnlyAbandonedCarts&token=2a7becab61885196cd59da4ff164d774\">giỏ hàng chưa được thanh toán</a></strong>?<br>Đơn hàng tiếp theo của bạn có thể ẩn ở đó!
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"customers-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Không có khách hàng mới vào lúc này :(<br>
              Gần đây bạn có hoạt động trên mạng xã hội không?
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"messages-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Không có tin nhắn mới vào lúc này.<br>";
        // line 350
        echo "
              Có vẻ như tất cả khách hàng của bạn đều hài lòng :)
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                        </div>
    </div>
  </div>
</div>

  <script type=\"text/html\" id=\"order-notification-template\">
    <a class=\"notif\" href='order_url'>
      #_id_order_ -
      từ <strong>_customer_name_</strong> (_iso_code_)_carrier_
      <strong class=\"float-sm-right\">_total_paid_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"customer-notification-template\">
    <a class=\"notif\" href='customer_url'>
      #_id_customer_ - <strong>_customer_name_</strong>_company_ - đã đăng ký <strong>_date_add_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"message-notification-template\">
    <a class=\"notif\" href='message_url'>
    <span class=\"message-notification-status _status_\">
      <i class=\"material-icons\">fiber_manual_record</i> _status_
    </span>
      - <strong>_customer_name_</strong> (_company_) - <i class=\"material-icons\">access_time</i> _date_add_
    </a>
  </script>
          </div>
        
        <div class=\"component\" id=\"header-employee-container\">
          <div class=\"dropdown employee-dropdown\">
  <div class=\"rounded-circle person\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">account_circle</i>
  </div>
  <div class=\"dropdown-menu dropdown-menu-right\">
    <div class=\"employee-wrapper-avatar\">
      <div class=\"employee-top\">
        <span class=\"employee-avatar\"><img class=\"avatar rounded-circle\" src=\"https://handmade.byethost7.com/img/e/1.jpg\" alt=\"HT\" /></span>
        <span class=\"employee_profile\">Welcome back HT</span>
      </div>

      <a class=\"dropdown-item employee-link profile-link\" href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/1/edit?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\">
      <i class=\"material-icons\">edit</i>
      <span>Hồ sơ của bạn</span>
    </a>
    </div>

   ";
        // line 402
        echo " <p class=\"divider\"></p>

    
    <a class=\"dropdown-item employee-link text-center\" id=\"header_logout\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminLogin&amp;logout=1&amp;token=fb14f2ab99b85be3de48867b6d66a09b\">
      <i class=\"material-icons d-lg-none\">power_settings_new</i>
      <span>Đăng xuất</span>
    </a>
  </div>
</div>
        </div>
              </div>
    </nav>
  </header>

  <nav class=\"nav-bar d-none d-print-none d-md-block\">
  <span class=\"menu-collapse\" data-toggle-url=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/toggle-navigation?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\">
    <i class=\"material-icons rtl-flip\">chevron_left</i>
    <i class=\"material-icons rtl-flip\">chevron_left</i>
  </span>

  <div class=\"nav-bar-overflow\">
      <div class=\"logo-container\">
          <a id=\"header_logo\" class=\"logo float-left\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\"></a>
          <span id=\"shop_version\" class=\"header-version\">8.2.1</span>
      </div>

      <ul class=\"main-menu\">
              
                    
                    
          
            <li class=\"link-levelone\" data-submenu=\"1\" id=\"tab-AdminDashboard\">
              <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\" class=\"link\" >
                <i class=\"material-icons\">trending_up</i> <span>Bảng điều khiển</span>
              </a>
            </li>

          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"2\" id=\"tab-SELL\">
                <span class=\"title\">Bán hàng</span>
            </li>

                              
                  
                                                      
     ";
        // line 451
        echo "             
                  <li class=\"link-levelone has_submenu\" data-submenu=\"3\" id=\"subtab-AdminParentOrders\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-shopping_basket\">shopping_basket</i>
                      <span>
                      Đơn hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-3\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"4\" id=\"subtab-AdminOrders\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"5\" id=\"subtab-AdminInvoices\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/invoices/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Biên nhận
                                </a>
                              </li>

                                                                                  
                              
                                    ";
        // line 481
        echo "                        
                              <li class=\"link-leveltwo\" data-submenu=\"6\" id=\"subtab-AdminSlip\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/credit-slips/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Phiếu tín dụng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"7\" id=\"subtab-AdminDeliverySlip\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/delivery-slips/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Phiếu giao hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"8\" id=\"subtab-AdminCarts\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarts&amp;token=2a7becab61885196cd59da4ff164d774\" class=\"link\"> Giỏ hàng
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"9\" id=\"subtab-AdminCatalog\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/products?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
      ";
        // line 511
        echo "                <i class=\"material-icons mi-store\">store</i>
                      <span>
                      Danh mục
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-9\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"10\" id=\"subtab-AdminProducts\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/products?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Sản phẩm
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"11\" id=\"subtab-AdminCategories\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Danh mục
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"12\" id=\"subtab-AdminTracking\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/monitoring/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TC";
        // line 540
        echo "StlU4\" class=\"link\"> Giám sát
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"13\" id=\"subtab-AdminParentAttributesGroups\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminAttributesGroups&amp;token=88180218e6fe9204d48a37ceedbc4faa\" class=\"link\"> Thuộc tính &amp; Tính năng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"16\" id=\"subtab-AdminParentManufacturers\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/brands/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Thương hiệu &amp; Nhà cung cấp
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"19\" id=\"subtab-AdminAttachments\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/attachments/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tập tin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li clas";
        // line 571
        echo "s=\"link-leveltwo\" data-submenu=\"20\" id=\"subtab-AdminParentCartRules\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;token=7a704a7975b60b7ac04a08addbbe90bb\" class=\"link\"> Giảm giá
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"23\" id=\"subtab-AdminStockManagement\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/stocks/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> kho
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"24\" id=\"subtab-AdminParentCustomer\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customers/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-account_circle\">account_circle</i>
                      <span>
                      Khách hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-24\" class=\"submenu panel-collapse\">
                                      ";
        // line 601
        echo "                
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"25\" id=\"subtab-AdminCustomers\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customers/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"26\" id=\"subtab-AdminAddresses\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/addresses/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Địa chỉ
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"28\" id=\"subtab-AdminParentCustomerThreads\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCustomerThreads&amp;token=adc70750b666c5afa47e18a69de25c13\" class=\"link\">
                      <i class=\"material-icons mi-chat\">chat</i>
                      <span>
                      Dịch vụ Khách hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                            ";
        // line 631
        echo "                </i>
                                            </a>
                                              <ul id=\"collapse-28\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"29\" id=\"subtab-AdminCustomerThreads\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCustomerThreads&amp;token=adc70750b666c5afa47e18a69de25c13\" class=\"link\"> Dịch vụ Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"30\" id=\"subtab-AdminOrderMessage\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customer-service/order-messages/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tin nhắn đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"31\" id=\"subtab-AdminReturn\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminReturn&amp;token=c31dbbe79200d068dd2a4993baa1e808\" class=\"link\"> Hàng hóa trả lại
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                 ";
        // line 660
        echo "             
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"32\" id=\"subtab-AdminStats\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\" class=\"link\">
                      <i class=\"material-icons mi-assessment\">assessment</i>
                      <span>
                      Statistiques
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"37\" id=\"tab-IMPROVE\">
                <span class=\"title\">Cải thiện</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"38\" id=\"subtab-AdminParentModulesSf\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Các mô-đun
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                         ";
        // line 698
        echo "                   </a>
                                              <ul id=\"collapse-38\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"39\" id=\"subtab-AdminModulesSf\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Module Manager
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"43\" id=\"subtab-AdminParentThemes\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/themes/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-desktop_mac\">desktop_mac</i>
                      <span>
                      Thiết kế
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-43\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"129\" ";
        // line 728
        echo "id=\"subtab-AdminThemesParent\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/themes/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Chủ đề &amp; Logo
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"45\" id=\"subtab-AdminParentMailTheme\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/mail_theme/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Email Theme
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"47\" id=\"subtab-AdminCmsContent\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/cms-pages/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Các trang
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"48\" id=\"subtab-AdminModulesPositions\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/modules/positions/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Vị trí
                                </a>
                              </li>

                                                                                  
       ";
        // line 758
        echo "                       
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"49\" id=\"subtab-AdminImages\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminImages&amp;token=b944ca6dad66f4cd0c3efb16ba0ede4b\" class=\"link\"> Cài đặt hình ảnh
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"118\" id=\"subtab-AdminLinkWidget\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/modules/link-widget/list?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Danh Sách Liên Kết
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"50\" id=\"subtab-AdminParentShipping\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarriers&amp;token=dc7fb4d7a58f402b0c7948958780abca\" class=\"link\">
                      <i class=\"material-icons mi-local_shipping\">local_shipping</i>
                      <span>
                      Vận chuyển
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
   ";
        // line 788
        echo "                                         </a>
                                              <ul id=\"collapse-50\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"51\" id=\"subtab-AdminCarriers\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarriers&amp;token=dc7fb4d7a58f402b0c7948958780abca\" class=\"link\"> Cty vận chuyển
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"52\" id=\"subtab-AdminShipping\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/shipping/preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tùy chọn
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"53\" id=\"subtab-AdminParentPayment\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/payment_methods?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-payment\">payment</i>
                      <span>
                      Thanh toán
                      </span>
                                                    <i class=\"material-icons sub-tabs-";
        // line 818
        echo "arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-53\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"54\" id=\"subtab-AdminPayment\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/payment_methods?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Phương thức thanh toán
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"55\" id=\"subtab-AdminPaymentPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/preferences?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tùy chọn
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"56\" id=\"subtab-AdminInternational\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/localization/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-language\">language</i>
        ";
        // line 848
        echo "              <span>
                      Quốc tế
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-56\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"57\" id=\"subtab-AdminParentLocalization\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/localization/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Địa phương hóa
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"62\" id=\"subtab-AdminParentCountries\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/zones/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Địa phương
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"66\" id=\"subtab-AdminParentTaxes\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/taxes/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=";
        // line 876
        echo "\"link\"> Thuế
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"69\" id=\"subtab-AdminTranslations\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/translations/settings?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Dịch
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title link-active\" data-submenu=\"70\" id=\"tab-CONFIGURE\">
                <span class=\"title\">Cấu hình</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"71\" id=\"subtab-ShopParameters\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/preferences/preferences?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Thông số cửa hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collap";
        // line 914
        echo "se-71\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"72\" id=\"subtab-AdminParentPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/preferences/preferences?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Chung
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"75\" id=\"subtab-AdminParentOrderPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/order-preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cài đặt Đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"78\" id=\"subtab-AdminPPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/product-preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cài đặt Sản phẩm
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"79\" id=\"subtab-AdminParentCustomerPreferences\">
                          ";
        // line 943
        echo "      <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/customer-preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cài đặt Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"83\" id=\"subtab-AdminParentStores\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/contacts/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Liên hệ
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"86\" id=\"subtab-AdminParentMeta\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/seo-urls/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Truy cập &amp; SEO
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"89\" id=\"subtab-AdminParentSearchConf\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminSearchConf&amp;token=d6575dce6258e699bdc0ad45d2580f00\" class=\"link\"> Tìm kiếm
                                </a>
                              </li>

                                                                              </ul>
                           ";
        // line 972
        echo "             </li>
                                              
                  
                                                      
                                                          
                  <li class=\"link-levelone has_submenu link-active open ul-open\" data-submenu=\"92\" id=\"subtab-AdminAdvancedParameters\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/system-information/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-settings_applications\">settings_applications</i>
                      <span>
                      Thông số chi tiết
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_up
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-92\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"93\" id=\"subtab-AdminInformation\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/system-information/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Thông tin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo link-active\" data-submenu=\"94\" id=\"subtab-AdminPerformance\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/adv";
        // line 1000
        echo "anced/performance/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Performances
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"95\" id=\"subtab-AdminAdminPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/administration/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Quản trị
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"96\" id=\"subtab-AdminEmails\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/emails/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> E-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"97\" id=\"subtab-AdminImport\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/import/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Nhập vào
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-lev";
        // line 1031
        echo "eltwo\" data-submenu=\"98\" id=\"subtab-AdminParentEmployees\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Quản trị viên
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"102\" id=\"subtab-AdminParentRequestSql\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/sql-requests/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cơ sở dữ liệu
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"105\" id=\"subtab-AdminLogs\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/logs/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Nhật ký
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"106\" id=\"subtab-AdminWebservice\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/webservice-keys/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Webservice
                                </a>
                              </li>

                                                  ";
        // line 1060
        echo "                                                                                                                                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"110\" id=\"subtab-AdminFeatureFlag\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/feature-flags/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> New &amp; Experimental Features
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"111\" id=\"subtab-AdminParentSecurity\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/security/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Security
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                  </ul>
  </div>
  
</nav>


<div class=\"header-toolbar d-print-none\">
    
  <div class=\"container-fluid\">

    
      <nav aria-label=\"Breadcrumb\">
        <ol class=\"breadcrumb\">
                      <li class=\"breadcrumb-item\">Thông số chi tiết</li>
          
                      <li class=\"breadcrumb-item active\">
              <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" aria-current=\"page\">Performances</a>
            </li>
                  </ol>
      </nav>
    

    <div class=\"title-row\">
 ";
        // line 1103
        echo "     
          <h1 class=\"title\">
            Performances          </h1>
      

      
        <div class=\"toolbar-icons\">
          <div class=\"wrapper\">
            
                                                          <a
                  class=\"btn btn-primary pointer\"                  id=\"page-header-desc-configuration-clear_cache\"
                  href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/clear-cache?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"                  title=\"Xóa bộ nhớ đệm\"                                  >
                  <i class=\"material-icons\">delete</i>                  Xóa bộ nhớ đệm
                </a>
                                      
            
                              <a class=\"btn btn-outline-secondary btn-help btn-sidebar\" href=\"#\"
                   title=\"Giúp đỡ\"
                   data-toggle=\"sidebar\"
                   data-target=\"#right-sidebar\"
                   data-url=\"/admin215maemkvgadvcdvmub/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Fvn%252Fdoc%252FAdminAdvancedParametersPerformance%253Fversion%253D8.2.1%2526country%253Dvn/Gi%C3%BAp%20%C4%91%E1%BB%A1?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"
                   id=\"product_form_open_help\"
                >
                  Giúp đỡ
                </a>
                                    </div>
        </div>

      
    </div>
  </div>

  
  
  <div class=\"btn-floating\">
    <button class=\"btn btn-primary collapsed\" data-toggle=\"collapse\" data-target=\".btn-floating-container\" aria-expanded=\"false\">
      <i class=\"material-icons\">add</i>
    </button>
    <div class=\"btn-floating-container collapse\">
      <div class=\"btn-floating-menu\">
        
                              <a
              class=\"btn btn-floating-item   pointer\"              id=\"page-header-desc-floating-configuration-clear_cache\"
              href=\"/admin215maemkvgadvcdvm";
        // line 1146
        echo "ub/index.php/configure/advanced/performance/clear-cache?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"              title=\"Xóa bộ nhớ đệm\"            >
              Xóa bộ nhớ đệm
              <i class=\"material-icons\">delete</i>            </a>
                  
                              <a class=\"btn btn-floating-item btn-help btn-sidebar\" href=\"#\"
               title=\"Giúp đỡ\"
               data-toggle=\"sidebar\"
               data-target=\"#right-sidebar\"
               data-url=\"/admin215maemkvgadvcdvmub/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Fvn%252Fdoc%252FAdminAdvancedParametersPerformance%253Fversion%253D8.2.1%2526country%253Dvn/Gi%C3%BAp%20%C4%91%E1%BB%A1?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"
            >
              Giúp đỡ
            </a>
                        </div>
    </div>
  </div>
  
</div>

<div id=\"main-div\">
          
      <div class=\"content-div  \">

        

                                                        
        <div id=\"ajax_confirmation\" class=\"alert alert-success\" style=\"display: none;\"></div>
<div id=\"content-message-box\"></div>


  ";
        // line 1175
        $this->displayBlock('content_header', $context, $blocks);
        $this->displayBlock('content', $context, $blocks);
        $this->displayBlock('content_footer', $context, $blocks);
        $this->displayBlock('sidebar_right', $context, $blocks);
        echo "

        

      </div>
    </div>

  <div id=\"non-responsive\" class=\"js-non-responsive\">
  <h1>Oh, Không!</h1>
  <p class=\"mt-3\">
    Phiên bản dành cho điện thoại di động của trang này chưa có.
  </p>
  <p class=\"mt-2\">
    Vui lòng sử dụng một máy tính để bàn để truy cập vào trang này, cho đến khi được điều chỉnh cho điện thoại di động.
  </p>
  <p class=\"mt-2\">
    Cảm ơn.
  </p>
  <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\" class=\"btn btn-primary py-1 mt-3\">
    <i class=\"material-icons rtl-flip\">arrow_back</i>
    Quay lại
  </a>
</div>
  <div class=\"mobile-layer\"></div>

      <div id=\"footer\" class=\"bootstrap\">
    
</div>
  

      <div class=\"bootstrap\">
      
    </div>
  
";
        // line 1209
        $this->displayBlock('javascripts', $context, $blocks);
        $this->displayBlock('extra_javascripts', $context, $blocks);
        $this->displayBlock('translate_javascripts', $context, $blocks);
        echo "</body>";
        echo "
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 102
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_extra_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 1175
    public function block_content_header($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_header"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_header"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_content_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_footer"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_footer"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_sidebar_right($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "sidebar_right"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "sidebar_right"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 1209
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_extra_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_translate_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "translate_javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "translate_javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "__string_template__b7c681687a3828023c2f5d26f4084713";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  1458 => 1209,  1389 => 1175,  1354 => 102,  1339 => 1209,  1299 => 1175,  1268 => 1146,  1223 => 1103,  1178 => 1060,  1147 => 1031,  1114 => 1000,  1084 => 972,  1053 => 943,  1022 => 914,  982 => 876,  952 => 848,  920 => 818,  888 => 788,  856 => 758,  824 => 728,  792 => 698,  752 => 660,  721 => 631,  689 => 601,  657 => 571,  624 => 540,  593 => 511,  561 => 481,  529 => 451,  478 => 402,  424 => 350,  380 => 308,  336 => 266,  293 => 225,  257 => 191,  237 => 173,  198 => 136,  159 => 102,  122 => 67,  95 => 42,  52 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{{ '<!DOCTYPE html>
<html lang=\"vn\">
<head>
  <meta charset=\"utf-8\">
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
<meta name=\"apple-mobile-web-app-capable\" content=\"yes\">
<meta name=\"robots\" content=\"NOFOLLOW, NOINDEX\">

<link rel=\"icon\" type=\"image/x-icon\" href=\"/img/favicon-admin.ico?v=1\" />
<link rel=\"apple-touch-icon\" href=\"/img/app_icon.png\" />

<title>Performances • Cửa hàng Handmade</title>

  <script type=\"text/javascript\">
    var help_class_name = \\'AdminPerformance\\';
    var iso_user = \\'vn\\';
    var lang_is_rtl = \\'0\\';
    var full_language_code = \\'vi-vn\\';
    var full_cldr_language_code = \\'vi-VN\\';
    var country_iso_code = \\'VN\\';
    var _PS_VERSION_ = \\'8.2.1\\';
    var roundMode = 2;
    var youEditFieldFor = \\'\\';
        var new_order_msg = \\'A new order has been placed on your store.\\';
    var order_number_msg = \\'Số đơn hàng: \\';
    var total_msg = \\'Tổng cộng: \\';
    var from_msg = \\'Từ: \\';
    var see_order_msg = \\'Xem đơn hàng này\\';
    var new_customer_msg = \\'A new customer registered on your store.\\';
    var customer_name_msg = \\'Tên khách hàng: \\';
    var new_msg = \\'A new message was posted on your store.\\';
    var see_msg = \\'Đọc tin nhắn này\\';
    var token = \\'f820703dd1b77a5a458ca4879b8a6ddf\\';
    var currentIndex = \\'index.php?controller=AdminPerformance\\';
    var employee_token = \\'415024d6fd8fdec0828a6c4717583310\\';
    var choose_language_translate = \\'Chọn ngôn ngữ:\\';
    var default_language = \\'1\\';
    var admin_modules_link = \\'/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\\';
    var admin_notification_get_link = \\'/admin215maemkvgadvcdvmub/index.php/common/notifications?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\\';
    var admin_notification_push_link = adminNotificationPushLink = \\'/admin215maemkvgadvcdvmub/index.php/common/notifications/ack?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\\';
    var tab_modules_list = \\'\\';
    ' | raw }}{{ 'var update_success_msg = \\'Cập nhật thành công\\';
    var search_product_msg = \\'Tìm kiếm một sản phẩm\\';
  </script>



<link
      rel=\"preload\"
      href=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/2d8017489da689caedc1.preload..woff2\"
      as=\"font\"
      crossorigin
    >
      <link href=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/create_product_default_theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/chosen/jquery.chosen.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/fancybox/jquery.fancybox.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/blockwishlist/public/backoffice.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin215maemkvgadvcdvmub/themes/default/css/vendor/nv.d3.css\" rel=\"stylesheet\" type=\"text/css\"/>
  
  <script type=\"text/javascript\">
var baseAdminDir = \"\\\\/admin215maemkvgadvcdvmub\\\\/\";
var baseDir = \"\\\\/\";
var changeFormLanguageUrl = \"\\\\/admin215maemkvgadvcdvmub\\\\/index.php\\\\/configure\\\\/advanced\\\\/employees\\\\/change-form-language?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\";
var currency = {\"iso_code\":\"VND\",\"sign\":\"\\\\u20ab\",\"name\":\"\\\\u0110\\\\u1ed3ng Vi\\\\u1ec7t Nam\",\"format\":null};
var currency_specifications = {\"symbol\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"currencyCode\":\"VND\",\"currencySymbol\":\"\\\\u20ab\",\"numberSymbols\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.00\\\\u00a0\\\\u00a4\",\"negativePattern\":\"-#,##0.00\\\\u00a0\\\\u00a4\",\"maxFractionDigits\":0,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var number_specifications = {\"symbol\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"numberSymbols\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.###\",\"negativePattern\":\"-' | raw }}{{ '#,##0.###\",\"maxFractionDigits\":3,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var prestashop = {\"debug\":true};
var show_new_customers = \"1\";
var show_new_messages = \"1\";
var show_new_orders = \"1\";
</script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/main.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/jquery.chosen.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/fancybox/jquery.fancybox.js\"></script>
<script type=\"text/javascript\" src=\"/js/admin.js?v=8.2.1\"></script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/cldr.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/tools.js?v=8.2.1\"></script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/new-theme/public/create_product.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/modules/blockwishlist/public/vendors.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_emailalerts/js/admin/ps_emailalerts.js\"></script>
<script type=\"text/javascript\" src=\"/js/vendor/d3.v3.min.js\"></script>
<script type=\"text/javascript\" src=\"/admin215maemkvgadvcdvmub/themes/default/js/vendor/nv.d3.min.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/favico.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/ps_faviconnotificationbo.js\"></script>

  <script>
  if (undefined !== ps_faviconnotificationbo) {
    ps_faviconnotificationbo.initialize({
      backgroundColor: \\'#DF0067\\',
      textColor: \\'#FFFFFF\\',
      notificationGetUrl: \\'/admin215maemkvgadvcdvmub/index.php/common/notifications?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\\',
      CHECKBOX_ORDER: 1,
      CHECKBOX_CUSTOMER: 1,
      CHECKBOX_MESSAGE: 1,
      timer: 120000, // Refresh every 2 minutes
    });
  }
</script>


' | raw }}{% block stylesheets %}{% endblock %}{% block extra_stylesheets %}{% endblock %}</head>{{ '

<body
  class=\"lang-vn adminperformance developer-mode\"
  data-base-url=\"/admin215maemkvgadvcdvmub/index.php\"  data-token=\"dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\">

  <header id=\"header\" class=\"d-print-none\">

    <nav id=\"header_infos\" class=\"main-header\">
      <button class=\"btn btn-primary-reverse onclick btn-lg unbind ajax-spinner\"></button>

            <i class=\"material-icons js-mobile-menu\">menu</i>
      <a id=\"header_logo\" class=\"logo float-left\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\"></a>
      <span id=\"shop_version\">8.2.1</span>

      <div class=\"component\" id=\"quick-access-container\">
        <div class=\"dropdown quick-accesses\">
  <button class=\"btn btn-link btn-sm dropdown-toggle\" type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" id=\"quick_select\">
    Truy cập nhanh
  </button>
  <div class=\"dropdown-menu\">
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Các mô-đun đã cài đặt\"
      >Các mô-đun đã cài đặt</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories/new?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Danh mục mới\"
      >Danh mục mới</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=7a704a7975b60b7ac04a08addbbe90bb\"
                 data-item=\"Phiếu giảm giá mới\"
      >Phiếu giảm giá mới</a>
          <a class=\"dropdown-item quick-row-link new-product-button\"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmu' | raw }}{{ 'b/index.php/sell/catalog/products-v2/create?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Sản phẩm mới\"
      >Sản phẩm mới</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\"
                 data-item=\"Định giá danh mục\"
      >Định giá danh mục</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/orders?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Đơn hàng\"
      >Đơn hàng</a>
        <div class=\"dropdown-divider\"></div>
          <a id=\"quick-add-link\"
        class=\"dropdown-item js-quick-link\"
        href=\"#\"
        data-rand=\"17\"
        data-icon=\"icon-AdminAdvancedParameters\"
        data-method=\"add\"
        data-url=\"index.php/configure/advanced/performance/?-M4tc6TCStlU4\"
        data-post-link=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\"
        data-prompt-text=\"Vui lòng đặt tên phím tắt này:\"
        data-link=\"Performances - Dạng danh mục\"
      >
        <i class=\"material-icons\">add_circle</i>
        Add current page to Quick Access
      </a>
        <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\">
      <i class=\"material-icons\">settings</i>
      Manage your quick accesses
    </a>
  </div>
</div>
      </div>
      <div class=\"component component-search\" id=\"header-search-container\">
        <div class=\"component-search-body\">
          <div class=\"component-search-top\">
            <form id=\"header_search\"
      class=\"bo_search_form dropdown-form js-dropdown-form col' | raw }}{{ 'lapsed\"
      method=\"post\"
      action=\"/admin215maemkvgadvcdvmub/index.php?controller=AdminSearch&amp;token=6b10af5a13a015f42cfff6f758e447b3\"
      role=\"search\">
  <input type=\"hidden\" name=\"bo_search_type\" id=\"bo_search_type\" class=\"js-search-type\" />
    <div class=\"input-group\">
    <input type=\"text\" class=\"form-control js-form-search\" id=\"bo_query\" name=\"bo_query\" value=\"\" placeholder=\"Tìm kiếm (ví dụ: tham chiếu sản phẩm, tên khách hàng...)\" aria-label=\"Searchbar\">
    <div class=\"input-group-append\">
      <button type=\"button\" class=\"btn btn-outline-secondary dropdown-toggle js-dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
        Mọi nơi
      </button>
      <div class=\"dropdown-menu js-items-list\">
        <a class=\"dropdown-item\" data-item=\"Mọi nơi\" href=\"#\" data-value=\"0\" data-placeholder=\"Bạn đang tìm kiếm thứ gì?\" data-icon=\"icon-search\"><i class=\"material-icons\">search</i> Mọi nơi</a>
        <div class=\"dropdown-divider\"></div>
        <a class=\"dropdown-item\" data-item=\"Danh mục\" href=\"#\" data-value=\"1\" data-placeholder=\"Product name, reference, etc.\" data-icon=\"icon-book\"><i class=\"material-icons\">store_mall_directory</i> Danh mục</a>
        <a class=\"dropdown-item\" data-item=\"Khách hàng bằng tên\" href=\"#\" data-value=\"2\" data-placeholder=\"Tên\" data-icon=\"icon-group\"><i class=\"material-icons\">group</i> Khách hàng bằng tên</a>
        <a class=\"dropdown-item\" data-item=\"Khách hàng bằng địa chỉ Ip\" href=\"#\" data-value=\"6\" data-placeholder=\"123.45.67.89\" data-icon=\"icon-desktop\"><i class=\"material-icons\">desktop_mac</i> Khách hàng theo địa chỉ IP</a>
        <a class=\"dropdown-item\" data-item=\"Đơn hàng\" href=\"#\" data-value=\"3\" data-placeholder=\"ID đơn đặt hàng\" data-icon=\"icon-credit-card\"><i class=\"material-icons\">shopping_basket</i> Đơn hàng</a>
        <a class=\"dropdown-item\" data-item=\"Biên nhận\" href=\"#\" data-value=\"4\" data-p' | raw }}{{ 'laceholder=\"Số hóa đơn\" data-icon=\"icon-book\"><i class=\"material-icons\">book</i> Biên nhận</a>
        <a class=\"dropdown-item\" data-item=\"Giỏ hàng\" href=\"#\" data-value=\"5\" data-placeholder=\"Mã ID thẻ\" data-icon=\"icon-shopping-cart\"><i class=\"material-icons\">shopping_cart</i> Giỏ hàng</a>
        <a class=\"dropdown-item\" data-item=\"Các mô-đun\" href=\"#\" data-value=\"7\" data-placeholder=\"Tên module\" data-icon=\"icon-puzzle-piece\"><i class=\"material-icons\">extension</i> Các mô-đun</a>
      </div>
      <button class=\"btn btn-primary\" type=\"submit\"><span class=\"d-none\">TÌM KIẾM</span><i class=\"material-icons\">search</i></button>
    </div>
  </div>
</form>

<script type=\"text/javascript\">
 \$(document).ready(function(){
    \$(\\'#bo_query\\').one(\\'click\\', function() {
    \$(this).closest(\\'form\\').removeClass(\\'collapsed\\');
  });
});
</script>
            <button class=\"component-search-cancel d-none\">Hủy</button>
          </div>

          <div class=\"component-search-quickaccess d-none\">
  <p class=\"component-search-title\">Truy cập nhanh</p>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Các mô-đun đã cài đặt\"
    >Các mô-đun đã cài đặt</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories/new?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Danh mục mới\"
    >Danh mục mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=7a704a7975b60b7ac04a08addbbe90bb\"
             data-item=\"Phiếu giảm giá mới\"
    >Phiếu giảm giá mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.by' | raw }}{{ 'ethost7.com/admin215maemkvgadvcdvmub/index.php/sell/catalog/products-v2/create?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Sản phẩm mới\"
    >Sản phẩm mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\"
             data-item=\"Định giá danh mục\"
    >Định giá danh mục</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/orders?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Đơn hàng\"
    >Đơn hàng</a>
    <div class=\"dropdown-divider\"></div>
      <a id=\"quick-add-link\"
      class=\"dropdown-item js-quick-link\"
      href=\"#\"
      data-rand=\"134\"
      data-icon=\"icon-AdminAdvancedParameters\"
      data-method=\"add\"
      data-url=\"index.php/configure/advanced/performance/?-M4tc6TCStlU4\"
      data-post-link=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\"
      data-prompt-text=\"Vui lòng đặt tên phím tắt này:\"
      data-link=\"Performances - Dạng danh mục\"
    >
      <i class=\"material-icons\">add_circle</i>
      Add current page to Quick Access
    </a>
    <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\">
    <i class=\"material-icons\">settings</i>
    Manage your quick accesses
  </a>
</div>
        </div>

        <div class=\"component-search-background d-none\"></div>
      </div>

              <div class=\"component hide-mobile-sm\" id=\"header-debug-mode-container\">
          <a class=\"link shop-state\"
             id=\"debug-mode\"
             data-toggle=\"pstooltip\"
             data-placement=\"bottom\"
       ' | raw }}{{ '      data-html=\"true\"
             title=\"<p class=&quot;text-left&quot;><strong>Your store is in debug mode.</strong></p><p class=&quot;text-left&quot;>Tất cả lỗi và tin nhắn PHP đều được hiển thị. Khi bạn không còn cần chúng nữa, &lt;strong&gt;hãy tắt&lt;/strong&gt; chế độ này.</p>\"
             href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"
          >
            <i class=\"material-icons\">bug_report</i>
            <span>Chế độ gỡ lỗi</span>
          </a>
        </div>
      
      
      <div class=\"header-right\">
                  <div class=\"component\" id=\"header-shop-list-container\">
              <div class=\"shop-list\">
    <a class=\"link\" id=\"header_shopname\" href=\"https://handmade.byethost7.com/\" target= \"_blank\">
      <i class=\"material-icons\">visibility</i>
      <span>View my store</span>
    </a>
  </div>
          </div>
                          <div class=\"component header-right-component\" id=\"header-notifications-container\">
            <div id=\"notif\" class=\"notification-center dropdown dropdown-clickable\">
  <button class=\"btn notification js-notification dropdown-toggle\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">notifications_none</i>
    <span id=\"notifications-total\" class=\"count hide\">0</span>
  </button>
  <div class=\"dropdown-menu dropdown-menu-right js-notifs_dropdown\">
    <div class=\"notifications\">
      <ul class=\"nav nav-tabs\" role=\"tablist\">
                          <li class=\"nav-item\">
            <a
              class=\"nav-link active\"
              id=\"orders-tab\"
              data-toggle=\"tab\"
              data-type=\"order\"
              href=\"#orders-notifications\"
              role=\"tab\"
            >
              Đơn hàng<span id=\"_nb_new_orders_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              cla' | raw }}{{ 'ss=\"nav-link \"
              id=\"customers-tab\"
              data-toggle=\"tab\"
              data-type=\"customer\"
              href=\"#customers-notifications\"
              role=\"tab\"
            >
              Khách hàng<span id=\"_nb_new_customers_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              class=\"nav-link \"
              id=\"messages-tab\"
              data-toggle=\"tab\"
              data-type=\"customer_message\"
              href=\"#messages-notifications\"
              role=\"tab\"
            >
              Tin nhắn<span id=\"_nb_new_messages_\"></span>
            </a>
          </li>
                        </ul>

      <!-- Tab panes -->
      <div class=\"tab-content\">
                          <div class=\"tab-pane active empty\" id=\"orders-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Không có đơn hàng mới vào lúc này :(<br>
              Bạn đã kiểm tra <strong><a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarts&action=filterOnlyAbandonedCarts&token=2a7becab61885196cd59da4ff164d774\">giỏ hàng chưa được thanh toán</a></strong>?<br>Đơn hàng tiếp theo của bạn có thể ẩn ở đó!
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"customers-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Không có khách hàng mới vào lúc này :(<br>
              Gần đây bạn có hoạt động trên mạng xã hội không?
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"messages-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Không có tin nhắn mới vào lúc này.<br>' | raw }}{{ '
              Có vẻ như tất cả khách hàng của bạn đều hài lòng :)
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                        </div>
    </div>
  </div>
</div>

  <script type=\"text/html\" id=\"order-notification-template\">
    <a class=\"notif\" href=\\'order_url\\'>
      #_id_order_ -
      từ <strong>_customer_name_</strong> (_iso_code_)_carrier_
      <strong class=\"float-sm-right\">_total_paid_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"customer-notification-template\">
    <a class=\"notif\" href=\\'customer_url\\'>
      #_id_customer_ - <strong>_customer_name_</strong>_company_ - đã đăng ký <strong>_date_add_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"message-notification-template\">
    <a class=\"notif\" href=\\'message_url\\'>
    <span class=\"message-notification-status _status_\">
      <i class=\"material-icons\">fiber_manual_record</i> _status_
    </span>
      - <strong>_customer_name_</strong> (_company_) - <i class=\"material-icons\">access_time</i> _date_add_
    </a>
  </script>
          </div>
        
        <div class=\"component\" id=\"header-employee-container\">
          <div class=\"dropdown employee-dropdown\">
  <div class=\"rounded-circle person\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">account_circle</i>
  </div>
  <div class=\"dropdown-menu dropdown-menu-right\">
    <div class=\"employee-wrapper-avatar\">
      <div class=\"employee-top\">
        <span class=\"employee-avatar\"><img class=\"avatar rounded-circle\" src=\"https://handmade.byethost7.com/img/e/1.jpg\" alt=\"HT\" /></span>
        <span class=\"employee_profile\">Welcome back HT</span>
      </div>

      <a class=\"dropdown-item employee-link profile-link\" href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/1/edit?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\">
      <i class=\"material-icons\">edit</i>
      <span>Hồ sơ của bạn</span>
    </a>
    </div>

   ' | raw }}{{ ' <p class=\"divider\"></p>

    
    <a class=\"dropdown-item employee-link text-center\" id=\"header_logout\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminLogin&amp;logout=1&amp;token=fb14f2ab99b85be3de48867b6d66a09b\">
      <i class=\"material-icons d-lg-none\">power_settings_new</i>
      <span>Đăng xuất</span>
    </a>
  </div>
</div>
        </div>
              </div>
    </nav>
  </header>

  <nav class=\"nav-bar d-none d-print-none d-md-block\">
  <span class=\"menu-collapse\" data-toggle-url=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/toggle-navigation?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\">
    <i class=\"material-icons rtl-flip\">chevron_left</i>
    <i class=\"material-icons rtl-flip\">chevron_left</i>
  </span>

  <div class=\"nav-bar-overflow\">
      <div class=\"logo-container\">
          <a id=\"header_logo\" class=\"logo float-left\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\"></a>
          <span id=\"shop_version\" class=\"header-version\">8.2.1</span>
      </div>

      <ul class=\"main-menu\">
              
                    
                    
          
            <li class=\"link-levelone\" data-submenu=\"1\" id=\"tab-AdminDashboard\">
              <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\" class=\"link\" >
                <i class=\"material-icons\">trending_up</i> <span>Bảng điều khiển</span>
              </a>
            </li>

          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"2\" id=\"tab-SELL\">
                <span class=\"title\">Bán hàng</span>
            </li>

                              
                  
                                                      
     ' | raw }}{{ '             
                  <li class=\"link-levelone has_submenu\" data-submenu=\"3\" id=\"subtab-AdminParentOrders\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-shopping_basket\">shopping_basket</i>
                      <span>
                      Đơn hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-3\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"4\" id=\"subtab-AdminOrders\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"5\" id=\"subtab-AdminInvoices\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/invoices/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Biên nhận
                                </a>
                              </li>

                                                                                  
                              
                                    ' | raw }}{{ '                        
                              <li class=\"link-leveltwo\" data-submenu=\"6\" id=\"subtab-AdminSlip\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/credit-slips/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Phiếu tín dụng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"7\" id=\"subtab-AdminDeliverySlip\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/delivery-slips/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Phiếu giao hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"8\" id=\"subtab-AdminCarts\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarts&amp;token=2a7becab61885196cd59da4ff164d774\" class=\"link\"> Giỏ hàng
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"9\" id=\"subtab-AdminCatalog\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/products?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
      ' | raw }}{{ '                <i class=\"material-icons mi-store\">store</i>
                      <span>
                      Danh mục
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-9\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"10\" id=\"subtab-AdminProducts\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/products?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Sản phẩm
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"11\" id=\"subtab-AdminCategories\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Danh mục
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"12\" id=\"subtab-AdminTracking\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/monitoring/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TC' | raw }}{{ 'StlU4\" class=\"link\"> Giám sát
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"13\" id=\"subtab-AdminParentAttributesGroups\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminAttributesGroups&amp;token=88180218e6fe9204d48a37ceedbc4faa\" class=\"link\"> Thuộc tính &amp; Tính năng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"16\" id=\"subtab-AdminParentManufacturers\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/brands/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Thương hiệu &amp; Nhà cung cấp
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"19\" id=\"subtab-AdminAttachments\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/attachments/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tập tin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li clas' | raw }}{{ 's=\"link-leveltwo\" data-submenu=\"20\" id=\"subtab-AdminParentCartRules\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;token=7a704a7975b60b7ac04a08addbbe90bb\" class=\"link\"> Giảm giá
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"23\" id=\"subtab-AdminStockManagement\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/stocks/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> kho
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"24\" id=\"subtab-AdminParentCustomer\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customers/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-account_circle\">account_circle</i>
                      <span>
                      Khách hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-24\" class=\"submenu panel-collapse\">
                                      ' | raw }}{{ '                
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"25\" id=\"subtab-AdminCustomers\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customers/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"26\" id=\"subtab-AdminAddresses\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/addresses/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Địa chỉ
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"28\" id=\"subtab-AdminParentCustomerThreads\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCustomerThreads&amp;token=adc70750b666c5afa47e18a69de25c13\" class=\"link\">
                      <i class=\"material-icons mi-chat\">chat</i>
                      <span>
                      Dịch vụ Khách hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                            ' | raw }}{{ '                </i>
                                            </a>
                                              <ul id=\"collapse-28\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"29\" id=\"subtab-AdminCustomerThreads\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCustomerThreads&amp;token=adc70750b666c5afa47e18a69de25c13\" class=\"link\"> Dịch vụ Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"30\" id=\"subtab-AdminOrderMessage\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customer-service/order-messages/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tin nhắn đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"31\" id=\"subtab-AdminReturn\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminReturn&amp;token=c31dbbe79200d068dd2a4993baa1e808\" class=\"link\"> Hàng hóa trả lại
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                 ' | raw }}{{ '             
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"32\" id=\"subtab-AdminStats\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\" class=\"link\">
                      <i class=\"material-icons mi-assessment\">assessment</i>
                      <span>
                      Statistiques
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"37\" id=\"tab-IMPROVE\">
                <span class=\"title\">Cải thiện</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"38\" id=\"subtab-AdminParentModulesSf\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Các mô-đun
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                         ' | raw }}{{ '                   </a>
                                              <ul id=\"collapse-38\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"39\" id=\"subtab-AdminModulesSf\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Module Manager
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"43\" id=\"subtab-AdminParentThemes\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/themes/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-desktop_mac\">desktop_mac</i>
                      <span>
                      Thiết kế
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-43\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"129\" ' | raw }}{{ 'id=\"subtab-AdminThemesParent\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/themes/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Chủ đề &amp; Logo
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"45\" id=\"subtab-AdminParentMailTheme\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/mail_theme/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Email Theme
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"47\" id=\"subtab-AdminCmsContent\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/cms-pages/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Các trang
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"48\" id=\"subtab-AdminModulesPositions\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/modules/positions/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Vị trí
                                </a>
                              </li>

                                                                                  
       ' | raw }}{{ '                       
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"49\" id=\"subtab-AdminImages\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminImages&amp;token=b944ca6dad66f4cd0c3efb16ba0ede4b\" class=\"link\"> Cài đặt hình ảnh
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"118\" id=\"subtab-AdminLinkWidget\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/modules/link-widget/list?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Danh Sách Liên Kết
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"50\" id=\"subtab-AdminParentShipping\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarriers&amp;token=dc7fb4d7a58f402b0c7948958780abca\" class=\"link\">
                      <i class=\"material-icons mi-local_shipping\">local_shipping</i>
                      <span>
                      Vận chuyển
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
   ' | raw }}{{ '                                         </a>
                                              <ul id=\"collapse-50\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"51\" id=\"subtab-AdminCarriers\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarriers&amp;token=dc7fb4d7a58f402b0c7948958780abca\" class=\"link\"> Cty vận chuyển
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"52\" id=\"subtab-AdminShipping\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/shipping/preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tùy chọn
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"53\" id=\"subtab-AdminParentPayment\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/payment_methods?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-payment\">payment</i>
                      <span>
                      Thanh toán
                      </span>
                                                    <i class=\"material-icons sub-tabs-' | raw }}{{ 'arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-53\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"54\" id=\"subtab-AdminPayment\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/payment_methods?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Phương thức thanh toán
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"55\" id=\"subtab-AdminPaymentPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/preferences?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Tùy chọn
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"56\" id=\"subtab-AdminInternational\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/localization/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-language\">language</i>
        ' | raw }}{{ '              <span>
                      Quốc tế
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-56\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"57\" id=\"subtab-AdminParentLocalization\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/localization/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Địa phương hóa
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"62\" id=\"subtab-AdminParentCountries\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/zones/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Địa phương
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"66\" id=\"subtab-AdminParentTaxes\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/taxes/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=' | raw }}{{ '\"link\"> Thuế
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"69\" id=\"subtab-AdminTranslations\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/translations/settings?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Dịch
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title link-active\" data-submenu=\"70\" id=\"tab-CONFIGURE\">
                <span class=\"title\">Cấu hình</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"71\" id=\"subtab-ShopParameters\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/preferences/preferences?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Thông số cửa hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collap' | raw }}{{ 'se-71\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"72\" id=\"subtab-AdminParentPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/preferences/preferences?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Chung
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"75\" id=\"subtab-AdminParentOrderPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/order-preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cài đặt Đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"78\" id=\"subtab-AdminPPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/product-preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cài đặt Sản phẩm
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"79\" id=\"subtab-AdminParentCustomerPreferences\">
                          ' | raw }}{{ '      <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/customer-preferences/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cài đặt Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"83\" id=\"subtab-AdminParentStores\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/contacts/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Liên hệ
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"86\" id=\"subtab-AdminParentMeta\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/seo-urls/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Truy cập &amp; SEO
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"89\" id=\"subtab-AdminParentSearchConf\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminSearchConf&amp;token=d6575dce6258e699bdc0ad45d2580f00\" class=\"link\"> Tìm kiếm
                                </a>
                              </li>

                                                                              </ul>
                           ' | raw }}{{ '             </li>
                                              
                  
                                                      
                                                          
                  <li class=\"link-levelone has_submenu link-active open ul-open\" data-submenu=\"92\" id=\"subtab-AdminAdvancedParameters\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/system-information/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\">
                      <i class=\"material-icons mi-settings_applications\">settings_applications</i>
                      <span>
                      Thông số chi tiết
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_up
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-92\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"93\" id=\"subtab-AdminInformation\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/system-information/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Thông tin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo link-active\" data-submenu=\"94\" id=\"subtab-AdminPerformance\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/adv' | raw }}{{ 'anced/performance/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Performances
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"95\" id=\"subtab-AdminAdminPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/administration/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Quản trị
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"96\" id=\"subtab-AdminEmails\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/emails/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> E-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"97\" id=\"subtab-AdminImport\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/import/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Nhập vào
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-lev' | raw }}{{ 'eltwo\" data-submenu=\"98\" id=\"subtab-AdminParentEmployees\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Quản trị viên
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"102\" id=\"subtab-AdminParentRequestSql\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/sql-requests/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Cơ sở dữ liệu
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"105\" id=\"subtab-AdminLogs\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/logs/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Nhật ký
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"106\" id=\"subtab-AdminWebservice\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/webservice-keys/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Webservice
                                </a>
                              </li>

                                                  ' | raw }}{{ '                                                                                                                                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"110\" id=\"subtab-AdminFeatureFlag\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/feature-flags/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> New &amp; Experimental Features
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"111\" id=\"subtab-AdminParentSecurity\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/security/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" class=\"link\"> Security
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                  </ul>
  </div>
  
</nav>


<div class=\"header-toolbar d-print-none\">
    
  <div class=\"container-fluid\">

    
      <nav aria-label=\"Breadcrumb\">
        <ol class=\"breadcrumb\">
                      <li class=\"breadcrumb-item\">Thông số chi tiết</li>
          
                      <li class=\"breadcrumb-item active\">
              <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\" aria-current=\"page\">Performances</a>
            </li>
                  </ol>
      </nav>
    

    <div class=\"title-row\">
 ' | raw }}{{ '     
          <h1 class=\"title\">
            Performances          </h1>
      

      
        <div class=\"toolbar-icons\">
          <div class=\"wrapper\">
            
                                                          <a
                  class=\"btn btn-primary pointer\"                  id=\"page-header-desc-configuration-clear_cache\"
                  href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/clear-cache?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"                  title=\"Xóa bộ nhớ đệm\"                                  >
                  <i class=\"material-icons\">delete</i>                  Xóa bộ nhớ đệm
                </a>
                                      
            
                              <a class=\"btn btn-outline-secondary btn-help btn-sidebar\" href=\"#\"
                   title=\"Giúp đỡ\"
                   data-toggle=\"sidebar\"
                   data-target=\"#right-sidebar\"
                   data-url=\"/admin215maemkvgadvcdvmub/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Fvn%252Fdoc%252FAdminAdvancedParametersPerformance%253Fversion%253D8.2.1%2526country%253Dvn/Gi%C3%BAp%20%C4%91%E1%BB%A1?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"
                   id=\"product_form_open_help\"
                >
                  Giúp đỡ
                </a>
                                    </div>
        </div>

      
    </div>
  </div>

  
  
  <div class=\"btn-floating\">
    <button class=\"btn btn-primary collapsed\" data-toggle=\"collapse\" data-target=\".btn-floating-container\" aria-expanded=\"false\">
      <i class=\"material-icons\">add</i>
    </button>
    <div class=\"btn-floating-container collapse\">
      <div class=\"btn-floating-menu\">
        
                              <a
              class=\"btn btn-floating-item   pointer\"              id=\"page-header-desc-floating-configuration-clear_cache\"
              href=\"/admin215maemkvgadvcdvm' | raw }}{{ 'ub/index.php/configure/advanced/performance/clear-cache?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"              title=\"Xóa bộ nhớ đệm\"            >
              Xóa bộ nhớ đệm
              <i class=\"material-icons\">delete</i>            </a>
                  
                              <a class=\"btn btn-floating-item btn-help btn-sidebar\" href=\"#\"
               title=\"Giúp đỡ\"
               data-toggle=\"sidebar\"
               data-target=\"#right-sidebar\"
               data-url=\"/admin215maemkvgadvcdvmub/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Fvn%252Fdoc%252FAdminAdvancedParametersPerformance%253Fversion%253D8.2.1%2526country%253Dvn/Gi%C3%BAp%20%C4%91%E1%BB%A1?_token=dvlIhrzkbR2qsVenstDSjuZPeMD_NB-M4tc6TCStlU4\"
            >
              Giúp đỡ
            </a>
                        </div>
    </div>
  </div>
  
</div>

<div id=\"main-div\">
          
      <div class=\"content-div  \">

        

                                                        
        <div id=\"ajax_confirmation\" class=\"alert alert-success\" style=\"display: none;\"></div>
<div id=\"content-message-box\"></div>


  ' | raw }}{% block content_header %}{% endblock %}{% block content %}{% endblock %}{% block content_footer %}{% endblock %}{% block sidebar_right %}{% endblock %}{{ '

        

      </div>
    </div>

  <div id=\"non-responsive\" class=\"js-non-responsive\">
  <h1>Oh, Không!</h1>
  <p class=\"mt-3\">
    Phiên bản dành cho điện thoại di động của trang này chưa có.
  </p>
  <p class=\"mt-2\">
    Vui lòng sử dụng một máy tính để bàn để truy cập vào trang này, cho đến khi được điều chỉnh cho điện thoại di động.
  </p>
  <p class=\"mt-2\">
    Cảm ơn.
  </p>
  <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\" class=\"btn btn-primary py-1 mt-3\">
    <i class=\"material-icons rtl-flip\">arrow_back</i>
    Quay lại
  </a>
</div>
  <div class=\"mobile-layer\"></div>

      <div id=\"footer\" class=\"bootstrap\">
    
</div>
  

      <div class=\"bootstrap\">
      
    </div>
  
' | raw }}{% block javascripts %}{% endblock %}{% block extra_javascripts %}{% endblock %}{% block translate_javascripts %}{% endblock %}</body>{{ '
</html>' | raw }}", "__string_template__b7c681687a3828023c2f5d26f4084713", "");
    }
}
