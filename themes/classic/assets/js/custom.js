document.addEventListener('DOMContentLoaded', function () {
  function paintPinkButtons() {
    var targets = document.querySelectorAll(
      '#blockcart-modal a.btn, #blockcart-modal button.btn, #blockcart-modal .btn-primary, ' +
      '.checkout-step button[type="submit"], .checkout-step .btn-primary, ' +
      '.js-customer-form button[type="submit"], #customer-form button[type="submit"], ' +
      '.form-footer button[type="submit"], .add-to-cart, [data-button-action="add-to-cart"], ' +
      '.cart-detailed-actions .btn-primary, #payment-confirmation button[type="submit"]'
    );
    targets.forEach(function (el) {
      el.style.setProperty('background-color', '#f4a7c1', 'important');
      el.style.setProperty('border-color', '#f4a7c1', 'important');
      el.style.setProperty('color', '#4a2c2a', 'important');
    });
  }
  paintPinkButtons();
  new MutationObserver(paintPinkButtons).observe(document.body, { childList: true, subtree: true });
});
