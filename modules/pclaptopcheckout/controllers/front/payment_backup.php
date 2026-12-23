<?php
class PclaptopcheckoutPaymentModuleFrontController extends ModuleFrontController
{
    public $ssl = true;

    public function setMedia()
    {
        parent::setMedia();
        $this->registerStylesheet('module-pclaptopcheckout-front', 'modules/'.$this->module->name.'/views/css/front.css', array('media' => 'all', 'priority' => 150));
    }

    private function getQrToken($cart, $timestamp)
    {
        $payload = (int)$cart->id.'|'.(int)$timestamp.'|'.(string)$cart->secure_key;
        return hash_hmac('sha256', $payload, _COOKIE_KEY_);
    }

    public function postProcess()
    {
        $this->module->writeDebugLog('payment.postProcess entered', array('bank' => (string) Tools::getValue('bank', '')));
        if (!Tools::isSubmit('demo_success') && !Tools::isSubmit('demo_failure')) {
            return;
        }
        $cart = $this->context->cart;
        $customer = $this->context->customer;
        if (!Validate::isLoadedObject($cart) || !Validate::isLoadedObject($customer)
            || (int)$cart->id_customer !== (int)$customer->id
            || !hash_equals((string)$customer->secure_key, (string)$cart->secure_key)) {
            Tools::redirect($this->context->link->getPageLink('order', true));
        }
        if (Tools::isSubmit('demo_failure')) {
            Tools::redirect($this->context->link->getModuleLink($this->module->name, 'payment', array('result' => 'failed'), true));
        }
        $existing = (int)Order::getOrderByCartId((int)$cart->id);
        if ($existing) {
            Tools::redirect('index.php?controller=order-confirmation&id_cart='.(int)$cart->id.'&id_module='.(int)$this->module->id.'&id_order='.$existing.'&key='.urlencode($customer->secure_key));
        }
        $state = (int)Configuration::get('PCLPC_DEMO_STATE');
        if (!$state || !Validate::isLoadedObject(new OrderState($state))) {
            Tools::redirect($this->context->link->getModuleLink($this->module->name, 'payment', array('result' => 'error'), true));
        }
        $selectedBank = (string)Tools::getValue('bank', Tools::getValue('method', 'vcb'));
        $bankNames = array('vcb' => 'Vietcombank', 'mb' => 'MB Bank', 'vietin' => 'VietinBank', 'vp' => 'VPBank');
        if (!isset($bankNames[$selectedBank])) { $selectedBank = 'vcb'; }
        $ref = 'DEMO-'.strtoupper($selectedBank).'-'.strtoupper(Tools::passwdGen(8));
        $this->module->writeDebugLog('payment.validateOrder starting', array('cart_id' => (int) $cart->id, 'bank' => $selectedBank));
        try {
            $this->module->validateOrder((int)$cart->id, $state, (float)$cart->getOrderTotal(true, Cart::BOTH), 'Chuyen khoan ngan hang - '.$bankNames[$selectedBank].' (minh hoa)', 'Giao dịch mô phỏng thành công qua '.$bankNames[$selectedBank].'; không có tiền thật được chuyển. Mã: '.$ref, array('transaction_id' => $ref), (int)$cart->id_currency, false, $customer->secure_key);
            $this->module->writeDebugLog('payment.validateOrder finished', array('cart_id' => (int) $cart->id, 'order_id' => (int) $this->module->currentOrder));
        } catch (Throwable $e) {
            $this->module->writeDebugLog('payment.validateOrder exception', array('cart_id' => (int) $cart->id, 'type' => get_class($e), 'message' => $e->getMessage(), 'file' => $e->getFile(), 'line' => $e->getLine()));
            throw $e;
        }
        if ((int)$this->module->currentOrder > 0) {
            Tools::redirect('index.php?controller=order-confirmation&id_cart='.(int)$cart->id.'&id_module='.(int)$this->module->id.'&id_order='.(int)$this->module->currentOrder.'&key='.urlencode($customer->secure_key));
        }
        Tools::redirect($this->context->link->getPageLink('order', true));
    }

