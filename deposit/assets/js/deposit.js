/**
 * deposit.js — Core State Machine & Payment Flow Orchestrator
 * Handles all 7 Mobile Money deposit steps without page reloads.
 */
window.DepositApp = (function (Nav, Val) {
  'use strict';

  const boot = window.DEPOSIT_CONFIG || {};

  const state = {
    selectedNetwork: null,
    depositAmount: Number(boot.fixedAmount) > 0 ? Number(boot.fixedAmount) : 0,
    kycStage: Number(boot.kycStage) > 0 ? Number(boot.kycStage) : 0,
    receivingNumber: '',
    accountName: '',
    depositId: 0,
    depositRef: '',
    copiedNumber: false,
    currentStep: 1,
    transactionReference: '',
    submissionStatus: 'idle',
    idempotencyKey: makeToken(),
    bonusRequested: !!boot.bonusRequested,
    isBusy: false
  };

  let toastTimer = null;
  let copyBtnTimer = null;
  let ussdReturnHooked = false;

  function makeToken() {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
      return window.crypto.randomUUID();
    }
    return 'dep-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
  }

  function $(id) {
    return document.getElementById(id);
  }

  function getNetworkConfig(key) {
    return (boot.networks && boot.networks[key]) ? boot.networks[key] : null;
  }

  function navigateToStep(stepNum, direction) {
    Nav.navigateToStep(state, stepNum, direction);
  }

  function showToast(msg) {
    const el = $('depToast');
    const txt = $('depToastText');
    if (!el || !txt) return;
    txt.textContent = msg;
    el.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      el.classList.remove('is-visible');
    }, 2400);
  }

  function showLoading(heading, description, showFallback) {
    const h = $('step4Heading');
    const d = $('step4Desc');
    const fb = $('step4Fallback');
    if (h && heading) h.textContent = heading;
    if (d && description) d.textContent = description;
    if (fb) fb.hidden = !showFallback;
  }

  function showError(errId, boxId, msg) {
    Val.showError($(errId), $(boxId), msg);
  }

  function showSuccess(payload) {
    state.submissionStatus = 'pending';
    const amtEl = $('receiptAmount');
    const netEl = $('receiptNetwork');
    const refEl = $('receiptRef');
    const dateEl = $('receiptDate');

    if (amtEl) amtEl.textContent = `GHS ${Val.formatMoney(payload.amount)}`;
    if (netEl) netEl.textContent = payload.network_name || (getNetworkConfig(state.selectedNetwork)?.name || '');
    if (refEl) refEl.textContent = payload.transaction_reference || state.transactionReference;
    if (dateEl) dateEl.textContent = payload.submitted_at || new Date().toLocaleString('en-GB', {
      day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });

    navigateToStep(7, 'forward');

    const badge = $('step7CheckBadge');
    if (badge) {
      badge.classList.remove('animate-check');
      void badge.offsetWidth;
      badge.classList.add('animate-check');
    }
  }

  // Step 1: Network Selection
  function selectNetwork(networkKey) {
    const cfg = getNetworkConfig(networkKey);
    if (!cfg || !cfg.enabled) return;

    if (state.selectedNetwork !== networkKey) {
      state.selectedNetwork = networkKey;
      state.receivingNumber = cfg.receiving_number;
      state.accountName = cfg.account_name;
      state.copiedNumber = false;
      state.depositId = 0;
      state.idempotencyKey = makeToken();
    }

    document.querySelectorAll('.network-card').forEach(card => {
      const isSel = card.getAttribute('data-network') === networkKey;
      card.classList.toggle('is-selected', isSel);
      card.setAttribute('aria-pressed', isSel ? 'true' : 'false');
    });

    const btn = $('btnStep1Continue');
    if (btn) btn.disabled = false;
  }

  // Step 2: Deposit Amount Validation
  function validateAmount(showMsgOnEmpty) {
    const input = $('depAmountInput');
    if (!input) return false;

    const min = Number(boot.minDeposit) || 10;
    const max = Number(boot.maxDeposit) || 50000;
    const result = Val.validateAmount(input.value, min, max);

    const btn = $('btnStep2Continue');
    if (result.ok) {
      if (state.depositAmount !== result.value) {
        state.depositAmount = result.value;
        state.depositId = 0;
        state.idempotencyKey = makeToken();
      }
      Val.clearError($('amountError'), $('amountBox'));
      if (btn) btn.disabled = false;
      syncQuickChips(result.value);
      return true;
    }

    if (btn) btn.disabled = true;
    syncQuickChips(0);
    if (result.msg || showMsgOnEmpty) {
      showError('amountError', 'amountBox', result.msg || 'Enter a valid amount to continue.');
    } else {
      Val.clearError($('amountError'), $('amountBox'));
    }
    return false;
  }

  function syncQuickChips(amountVal) {
    document.querySelectorAll('.chip-btn[data-quick-amt]').forEach(chip => {
      const v = Number(chip.getAttribute('data-quick-amt'));
      chip.classList.toggle('is-active', amountVal > 0 && v === amountVal);
    });
  }

  // Populate Step 3 Payment Details
  function populatePaymentDetails() {
    const cfg = getNetworkConfig(state.selectedNetwork);
    if (!cfg) return;

    state.receivingNumber = cfg.receiving_number;
    state.accountName = cfg.account_name;

    if ($('detailNetwork')) $('detailNetwork').textContent = cfg.name;
    if ($('detailAmount')) $('detailAmount').textContent = `GHS ${Val.formatMoney(state.depositAmount)}`;
    if ($('detailAccountName')) $('detailAccountName').textContent = cfg.account_name;
    if ($('detailReceivingNum')) $('detailReceivingNum').textContent = cfg.receiving_number;

    const copyBtn = $('btnCopyNumber');
    const copyLabel = $('copyBtnLabel');
    const startBtn = $('btnStartPayment');

    if (copyBtn) copyBtn.classList.toggle('is-copied', state.copiedNumber);
    if (copyLabel) copyLabel.textContent = state.copiedNumber ? 'Copied' : 'Copy Number';
    if (startBtn) startBtn.disabled = !state.copiedNumber;
  }

  // Step 3: Copy Receiving Number
  async function copyReceivingNumber() {
    const rawNum = String(state.receivingNumber || '').trim();
    if (!rawNum) return;

    // Strip spaces when copying so customers can paste directly into MoMo USSD prompts
    const copyValue = rawNum.replace(/\s+/g, '');
    let success = false;

    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
      try {
        await navigator.clipboard.writeText(copyValue);
        success = true;
      } catch (e) {
        success = false;
      }
    }

    if (!success) {
      try {
        const ta = document.createElement('textarea');
        ta.value = copyValue;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        ta.setSelectionRange(0, copyValue.length);
        success = document.execCommand('copy');
        document.body.removeChild(ta);
      } catch (err) {
        success = false;
      }
    }

    state.copiedNumber = true;

    const copyBtn = $('btnCopyNumber');
    const copyLabel = $('copyBtnLabel');
    const copyIcon = $('copyBtnIcon');
    const startBtn = $('btnStartPayment');

    if (copyBtn) copyBtn.classList.add('is-copied');
    if (copyLabel) copyLabel.textContent = 'Copied';
    if (copyIcon) {
      copyIcon.innerHTML = '<polyline points="20 6 9 17 4 12"></polyline>';
    }
    if (startBtn) startBtn.disabled = false;

    showToast(success ? 'Number copied to clipboard' : 'Number ready — proceed to payment');

    clearTimeout(copyBtnTimer);
    copyBtnTimer = setTimeout(() => {
      if (copyBtn) copyBtn.classList.remove('is-copied');
      if (copyLabel) copyLabel.textContent = 'Copy Number';
      if (copyIcon) {
        copyIcon.innerHTML = '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>';
      }
    }, 3200);
  }

  // Server Deposit Creation (before USSD dialer opens)
  async function createDeposit() {
    const res = await fetch('api/create-deposit.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': boot.csrfToken || ''
      },
      credentials: 'same-origin',
      body: JSON.stringify({
        network: state.selectedNetwork,
        amount: state.depositAmount,
        bonus: state.bonusRequested,
        kyc_stage: state.kycStage,
        idempotency_key: state.idempotencyKey,
        csrf_token: boot.csrfToken || ''
      })
    });

    const data = await res.json();
    if (!res.ok || !data || !data.ok) {
      throw new Error((data && data.msg) || 'Unable to start deposit request.');
    }

    state.depositId = Number(data.deposit_id);
    state.depositRef = data.deposit_ref || '';
    state.receivingNumber = data.receiving_number || state.receivingNumber;
    state.accountName = data.account_name || state.accountName;
    return data;
  }

  // Step 3 -> Step 4: Start Payment
  async function startPayment() {
    if (state.isBusy || !state.copiedNumber || !state.selectedNetwork || !(state.depositAmount > 0)) {
      return;
    }

    state.isBusy = true;
    const startBtn = $('btnStartPayment');
    if (startBtn) startBtn.disabled = true;

    Val.clearError($('step3Error'));
    showLoading('Preparing your payment', 'Opening your Mobile Money menu…', false);
    navigateToStep(4, 'forward');

    try {
      await createDeposit();
      await new Promise(resolve => setTimeout(resolve, 950));
      openUSSD();
    } catch (err) {
      navigateToStep(3, 'backward');
      showError('step3Error', null, err.message || 'Could not initialize payment. Please try again.');
    } finally {
      state.isBusy = false;
      if (startBtn) startBtn.disabled = !state.copiedNumber;
    }
  }

  // Step 4: Open USSD Dialer cleanly + Mobile Browser Return Handling
  function openUSSD() {
    const cfg = getNetworkConfig(state.selectedNetwork);
    if (!cfg) return;

    const code = cfg.ussd_code || (state.selectedNetwork === 'telecel' ? '*110#' : '*170#');
    const encodedUssd = 'tel:' + code.replace(/#/g, '%23');

    if ($('fallbackUssdCode')) $('fallbackUssdCode').textContent = code;
    if ($('fallbackNetworkName')) $('fallbackNetworkName').textContent = cfg.name;
    if ($('fallbackNumber')) $('fallbackNumber').textContent = state.receivingNumber;
    if ($('fallbackAmount')) $('fallbackAmount').textContent = `GHS ${Val.formatMoney(state.depositAmount)}`;
    if ($('fallbackInstructions')) $('fallbackInstructions').textContent = cfg.ussd_instructions || '';

    const manualDialLink = $('btnManualDial');
    if (manualDialLink) {
      manualDialLink.setAttribute('href', encodedUssd);
    }

    // Listen for mobile dialer return via Page Visibility API
    if (!ussdReturnHooked) {
      ussdReturnHooked = true;
      const onVis = () => {
        if (document.visibilityState === 'visible' && state.currentStep === 4) {
          document.removeEventListener('visibilitychange', onVis);
          ussdReturnHooked = false;
          returnFromPayment();
        }
      };
      document.addEventListener('visibilitychange', onVis);
    }

    // Trigger native dialer safely using an anchor click (best compatibility on iOS Safari & Android Chrome)
    try {
      const a = document.createElement('a');
      a.href = encodedUssd;
      a.style.display = 'none';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    } catch (e) {
      // Handled gracefully by fallback card below
    }

    // If user remains in browser (e.g., Desktop or blocked tel: link), reveal clear fallback instructions & continue button
    setTimeout(() => {
      if (state.currentStep === 4) {
        showLoading(
          `Dial ${code} on your phone`,
          `If your phone dialer did not open automatically, dial ${code} manually using the details below.`,
          true
        );
      }
    }, 1500);
  }

  // Step 4 -> Step 5: Transition cleanly to Payment Return confirmation screen
  function returnFromPayment() {
    const cfg = getNetworkConfig(state.selectedNetwork);
    if ($('step5GuideText') && cfg) {
      $('step5GuideText').textContent = `${cfg.ussd_instructions} Send GHS ${Val.formatMoney(state.depositAmount)} to ${state.receivingNumber} (${state.accountName}).`;
    }
    const redialLink = $('btnStep5Redial');
    if (redialLink && cfg) {
      const code = cfg.ussd_code || '*170#';
      redialLink.setAttribute('href', 'tel:' + code.replace(/#/g, '%23'));
      redialLink.textContent = `Open ${code} menu again`;
    }
    navigateToStep(5, 'forward');
  }

  // Prepare Step 6 Reference Entry
  function prepareReferenceStep() {
    const cfg = getNetworkConfig(state.selectedNetwork);
    if ($('step6ContextText') && cfg) {
      $('step6ContextText').textContent = `${cfg.short_name || cfg.name} • GHS ${Val.formatMoney(state.depositAmount)}`;
    }
    Val.clearError($('refError'), $('refBox'));
    const refInput = $('depRefInput');
    if (refInput) {
      setTimeout(() => refInput.focus({ preventScroll: true }), 260);
    }
    navigateToStep(6, 'forward');
  }

  // Step 6: Submit Transaction Reference
  async function submitTransactionReference(ev) {
    if (ev && typeof ev.preventDefault === 'function') ev.preventDefault();
    if (state.isBusy) return;

    const refInput = $('depRefInput');
    const doneBtn = $('btnStep6Done');
    const doneLabel = $('btnStep6DoneLabel');
    const doneSpinner = $('btnStep6Spinner');

    const rawVal = refInput ? refInput.value : '';
    const check = Val.validateTransactionReference(state.selectedNetwork, rawVal);

    if (!check.ok) {
      showError('refError', 'refBox', check.msg);
      if (refInput) refInput.focus();
      return;
    }

    if (!state.depositId) {
      showError('refError', 'refBox', 'Deposit session missing. Please return to details and start payment.');
      return;
    }

    Val.clearError($('refError'), $('refBox'));
    state.transactionReference = check.ref;
    state.isBusy = true;

    if (doneBtn) doneBtn.disabled = true;
    if (doneLabel) doneLabel.textContent = 'Submitting…';
    if (doneSpinner) doneSpinner.hidden = false;

    try {
      const res = await fetch('api/submit-reference.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': boot.csrfToken || ''
        },
        credentials: 'same-origin',
        body: JSON.stringify({
          deposit_id: state.depositId,
          transaction_reference: check.ref,
          csrf_token: boot.csrfToken || ''
        })
      });

      const data = await res.json();
      if (!res.ok || !data || !data.ok) {
        showError('refError', 'refBox', (data && data.msg) || 'Unable to submit reference. Please check and try again.');
        return;
      }

      showSuccess(data);
    } catch (err) {
      showError('refError', 'refBox', 'Network error while submitting reference. Please try again.');
    } finally {
      state.isBusy = false;
      if (doneBtn) doneBtn.disabled = false;
      if (doneLabel) doneLabel.textContent = 'Done';
      if (doneSpinner) doneSpinner.hidden = true;
    }
  }

  // Theme Initialization & Sync with existing site preference (`bs_theme`)
  function applyThemePreference() {
    let pref = 'light';
    try {
      const saved = localStorage.getItem('bs_theme');
      if (saved) {
        const parsed = JSON.parse(saved);
        if (parsed === 'dark' || parsed === 'light') {
          pref = parsed;
        } else if (parsed === 'system') {
          pref = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
      } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        pref = 'dark';
      }
    } catch (e) {
      pref = 'light';
    }

    document.documentElement.setAttribute('data-theme', pref);
    const themeBtn = $('depThemeBtn');
    if (themeBtn) {
      themeBtn.setAttribute('aria-label', pref === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
      themeBtn.innerHTML = pref === 'dark'
        ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>'
        : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';
    }
  }

  function toggleTheme() {
    const curr = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    const next = curr === 'dark' ? 'light' : 'dark';
    try {
      localStorage.setItem('bs_theme', JSON.stringify(next));
    } catch (e) {}
    applyThemePreference();
  }

  function handleBackClick() {
    if (state.currentStep <= 1) {
      window.location.href = boot.returnUrl || '../profile.php';
      return;
    }
    if (state.currentStep === 3 && state.kycStage > 0) {
      navigateToStep(1, 'backward');
      return;
    }
    if (state.currentStep === 5) {
      navigateToStep(3, 'backward');
      return;
    }
    if (state.currentStep === 6) {
      navigateToStep(5, 'backward');
      return;
    }
    navigateToStep(state.currentStep - 1, 'backward');
  }

  function bindEvents() {
    // Theme toggle
    const themeBtn = $('depThemeBtn');
    if (themeBtn) themeBtn.addEventListener('click', toggleTheme);

    // Back navigation
    const backBtn = $('depBackBtn');
    if (backBtn) backBtn.addEventListener('click', handleBackClick);

    // Step 1: Network selection
    document.querySelectorAll('.network-card').forEach(card => {
      card.addEventListener('click', () => {
        selectNetwork(card.getAttribute('data-network'));
      });
    });

    const step1Btn = $('btnStep1Continue');
    if (step1Btn) {
      step1Btn.addEventListener('click', () => {
        if (!state.selectedNetwork) return;
        if (state.kycStage > 0 && Number(boot.fixedAmount) > 0) {
          state.depositAmount = Number(boot.fixedAmount);
          populatePaymentDetails();
          navigateToStep(3, 'forward');
          return;
        }
        navigateToStep(2, 'forward');
        const amtIn = $('depAmountInput');
        if (amtIn) setTimeout(() => amtIn.focus({ preventScroll: true }), 260);
      });
    }

    // Step 2: Amount entry & quick chips
    const amtInput = $('depAmountInput');
    if (amtInput) {
      amtInput.addEventListener('input', () => validateAmount(false));
      amtInput.addEventListener('blur', () => {
        if (amtInput.value !== '') validateAmount(true);
      });
      amtInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
          e.preventDefault();
          if (validateAmount(true)) {
            populatePaymentDetails();
            navigateToStep(3, 'forward');
          }
        }
      });
    }

    document.querySelectorAll('.chip-btn[data-quick-amt]').forEach(chip => {
      chip.addEventListener('click', () => {
        if (amtInput) {
          amtInput.value = chip.getAttribute('data-quick-amt');
          validateAmount(false);
        }
      });
    });

    const step2Btn = $('btnStep2Continue');
    if (step2Btn) {
      step2Btn.addEventListener('click', () => {
        if (!validateAmount(true)) return;
        populatePaymentDetails();
        navigateToStep(3, 'forward');
      });
    }

    // Step 3: Copy Number & Start Payment
    const copyBtn = $('btnCopyNumber');
    if (copyBtn) copyBtn.addEventListener('click', copyReceivingNumber);

    const startBtn = $('btnStartPayment');
    if (startBtn) startBtn.addEventListener('click', startPayment);

    // Step 4: Fallback Continue
    const fallbackContinue = $('btnFallbackContinue');
    if (fallbackContinue) fallbackContinue.addEventListener('click', returnFromPayment);

    // Step 5: I've made payment
    const madePaymentBtn = $('btnMadePayment');
    if (madePaymentBtn) madePaymentBtn.addEventListener('click', prepareReferenceStep);

    // Step 6: Transaction reference submission
    const refInput = $('depRefInput');
    if (refInput) {
      refInput.addEventListener('input', () => {
        Val.clearError($('refError'), $('refBox'));
      });
    }

    const refForm = $('depRefForm');
    if (refForm) refForm.addEventListener('submit', submitTransactionReference);
  }

  function init() {
    applyThemePreference();
    bindEvents();
    Nav.updateChrome(1);
    if (state.bonusRequested) {
      const bonusMinNote = $('bonusInfoBanner');
      if (bonusMinNote) bonusMinNote.hidden = false;
    }
    if (boot.preselectNetwork && getNetworkConfig(boot.preselectNetwork)?.enabled) {
      selectNetwork(boot.preselectNetwork);
    }
  }

  document.addEventListener('DOMContentLoaded', init);

  return {
    state,
    selectNetwork,
    validateAmount,
    createDeposit,
    copyReceivingNumber,
    startPayment,
    openUSSD,
    returnFromPayment,
    submitTransactionReference,
    navigateToStep,
    showLoading,
    showError,
    showSuccess
  };
})(window.DepositNav, window.DepositValidation);
