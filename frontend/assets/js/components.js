/**
 * ==========================================================================
 * LUMIÈRE SPA — INTERACTIVE UI COMPONENTS
 * Tabs, Accordions, Dropdowns, Quantity Steppers & Utility Helpers
 * ==========================================================================
 */

(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    // -----------------------------------------------------------------------
    // 1. TABS SYSTEM
    // -----------------------------------------------------------------------
    document.addEventListener('click', (e) => {
      const tabLink = e.target.closest('.tab-link');
      if (!tabLink) return;

      const targetId = tabLink.getAttribute('data-tab');
      const tabsNav = tabLink.closest('.tabs-nav');
      if (!tabsNav) return;

      // Deactivate siblings in same nav
      tabsNav.querySelectorAll('.tab-link').forEach(link => link.classList.remove('active'));
      tabLink.classList.add('active');

      // Find tab container
      const container = tabsNav.parentElement;
      const tabContent = container.querySelector('.tab-content');
      if (tabContent && targetId) {
        tabContent.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
        const activePane = tabContent.querySelector(`#${targetId}`);
        if (activePane) {
          activePane.classList.add('active');
        }
      }
    });

    // -----------------------------------------------------------------------
    // 2. ACCORDION SYSTEM
    // -----------------------------------------------------------------------
    document.addEventListener('click', (e) => {
      const header = e.target.closest('.accordion-header');
      if (!header) return;

      const item = header.closest('.accordion-item');
      if (!item) return;

      const isOpen = item.classList.contains('active');
      const parent = item.closest('.accordion');

      // Optional: close other items if single-open accordion
      if (parent && parent.hasAttribute('data-single')) {
        parent.querySelectorAll('.accordion-item').forEach(sibling => {
          sibling.classList.remove('active');
        });
      }

      if (!isOpen) {
        item.classList.add('active');
      } else {
        item.classList.remove('active');
      }
    });

    // -----------------------------------------------------------------------
    // 3. DROPDOWN MENUS
    // -----------------------------------------------------------------------
    document.addEventListener('click', (e) => {
      const toggle = e.target.closest('.dropdown-toggle');
      const allDropdowns = document.querySelectorAll('.dropdown-menu');

      if (toggle) {
        e.stopPropagation();
        const menu = toggle.nextElementSibling;
        if (menu && menu.classList.contains('dropdown-menu')) {
          const wasOpen = menu.classList.contains('show');
          // Close all open dropdowns first
          allDropdowns.forEach(d => d.classList.remove('show'));
          if (!wasOpen) {
            menu.classList.add('show');
          }
        }
      } else {
        // Click outside closes all dropdowns
        allDropdowns.forEach(d => d.classList.remove('show'));
      }
    });

    // -----------------------------------------------------------------------
    // 4. QUANTITY STEPPERS
    // -----------------------------------------------------------------------
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.stepper-btn');
      if (!btn) return;

      const stepper = btn.closest('.quantity-stepper');
      if (!stepper) return;

      const input = stepper.querySelector('.stepper-input');
      if (!input) return;

      let value = parseInt(input.value, 10) || 1;
      const min = parseInt(input.getAttribute('min'), 10) || 1;
      const max = parseInt(input.getAttribute('max'), 10) || 999;

      if (btn.classList.contains('stepper-minus')) {
        if (value > min) value--;
      } else if (btn.classList.contains('stepper-plus')) {
        if (value < max) value++;
      }

      input.value = value;
      // Trigger change event for cart calculation
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    // -----------------------------------------------------------------------
    // 5. FILTER PILLS
    // -----------------------------------------------------------------------
    document.addEventListener('click', (e) => {
      const pill = e.target.closest('.filter-pill');
      if (!pill) return;

      const pillsContainer = pill.closest('.filter-pills');
      if (!pillsContainer) return;

      pillsContainer.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');

      const filterValue = pill.getAttribute('data-filter') || 'all';
      const event = new CustomEvent('lumiere:filter', {
        bubbles: true,
        detail: { filter: filterValue }
      });
      pill.dispatchEvent(event);
    });
  });

  // -------------------------------------------------------------------------
  // 6. FORMATTING UTILITIES
  // -------------------------------------------------------------------------
  window.Lumiere = window.Lumiere || {};

  /**
   * Format number as Vietnamese Currency (e.g. 650000 -> "650.000 đ")
   * @param {number} amount
   * @returns {string}
   */
  window.Lumiere.formatCurrency = function(amount) {
    if (typeof amount !== 'number') {
      amount = parseFloat(amount) || 0;
    }
    return amount.toLocaleString('vi-VN') + ' đ';
  };

  /**
   * Format standard date string (YYYY-MM-DD -> DD/MM/YYYY)
   * @param {string} dateStr
   * @returns {string}
   */
  window.Lumiere.formatDate = function(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
  };

})();
