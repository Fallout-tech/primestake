/**
 * navigation.js — Full-Screen Multi-Step Page Transitions & Progress Indicator
 */
window.DepositNav = (function () {
  'use strict';

  const TOTAL_STEPS = 7;

  function navigateToStep(state, targetStep, direction) {
    const prevStep = state.currentStep || 1;
    const stepNum = Math.max(1, Math.min(TOTAL_STEPS, Number(targetStep) || 1));
    const dir = direction || (stepNum >= prevStep ? 'forward' : 'backward');

    document.querySelectorAll('.dep-step').forEach(section => {
      section.classList.remove('is-active', 'enter-forward', 'enter-backward');
    });

    const targetEl = document.getElementById('step-' + stepNum);
    if (targetEl) {
      targetEl.classList.add('is-active');
      targetEl.classList.add(dir === 'backward' ? 'enter-backward' : 'enter-forward');
    }

    state.currentStep = stepNum;
    updateChrome(stepNum);

    // Scroll container to top gently on mobile
    window.scrollTo({ top: 0, behavior: 'instant' });
  }

  function updateChrome(stepNum) {
    const progressEl = document.getElementById('depProgressFill');
    if (progressEl) {
      const pct = Math.round((stepNum / TOTAL_STEPS) * 100);
      progressEl.style.width = pct + '%';
    }

    const badgeEl = document.getElementById('depStepBadge');
    if (badgeEl) {
      badgeEl.textContent = `Step ${stepNum} of ${TOTAL_STEPS}`;
    }

    const backBtn = document.getElementById('depBackBtn');
    if (backBtn) {
      // Hide back button on Step 4 (initiating) and Step 7 (submitted receipt)
      const hideBack = (stepNum === 4 || stepNum === 7);
      backBtn.hidden = hideBack;
      backBtn.setAttribute('aria-label', stepNum === 1 ? 'Return to profile' : 'Previous step');
    }
  }

  return {
    navigateToStep,
    updateChrome,
    TOTAL_STEPS
  };
})();
