<?php
class PclaptopcheckoutConfirmModuleFrontController extends ModuleFrontController
{
    public $ssl = true;

    private function loadVerifiedCart()
    {
        $cartId = (int)Tools::getValue('cart_id');
        $timestamp = (int)Tools::getValue('ts');
        $token = (string)Tools::getValue('token');
        if ($cartId <= 0 || $timestamp <= 0 || $token === '' || abs(time() - $timestamp) > 900) {
            return false;
        }
        $cart = new Cart($cartId);
        if (!Validate::isLoadedObject($cart) || (int)$cart->id_customer <= 0 || !$cart->secure_key) {
            return false;
        }
        $payload = (int)$cart->id.'|'.$timestamp.'|'.(string)$cart->secure_key;
        $expected = hash_hmac('sha256', $payload, _COOKIE_KEY_);
        if (!hash_equals($expected, $token)) {
            return false;
        }
        return $cart;
    }

    public function postProcess()
    {
        $this->module->writeDebugLog('confirm.postProcess entered', array('bank' => (string) Tools::getValue('bank', '')));
        if (!Tools::isSubmit('demo_phone_success') && !Tools::isSubmit('demo_phone_failure')) {
            return;
        }
        $cart = $this->loadVerifiedCart();
        if (!$cart) {
            $this->errors[] = $this->module->l('Mã QR không hợp lệ hoặc đã hết hạn.');
            return;
        }
        $bankKey = (string)Tools::getValue('bank', 'vcb');
        $bankNames = array('vcb' => 'Vietcombank', 'mb' => 'MB Bank', 'vietin' => 'VietinBank', 'vp' => 'VPBank');
        if (!isset($bankNames[$bankKey])) { $bankKey = 'vcb'; }
        $existing = (int)Order::getOrderByCartId((int)$cart->id);
        if ($existing) {
            Tools::redirect($this->context->link->getPageLink('index', true));
        }
        if (Tools::isSubmit('demo_phone_failure')) {
            Tools::redirect($this->context->link->getModuleLink($this->module->name, 'confirm', array(
                'cart_id' => (int)$cart->id, 'ts' => (int)Tools::getValue('ts'), 'token' => (string)Tools::getValue('token'), 'bank' => $bankKey, 'result' => 'failed'
            ), true));
        }

        $customer = new Customer((int)$cart->id_customer);
        if (!Validate::isLoadedObject($customer) || !hash_equals((string)$customer->secure_key, (string)$cart->secure_key)) {
            $this->errors[] = $this->module->l('Không xác minh được khách hàng của giao dịch.');
            return;
        }
        $state = (int)Configuration::get('PCLPC_DEMO_STATE');
        if (!$state || !Validate::isLoadedObject(new OrderState($state))) {
            $this->errors[] = $this->module->l('Không tìm thấy trạng thái thanh toán hợp lệ.');
            return;
        }
        $this->context->cart = $cart;
        $this->context->customer = $customer;
        $reference = 'HT-QR-'.strtoupper($bankKey).'-'.strtoupper(Tools::passwdGen(6));
        $this->module->writeDebugLog('confirm.validateOrder starting', array('cart_id' => (int) $cart->id, 'bank' => $bankKey));
        try {
            $this->module->validateOrder((int)$cart->id, $state, (float)$cart->getOrderTotal(true, Cart::BOTH), 'Chuyển khoản ngân hàng - '.$bankNames[$bankKey], 'Xác nhận thanh toán qua mã QR '.$bankNames[$bankKey].'. Mã giao dịch: '.$reference, array('transaction_id' => $reference), (int)$cart->id_currency, false, $customer->secure_key);
            $this->module->writeDebugLog('confirm.validateOrder finished', array('cart_id' => (int) $cart->id, 'order_id' => (int) $this->module->currentOrder));
        } catch (Throwable $e) {
            $this->module->writeDebugLog('confirm.validateOrder exception', array('cart_id' => (int) $cart->id, 'type' => get_class($e), 'message' => $e->getMessage(), 'file' => $e->getFile(), 'line' => $e->getLine()));
            throw $e;
        }
        if ((int)$this->module->currentOrder > 0) {
            Tools::redirect('index.php?controller=order-confirmation&id_cart='.(int)$cart->id.'&id_module='.(int)$this->module->id.'&id_order='.(int)$this->module->currentOrder.'&key='.urlencode($customer->secure_key));
        }
    }

    public function initContent()
    {
        $this->module->writeDebugLog('confirm.initContent entered');
        register_shutdown_function(function () {
            $error = error_get_last();
            if ($error && in_array($error['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR), true)) {
                $this->module->writeDebugLog('confirm fatal shutdown error', array('type' => $error['type'], 'message' => $error['message'], 'file' => $error['file'], 'line' => $error['line']));
            }
        });
        parent::initContent();
        $this->module->writeDebugLog('confirm parent initContent finished');
        $cart = $this->loadVerifiedCart();
        if (!$cart) {
            $this->context->smarty->assign(array('qr_valid' => false));
        } else {
            $currency = new Currency((int)$cart->id_currency);
            $existing = (int)Order::getOrderByCartId((int)$cart->id);
            $bankNames = array('vcb' => 'Vietcombank', 'mb' => 'MB Bank', 'vietin' => 'VietinBank', 'vp' => 'VPBank');
            $bankKey = (string)Tools::getValue('bank', 'vcb');
            if (!isset($bankNames[$bankKey])) { $bankKey = 'vcb'; }
            $this->context->smarty->assign(array(
                'qr_valid' => true,
                'qr_expired' => false,
                'qr_already_paid' => (bool)$existing,
                'qr_reference' => 'CART-'.(int)$cart->id,
                'qr_amount' => Tools::displayPrice($cart->getOrderTotal(true, Cart::BOTH), $currency),
                'qr_action' => $this->context->link->getModuleLink($this->module->name, 'confirm', array('cart_id' => (int)$cart->id, 'ts' => (int)Tools::getValue('ts'), 'token' => (string)Tools::getValue('token'), 'bank' => $bankKey), true),
                'qr_result' => (string)Tools::getValue('result', ''),
                'qr_bank_name' => $bankNames[$bankKey]
            ));
        }
        $this->setTemplate('module:pclaptopcheckout/views/templates/front/confirm.tpl');
    }
}
