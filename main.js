/**
 * Nexora Tech - Frontend Interactivity & Logic
 * Handles interactive project estimator, AJAX form submission, and UX enhancements.
 */

document.addEventListener('DOMContentLoaded', () => {
  initEstimator();
  initContactForm();
  initMobileNav();
});

/* ==========================================================================
   1. Interactive Scope & Cost Estimator
   ========================================================================== */
function initEstimator() {
  const estimator = document.getElementById('projectEstimator');
  if (!estimator) return;

  const baseRates = {
    webapp: { name: 'Custom Web Application', basePrice: 4500, weeks: 4 },
    automation: { name: 'Workflow & API Automation', basePrice: 3200, weeks: 2 },
    cloud: { name: 'Cloud Infrastructure & Security', basePrice: 2800, weeks: 2 }
  };

  const featureCosts = {
    auth: { name: 'Secure Authentication & Roles', price: 800, extraWeeks: 1 },
    payments: { name: 'Payment Gateway Integration', price: 1200, extraWeeks: 1 },
    ai: { name: 'AI & Automation Workflow', price: 1500, extraWeeks: 1 },
    analytics: { name: 'Custom Analytics & Reports', price: 600, extraWeeks: 0 }
  };

  let selectedType = 'webapp';
  let selectedSpeed = 'standard';
  let selectedFeatures = new Set();

  // Option button click listeners (Type & Speed)
  estimator.querySelectorAll('.option-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const parent = btn.closest('.estimator-options');
      parent.querySelectorAll('.option-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      if (btn.dataset.type) selectedType = btn.dataset.type;
      if (btn.dataset.speed) selectedSpeed = btn.dataset.speed;

      updateEstimator();
    });
  });

  // Checkbox features click listeners
  estimator.querySelectorAll('.checkbox-card').forEach(card => {
    card.addEventListener('click', () => {
      const checkbox = card.querySelector('input[type="checkbox"]');
      checkbox.checked = !checkbox.checked;
      card.classList.toggle('checked', checkbox.checked);

      const featureKey = checkbox.value;
      if (checkbox.checked) {
        selectedFeatures.add(featureKey);
      } else {
        selectedFeatures.delete(featureKey);
      }

      updateEstimator();
    });
  });

  function updateEstimator() {
    const base = baseRates[selectedType];
    let totalPrice = base.basePrice;
    let totalWeeks = base.weeks;

    selectedFeatures.forEach(key => {
      if (featureCosts[key]) {
        totalPrice += featureCosts[key].price;
        totalWeeks += featureCosts[key].extraWeeks;
      }
    });

    // Speed multiplier
    if (selectedSpeed === 'express') {
      totalPrice = Math.round(totalPrice * 1.25);
      totalWeeks = Math.max(1, Math.round(totalWeeks * 0.6));
    }

    // Format display
    const priceFormatted = `$${totalPrice.toLocaleString()}`;
    const timelineFormatted = selectedSpeed === 'express' ? `${totalWeeks} Weeks (Sprint)` : `${totalWeeks} - ${totalWeeks + 1} Weeks`;

    document.getElementById('estimatePrice').textContent = priceFormatted;
    document.getElementById('estimateTimeline').textContent = timelineFormatted;

    // Update list breakdown
    const breakdownList = document.getElementById('estimateBreakdown');
    breakdownList.innerHTML = `
      <li><strong>Core Goal:</strong> ${base.name}</li>
      <li><strong>Delivery Speed:</strong> ${selectedSpeed === 'express' ? 'Fast-Track Agile Sprint' : 'Standard Delivery'}</li>
      <li><strong>Add-on Features:</strong> ${selectedFeatures.size > 0 ? selectedFeatures.size + ' selected' : 'None (Lean Scope)'}</li>
    `;

    // Save state on transfer button
    const transferBtn = document.getElementById('applyEstimateToForm');
    if (transferBtn) {
      transferBtn.dataset.service = base.name;
      transferBtn.dataset.budget = `$${(totalPrice - 500).toLocaleString()} - $${(totalPrice + 1000).toLocaleString()}`;
      transferBtn.dataset.timeline = timelineFormatted;
    }
  }

  // Pre-fill contact form from estimator button
  const transferBtn = document.getElementById('applyEstimateToForm');
  if (transferBtn) {
    transferBtn.addEventListener('click', () => {
      const serviceSelect = document.getElementById('formService');
      const budgetSelect = document.getElementById('formBudget');
      const messageField = document.getElementById('formMessage');

      if (serviceSelect && transferBtn.dataset.service) {
        serviceSelect.value = transferBtn.dataset.service;
      }

      if (messageField) {
        let featureNames = Array.from(selectedFeatures).map(k => featureCosts[k]?.name).filter(Boolean);
        let featureStr = featureNames.length > 0 ? featureNames.join(', ') : 'Strictly lean MVP core';
        messageField.value = `Estimated Scope: ${transferBtn.dataset.service}\nTarget Timeline: ${transferBtn.dataset.timeline}\nIncluded: ${featureStr}`;
      }

      // Smooth scroll to form
      const contactSection = document.getElementById('contact');
      if (contactSection) {
        contactSection.scrollIntoView({ behavior: 'smooth' });
      }

      showToast('Estimator details applied to inquiry form!', 'success');
    });
  }

  updateEstimator();
}

