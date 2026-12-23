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

/* __string_template__75ecfb16cbd11977ec89517736cd3cd5 */
class __TwigTemplate_f7485057fe789904dab808a3d76c2984 extends Template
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

<title>Đơn hàng • Cửa hàng Handmade</title>

  <script type=\"text/javascript\">
    var help_class_name = 'AdminOrders';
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
    var token = 'eea0a522f1ea617c7d8c227149c169f2';
    var currentIndex = 'index.php?controller=AdminOrders';
    var employee_token = '415024d6fd8fdec0828a6c4717583310';
    var choose_language_translate = 'Chọn ngôn ngữ:';
    var default_language = '1';
    var admin_modules_link = '/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg';
    var admin_notification_get_link = '/admin215maemkvgadvcdvmub/index.php/common/notifications?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg';
    var admin_notification_push_link = adminNotificationPushLink = '/admin215maemkvgadvcdvmub/index.php/common/notifications/ack?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg';
    var tab_modules_list = '';
    var update_";
        // line 42
        echo "success_msg = 'Cập nhật thành công';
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
      <link href=\"/modules/psgdpr/views/css/overrideAddress.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin215maemkvgadvcdvmub/themes/default/css/vendor/nv.d3.css\" rel=\"stylesheet\" type=\"text/css\"/>
  
  <script type=\"text/javascript\">
var baseAdminDir = \"\\/admin215maemkvgadvcdvmub\\/\";
var baseDir = \"\\/\";
var changeFormLanguageUrl = \"\\/admin215maemkvgadvcdvmub\\/index.php\\/configure\\/advanced\\/employees\\/change-form-language?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\";
var currency = {\"iso_code\":\"VND\",\"sign\":\"\\u20ab\",\"name\":\"\\u0110\\u1ed3ng Vi\\u1ec7t Nam\",\"format\":null};
var currency_specifications = {\"symbol\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"currencyCode\":\"VND\",\"currencySymbol\":\"\\u20ab\",\"numberSymbols\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.00\\u00a0\\u00a4\",\"negativePattern\":\"-#,##0.00\\u00a0\\u00a4\",\"maxFractionDigits\":0,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var number_specifications = {\"symbol\":[\",\",\".\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"numberSymbols\":[\",\",\".\",\";\",\"%\",\"-\",\"+\"";
        // line 68
        echo ",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.###\",\"negativePattern\":\"-#,##0.###\",\"maxFractionDigits\":3,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var prestashop = {\"debug\":false};
var psgdprNoAddresses = \"Customer data deleted by official GDPR module.\";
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
<script type=\"text/javascript\" src=\"/modules/psgdpr/views/js/overrideAddress.js\"></script>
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
      notificationGetUrl: '/admin215maemkvgadvcdvmub/index.php/common/notifications?_t";
        // line 95
        echo "oken=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg',
      CHECKBOX_ORDER: 1,
      CHECKBOX_CUSTOMER: 1,
      CHECKBOX_MESSAGE: 1,
      timer: 120000, // Refresh every 2 minutes
    });
  }
</script>


";
        // line 105
        $this->displayBlock('stylesheets', $context, $blocks);
        $this->displayBlock('extra_stylesheets', $context, $blocks);
        echo "</head>";
        echo "

<body
  class=\"lang-vn adminorders\"
  data-base-url=\"/admin215maemkvgadvcdvmub/index.php\"  data-token=\"YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\">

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
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/cat";
        // line 139
        echo "alog/products-v2/create?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Sản phẩm mới\"
      >Sản phẩm mới</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\"
                 data-item=\"Định giá danh mục\"
      >Định giá danh mục</a>
          <a class=\"dropdown-item quick-row-link  active\"
         href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/orders?token=00a4d0b7709d6beb76c564d833276dad\"
                 data-item=\"Đơn hàng\"
      >Đơn hàng</a>
        <div class=\"dropdown-divider\"></div>
          <a id=\"quick-remove-link\"
        class=\"dropdown-item js-quick-link\"
        href=\"#\"
        data-method=\"remove\"
        data-quicklink-id=\"1\"
        data-rand=\"143\"
        data-icon=\"icon-AdminParentOrders\"
        data-url=\"index.php/sell/orders\"
        data-post-link=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\"
        data-prompt-text=\"Vui lòng đặt tên phím tắt này:\"
        data-link=\"Đơn h&agrave;ng - Dạng danh mục\"
      >
        <i class=\"material-icons\">remove_circle_outline</i>
        Remove from Quick Access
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
      class=\"bo_search_form dropdown-form js-dropdown-form collapsed\"
