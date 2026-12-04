/**
 * ==========================================================================
 * LUMIÈRE SPA — CORE JAVASCRIPT SYSTEM
 * Toast Manager, Modal Focus Trapper, Drawer Toggle, Navigation Handlers
 * ==========================================================================
 */

window.Lumiere = window.Lumiere || {};

(function() {
  'use strict';

  // -------------------------------------------------------------------------
  // 1. TOAST NOTIFICATION SYSTEM
  // -------------------------------------------------------------------------
  const Toast = {
    container: null,

    init() {
      if (!this.container) {
        this.container = document.createElement('div');
        this.container.className = 'toast-container';
        document.body.appendChild(this.container);
      }
    },

    /**
     * Show a toast message
     * @param {string} message - Message text
     * @param {string} type - 'success' | 'danger' | 'warning' | 'info'
     * @param {number} duration - Milliseconds before auto-dismiss (default 4000)
     */
    show(message, type = 'info', duration = 4000) {
      this.init();

      const toast = document.createElement('div');
      toast.className = `toast toast-${type}`;
      toast.setAttribute('role', 'alert');

      let iconHtml = '';
      if (type === 'success') iconHtml = '<span style="color: var(--color-success)">✓</span>';
      else if (type === 'danger') iconHtml = '<span style="color: var(--color-danger)">✕</span>';
      else if (type === 'warning') iconHtml = '<span style="color: var(--color-warning)">⚠</span>';
      else iconHtml = '<span style="color: var(--color-info)">ℹ</span>';

      toast.innerHTML = `
        <div class="toast-icon">${iconHtml}</div>
        <div class="toast-message">${escapeHtml(message)}</div>
        <button class="toast-close" aria-label="Đóng thông báo">&times;</button>
      `;

      const closeBtn = toast.querySelector('.toast-close');
      closeBtn.addEventListener('click', () => this.dismiss(toast));

      this.container.appendChild(toast);

      if (duration > 0) {
        setTimeout(() => this.dismiss(toast), duration);
      }
    },

    dismiss(toast) {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(20px)';
      setTimeout(() => {
        if (toast.parentElement) {
          toast.parentElement.removeChild(toast);
        }
      }, 250);
    }
  };

  // -------------------------------------------------------------------------
  // 2. MODAL DIALOG MANAGER (With WCAG Focus Trapping & Esc Key)
  // -------------------------------------------------------------------------
  const Modal = {
    activeModal: null,
    previouslyFocusedElement: null,

    open(modalId) {
      const backdrop = document.getElementById(modalId);
      if (!backdrop) return;

      this.previouslyFocusedElement = document.activeElement;
      this.activeModal = backdrop;

      backdrop.classList.add('active');
      document.body.style.overflow = 'hidden';

      // Focus first focusable element inside modal
      const focusable = backdrop.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
      if (focusable.length > 0) {
        focusable[0].focus();
      }

      // Handle backdrop click to close
      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) {
          this.close(modalId);
        }
      });
    },

    close(modalId) {
      const backdrop = document.getElementById(modalId) || this.activeModal;
      if (!backdrop) return;

      backdrop.classList.remove('active');
      document.body.style.overflow = '';

      if (this.previouslyFocusedElement) {
        this.previouslyFocusedElement.focus();
      }
      this.activeModal = null;
    }
  };

  // -------------------------------------------------------------------------
  // 3. GLOBAL EVENT LISTENERS & NAVIGATION HELPERS
  // -------------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', () => {
    // 3.1 Sticky Header Scroll Detector
    const siteHeader = document.querySelector('.site-header');
    if (siteHeader) {
      window.addEventListener('scroll', () => {
        if (window.scrollY > 30) {
          siteHeader.classList.add('scrolled');
        } else {
          siteHeader.classList.remove('scrolled');
        }
      }, { passive: true });
    }

    // 3.2 Mobile Drawer Toggle (Customer Site)
    const hamburgerBtn = document.querySelector('.hamburger-btn');
    const drawerBackdrop = document.querySelector('.mobile-drawer-backdrop');
    const mobileDrawer = document.querySelector('.mobile-drawer');
    const drawerCloseBtn = document.querySelector('.drawer-close-btn');

    function toggleMobileDrawer(open) {
      if (!drawerBackdrop || !mobileDrawer) return;
      if (open) {
        drawerBackdrop.classList.add('active');
        mobileDrawer.classList.add('active');
        document.body.style.overflow = 'hidden';
      } else {
        drawerBackdrop.classList.remove('active');
        mobileDrawer.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    if (hamburgerBtn) {
      hamburgerBtn.addEventListener('click', () => toggleMobileDrawer(true));
    }
    if (drawerCloseBtn) {
      drawerCloseBtn.addEventListener('click', () => toggleMobileDrawer(false));
    }
    if (drawerBackdrop) {
      drawerBackdrop.addEventListener('click', (e) => {
        if (e.target === drawerBackdrop) toggleMobileDrawer(false);
      });
    }

    // 3.3 Admin Sidebar Toggle
    const adminSidebar = document.querySelector('.admin-sidebar');
    const sidebarToggleBtn = document.querySelector('.sidebar-toggle-btn');
    const adminMobileToggleBtn = document.querySelector('.admin-mobile-toggle');

    if (sidebarToggleBtn && adminSidebar) {
      sidebarToggleBtn.addEventListener('click', () => {
        adminSidebar.classList.toggle('collapsed');
      });
    }

    if (adminMobileToggleBtn && adminSidebar) {
      adminMobileToggleBtn.addEventListener('click', () => {
        adminSidebar.classList.toggle('mobile-open');
      });
    }

    // 3.3b Staff Sidebar Toggle (Responsive <= 900px)
    const staffSidebar = document.getElementById('staff-sidebar');
    const staffSidebarToggle = document.getElementById('staff-sidebar-toggle');
    if (staffSidebarToggle && staffSidebar) {
      staffSidebarToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        staffSidebar.classList.toggle('active');
      });
      document.addEventListener('click', (e) => {
        if (!staffSidebar.contains(e.target) && !staffSidebarToggle.contains(e.target)) {
          staffSidebar.classList.remove('active');
        }
      });
    }

    // 3.4 Global Modal Close Handlers (via data-close-modal attribute)
    document.addEventListener('click', (e) => {
      const closeTrigger = e.target.closest('[data-close-modal]');
      if (closeTrigger) {
        const modalId = closeTrigger.getAttribute('data-close-modal');
        Modal.close(modalId);
      }

      const openTrigger = e.target.closest('[data-open-modal]');
      if (openTrigger) {
        const modalId = openTrigger.getAttribute('data-open-modal');
        Modal.open(modalId);
      }
    });

    // 3.5 Escape Key Handler (Closes Modals & Drawers)
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (Modal.activeModal) {
          Modal.close();
        }
        if (mobileDrawer && mobileDrawer.classList.contains('active')) {
          toggleMobileDrawer(false);
        }
      }
    });

    // 3.6 Focus Trapping inside Active Modal
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Tab' && Modal.activeModal) {
        const focusable = Modal.activeModal.querySelectorAll(
          'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );
        if (focusable.length === 0) return;

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (e.shiftKey) {
          if (document.activeElement === first) {
            last.focus();
            e.preventDefault();
          }
        } else {
          if (document.activeElement === last) {
            first.focus();
            e.preventDefault();
          }
        }
      }
    });

    // Re-initialize Lucide Icons if available
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  });

  // Safe HTML escape helper
  function escapeHtml(str) {
    if (!str) return '';
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  // Export to global Lumiere namespace
  window.Lumiere.Toast = Toast;
  window.Lumiere.Modal = Modal;
  window.Lumiere.escapeHtml = escapeHtml;

})();
