<?php
/* Smarty version 4.3.4, created on 2026-12-21 00:33:20
  from '/home/vol9_5/byethost7.com/b7_43490999/htdocs/themes/classic/templates/_partials/helpers.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6b281160ad7588_85519832',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '21afe66d1d7e960c13ec2c870b1faf24c5c68989' => 
    array (
      0 => '/home/vol9_5/byethost7.com/b7_43490999/htdocs/themes/classic/templates/_partials/helpers.tpl',
      1 => 1738247700,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b281160ad7588_85519832 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->smarty->ext->_tplFunction->registerTplFunctions($_smarty_tpl, array (
  'renderLogo' => 
  array (
    'compiled_filepath' => '/home/vol9_5/byethost7.com/b7_43490999/htdocs/var/cache/dev/smarty/compile/classiclayouts_layout_full_width_tpl/21/af/e6/21afe66d1d7e960c13ec2c870b1faf24c5c68989_2.file.helpers.tpl.php',
    'uid' => '21afe66d1d7e960c13ec2c870b1faf24c5c68989',
    'call_name' => 'smarty_template_function_renderLogo_8923014576b281160ad2689_85827090',
  ),
));
?> 

<?php }
/* smarty_template_function_renderLogo_8923014576b281160ad2689_85827090 */
if (!function_exists('smarty_template_function_renderLogo_8923014576b281160ad2689_85827090')) {
function smarty_template_function_renderLogo_8923014576b281160ad2689_85827090(Smarty_Internal_Template $_smarty_tpl,$params) {
foreach ($params as $key => $value) {
$_smarty_tpl->tpl_vars[$key] = new Smarty_Variable($value, $_smarty_tpl->isRenderingCache);
}
?>

  <a href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['pages']['index'], ENT_QUOTES, 'UTF-8');?>
">
    <img
      class="logo img-fluid"
      src="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['logo_details']['src'], ENT_QUOTES, 'UTF-8');?>
"
      alt="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['name'], ENT_QUOTES, 'UTF-8');?>
"
      width="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['logo_details']['width'], ENT_QUOTES, 'UTF-8');?>
"
      height="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['logo_details']['height'], ENT_QUOTES, 'UTF-8');?>
">
  </a>
<?php
}}
/*/ smarty_template_function_renderLogo_8923014576b281160ad2689_85827090 */
}