";
        // line 178
        echo "      method=\"post\"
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
        <a class=\"dropdown-item\" data-item=\"Biên nhận\" href=\"#\" data-value=\"4\" data-placehold";
        // line 195
        echo "er=\"Số hóa đơn\" data-icon=\"icon-book\"><i class=\"material-icons\">book</i> Biên nhận</a>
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
       href=\"https://handmade.byethost7.";
        // line 229
        echo "com/admin215maemkvgadvcdvmub/index.php/sell/catalog/products-v2/create?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Sản phẩm mới\"
    >Sản phẩm mới</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\"
             data-item=\"Định giá danh mục\"
    >Định giá danh mục</a>
      <a class=\"dropdown-item quick-row-link active\"
       href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php/sell/orders?token=00a4d0b7709d6beb76c564d833276dad\"
             data-item=\"Đơn hàng\"
    >Đơn hàng</a>
    <div class=\"dropdown-divider\"></div>
      <a id=\"quick-remove-link\"
      class=\"dropdown-item js-quick-link\"
      href=\"#\"
      data-method=\"remove\"
      data-quicklink-id=\"1\"
      data-rand=\"161\"
      data-icon=\"icon-AdminParentOrders\"
      data-url=\"index.php/sell/orders\"
      data-post-link=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\"
      data-prompt-text=\"Vui lòng đặt tên phím tắt này:\"
      data-link=\"Đơn h&agrave;ng - Dạng danh mục\"
    >
      <i class=\"material-icons\">remove_circle_outline</i>
      Remove from Quick Access
    </a>
    <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminQuickAccesses&token=6a0e19eba80c2c921a97efb92275d696\">
    <i class=\"material-icons\">settings</i>
    Manage your quick accesses
  </a>