    public function initContent()
    {
        $this->module->writeDebugLog('payment.initContent entered', array('bank' => (string) Tools::getValue('bank', '')));
        register_shutdown_function(function () {
            $error = error_get_last();
            if ($error && in_array($error['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR), true)) {
                $this->module->writeDebugLog('payment fatal shutdown error', array('type' => $error['type'], 'message' => $error['message'], 'file' => $error['file'], 'line' => $error['line']));
            }
        });
        parent::initContent();
        $this->module->writeDebugLog('payment parent initContent finished');
        $cart = $this->context->cart;
        $customer = $this->context->customer;
        if (!Validate::isLoadedObject($cart) || !Validate::isLoadedObject($customer)
            || (int)$cart->id_customer !== (int)$customer->id
            || !hash_equals((string)$customer->secure_key, (string)$cart->secure_key)) {
            Tools::redirect($this->context->link->getPageLink('order', true));
        }

        $this->module->writeDebugLog('payment cart validated', array('cart_id' => (int) $cart->id));
        $currency = new Currency((int)$cart->id_currency);
        $bankKey = (string)Tools::getValue('bank', Tools::getValue('method', 'vcb'));
        $validBankKeys = array('vcb', 'mb', 'vietin', 'vp');
        if (!in_array($bankKey, $validBankKeys, true)) { $bankKey = 'vcb'; }
        $timestamp = time();
        $token = $this->getQrToken($cart, $timestamp);
        $confirmUrl = $this->context->link->getModuleLink($this->module->name, 'confirm', array(
            'cart_id' => (int)$cart->id,
            'ts' => $timestamp,
            'token' => $token,
            'bank' => $bankKey
        ), true);

        $qrData = '';
        $barcodeFile = _PS_ROOT_DIR_.'/vendor/tecnickcom/tcpdf/tcpdf_barcodes_2d.php';
        if (is_file($barcodeFile)) {
            require_once $barcodeFile;
            if (class_exists('TCPDF2DBarcode')) {
                $qr = new TCPDF2DBarcode($confirmUrl, 'QRCODE,M');
                $svg = $qr->getBarcodeSVGcode(4, 4, '#111111');
                if ($svg) {
                    $qrData = 'data:image/svg+xml;base64,'.base64_encode($svg);
                }
            }
        }

        $banks = array(
            'vcb' => array('name' => 'Vietcombank', 'short' => 'VCB', 'account' => '0000000000', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh'),
            'mb' => array('name' => 'MB Bank', 'short' => 'MB', 'account' => '0000000001', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh'),
            'vietin' => array('name' => 'VietinBank', 'short' => 'VTB', 'account' => '0000000002', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh'),
            'vp' => array('name' => 'VPBank', 'short' => 'VPB', 'account' => '0000000003', 'owner' => 'HT SHOP', 'branch' => 'TP. Hồ Chí Minh')
        );
        $bankKey = (string)Tools::getValue('bank', Tools::getValue('method', 'vcb'));
        if (!isset($banks[$bankKey])) { $bankKey = 'vcb'; }
        $this->context->smarty->assign(array(
            'banks' => $banks,
            'bank_key' => $bankKey,
            'bank' => $banks[$bankKey],
            'amount' => Tools::displayPrice($cart->getOrderTotal(true, Cart::BOTH), $currency),
            'reference' => 'CART-'.(int)$cart->id,
            'bank_owner' => $banks[$bankKey]['owner'],
            'bank_branch' => $banks[$bankKey]['branch'],
            'qr_data' => $qrData,
            'qr_confirm_url' => $confirmUrl,
            'qr_expiry_minutes' => 15,
            'result' => (string)Tools::getValue('result', ''),
            'action' => $this->context->link->getModuleLink($this->module->name, 'payment', array('bank' => $bankKey), true),
            'back' => $this->context->link->getPageLink('order', true)
        ));
        $this->module->writeDebugLog('payment template assigned', array('template' => 'payment.tpl', 'bank' => $bankKey));
        $this->setTemplate('module:pclaptopcheckout/views/templates/front/payment.tpl');
    }
}
