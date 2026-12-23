(function () {
  'use strict';

  function updatePaymentForm(root, bank) {
    var forms = [];
    var localForm = root.closest('form');
    if (localForm) forms.push(localForm);

    // Some PrestaShop themes render additionalInformation outside the payment form.
    document.querySelectorAll('form[action*="pclaptopcheckout/payment"]').forEach(function (form) {
      if (forms.indexOf(form) === -1) forms.push(form);
    });

    forms.forEach(function (form) {
      var field = form.querySelector('input[name="bank"][data-pc-bank-submit]');
      if (!field) {
        field = document.createElement('input');
        field.type = 'hidden';
        field.name = 'bank';
        field.setAttribute('data-pc-bank-submit', '1');
        form.appendChild(field);
      }
      field.value = bank;

      // Keep the selected bank in the action URL as a fallback for themes
      // that submit the payment form without serializing additional fields.
      try {
        var action = new URL(form.action, window.location.href);
        action.searchParams.set('bank', bank);
        form.action = action.toString();
      } catch (e) { /* Keep the hidden POST field as fallback. */ }
    });
  }

  function init(root) {
    if (!root || root.dataset.pcBankReady === '1') return;
    root.dataset.pcBankReady = '1';
    var cards = root.querySelectorAll('.pc-checkout-bank__card');
    var hidden = root.querySelector('[data-pc-bank-value]');

    function choose(card) {
      var bank = card.dataset.bank || 'vcb';
      cards.forEach(function (item) {
        var active = item === card;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      if (hidden) hidden.value = bank;
      updatePaymentForm(root, bank);
    }

    cards.forEach(function (card) {
      card.addEventListener('click', function () { choose(card); });
    });

    // Do not visually select a bank automatically; wait for an actual customer click.
    cards.forEach(function (card) {
      card.classList.remove('is-active');
      card.setAttribute('aria-pressed', 'false');
    });
  }

  function scan() {
    document.querySelectorAll('[data-pc-bank-selector]').forEach(init);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', scan);
  } else {
    scan();
  }

  document.addEventListener('click', function (event) {
    if (event.target && event.target.closest && event.target.closest('.js-payment-option, [name="payment-option"]')) {
      window.setTimeout(scan, 120);
    }
  });

  if (window.prestashop && typeof window.prestashop.on === 'function') {
    window.prestashop.on('updatedCart', scan);
  }
})();