</div>
        </div>

        <div class=\"component-search-background d-none\"></div>
      </div>

      
      
      <div class=\"header-right\">
                  <div class=\"component\" id=\"header-shop-list-container\">
              <div class=\"shop-list\">
    <a class=\"link\" id=\"header_shopname\" href=\"https://handmade.byethost7";
        // line 271
        echo ".com/\" target= \"_blank\">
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
              class=\"nav-link \"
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
                          <div class=\"tab-pane active empty\" id=";
        // line 326
        echo "\"orders-notifications\" role=\"tabpanel\">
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
              Không có tin nhắn mới vào lúc này.<br>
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
    <a class=\"notif\" href='message_ur";
        // line 367
        echo "l'>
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

      <a class=\"dropdown-item employee-link profile-link\" href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/1/edit?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\">
      <i class=\"material-icons\">edit</i>
      <span>Hồ sơ của bạn</span>
    </a>
    </div>

    <p class=\"divider\"></p>

    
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
  <span class=\"menu-collapse\" data-toggle-url=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/toggle-navigation?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\">
    <i class=\"material-icons rtl-flip\">chevron_left</i>
    <i class=\"material-icons rtl-flip\">chevron_left</i>
  </span>

  <div class=\"nav-bar-overflow\">
     ";
        // line 415
        echo " <div class=\"logo-container\">
          <a id=\"header_logo\" class=\"logo float-left\" href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\"></a>
          <span id=\"shop_version\" class=\"header-version\">8.2.1</span>
      </div>

      <ul class=\"main-menu\">
              
                    
                    
          
            <li class=\"link-levelone\" data-submenu=\"1\" id=\"tab-AdminDashboard\">
              <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminDashboard&amp;token=c1b32f37f974128b008720f4d60292a8\" class=\"link\" >
                <i class=\"material-icons\">trending_up</i> <span>Bảng điều khiển</span>
              </a>
            </li>

          
                      
                                          
                    
          
            <li class=\"category-title link-active\" data-submenu=\"2\" id=\"tab-SELL\">
                <span class=\"title\">Bán hàng</span>
            </li>

                              
                  
                                                      
                                                          
                  <li class=\"link-levelone has_submenu link-active open ul-open\" data-submenu=\"3\" id=\"subtab-AdminParentOrders\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-shopping_basket\">shopping_basket</i>
                      <span>
                      Đơn hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_up
                                                            </i>
                                            </a>
                          ";
        // line 454
        echo "                    <ul id=\"collapse-3\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo link-active\" data-submenu=\"4\" id=\"subtab-AdminOrders\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"5\" id=\"subtab-AdminInvoices\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/invoices/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Biên nhận
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"6\" id=\"subtab-AdminSlip\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/credit-slips/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Phiếu tín dụng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"7\" id=\"subtab-AdminDeliverySlip\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/";
        // line 483
        echo "delivery-slips/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Phiếu giao hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"8\" id=\"subtab-AdminCarts\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarts&amp;token=2a7becab61885196cd59da4ff164d774\" class=\"link\"> Giỏ hàng
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"9\" id=\"subtab-AdminCatalog\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/products?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-store\">store</i>
                      <span>
                      Danh mục
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-9\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" da";
        // line 515
        echo "ta-submenu=\"10\" id=\"subtab-AdminProducts\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/products?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Sản phẩm
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"11\" id=\"subtab-AdminCategories\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/categories?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Danh mục
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"12\" id=\"subtab-AdminTracking\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/monitoring/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Giám sát
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"13\" id=\"subtab-AdminParentAttributesGroups\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminAttributesGroups&amp;token=88180218e6fe9204d48a37ceedbc4faa\" class=\"link\"> Thuộc tính &amp; Tính năng
                                </a>
                              </li>

                                                    ";
        // line 544
        echo "                              
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"16\" id=\"subtab-AdminParentManufacturers\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/catalog/brands/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Thương hiệu &amp; Nhà cung cấp
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"19\" id=\"subtab-AdminAttachments\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/attachments/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Tập tin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"20\" id=\"subtab-AdminParentCartRules\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCartRules&amp;token=7a704a7975b60b7ac04a08addbbe90bb\" class=\"link\"> Giảm giá
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"23\" id=\"subtab-AdminStockManagement\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/stocks/?_token=YFGTkyAPxWDSBkMa01ujQu5mX";
        // line 572
        echo "5WBvw81ajurtvTw6pg\" class=\"link\"> kho
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"24\" id=\"subtab-AdminParentCustomer\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customers/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-account_circle\">account_circle</i>
                      <span>
                      Khách hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-24\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"25\" id=\"subtab-AdminCustomers\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customers/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"26\" id=\"subtab-AdminAddresses\">
                  ";
        // line 605
        echo "              <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/addresses/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Địa chỉ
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
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-28\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"29\" id=\"subtab-AdminCustomerThreads\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCustomerThreads&amp;token=adc70750b666c5afa47e18a69de25c13\" class=\"link\"> Dịch vụ Khách hàng
                                </a>
                              </li>

                                ";
        // line 634
        echo "                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"30\" id=\"subtab-AdminOrderMessage\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/sell/customer-service/order-messages/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Tin nhắn đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"31\" id=\"subtab-AdminReturn\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminReturn&amp;token=c31dbbe79200d068dd2a4993baa1e808\" class=\"link\"> Hàng hóa trả lại
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"32\" id=\"subtab-AdminStats\">
                    <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminStats&amp;token=31fd3a90b4e55c8789a9f99bbcc505ec\" class=\"link\">
                      <i class=\"material-icons mi-assessment\">assessment</i>
                      <span>
                      Statistiques
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                               ";
        // line 664
        echo "                             </i>
                                            </a>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"37\" id=\"tab-IMPROVE\">
                <span class=\"title\">Cải thiện</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"38\" id=\"subtab-AdminParentModulesSf\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Các mô-đun
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-38\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"39\" id=\"subtab-AdminModulesSf\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/modules/manage?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Module Manager
                                </a>
                              </li>

                                                                                                                             ";
        // line 700
        echo "       </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"43\" id=\"subtab-AdminParentThemes\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/themes/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-desktop_mac\">desktop_mac</i>
                      <span>
                      Thiết kế
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-43\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"129\" id=\"subtab-AdminThemesParent\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/themes/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Chủ đề &amp; Logo
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"45\" id=\"subtab-AdminParentMailTheme\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/mail_theme/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Email";
        // line 729
        echo " Theme
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"47\" id=\"subtab-AdminCmsContent\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/cms-pages/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Các trang
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"48\" id=\"subtab-AdminModulesPositions\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/design/modules/positions/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Vị trí
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"49\" id=\"subtab-AdminImages\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminImages&amp;token=b944ca6dad66f4cd0c3efb16ba0ede4b\" class=\"link\"> Cài đặt hình ảnh
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"118\" id=\"subtab-AdminLinkWidget\">
   ";
        // line 761
        echo "                             <a href=\"/admin215maemkvgadvcdvmub/index.php/modules/link-widget/list?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Danh Sách Liên Kết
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
                                            </a>
                                              <ul id=\"collapse-50\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"51\" id=\"subtab-AdminCarriers\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminCarriers&amp;token=dc7fb4d7a58f402b0c7948958780abca\" class=\"link\"> Cty vận chuyển
                                </a>
                              </li>

                                                                            ";
        // line 790
        echo "      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"52\" id=\"subtab-AdminShipping\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/shipping/preferences/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Tùy chọn
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"53\" id=\"subtab-AdminParentPayment\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/payment_methods?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-payment\">payment</i>
                      <span>
                      Thanh toán
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-53\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"54\" id=\"subtab-AdminPayment\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/payment_methods?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Phương thức thanh";
        // line 819
        echo " toán
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"55\" id=\"subtab-AdminPaymentPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/payment/preferences?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Tùy chọn
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"56\" id=\"subtab-AdminInternational\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/localization/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-language\">language</i>
                      <span>
                      Quốc tế
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-56\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"57\" id=\"subtab-AdminParentLocalization\">
              ";
        // line 852
        echo "                  <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/localization/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Địa phương hóa
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"62\" id=\"subtab-AdminParentCountries\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/zones/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Địa phương
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"66\" id=\"subtab-AdminParentTaxes\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/taxes/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Thuế
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"69\" id=\"subtab-AdminTranslations\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/improve/international/translations/settings?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Dịch
                                </a>
                              </li>

                                                                              </ul>
                               ";
        // line 881
        echo "         </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"70\" id=\"tab-CONFIGURE\">
                <span class=\"title\">Cấu hình</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"71\" id=\"subtab-ShopParameters\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/preferences/preferences?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Thông số cửa hàng
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-71\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"72\" id=\"subtab-AdminParentPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/preferences/preferences?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Chung
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <";
        // line 918
        echo "li class=\"link-leveltwo\" data-submenu=\"75\" id=\"subtab-AdminParentOrderPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/order-preferences/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Cài đặt Đơn hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"78\" id=\"subtab-AdminPPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/product-preferences/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Cài đặt Sản phẩm
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"79\" id=\"subtab-AdminParentCustomerPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/customer-preferences/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Cài đặt Khách hàng
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"83\" id=\"subtab-AdminParentStores\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/contacts/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Liên hệ
                                </a>
               ";
        // line 945
        echo "               </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"86\" id=\"subtab-AdminParentMeta\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/shop/seo-urls/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Truy cập &amp; SEO
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"89\" id=\"subtab-AdminParentSearchConf\">
                                <a href=\"https://handmade.byethost7.com/admin215maemkvgadvcdvmub/index.php?controller=AdminSearchConf&amp;token=d6575dce6258e699bdc0ad45d2580f00\" class=\"link\"> Tìm kiếm
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"92\" id=\"subtab-AdminAdvancedParameters\">
                    <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/system-information/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\">
                      <i class=\"material-icons mi-settings_applications\">settings_applications</i>
                      <span>
                      Thông số chi tiết
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                           ";
        // line 976
        echo "                                         keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-92\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"93\" id=\"subtab-AdminInformation\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/system-information/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Thông tin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"94\" id=\"subtab-AdminPerformance\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/performance/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Performances
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"95\" id=\"subtab-AdminAdminPreferences\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/administration/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Quản trị
                                </a>
                              </li>

                                                                                  
                              
    ";
        // line 1006
        echo "                                                        
                              <li class=\"link-leveltwo\" data-submenu=\"96\" id=\"subtab-AdminEmails\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/emails/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> E-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"97\" id=\"subtab-AdminImport\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/import/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Nhập vào
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"98\" id=\"subtab-AdminParentEmployees\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/employees/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Quản trị viên
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"102\" id=\"subtab-AdminParentRequestSql\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/sql-requests/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Cơ sở dữ liệu
                                ";
        // line 1033
        echo "</a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"105\" id=\"subtab-AdminLogs\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/logs/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Nhật ký
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"106\" id=\"subtab-AdminWebservice\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/webservice-keys/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Webservice
                                </a>
                              </li>

                                                                                                                                                                                                                                                    
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"110\" id=\"subtab-AdminFeatureFlag\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/feature-flags/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> New &amp; Experimental Features
                                </a>
                              </li>

                                                                                  
                              
                                                  ";
        // line 1062
        echo "          
                              <li class=\"link-leveltwo\" data-submenu=\"111\" id=\"subtab-AdminParentSecurity\">
                                <a href=\"/admin215maemkvgadvcdvmub/index.php/configure/advanced/security/?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\" class=\"link\"> Security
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
                      <li class=\"breadcrumb-item\">Đơn hàng</li>
          
                  </ol>
      </nav>
    

    <div class=\"title-row\">
      
  
      <h1 class=\"title\">
      Đơn hàng    </h1>
  

      
        <div class=\"toolbar-icons\">
          <div class=\"wrapper\">
            
                                                          <a
                  class=\"btn btn-primary pointer\"                  id=\"page-header-desc-configuration-add\"
                  href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/new?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\"                  title=\"Thêm đơn hàng mới\"                                  >
                  <i class=\"material-icons\">add_circle_outline</i>                  Thêm đơn hàng mới
                </a>
                                      
            
                              <a class=\"btn btn-outline-secondary btn-help btn-sidebar\" href=\"#\"
                   title=\"Giúp đỡ\"
                   data-toggle=\"sidebar\"
                   data-target=\"#right-sidebar\"
                   data-url=\"/admin215maemkvgadvcdvmub/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Fvn%252Fdoc%252FAdminOrders%253Fvers";
        // line 1113
        echo "ion%253D8.2.1%2526country%253Dvn/Gi%C3%BAp%20%C4%91%E1%BB%A1?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\"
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
              class=\"btn btn-floating-item   pointer\"              id=\"page-header-desc-floating-configuration-add\"
              href=\"/admin215maemkvgadvcdvmub/index.php/sell/orders/new?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\"              title=\"Thêm đơn hàng mới\"            >
              Thêm đơn hàng mới
              <i class=\"material-icons\">add_circle_outline</i>            </a>
                  
                              <a class=\"btn btn-floating-item btn-help btn-sidebar\" href=\"#\"
               title=\"Giúp đỡ\"
               data-toggle=\"sidebar\"
               data-target=\"#right-sidebar\"
               data-url=\"/admin215maemkvgadvcdvmub/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Fvn%252Fdoc%252FAdminOrders%253Fversion%253D8.2.1%2526country%253Dvn/Gi%C3%BAp%20%C4%91%E1%BB%A1?_token=YFGTkyAPxWDSBkMa01ujQu5mX5WBvw81ajurtvTw6pg\"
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
        // line 1165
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
        // line 1199
        $this->displayBlock('javascripts', $context, $blocks);
        $this->displayBlock('extra_javascripts', $context, $blocks);
        $this->displayBlock('translate_javascripts', $context, $blocks);
        echo "</body>";
        echo "
</html>";
    }

    // line 105
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function block_extra_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    // line 1165
    public function block_content_header($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function block_content_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function block_sidebar_right($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    // line 1199
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function block_extra_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function block_translate_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    public function getTemplateName()
    {
        return "__string_template__75ecfb16cbd11977ec89517736cd3cd5";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  1364 => 1199,  1343 => 1165,  1332 => 105,  1323 => 1199,  1283 => 1165,  1229 => 1113,  1176 => 1062,  1145 => 1033,  1116 => 1006,  1084 => 976,  1051 => 945,  1022 => 918,  983 => 881,  952 => 852,  917 => 819,  886 => 790,  855 => 761,  821 => 729,  790 => 700,  752 => 664,  720 => 634,  689 => 605,  654 => 572,  624 => 544,  593 => 515,  559 => 483,  528 => 454,  487 => 415,  437 => 367,  394 => 326,  337 => 271,  293 => 229,  257 => 195,  238 => 178,  197 => 139,  158 => 105,  146 => 95,  117 => 68,  89 => 42,  46 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "__string_template__75ecfb16cbd11977ec89517736cd3cd5", "");
    }
}