/* ==========================================================================
   2. Asynchronous Contact / Lead Form Handler (AJAX + PHP)
   ========================================================================== */
function initContactForm() {
  const form = document.getElementById('inquiryForm');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    // Form inputs
    const payload = {
      name: document.getElementById('formName').value.trim(),
      email: document.getElementById('formEmail').value.trim(),
      company: document.getElementById('formCompany').value.trim(),
      service: document.getElementById('formService').value,
      budget: document.getElementById('formBudget').value,
      message: document.getElementById('formMessage').value.trim()
    };

    // Client-side quick check
    if (!payload.name || !payload.email || !payload.message) {
      showToast('Please fill out all required fields.', 'error');
      return;
    }

    try {
      submitBtn.disabled = true;
      submitBtn.innerHTML = `<span>Sending...</span>`;

      const response = await fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const result = await response.json();

      if (response.ok && result.success) {
        showToast(result.message || 'Inquiry sent! We will contact you within 24 hours.', 'success');
        form.reset();
      } else {
        showToast(result.error || 'Failed to submit inquiry. Please try again.', 'error');
      }
    } catch (err) {
      console.error('Submission error:', err);
      showToast('Network error: Unable to reach the server. Is PHP running?', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    }
  });
}

/* ==========================================================================
   3. Notification Toast System
   ========================================================================== */
function showToast(message, type = 'success') {
  let toast = document.getElementById('appToast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'appToast';
    toast.className = 'toast';
    document.body.appendChild(toast);
  }

  toast.className = `toast show ${type}`;
  toast.innerHTML = `
    <span>${type === 'success' ? '✓' : '⚠️'}</span>
    <div>${message}</div>
  `;

  clearTimeout(window.__toastTimeout);
  window.__toastTimeout = setTimeout(() => {
    toast.classList.remove('show');
  }, 4000);
}

/* ==========================================================================
   4. Mobile Navigation Toggle
   ========================================================================== */
function initMobileNav() {
  const toggleBtn = document.querySelector('.mobile-menu-btn');
  const navLinks = document.querySelector('.nav-links');

  if (toggleBtn && navLinks) {
    toggleBtn.addEventListener('click', () => {
      const isVisible = navLinks.style.display === 'flex';
      navLinks.style.display = isVisible ? 'none' : 'flex';
      navLinks.style.flexDirection = 'column';
      navLinks.style.position = 'absolute';
      navLinks.style.top = '72px';
      navLinks.style.left = '0';
      navLinks.style.right = '0';
      navLinks.style.background = '#ffffff';
      navLinks.style.padding = '1.5rem';
      navLinks.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1)';
    });
  }
}
