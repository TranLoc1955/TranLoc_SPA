/**
 * TranLoc SPA — Interactive 3D Zen Pond & Sanctuary Authentication Atmosphere
 * Pure Vanilla JS + HTML5 Canvas 2D (no external animation libraries).
 */
(function () {
  'use strict';

  const reducedMotionQuery = window.matchMedia
    ? window.matchMedia('(prefers-reduced-motion: reduce)')
    : null;

  const isReducedMotion = () => Boolean(reducedMotionQuery && reducedMotionQuery.matches);

  const PALETTES = {
    day: {
      caustics: [
        'rgba(106, 141, 115, 0.11)',
        'rgba(196, 164, 112, 0.13)',
        'rgba(255, 255, 255, 0.34)'
      ],
      ripplePrimary: [94, 130, 104],
      rippleGold: [188, 152, 96],
      sporeCore: [196, 164, 112],
      sporeSoft: [106, 141, 115],
      beamTint: 'rgba(255, 249, 236, 0.48)'
    },
    night: {
      caustics: [
        'rgba(196, 164, 112, 0.12)',
        'rgba(106, 141, 115, 0.14)',
        'rgba(229, 200, 145, 0.09)'
      ],
      ripplePrimary: [138, 184, 150],
      rippleGold: [228, 198, 144],
      sporeCore: [236, 205, 145],
      sporeSoft: [148, 189, 159],
      beamTint: 'rgba(196, 164, 112, 0.16)'
    }
  };

  /**
   * Synchronizes the 3D Zen Canvas & Sanctuary button icons with the active Light / Dark theme.
   * @param {function(string): void} onThemeChange
   */
  function initAmbianceToggle(onThemeChange) {
    const body = document.body;
    const toggleBtn = document.getElementById('authAmbianceToggle');
    if (!body) return () => 'day';

    const resolveMode = () => {
      const rootTheme = document.documentElement.dataset.theme;
      if (rootTheme === 'dark' || body.dataset.authAmbiance === 'night') {
        return 'night';
      }
      return 'day';
    };

    const syncIcons = (mode) => {
      body.dataset.authAmbiance = mode;
      if (toggleBtn) {
        const isNight = mode === 'night';
        const sunIcon = toggleBtn.querySelector('.auth-icon-sun');
        const moonIcon = toggleBtn.querySelector('.auth-icon-moon');
        if (sunIcon) sunIcon.hidden = !isNight;
        if (moonIcon) moonIcon.hidden = isNight;
      }
      onThemeChange(mode);
    };

    syncIcons(resolveMode());

    window.addEventListener('tranloc:themechange', (event) => {
      const mode = event.detail && event.detail.theme === 'dark' ? 'night' : 'day';
      syncIcons(mode);
    });

    return resolveMode;
  }

  /**
   * Renders flowing water caustics, perspective 3D ripples, and aroma spores on Canvas.
   */
  class ZenPondCanvas {
    constructor(canvas, getMode) {
      this.canvas = canvas;
      this.ctx = canvas.getContext('2d');
      this.getMode = getMode;
      this.width = 0;
      this.height = 0;
      this.dpr = 1;
      this.time = 0;
      this.lastFrameTime = 0;
      this.rafId = null;
      this.ripples = [];
      this.spores = [];
      this.pointerX = 0;
      this.pointerY = 0;
      this.nextAmbientAt = 1.1;

      this.resize();
      this.seedInitialScene();
    }

    resize() {
      this.dpr = Math.min(window.devicePixelRatio || 1, 2);
      this.width = window.innerWidth || 1200;
      this.height = window.innerHeight || 800;
      this.canvas.width = Math.floor(this.width * this.dpr);
      this.canvas.height = Math.floor(this.height * this.dpr);
      this.ctx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);

      if (this.spores.length === 0) {
        this.initSpores();
      }
    }

    initSpores() {
      const count = this.width < 768 ? 12 : 24;
      this.spores = [];
      for (let i = 0; i < count; i++) {
        this.spores.push({
          x: Math.random() * this.width,
          y: Math.random() * this.height,
          radius: 1.2 + Math.random() * 2.8,
          depth: 0.35 + Math.random() * 0.95,
          speedY: 7 + Math.random() * 14,
          swayAmp: 10 + Math.random() * 22,
          swayFreq: 0.4 + Math.random() * 0.7,
          phase: Math.random() * Math.PI * 2,
          alpha: 0.22 + Math.random() * 0.44,
          warm: i % 3 !== 0
        });
      }
    }

    seedInitialScene() {
      this.spawnRipple(this.width * 0.5, this.height * 0.62, 240, 0.72, true);
      this.ripples[0].radius = 78;
      this.spawnRipple(this.width * 0.24, this.height * 0.34, 175, 0.58, false);
      this.ripples[1].radius = 52;
    }

    /**
     * Spawns a perspective elliptical ripple at viewport coordinates.
     */
    spawnRipple(x, y, maxRadius = 150, strength = 0.7, isGold = false) {
      if (this.ripples.length > 20) {
        this.ripples.shift();
      }
      this.ripples.push({
        x,
        y,
        radius: 10,
        maxRadius,
        speed: 44 + strength * 26,
        alpha: 0.48 * strength,
        isGold,
        rings: strength > 0.65 ? 2 : 1
      });
    }

    setParallax(nx, ny) {
      this.pointerX = nx;
      this.pointerY = ny;
    }

    drawSunbeams(palette) {
      const ctx = this.ctx;
      const beamX = this.width * 0.22 + this.pointerX * 26;
      const beamY = this.height * 0.14 + this.pointerY * 18;
      const grad = ctx.createRadialGradient(
        beamX,
        beamY,
        20,
        beamX,
        beamY,
        Math.max(this.width, this.height) * 0.68
      );
      grad.addColorStop(0, palette.beamTint);
      grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
      ctx.fillStyle = grad;
      ctx.fillRect(0, 0, this.width, this.height);
    }

    drawSilkCaustics(palette) {
      const ctx = this.ctx;
      const pools = [
        { x: 0.28, y: 0.34, rx: 0.44, ry: 0.16, rot: -0.14, speed: 0.24, drift: 48, color: palette.caustics[0] },
        { x: 0.72, y: 0.56, rx: 0.48, ry: 0.18, rot: 0.12, speed: -0.20, drift: 54, color: palette.caustics[1] },
        { x: 0.48, y: 0.78, rx: 0.46, ry: 0.15, rot: -0.08, speed: 0.18, drift: 40, color: palette.caustics[2] }
      ];

      pools.forEach((pool, idx) => {
        const phase = this.time * pool.speed + idx * 2.1;
        const cx = this.width * pool.x + Math.sin(phase) * pool.drift + this.pointerX * (14 + idx * 4);
        const cy = this.height * pool.y + Math.cos(phase * 0.8) * (pool.drift * 0.45) + this.pointerY * (10 + idx * 3);
        const radiusX = Math.max(this.width * pool.rx, 280);
        const ratio = (this.height * pool.ry) / radiusX;

        ctx.save();
        ctx.translate(cx, cy);
        ctx.rotate(pool.rot + Math.sin(phase * 0.6) * 0.04);
        ctx.scale(1, Math.max(ratio, 0.24));

        const grad = ctx.createRadialGradient(0, 0, radiusX * 0.08, 0, 0, radiusX);
        grad.addColorStop(0, pool.color);
        grad.addColorStop(0.55, pool.color);
        grad.addColorStop(1, 'rgba(255, 255, 255, 0)');

        ctx.fillStyle = grad;
        ctx.beginPath();
        ctx.arc(0, 0, radiusX, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      });
    }

    drawRipples(dt, palette, animate) {
      const ctx = this.ctx;
      for (let i = this.ripples.length - 1; i >= 0; i--) {
        const r = this.ripples[i];
        if (animate) {
          r.radius += r.speed * dt;
        }
        const progress = r.radius / r.maxRadius;
        if (progress >= 1) {
          this.ripples.splice(i, 1);
          continue;
        }

        const fade = Math.sin((1 - progress) * Math.PI * 0.5);
        const rgb = r.isGold ? palette.rippleGold : palette.ripplePrimary;

        for (let ringIdx = 0; ringIdx < r.rings; ringIdx++) {
          const rx = r.radius - ringIdx * 18;
          if (rx <= 6) continue;
          const ry = rx * 0.43;
          const ringAlpha = r.alpha * fade * (ringIdx === 0 ? 1 : 0.58);

          ctx.beginPath();
          ctx.ellipse(r.x, r.y, rx, ry, -0.08, 0, Math.PI * 2);
          ctx.strokeStyle = `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${ringAlpha.toFixed(3)})`;
          ctx.lineWidth = ringIdx === 0 ? 1.45 : 1.0;
          ctx.stroke();
        }
      }
    }

    drawSpores(dt, palette, animate) {
      const ctx = this.ctx;
      this.spores.forEach((s) => {
        if (animate) {
          s.y -= s.speedY * dt * s.depth;
          if (s.y < -20) {
            s.y = this.height + 20;
            s.x = Math.random() * this.width;
          }
        }

        const swayX = Math.sin(this.time * s.swayFreq + s.phase) * s.swayAmp;
        const px = s.x + swayX + this.pointerX * (20 * s.depth);
        const py = s.y + this.pointerY * (14 * s.depth);
        const pulse = 0.72 + 0.28 * Math.sin(this.time * 1.4 + s.phase);
        const alpha = s.alpha * pulse;
        const rgb = s.warm ? palette.sporeCore : palette.sporeSoft;

        const glowRadius = s.radius * 4.2;
        const grad = ctx.createRadialGradient(px, py, 0, px, py, glowRadius);
        grad.addColorStop(0, `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${(alpha * 0.95).toFixed(3)})`);
        grad.addColorStop(0.4, `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${(alpha * 0.35).toFixed(3)})`);
        grad.addColorStop(1, `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, 0)`);

        ctx.beginPath();
        ctx.arc(px, py, glowRadius, 0, Math.PI * 2);
        ctx.fillStyle = grad;
        ctx.fill();
      });
    }

    renderFrame(dt, animate) {
      const palette = PALETTES[this.getMode()] || PALETTES.day;
      this.ctx.clearRect(0, 0, this.width, this.height);

      if (animate) {
        this.time += dt;
        if (this.time >= this.nextAmbientAt) {
          this.nextAmbientAt = this.time + 2.4 + Math.random() * 1.8;
          const marginSide = Math.random() < 0.5 ? 0.16 : 0.84;
          const rx = this.width * (marginSide + (Math.random() - 0.5) * 0.18);
          const ry = this.height * (0.22 + Math.random() * 0.62);
          this.spawnRipple(rx, ry, 130 + Math.random() * 75, 0.68, Math.random() < 0.5);
        }
      }

      this.drawSunbeams(palette);
      this.drawSilkCaustics(palette);
      this.drawRipples(dt, palette, animate);
      this.drawSpores(dt, palette, animate);
    }

    start() {
      if (this.rafId !== null) return;
      if (isReducedMotion()) {
        this.renderFrame(0, false);
        return;
      }

      this.lastFrameTime = performance.now();
      const tick = (now) => {
        this.rafId = window.requestAnimationFrame(tick);
        if (document.hidden) {
          this.lastFrameTime = now;
          return;
        }
        const dt = Math.min((now - this.lastFrameTime) / 1000, 0.05);
        this.lastFrameTime = now;
        this.renderFrame(dt, true);
      };
      this.rafId = window.requestAnimationFrame(tick);
    }

    stop() {
      if (this.rafId !== null) {
        window.cancelAnimationFrame(this.rafId);
        this.rafId = null;
      }
    }
  }

  /**
   * Coordinates pointer parallax on the 3D scene, glass card sheen, and ripple triggers.
   */
  function initSpatialInteractions(pondCanvas) {
    const scene = document.getElementById('authZenScene');
    const card = document.querySelector('.auth-card');
    if (!scene) return;

    let rafId = null;
    let nx = 0;
    let ny = 0;
    let lastTrailTime = 0;
    let lastTrailX = -999;
    let lastTrailY = -999;

    const commitParallax = () => {
      rafId = null;
      scene.style.setProperty('--zen-rx', (ny * -4.2).toFixed(2) + 'deg');
      scene.style.setProperty('--zen-ry', (nx * 5.2).toFixed(2) + 'deg');
      scene.style.setProperty('--zen-px', (nx * 20).toFixed(2) + 'px');
      scene.style.setProperty('--zen-py', (ny * 15).toFixed(2) + 'px');

      if (card) {
        card.style.setProperty('--card-rx', (ny * -1.4).toFixed(2) + 'deg');
        card.style.setProperty('--card-ry', (nx * 1.6).toFixed(2) + 'deg');
      }
      if (pondCanvas) {
        pondCanvas.setParallax(nx, ny);
      }
    };

    const scheduleParallax = (nextNx, nextNy) => {
      if (isReducedMotion()) return;
      nx = nextNx;
      ny = nextNy;
      if (!rafId) {
        rafId = window.requestAnimationFrame(commitParallax);
      }
    };

    document.addEventListener('pointermove', (event) => {
      if (event.pointerType === 'touch') return;
      const vw = window.innerWidth || 1;
      const vh = window.innerHeight || 1;
      scheduleParallax((event.clientX / vw - 0.5) * 2, (event.clientY / vh - 0.5) * 2);

      if (card) {
        const rect = card.getBoundingClientRect();
        const mx = ((event.clientX - rect.left) / (rect.width || 1)) * 100;
        const my = ((event.clientY - rect.top) / (rect.height || 1)) * 100;
        card.style.setProperty('--card-mx', mx.toFixed(1) + '%');
        card.style.setProperty('--card-my', my.toFixed(1) + '%');
      }

      if (pondCanvas && !isReducedMotion()) {
        const now = performance.now();
        const dx = event.clientX - lastTrailX;
        const dy = event.clientY - lastTrailY;
        if (now - lastTrailTime > 95 && dx * dx + dy * dy > 625) {
          lastTrailTime = now;
          lastTrailX = event.clientX;
          lastTrailY = event.clientY;
          pondCanvas.spawnRipple(event.clientX, event.clientY, 108, 0.45, Math.random() < 0.45);
        }
      }
    }, { passive: true });

    document.addEventListener('pointerleave', () => {
      scheduleParallax(0, 0);
    }, { passive: true });

    document.addEventListener('pointerdown', (event) => {
      if (!pondCanvas || isReducedMotion()) return;
      if (event.target.closest('button, a, input, label, select, textarea')) return;
      pondCanvas.spawnRipple(event.clientX, event.clientY, 210, 0.95, true);
    }, { passive: true });

    if (card && pondCanvas) {
      card.addEventListener('focusin', () => {
        if (isReducedMotion()) return;
        const rect = card.getBoundingClientRect();
        pondCanvas.spawnRipple(
          rect.left + rect.width * 0.5,
          rect.top + rect.height * 0.55,
          Math.max(rect.width * 0.72, 240),
          0.65,
          true
        );
      });
    }
  }

  /**
   * Toggles password input visibility and swaps minimalist eye / eye-off icons.
   */
  function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
      if (btn.dataset.passwordBound === '1') return;
      btn.dataset.passwordBound = '1';

      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        btn.setAttribute('aria-pressed', reveal ? 'true' : 'false');
        btn.setAttribute('aria-label', reveal ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');

        const showIcon = btn.querySelector('[data-eye-icon="show"]');
        const hideIcon = btn.querySelector('[data-eye-icon="hide"]');
        if (showIcon) showIcon.hidden = reveal;
        if (hideIcon) hideIcon.hidden = !reveal;
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('authZenCanvas');
    let pondCanvas = null;

    initPasswordToggles();

    const getMode = initAmbianceToggle(() => {
      if (pondCanvas && isReducedMotion()) {
        pondCanvas.renderFrame(0, false);
      }
    });

    if (canvas && canvas.getContext) {
      pondCanvas = new ZenPondCanvas(canvas, getMode);
      pondCanvas.start();

      let resizeTimer = null;
      window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(() => {
          pondCanvas.resize();
          if (isReducedMotion()) {
            pondCanvas.renderFrame(0, false);
          }
        }, 120);
      });

      if (reducedMotionQuery && typeof reducedMotionQuery.addEventListener === 'function') {
        reducedMotionQuery.addEventListener('change', () => {
          pondCanvas.stop();
          pondCanvas.start();
        });
      }
    }

    initSpatialInteractions(pondCanvas);
  });
})();
