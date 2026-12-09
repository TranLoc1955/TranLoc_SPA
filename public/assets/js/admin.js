/**
 * ==========================================================================
 * LUMIÈRE SPA — ADMIN INTERFACE CONTROLLER
 * Handles Sidebar, Popovers, Modals, Confirmation Dialogs, 
 * Dynamic Tables, Search/Filter, and Simulated Status Operations
 * ==========================================================================
 */

window.AdminApp = (function () {
  'use strict';

  // --------------------------------------------------------------------------
  // 1. INITIALIZATION & LAYOUT CONTROLS
  // --------------------------------------------------------------------------
  function init() {
    initSidebar();
    initPopovers();
    initActiveNav();
    initModalEvents();
  }

  function initSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const toggleBtn = document.querySelector('.sidebar-toggle-btn');
    const mobileToggle = document.querySelector('.mobile-menu-toggle');

    const updateToggleHint = function (collapsed) {
      if (!toggleBtn) return;
      toggleBtn.setAttribute('title', collapsed ? 'Mở rộng menu' : 'Thu gọn menu');
      toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
    };

    if (toggleBtn && sidebar) {
      // Restore collapsed state on desktop viewports only
      const isCollapsed = localStorage.getItem('lumiere_admin_sidebar_collapsed') === 'true';
      if (isCollapsed && window.innerWidth > 768) {
        sidebar.classList.add('collapsed');
      }
      updateToggleHint(sidebar.classList.contains('collapsed'));

      toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('collapsed');
        const state = sidebar.classList.contains('collapsed');
        localStorage.setItem('lumiere_admin_sidebar_collapsed', state);
        updateToggleHint(state);
      });
    }

    // Floating tooltip when sidebar is collapsed (prevents overflow-y clipping)
    if (sidebar) {
      const tooltipEl = document.createElement('div');
      tooltipEl.className = 'sidebar-floating-tooltip';
      document.body.appendChild(tooltipEl);

      sidebar.querySelectorAll('.sidebar-link').forEach(function (link) {
        const label = (link.querySelector('.sidebar-link-text')?.textContent || link.getAttribute('title') || '').trim();
        if (!label) return;

        link.addEventListener('mouseenter', function () {
          if (!sidebar.classList.contains('collapsed') || window.innerWidth <= 768) return;
          const rect = link.getBoundingClientRect();
          tooltipEl.textContent = label;
          tooltipEl.style.left = (rect.right + 10) + 'px';
          tooltipEl.style.top = (rect.top + rect.height / 2) + 'px';
          tooltipEl.classList.add('show');
        });

        link.addEventListener('mouseleave', function () {
          tooltipEl.classList.remove('show');
        });
      });

      window.addEventListener('scroll', function () {
        tooltipEl.classList.remove('show');
      }, true);
    }

    if (mobileToggle && sidebar) {
      mobileToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        sidebar.classList.toggle('mobile-open');
      });

      // Close on clicking outside mobile sidebar
      document.addEventListener('click', function (e) {
        if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
          sidebar.classList.remove('mobile-open');
        }
      });
    }
  }

  function initPopovers() {
    const notifBtn = document.querySelector('.admin-notification-btn');
    const notifPopover = document.querySelector('.notification-popover');
    const userProfile = document.querySelector('.admin-user-profile');
    const userPopover = document.querySelector('.user-popover');

    if (notifBtn && notifPopover) {
      notifBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        notifPopover.classList.toggle('show');
        if (userPopover) userPopover.classList.remove('show');
      });
    }

    if (userProfile && userPopover) {
      userProfile.addEventListener('click', function (e) {
        e.stopPropagation();
        userPopover.classList.toggle('show');
        if (notifPopover) notifPopover.classList.remove('show');
      });
    }

    document.addEventListener('click', function () {
      if (notifPopover) notifPopover.classList.remove('show');
      if (userPopover) userPopover.classList.remove('show');
    });
  }

  function initActiveNav() {
    const navLinks = document.querySelectorAll('.sidebar-link[href]');
    if (!navLinks.length) return;

    // Preserve server-rendered active route when PHP already marked one
    if (document.querySelector('.sidebar-link.active')) {
      return;
    }

    const normalizePath = (p) => String(p || '/').replace(/\/+$/, '') || '/';
    const currentPath = normalizePath(window.location.pathname);

    navLinks.forEach((link) => {
      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

      let linkPath;
      try {
        linkPath = normalizePath(new URL(href, window.location.origin).pathname);
      } catch (e) {
        return;
      }

      if (currentPath === linkPath || (linkPath !== '/' && currentPath.startsWith(linkPath + '/'))) {
        link.classList.add('active');
      }
    });
  }

  // --------------------------------------------------------------------------
  // 2. MODAL & CONFIRMATION DIALOG ENGINE
  // --------------------------------------------------------------------------
  function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('show');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove('show');
      document.body.style.overflow = '';
    }
  }

  function initModalEvents() {
    // Backdrop click close & close buttons
    document.querySelectorAll('.admin-modal-backdrop').forEach(backdrop => {
      backdrop.addEventListener('click', function (e) {
        if (e.target === this) {
          closeModal(this.id);
        }
      });
    });

    document.querySelectorAll('[data-close-modal]').forEach(btn => {
      btn.addEventListener('click', function () {
        const modalId = this.getAttribute('data-close-modal');
        closeModal(modalId);
      });
    });

    // Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('.admin-modal-backdrop.show').forEach(m => closeModal(m.id));
      }
    });
  }

  function confirmDialog(options) {
    const {
      title = 'Xác nhận thao tác',
      message = 'Bạn có chắc chắn muốn thực hiện hành động này?',
      confirmText = 'Xác nhận',
      confirmClass = 'btn-primary',
      onConfirm = () => {}
    } = options;

    let confirmBackdrop = document.getElementById('admin-confirm-dialog');
    if (!confirmBackdrop) {
      confirmBackdrop = document.createElement('div');
      confirmBackdrop.id = 'admin-confirm-dialog';
      confirmBackdrop.className = 'admin-modal-backdrop';
      confirmBackdrop.innerHTML = `
        <div class="admin-modal" style="max-width: 440px;">
          <div class="modal-header">
            <h3 class="modal-title" id="confirm-title">${title}</h3>
            <button class="modal-close-btn" id="confirm-close-btn">&times;</button>
          </div>
          <div class="modal-body">
            <p id="confirm-message" style="margin: 0; font-size: 14px; line-height: 1.6; color: var(--color-text-main);">${message}</p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-outline btn-sm" id="confirm-cancel-btn">Hủy bỏ</button>
            <button class="btn btn-sm ${confirmClass}" id="confirm-action-btn">${confirmText}</button>
          </div>
        </div>
      `;
      document.body.appendChild(confirmBackdrop);

      document.getElementById('confirm-close-btn').onclick = () => closeModal('admin-confirm-dialog');
      document.getElementById('confirm-cancel-btn').onclick = () => closeModal('admin-confirm-dialog');
    } else {
      document.getElementById('confirm-title').innerText = title;
      document.getElementById('confirm-message').innerText = message;
      const actBtn = document.getElementById('confirm-action-btn');
      actBtn.className = `btn btn-sm ${confirmClass}`;
      actBtn.innerText = confirmText;
    }

    const actionBtn = document.getElementById('confirm-action-btn');
    actionBtn.onclick = function () {
      closeModal('admin-confirm-dialog');
      onConfirm();
    };

    openModal('admin-confirm-dialog');
  }

  // --------------------------------------------------------------------------
  // 3. TOAST NOTIFICATION ENGINE
  // --------------------------------------------------------------------------
  function showToast(message, type = 'success', duration = 3000) {
    let container = document.getElementById('admin-toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'admin-toast-container';
      container.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 8px;
        pointer-events: none;
      `;
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const bgColors = {
      success: '#2D6A4F',
      warning: '#B8860B',
      error: '#A34848',
      info: '#344336'
    };

    toast.style.cssText = `
      background-color: ${bgColors[type] || '#344336'};
      color: #FFFFFF;
      padding: 12px 18px;
      border-radius: 6px;
      font-size: 13.5px;
      font-weight: 500;
      box-shadow: 0 4px 15px rgba(0,0,0,0.18);
      pointer-events: auto;
      display: flex;
      align-items: center;
      gap: 10px;
      animation: fadeInDown 0.25s ease;
      min-width: 280px;
      max-width: 420px;
    `;

    const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : type === 'warning' ? '⚠' : 'ℹ';
    toast.innerHTML = `<span>${icon}</span> <span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(10px)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  }

  // --------------------------------------------------------------------------
  // 4. IMAGE UPLOAD PREVIEW HELPER
  // --------------------------------------------------------------------------
  function setupImagePreview(inputEl, previewContainerEl) {
    if (!inputEl || !previewContainerEl) return;
    inputEl.addEventListener('change', function (e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (evt) {
          previewContainerEl.innerHTML = `<img src="${evt.target.result}" class="preview-thumbnail" alt="Preview">`;
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // Run on DOM ready
  document.addEventListener('DOMContentLoaded', init);

  return {
    init,
    openModal,
    closeModal,
    confirmDialog,
    showToast,
    setupImagePreview
  };
})();
