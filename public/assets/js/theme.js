/**
 * TranLoc SPA — Unified Multi-Portal Theme Controller
 * Coordinates color palettes and Light / Dark mode across Customer, Admin, Staff & Auth portals.
 */
(function () {
  'use strict';

  const THEME_KEY = 'tranloc_theme';
  const LEGACY_AUTH_KEY = 'tranloc_auth_ambiance';

  function normalizeTheme(value) {
    return value === 'dark' || value === 'night' ? 'dark' : 'light';
  }

  function readStoredTheme() {
    try {
      const saved = window.localStorage.getItem(THEME_KEY);
      if (saved === 'dark' || saved === 'light') {
        return saved;
      }
      const legacy = window.localStorage.getItem(LEGACY_AUTH_KEY);
      if (legacy === 'night') return 'dark';
      if (legacy === 'day') return 'light';
    } catch (err) {
      // Ignore storage failures in private/restricted browsers
    }
    return document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
  }

  function persistTheme(theme) {
    try {
      window.localStorage.setItem(THEME_KEY, theme);
      window.localStorage.setItem(LEGACY_AUTH_KEY, theme === 'dark' ? 'night' : 'day');
    } catch (err) {
      // Ignore storage errors
    }
  }

  function syncToggleButtons(theme) {
    const isDark = theme === 'dark';
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      const authLabel = btn.querySelector('.auth-ambiance-label');
      if (authLabel) {
        authLabel.textContent = isDark ? 'Thiền Đêm' : 'Trà Sáng';
        btn.setAttribute(
          'aria-label',
          isDark ? 'Chuyển sang không gian Trà Sáng' : 'Chuyển sang không gian Thiền Đêm'
        );
        return;
      }

      const modeText = btn.querySelector('.theme-toggle-text');
      if (modeText) {
        const prefix = btn.dataset.themePrefix ? btn.dataset.themePrefix + ': ' : '';
        modeText.textContent = prefix + (isDark ? 'Chế độ sáng' : 'Chế độ tối');
      }

      const labelText = isDark ? 'Chuyển sang chế độ sáng' : 'Chuyển sang chế độ tối';
      btn.setAttribute('aria-label', labelText);
      btn.setAttribute('title', labelText);
    });
  }

  function applyTheme(nextTheme, persist) {
    const theme = normalizeTheme(nextTheme);
    const root = document.documentElement;
    root.dataset.theme = theme;
    root.style.colorScheme = theme;

    if (document.body && document.body.classList.contains('auth-page-body')) {
      document.body.dataset.authAmbiance = theme === 'dark' ? 'night' : 'day';
    }

    if (persist) {
      persistTheme(theme);
    }

    syncToggleButtons(theme);

    window.dispatchEvent(
      new CustomEvent('tranloc:themechange', {
        detail: { theme }
      })
    );
  }

  function bindEvents() {
    applyTheme(readStoredTheme(), false);

    document.addEventListener('click', (event) => {
      const toggleBtn = event.target.closest('[data-theme-toggle]');
      if (!toggleBtn) return;
      const current = normalizeTheme(document.documentElement.dataset.theme);
      applyTheme(current === 'dark' ? 'light' : 'dark', true);
    });

    window.addEventListener('storage', (event) => {
      if (event.key === THEME_KEY || event.key === LEGACY_AUTH_KEY) {
        applyTheme(readStoredTheme(), false);
      }
    });
  }

  window.TranLocTheme = {
    getTheme: () => normalizeTheme(document.documentElement.dataset.theme),
    setTheme: (theme) => applyTheme(theme, true),
    toggle: () => {
      const next = normalizeTheme(document.documentElement.dataset.theme) === 'dark' ? 'light' : 'dark';
      applyTheme(next, true);
      return next;
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindEvents);
  } else {
    bindEvents();
  }
})();
