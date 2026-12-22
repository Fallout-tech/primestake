/**
 * validation.js — Client-Side Validation & Inline Error Helpers
 * Note: Backend PHP endpoints re-validate all values authoritatively.
 */
window.DepositValidation = (function () {
  'use strict';

  function validateAmount(rawVal, min, max) {
    const str = String(rawVal ?? '').trim();
    if (str === '') {
      return { ok: false, value: 0, msg: '' };
    }

    const num = Number(str);
    if (!Number.isFinite(num) || num <= 0) {
      return { ok: false, value: 0, msg: 'Enter a valid deposit amount.' };
    }

    const rounded = Math.round(num * 100) / 100;
    if (rounded < min) {
      return { ok: false, value: rounded, msg: `Minimum deposit is GHS ${formatMoney(min)}.` };
    }
    if (rounded > max) {
      return { ok: false, value: rounded, msg: `Maximum deposit is GHS ${formatMoney(max)}.` };
    }

    return { ok: true, value: rounded, msg: '' };
  }

  function validateTransactionReference(networkKey, rawRef) {
    const clean = String(rawRef ?? '').replace(/\s+/g, '').trim().toUpperCase();

    if (!clean) {
      return { ok: false, ref: '', msg: 'Enter the transaction reference from your SMS.' };
    }

    if (clean.length < 6 || clean.length > 32) {
      return { ok: false, ref: clean, msg: 'Reference must be between 6 and 32 characters.' };
    }

    if (!/^[A-Z0-9\-_]+$/.test(clean)) {
      return { ok: false, ref: clean, msg: 'Use only letters, numbers, hyphens, or underscores.' };
    }

    if (networkKey === 'mtn' && /^\d+$/.test(clean) && clean.length < 8) {
      return { ok: false, ref: clean, msg: 'MTN MoMo transaction IDs are normally at least 8 digits.' };
    }

    return { ok: true, ref: clean, msg: '' };
  }

  function formatMoney(val) {
    return Number(val || 0).toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function showError(errEl, boxEl, msg) {
    if (boxEl) boxEl.classList.add('has-error');
    if (errEl) {
      const span = errEl.querySelector('span');
      if (span) span.textContent = msg;
      else errEl.textContent = msg;
      errEl.hidden = !msg;
    }
  }

  function clearError(errEl, boxEl) {
    if (boxEl) boxEl.classList.remove('has-error');
    if (errEl) {
      const span = errEl.querySelector('span');
      if (span) span.textContent = '';
      else errEl.textContent = '';
      errEl.hidden = true;
    }
  }

  return {
    validateAmount,
    validateTransactionReference,
    formatMoney,
    showError,
    clearError
  };
})();
