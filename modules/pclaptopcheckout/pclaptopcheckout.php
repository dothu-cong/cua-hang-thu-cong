<?php
if (!defined('_PS_VERSION_')) { exit; }
use PrestaShop\PrestaShop\Core\Payment\PaymentOption;

class Pclaptopcheckout extends PaymentModule
{
    public function __construct()
    {
        $this->name='pclaptopcheckout'; $this->tab='payments_gateways'; $this->version='2.2.4.1';
        $this->author='HT SHOP'; $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=array('min'=>'8.2.0','max'=>'8.2.99');
        parent::__construct();
        $this->displayName=$this->l('HT SHOP - Chuyển khoản ngân hàng');
        $this->description=$this->l('Demo-only banking payment flow for student projects; no real banking credentials or money are processed.');
    }
public function install()
{
    return parent::install() && $this->registerHook('paymentOptions')
        && $this->registerHook('displayPaymentReturn')
        && $this->registerHook('displayHeader')
        && $this->installDemoState();
}
    private function installDemoState()
    {
        $id=(int)Configuration::get('PCLPC_DEMO_STATE');
        if ($id && Validate::isLoadedObject(new OrderState($id))) return true;
        $s=new OrderState(); $s->send_email=false; $s->module_name=$this->name; $s->invoice=false;
        $s->color='#6c8ebf'; $s->logable=false; $s->shipped=false; $s->paid=false;
        $s->delivery=false; $s->hidden=false; $s->unremovable=false; $s->name=array();
        foreach(Language::getLanguages(false) as $l) $s->name[(int)$l['id_lang']]='Thanh toán mô phỏng thành công (không nhận tiền thật)';
        if (!$s->add()) return false;
        Configuration::updateValue('PCLPC_DEMO_STATE',(int)$s->id); return true;
    }
/**
 * Diagnostic logger. Logging failures must never break checkout.
 */
public function writeDebugLog($message, array $context = array())
{
    try {
        $logDir = _PS_ROOT_DIR_ . '/var/logs';
        if (!is_dir($logDir) || !is_writable($logDir)) {
            return false;
        }
        $line = '[' . date('Y-m-d H:i:s') . '] ' . (string) $message;
        if (!empty($context)) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        $line .= PHP_EOL;
        return @file_put_contents($logDir . '/pclaptopcheckout-debug.log', $line, FILE_APPEND | LOCK_EX) !== false;
    } catch (Throwable $e) {
        return false;
    }
}

public function hookDisplayHeader()
{
    $base = __PS_BASE_URI__.'modules/'.$this->name.'/views/';
    return '<link rel="stylesheet" href="'.htmlspecialchars($base.'css/front.css', ENT_QUOTES, 'UTF-8').'" type="text/css" media="all">'
        .'<script src="'.htmlspecialchars($base.'js/bank-selector.js', ENT_QUOTES, 'UTF-8').'" defer></script>';
}
    private function getDemoQrData($cart)
    {
        if (!Validate::isLoadedObject($cart)) return '';
        $timestamp = time();
        $payload = (int)$cart->id.'|'.$timestamp.'|'.(string)$cart->secure_key;
        $token = hash_hmac('sha256', $payload, _COOKIE_KEY_);
        $url = $this->context->link->getModuleLink($this->name, 'confirm', array(
            'cart_id' => (int)$cart->id, 'ts' => $timestamp, 'token' => $token
        ), true);
        $barcodeFile = _PS_ROOT_DIR_.'/vendor/tecnickcom/tcpdf/tcpdf_barcodes_2d.php';
        if (!is_file($barcodeFile)) return '';
        require_once $barcodeFile;
        if (!class_exists('TCPDF2DBarcode')) return '';
        $qr = new TCPDF2DBarcode($url, 'QRCODE,M');
        $svg = $qr->getBarcodeSVGcode(4, 4, '#111111');
        return $svg ? 'data:image/svg+xml;base64,'.base64_encode($svg) : '';
    }

    public function hookPaymentOptions($params)
    {
        if (!$this->active || empty($params['cart']) || !Validate::isLoadedObject($params['cart'])) {
            return array();
        }

        $cart = $params['cart'];
        $currency = new Currency((int)$cart->id_currency);
        $banks = array(
            'vcb' => array('name' => 'Vietcombank', 'short' => 'VCB', 'account' => '0000000000', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh'),
            'mb' => array('name' => 'MB Bank', 'short' => 'MB', 'account' => '0000000001', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh'),
            'vietin' => array('name' => 'VietinBank', 'short' => 'VTB', 'account' => '0000000002', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh'),
            'vp' => array('name' => 'VPBank', 'short' => 'VPB', 'account' => '0000000003', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh')
        );
        $this->context->smarty->assign(array(
            'pc_banks' => $banks,
            'pc_bank_default' => 'vcb',
            'pc_bank_amount' => Tools::displayPrice($cart->getOrderTotal(true, Cart::BOTH), $currency),
            'pc_bank_reference' => 'CART-'.(int)$cart->id
        ));

        $option = new PaymentOption();
        $option->setModuleName($this->name)
            ->setCallToActionText($this->l('Chuyển khoản ngân hàng'))
            ->setAction($this->context->link->getModuleLink($this->name, 'payment', array(), true))
            ->setLogo(__PS_BASE_URI__.'modules/'.$this->name.'/views/img/bank.svg')
            ->setAdditionalInformation($this->fetch('module:'.$this->name.'/views/templates/front/payment_option.tpl'));

        return array($option);
    }
    public function hookDisplayPaymentReturn($params)
    {
        if (empty($params['order']) || !Validate::isLoadedObject($params['order']) || $params['order']->module!==$this->name) return '';
        return '<p>'.$this->l('Phương thức thanh toán minh họa phục vụ đồ án; không kết nối hệ thống ngân hàng.').'</p>';
    }
}
