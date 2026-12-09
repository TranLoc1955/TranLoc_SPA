/**
 * ==========================================================================
 * LUMIÈRE SPA — CUSTOMER LOGIC & INTERACTION CONTROLLER
 * Cart Engine (LocalStorage), Catalog Filters, Gallery, Checkout & Account Views
 * ==========================================================================
 */

window.Lumiere = window.Lumiere || {};

(function() {
  'use strict';

  // -------------------------------------------------------------------------
  // 1. SHOPPING CART ENGINE (LocalStorage: 'lumiere_cart')
  // -------------------------------------------------------------------------
  const Cart = {
    STORAGE_KEY: 'lumiere_cart',

    getItems() {
      try {
        const data = localStorage.getItem(this.STORAGE_KEY);
        return data ? JSON.parse(data) : [];
      } catch (e) {
        return [];
      }
    },

    saveItems(items) {
      localStorage.setItem(this.STORAGE_KEY, JSON.stringify(items));
      this.updateBadge();
    },

    add(productId, quantity = 1) {
      productId = parseInt(productId, 10);
      quantity = parseInt(quantity, 10) || 1;

      const product = window.LumiereData.products.find(p => p.id === productId);
      if (!product) return;

      const items = this.getItems();
      const existing = items.find(item => item.productId === productId);

      if (existing) {
        existing.quantity += quantity;
      } else {
        items.push({ productId, quantity });
      }

      this.saveItems(items);
      Lumiere.Toast.show(`Đã thêm "${product.name}" vào giỏ hàng!`, 'success');
    },

    update(productId, quantity) {
      productId = parseInt(productId, 10);
      quantity = parseInt(quantity, 10);

      let items = this.getItems();
      if (quantity <= 0) {
        items = items.filter(item => item.productId !== productId);
      } else {
        const item = items.find(item => item.productId === productId);
        if (item) item.quantity = quantity;
      }

      this.saveItems(items);
    },

    remove(productId) {
      productId = parseInt(productId, 10);
      let items = this.getItems();
      items = items.filter(item => item.productId !== productId);
      this.saveItems(items);
      Lumiere.Toast.show('Đã xóa sản phẩm khỏi giỏ hàng', 'info');
    },

    clear() {
      localStorage.removeItem(this.STORAGE_KEY);
      this.updateBadge();
    },

    getTotalCount() {
      return this.getItems().reduce((total, item) => total + item.quantity, 0);
    },

    updateBadge() {
      // Do not override PHP MySQL cart/notification badges when running inside the MVC backend
      if (document.querySelector('meta[name="base-url"]')) {
        return;
      }
      const count = this.getTotalCount();
      document.querySelectorAll('.cart-badge:not(#notifBadge)').forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'grid' : 'none';
      });
    },

    getCartDetails() {
      const items = this.getItems();
      let subtotal = 0;

      const detailedItems = items.map(item => {
        const product = window.LumiereData.products.find(p => p.id === item.productId) || {
          id: item.productId,
          name: 'Sản phẩm mẫu',
          price: 0,
          image: ''
        };
        const lineTotal = product.price * item.quantity;
        subtotal += lineTotal;
        return {
          ...item,
          product,
          lineTotal
        };
      });

      return {
        items: detailedItems,
        subtotal,
        totalCount: this.getTotalCount()
      };
    }
  };

  // -------------------------------------------------------------------------
  // 2. PRODUCT CATALOG CONTROLLER (products.html)
  // -------------------------------------------------------------------------
  const ProductCatalog = {
    currentCategory: 'all',
    currentSearch: '',
    currentSort: 'default',
    currentPage: 1,
    pageSize: 6,

    init() {
      const container = document.getElementById('product-catalog-grid');
      if (!container) return;

      this.bindEvents();
      this.render();
    },

    bindEvents() {
      // Search input
      const searchInput = document.getElementById('product-search-input');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          this.currentSearch = e.target.value.trim().toLowerCase();
          this.currentPage = 1;
          this.render();
        });
      }

      // Sort dropdown
      const sortSelect = document.getElementById('product-sort-select');
      if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
          this.currentSort = e.target.value;
          this.render();
        });
      }

      // Category filter pills
      document.addEventListener('lumiere:filter', (e) => {
        if (e.target.closest('.product-filter-pills')) {
          this.currentCategory = e.detail.filter;
          this.currentPage = 1;
          this.render();
        }
      });
    },

    render() {
      const container = document.getElementById('product-catalog-grid');
      const emptyState = document.getElementById('product-empty-state');
      const countEl = document.getElementById('product-count-display');
      if (!container) return;

      let list = [...window.LumiereData.products];

      // Filter by category
      if (this.currentCategory !== 'all') {
        list = list.filter(p => p.category === this.currentCategory);
      }

      // Filter by search
      if (this.currentSearch) {
        list = list.filter(p => 
          p.name.toLowerCase().includes(this.currentSearch) ||
          p.categoryName.toLowerCase().includes(this.currentSearch)
        );
      }

      // Sort
      if (this.currentSort === 'price-asc') {
        list.sort((a, b) => a.price - b.price);
      } else if (this.currentSort === 'price-desc') {
        list.sort((a, b) => b.price - a.price);
      } else if (this.currentSort === 'rating') {
        list.sort((a, b) => b.rating - a.rating);
      }

      if (countEl) {
        countEl.textContent = `Hiển thị ${list.length} sản phẩm cao cấp`;
      }

      if (list.length === 0) {
        container.innerHTML = '';
        if (emptyState) emptyState.style.display = 'block';
        return;
      }

      if (emptyState) emptyState.style.display = 'none';

      // Render cards
      container.innerHTML = list.map(p => `
        <div class="product-card">
          <a href="product-detail.html?id=${p.id}" class="product-card-img">
            <img src="${p.image}" alt="${Lumiere.escapeHtml(p.name)}" loading="lazy">
          </a>
          <div class="product-card-body">
            <span class="product-card-category">${Lumiere.escapeHtml(p.categoryName)}</span>
            <h3 class="product-card-title">
              <a href="product-detail.html?id=${p.id}">${Lumiere.escapeHtml(p.name)}</a>
            </h3>
            <div class="product-card-price">
              <span class="price-current">${Lumiere.formatCurrency(p.price)}</span>
              ${p.originalPrice ? `<span class="price-original">${Lumiere.formatCurrency(p.originalPrice)}</span>` : ''}
            </div>
            <button class="btn btn-secondary btn-block btn-sm" onclick="Lumiere.Cart.add(${p.id}, 1)">
              Thêm Vào Giỏ
            </button>
          </div>
        </div>
      `).join('');
    }
  };

  // -------------------------------------------------------------------------
  // 3. PRODUCT DETAIL CONTROLLER (product-detail.html)
  // -------------------------------------------------------------------------
  const ProductDetail = {
    init() {
      const urlParams = new URLSearchParams(window.location.search);
      const id = parseInt(urlParams.get('id'), 10) || 1;
      const product = window.LumiereData.products.find(p => p.id === id) || window.LumiereData.products[0];

      this.populate(product);
      this.bindEvents(product);
    },

    populate(p) {
      const titleEl = document.getElementById('pd-title');
      if (!titleEl) return;

      document.title = `${p.name} — TranLoc SPA`;
      titleEl.textContent = p.name;

      const catEl = document.getElementById('pd-category');
      if (catEl) catEl.textContent = p.categoryName;

      const priceEl = document.getElementById('pd-price');
      if (priceEl) priceEl.textContent = Lumiere.formatCurrency(p.price);

      const origPriceEl = document.getElementById('pd-original-price');
      if (origPriceEl) {
        if (p.originalPrice) {
          origPriceEl.textContent = Lumiere.formatCurrency(p.originalPrice);
          origPriceEl.style.display = 'inline';
        } else {
          origPriceEl.style.display = 'none';
        }
      }

      const descEl = document.getElementById('pd-desc');
      if (descEl) descEl.textContent = p.description;

      const ingrEl = document.getElementById('pd-ingredients');
      if (ingrEl) ingrEl.textContent = p.ingredients;

      const usageEl = document.getElementById('pd-usage');
      if (usageEl) usageEl.textContent = p.usage;

      const stockEl = document.getElementById('pd-stock');
      if (stockEl) stockEl.textContent = `Còn ${p.stockQuantity} sản phẩm trong kho (Demo)`;

      // Main image & gallery
      const mainImg = document.getElementById('pd-main-img');
      if (mainImg) mainImg.src = p.image;

      const galleryContainer = document.getElementById('pd-gallery');
      if (galleryContainer && p.gallery) {
        galleryContainer.innerHTML = p.gallery.map((imgUrl, idx) => `
          <button class="pd-thumb ${idx === 0 ? 'active' : ''}" data-img="${imgUrl}">
            <img src="${imgUrl}" alt="Thumbnail ${idx + 1}">
          </button>
        `).join('');
      }

      // Related products
      const relatedGrid = document.getElementById('pd-related-grid');
      if (relatedGrid) {
        const related = window.LumiereData.products.filter(item => item.id !== p.id).slice(0, 3);
        relatedGrid.innerHTML = related.map(rel => `
          <div class="product-card">
            <a href="product-detail.html?id=${rel.id}" class="product-card-img">
              <img src="${rel.image}" alt="${Lumiere.escapeHtml(rel.name)}">
            </a>
            <div class="product-card-body">
              <span class="product-card-category">${rel.categoryName}</span>
              <h4 class="product-card-title"><a href="product-detail.html?id=${rel.id}">${rel.name}</a></h4>
              <div class="product-card-price">
                <span class="price-current">${Lumiere.formatCurrency(rel.price)}</span>
              </div>
            </div>
          </div>
        `).join('');
      }
    },

    bindEvents(product) {
      // Gallery swap
      document.addEventListener('click', (e) => {
        const thumb = e.target.closest('.pd-thumb');
        if (!thumb) return;

        document.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');

        const newSrc = thumb.getAttribute('data-img');
        const mainImg = document.getElementById('pd-main-img');
        if (mainImg && newSrc) {
          mainImg.src = newSrc;
        }
      });

      // Add to cart button
      const addBtn = document.getElementById('pd-add-to-cart-btn');
      if (addBtn) {
        addBtn.addEventListener('click', () => {
          const qtyInput = document.querySelector('.stepper-input');
          const qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
          Cart.add(product.id, qty);
        });
      }

      // Buy now button
      const buyNowBtn = document.getElementById('pd-buy-now-btn');
      if (buyNowBtn) {
        buyNowBtn.addEventListener('click', () => {
          const qtyInput = document.querySelector('.stepper-input');
          const qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
          Cart.add(product.id, qty);
          window.location.href = 'checkout.html';
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 4. CART PAGE CONTROLLER (cart.html)
  // -------------------------------------------------------------------------
  const CartPage = {
    init() {
      const container = document.getElementById('cart-items-tbody');
      if (!container) return;

      this.render();
      this.bindEvents();
    },

    render() {
      const tbody = document.getElementById('cart-items-tbody');
      const emptyState = document.getElementById('cart-empty-state');
      const content = document.getElementById('cart-content-wrapper');
      const subtotalEl = document.getElementById('cart-subtotal');
      const totalEl = document.getElementById('cart-total');

      if (!tbody) return;

      const details = Cart.getCartDetails();

      if (details.items.length === 0) {
        if (content) content.style.display = 'none';
        if (emptyState) emptyState.style.display = 'block';
        return;
      }

      if (content) content.style.display = 'grid';
      if (emptyState) emptyState.style.display = 'none';

      tbody.innerHTML = details.items.map(item => `
        <tr data-product-id="${item.productId}">
          <td style="display: flex; align-items: center; gap: var(--space-md);">
            <img src="${item.product.image}" alt="${Lumiere.escapeHtml(item.product.name)}" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm);">
            <div>
              <a href="product-detail.html?id=${item.productId}" style="font-weight: 600; color: var(--color-primary-dark);">${Lumiere.escapeHtml(item.product.name)}</a>
              <div class="form-helper">${item.product.categoryName}</div>
            </div>
          </td>
          <td>${Lumiere.formatCurrency(item.product.price)}</td>
          <td>
            <div class="quantity-stepper">
              <button class="stepper-btn stepper-minus" aria-label="Giảm">&minus;</button>
              <input type="text" class="stepper-input" value="${item.quantity}" min="1" max="99" readonly>
              <button class="stepper-btn stepper-plus" aria-label="Tăng">&plus;</button>
            </div>
          </td>
          <td style="font-weight: 700;">${Lumiere.formatCurrency(item.lineTotal)}</td>
          <td>
            <button class="cart-remove-btn action-btn" data-remove-id="${item.productId}" title="Xóa món này">
              <span style="font-size: 1.25rem;">&times;</span>
            </button>
          </td>
        </tr>
      `).join('');

      if (subtotalEl) subtotalEl.textContent = Lumiere.formatCurrency(details.subtotal);
      if (totalEl) totalEl.textContent = Lumiere.formatCurrency(details.subtotal);
    },

    bindEvents() {
      // Stepper change inside cart
      document.addEventListener('change', (e) => {
        if (e.target.classList.contains('stepper-input')) {
          const row = e.target.closest('tr[data-product-id]');
          if (!row) return;
          const pid = parseInt(row.getAttribute('data-product-id'), 10);
          const qty = parseInt(e.target.value, 10);
          Cart.update(pid, qty);
          this.render();
        }
      });

      // Remove button inside cart
      document.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('[data-remove-id]');
        if (!removeBtn) return;
        const pid = parseInt(removeBtn.getAttribute('data-remove-id'), 10);
        Cart.remove(pid);
        this.render();
      });

      // Apply coupon demo
      const applyCouponBtn = document.getElementById('apply-coupon-btn');
      if (applyCouponBtn) {
        applyCouponBtn.addEventListener('click', () => {
          const couponInput = document.getElementById('coupon-input');
          const code = couponInput ? couponInput.value.trim().toUpperCase() : '';
          const couponDiscountRow = document.getElementById('coupon-discount-row');
          const couponDiscountEl = document.getElementById('coupon-discount-amount');
          const totalEl = document.getElementById('cart-total');
          const details = Cart.getCartDetails();

          if (code === 'WELCOME20') {
            const discount = Math.round(details.subtotal * 0.2);
            if (couponDiscountRow) couponDiscountRow.style.display = 'flex';
            if (couponDiscountEl) couponDiscountEl.textContent = `- ${Lumiere.formatCurrency(discount)}`;
            if (totalEl) totalEl.textContent = Lumiere.formatCurrency(details.subtotal - discount);
            Lumiere.Toast.show('Áp dụng voucher giảm 20% thành công! (WELCOME20)', 'success');
          } else if (code) {
            Lumiere.Toast.show('Mã voucher không hợp lệ hoặc đã hết hạn!', 'danger');
          }
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 5. CHECKOUT CONTROLLER (checkout.html)
  // -------------------------------------------------------------------------
  const CheckoutPage = {
    init() {
      const form = document.getElementById('checkout-form');
      if (!form) return;

      this.renderSummary();
      this.bindEvents();
    },

    renderSummary() {
      const summaryList = document.getElementById('checkout-items-list');
      const subtotalEl = document.getElementById('checkout-subtotal');
      const totalEl = document.getElementById('checkout-total');
      const details = Cart.getCartDetails();

      if (details.items.length === 0) {
        // If cart is empty, alert and redirect to cart
        Lumiere.Toast.show('Giỏ hàng trống! Đang chuyển hướng...', 'warning');
        setTimeout(() => window.location.href = 'cart.html', 1500);
        return;
      }

      if (summaryList) {
        summaryList.innerHTML = details.items.map(item => `
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-sm);">
            <div>
              <div style="font-weight: 600; font-size: 13.5px;">${Lumiere.escapeHtml(item.product.name)}</div>
              <div class="form-helper">Số lượng: ${item.quantity} × ${Lumiere.formatCurrency(item.product.price)}</div>
            </div>
            <span style="font-weight: 600;">${Lumiere.formatCurrency(item.lineTotal)}</span>
          </div>
        `).join('');
      }

      if (subtotalEl) subtotalEl.textContent = Lumiere.formatCurrency(details.subtotal);
      if (totalEl) totalEl.textContent = Lumiere.formatCurrency(details.subtotal);
    },

    bindEvents() {
      // Payment radio toggle (COD vs Bank Transfer)
      const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
      const bankInfoBox = document.getElementById('bank-transfer-info');

      paymentRadios.forEach(radio => {
        radio.addEventListener('change', (e) => {
          if (bankInfoBox) {
            bankInfoBox.style.display = e.target.value === 'bank_transfer' ? 'block' : 'none';
          }
        });
      });

      // Form submission
      const form = document.getElementById('checkout-form');
      if (form) {
        form.addEventListener('submit', (e) => {
          e.preventDefault();

          const name = document.getElementById('chk-name').value.trim();
          const phone = document.getElementById('chk-phone').value.trim();
          const address = document.getElementById('chk-address').value.trim();

          if (!name || !phone || !address) {
            Lumiere.Toast.show('Vui lòng điền đầy đủ các trường bắt buộc (*)', 'danger');
            return;
          }

          if (phone.length < 10) {
            Lumiere.Toast.show('Số điện thoại không hợp lệ!', 'danger');
            return;
          }

          // Generate mock order code
          const orderCode = 'ORD-' + new Date().toISOString().slice(0, 10).replace(/-/g, '') + '-' + Math.floor(100 + Math.random() * 900);
          
          // Save newly created demo order so it can be tracked
          const newOrder = {
            orderCode: orderCode,
            createdAt: new Date().toLocaleDateString('vi-VN'),
            status: 'pending',
            statusLabel: 'Chờ Xử Lý',
            statusClass: 'badge-pending',
            paymentMethod: document.querySelector('input[name="payment_method"]:checked')?.value || 'COD',
            paymentMethodLabel: document.querySelector('input[name="payment_method"]:checked')?.value === 'bank_transfer' ? 'Chuyển khoản VietQR' : 'Thanh toán khi nhận hàng',
            paymentStatus: 'unpaid',
            paymentStatusLabel: 'Chưa thanh toán',
            recipientName: name,
            recipientPhone: phone,
            shippingAddress: address,
            items: details.items.map(i => ({
              productId: i.productId,
              name: i.product.name,
              price: i.product.price,
              quantity: i.quantity,
              image: i.product.image
            })),
            subtotal: details.subtotal,
            discount: 0,
            shippingFee: details.subtotal >= 500000 ? 0 : 30000,
            total: details.subtotal + (details.subtotal >= 500000 ? 0 : 30000)
          };
          const existingOrders = JSON.parse(localStorage.getItem('lumiere_custom_orders') || '[]');
          existingOrders.unshift(newOrder);
          localStorage.setItem('lumiere_custom_orders', JSON.stringify(existingOrders));

          // Clear cart
          Cart.clear();

          // Redirect to success page
          window.location.href = `order-success.html?code=${orderCode}&name=${encodeURIComponent(name)}&method=${newOrder.paymentMethod}&total=${newOrder.total}`;
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 6. ORDER SUCCESS CONTROLLER (order-success.html)
  // -------------------------------------------------------------------------
  const OrderSuccessPage = {
    init() {
      const codeEl = document.getElementById('success-order-code');
      if (!codeEl) return;

      const urlParams = new URLSearchParams(window.location.search);
      const code = urlParams.get('code') || 'ORD-20261109-082';
      const name = urlParams.get('name') || 'Quý khách';
      const method = urlParams.get('method') || 'bank_transfer';
      const total = parseInt(urlParams.get('total'), 10) || 720000;

      codeEl.textContent = code;

      const nameEl = document.getElementById('success-customer-name');
      if (nameEl) nameEl.textContent = name;

      const totalEl = document.getElementById('success-order-total');
      if (totalEl) totalEl.textContent = Lumiere.formatCurrency(total);

      const trackingLink = document.getElementById('success-tracking-link');
      if (trackingLink) trackingLink.href = `order-tracking.html?code=${code}`;

      const vietqrBox = document.getElementById('success-vietqr-box');
      const codBox = document.getElementById('success-cod-box');

      if (method === 'bank_transfer') {
        if (vietqrBox) vietqrBox.style.display = 'block';
        if (codBox) codBox.style.display = 'none';

        // Update transfer note
        const noteEl = document.getElementById('vietqr-transfer-note');
        if (noteEl) noteEl.textContent = `LUMIERE ${code}`;
      } else {
        if (vietqrBox) vietqrBox.style.display = 'none';
        if (codBox) codBox.style.display = 'block';
      }
    }
  };

  // -------------------------------------------------------------------------
  // 7. ORDER TRACKING CONTROLLER (order-tracking.html)
  // -------------------------------------------------------------------------
  const OrderTrackingPage = {
    init() {
      const timelineEl = document.getElementById('order-timeline');
      if (!timelineEl) return;

      const urlParams = new URLSearchParams(window.location.search);
      let code = urlParams.get('code') || 'ORD-20261109-082';

      this.loadOrder(code);
      this.bindSearch();
    },

    bindSearch() {
      const form = document.getElementById('tracking-search-form');
      if (form) {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          const input = document.getElementById('tracking-search-input');
          const code = input ? input.value.trim() : '';
          if (code) {
            this.loadOrder(code);
          }
        });
      }
    },

    loadOrder(code) {
      // Look in custom orders first, then demo orders
      const customOrders = JSON.parse(localStorage.getItem('lumiere_custom_orders') || '[]');
      let order = customOrders.find(o => o.orderCode === code) ||
                  window.LumiereData.orders.find(o => o.orderCode === code);

      if (!order) {
        // Fallback to first demo order
        order = window.LumiereData.orders[0];
        Lumiere.Toast.show(`Không tìm thấy đơn hàng "${code}". Hiển thị đơn hàng mẫu.`, 'info');
      }

      this.render(order);
    },

    render(order) {
      // Code & Dates
      const codeEl = document.getElementById('track-order-code');
      if (codeEl) codeEl.textContent = order.orderCode;

      const dateEl = document.getElementById('track-order-date');
      if (dateEl) dateEl.textContent = order.createdAt;

      const statusBadgeEl = document.getElementById('track-status-badge');
      if (statusBadgeEl) {
        statusBadgeEl.textContent = order.statusLabel;
        statusBadgeEl.className = `badge ${order.statusClass}`;
      }

      // Timeline stages: 1: pending, 2: confirmed, 3: processing, 4: shipping, 5: delivered
      const stageMap = {
        'pending': 1,
        'confirmed': 2,
        'processing': 3,
        'shipping': 4,
        'delivered': 5,
        'cancelled': 0
      };

      const currentStage = stageMap[order.status] || 1;
      const steps = document.querySelectorAll('#order-timeline .timeline-step');
      steps.forEach((step, idx) => {
        const stepNum = idx + 1;
        step.classList.remove('completed', 'active');
        if (stepNum < currentStage) {
          step.classList.add('completed');
        } else if (stepNum === currentStage) {
          step.classList.add('active');
        }
      });

      // Recipient details
      const nameEl = document.getElementById('track-recipient-name');
      if (nameEl) nameEl.textContent = order.recipientName;

      const phoneEl = document.getElementById('track-recipient-phone');
      if (phoneEl) phoneEl.textContent = order.recipientPhone;

      const addressEl = document.getElementById('track-shipping-address');
      if (addressEl) addressEl.textContent = order.shippingAddress;

      const payMethodEl = document.getElementById('track-payment-method');
      if (payMethodEl) payMethodEl.textContent = order.paymentMethodLabel;

      const payStatusEl = document.getElementById('track-payment-status');
      if (payStatusEl) {
        payStatusEl.textContent = order.paymentStatusLabel;
        payStatusEl.className = `badge ${order.paymentStatus === 'paid' ? 'badge-delivered' : 'badge-pending'}`;
      }

      // Items list
      const itemsContainer = document.getElementById('track-items-list');
      if (itemsContainer && order.items) {
        itemsContainer.innerHTML = order.items.map(item => `
          <div style="display: flex; gap: var(--space-md); padding: var(--space-md) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <img src="${item.image}" alt="${Lumiere.escapeHtml(item.name)}" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm);">
            <div style="flex: 1;">
              <h4 style="font-size: 0.9375rem; margin-bottom: 4px; font-family: var(--font-serif);">${Lumiere.escapeHtml(item.name)}</h4>
              <div class="form-helper">Số lượng: ${item.quantity} × ${Lumiere.formatCurrency(item.price)}</div>
            </div>
            <div style="font-weight: 700; color: var(--color-primary-dark);">
              ${Lumiere.formatCurrency(item.price * item.quantity)}
            </div>
          </div>
        `).join('');
      }

      // Pricing totals
      const subtotalEl = document.getElementById('track-subtotal');
      if (subtotalEl) subtotalEl.textContent = Lumiere.formatCurrency(order.subtotal);

      const discountEl = document.getElementById('track-discount');
      if (discountEl) discountEl.textContent = order.discount ? `- ${Lumiere.formatCurrency(order.discount)}` : '0đ';

      const shippingEl = document.getElementById('track-shipping');
      if (shippingEl) shippingEl.textContent = order.shippingFee ? Lumiere.formatCurrency(order.shippingFee) : 'Miễn phí';

      const totalEl = document.getElementById('track-total');
      if (totalEl) totalEl.textContent = Lumiere.formatCurrency(order.total);
    }
  };

  // -------------------------------------------------------------------------
  // 8. ORDERS LIST CONTROLLER (orders.html)
  // -------------------------------------------------------------------------
  const OrdersListPage = {
    init() {
      const container = document.getElementById('customer-orders-list');
      if (!container) return;

      this.render();
      this.bindFilter();
    },

    getAllOrders() {
      const customOrders = JSON.parse(localStorage.getItem('lumiere_custom_orders') || '[]');
      return [...customOrders, ...window.LumiereData.orders];
    },

    render(filterStatus = 'all') {
      const container = document.getElementById('customer-orders-list');
      const emptyEl = document.getElementById('orders-empty-state');
      if (!container) return;

      let orders = this.getAllOrders();

      if (filterStatus !== 'all') {
        orders = orders.filter(o => o.status === filterStatus);
      }

      if (orders.length === 0) {
        container.innerHTML = '';
        if (emptyEl) emptyEl.style.display = 'block';
        return;
      }

      if (emptyEl) emptyEl.style.display = 'none';

      container.innerHTML = orders.map(order => `
        <div class="history-item-card">
          <div class="history-item-header">
            <div>
              <span class="history-item-code">${order.orderCode}</span>
              <span class="form-helper" style="margin-left: 8px;">Ngày đặt: ${order.createdAt}</span>
            </div>
            <div>
              <span class="badge ${order.statusClass}">${order.statusLabel}</span>
            </div>
          </div>
          <div class="history-item-body">
            <img src="${order.items[0]?.image || ''}" alt="Product" style="width: 70px; height: 70px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle);">
            <div style="flex: 1;">
              <h4 style="font-family: var(--font-serif); font-size: 1.05rem; margin-bottom: 4px;">
                ${Lumiere.escapeHtml(order.items[0]?.name || 'Sản phẩm')}
              </h4>
              <div class="form-helper">
                ${order.items.length > 1 ? `và ${order.items.length - 1} sản phẩm khác` : `Số lượng: ${order.items[0]?.quantity || 1}`}
              </div>
              <div class="form-helper" style="margin-top: 4px;">
                Phương thức: <strong>${order.paymentMethodLabel}</strong>
              </div>
            </div>
          </div>
          <div class="history-item-footer">
            <div>
              <span class="form-helper">Tổng tiền:</span>
              <span style="font-size: 1.125rem; font-weight: 700; color: var(--color-primary-dark); margin-left: 6px;">
                ${Lumiere.formatCurrency(order.total)}
              </span>
            </div>
            <div style="display: flex; gap: var(--space-sm);">
              <a href="order-tracking.html?code=${order.orderCode}" class="btn btn-secondary btn-sm">Theo Dõi</a>
              <a href="order-detail.html?code=${order.orderCode}" class="btn btn-primary btn-sm">Chi Tiết</a>
            </div>
          </div>
        </div>
      `).join('');
    },

    bindFilter() {
      const filterPills = document.querySelectorAll('.order-status-filter button');
      filterPills.forEach(btn => {
        btn.addEventListener('click', () => {
          filterPills.forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          const filter = btn.getAttribute('data-status') || 'all';
          this.render(filter);
        });
      });
    }
  };

  // -------------------------------------------------------------------------
  // 9. ORDER DETAIL CONTROLLER (order-detail.html)
  // -------------------------------------------------------------------------
  const OrderDetailPage = {
    init() {
      const container = document.getElementById('order-detail-view');
      if (!container) return;

      const urlParams = new URLSearchParams(window.location.search);
      const code = urlParams.get('code') || 'ORD-20261109-082';

      const customOrders = JSON.parse(localStorage.getItem('lumiere_custom_orders') || '[]');
      let order = customOrders.find(o => o.orderCode === code) ||
                  window.LumiereData.orders.find(o => o.orderCode === code) ||
                  window.LumiereData.orders[0];

      this.render(order);
      this.bindCancel(order);
    },

    render(order) {
      document.getElementById('od-code').textContent = order.orderCode;
      document.getElementById('od-date').textContent = order.createdAt;

      const badge = document.getElementById('od-status-badge');
      if (badge) {
        badge.textContent = order.statusLabel;
        badge.className = `badge ${order.statusClass}`;
      }

      document.getElementById('od-name').textContent = order.recipientName;
      document.getElementById('od-phone').textContent = order.recipientPhone;
      document.getElementById('od-address').textContent = order.shippingAddress;
      document.getElementById('od-payment-method').textContent = order.paymentMethodLabel;

      const payStatus = document.getElementById('od-payment-status');
      if (payStatus) {
        payStatus.textContent = order.paymentStatusLabel;
        payStatus.className = `badge ${order.paymentStatus === 'paid' ? 'badge-delivered' : 'badge-pending'}`;
      }

      // Items table
      const tbody = document.getElementById('od-items-tbody');
      if (tbody && order.items) {
        tbody.innerHTML = order.items.map(i => `
          <tr>
            <td style="display: flex; align-items: center; gap: var(--space-md);">
              <img src="${i.image}" alt="${Lumiere.escapeHtml(i.name)}" style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-sm);">
              <div>
                <strong>${Lumiere.escapeHtml(i.name)}</strong>
              </div>
            </td>
            <td>${Lumiere.formatCurrency(i.price)}</td>
            <td>${i.quantity}</td>
            <td style="font-weight: 700;">${Lumiere.formatCurrency(i.price * i.quantity)}</td>
          </tr>
        `).join('');
      }

      document.getElementById('od-subtotal').textContent = Lumiere.formatCurrency(order.subtotal);
      document.getElementById('od-discount').textContent = order.discount ? `- ${Lumiere.formatCurrency(order.discount)}` : '0đ';
      document.getElementById('od-shipping').textContent = order.shippingFee ? Lumiere.formatCurrency(order.shippingFee) : 'Miễn phí';
      document.getElementById('od-total').textContent = Lumiere.formatCurrency(order.total);

      // Cancel button visibility: only allowed if status === 'pending'
      const cancelBtn = document.getElementById('od-cancel-order-btn');
      if (cancelBtn) {
        if (order.status === 'pending') {
          cancelBtn.style.display = 'inline-flex';
        } else {
          cancelBtn.style.display = 'none';
        }
      }
    },

    bindCancel(order) {
      const cancelBtn = document.getElementById('od-cancel-order-btn');
      if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
          if (confirm('Quý khách có chắc chắn muốn hủy đơn hàng này không?')) {
            order.status = 'cancelled';
            order.statusLabel = 'Đã Hủy';
            order.statusClass = 'badge-cancelled';

            // Update in localStorage if in custom orders
            let customOrders = JSON.parse(localStorage.getItem('lumiere_custom_orders') || '[]');
            const idx = customOrders.findIndex(o => o.orderCode === order.orderCode);
            if (idx !== -1) {
              customOrders[idx] = order;
              localStorage.setItem('lumiere_custom_orders', JSON.stringify(customOrders));
            }

            this.render(order);
            Lumiere.Toast.show('Đơn hàng đã được hủy thành công!', 'info');
          }
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 10. APPOINTMENTS LIST CONTROLLER (appointments.html)
  // -------------------------------------------------------------------------
  const AppointmentsListPage = {
    init() {
      const container = document.getElementById('customer-appointments-list');
      if (!container) return;

      this.render();
      this.bindFilter();
    },

    getAllAppointments() {
      const custom = JSON.parse(localStorage.getItem('lumiere_custom_appointments') || '[]');
      return [...custom, ...window.LumiereData.appointments];
    },

    render(filterStatus = 'all') {
      const container = document.getElementById('customer-appointments-list');
      const emptyEl = document.getElementById('appointments-empty-state');
      if (!container) return;

      let list = this.getAllAppointments();

      if (filterStatus === 'upcoming') {
        list = list.filter(a => a.status === 'pending' || a.status === 'confirmed');
      } else if (filterStatus === 'completed') {
        list = list.filter(a => a.status === 'completed');
      } else if (filterStatus === 'cancelled') {
        list = list.filter(a => a.status === 'cancelled');
      }

      if (list.length === 0) {
        container.innerHTML = '';
        if (emptyEl) emptyEl.style.display = 'block';
        return;
      }

      if (emptyEl) emptyEl.style.display = 'none';

      container.innerHTML = list.map(apt => `
        <div class="history-item-card">
          <div class="history-item-header">
            <div>
              <span class="history-item-code">${apt.appointmentCode}</span>
              <span class="form-helper" style="margin-left: 8px;">Ngày: <strong>${apt.date}</strong> &bull; ${apt.timeSlot}</span>
            </div>
            <div>
              <span class="badge ${apt.statusClass}">${apt.statusLabel}</span>
            </div>
          </div>
          <div class="history-item-body">
            <img src="${apt.therapistAvatar}" alt="${Lumiere.escapeHtml(apt.therapistName)}" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-full); border: 2px solid var(--color-accent-gold);">
            <div style="flex: 1;">
              <h4 style="font-family: var(--font-serif); font-size: 1.1rem; margin-bottom: 2px;">
                ${Lumiere.escapeHtml(apt.services[0]?.name || 'Dịch vụ Spa')}
              </h4>
              <div class="form-helper">
                Kỹ thuật viên: <strong>${apt.therapistName}</strong> &bull; Thời lượng: ${apt.totalDuration} phút (+${apt.bufferDuration}p nghỉ ngơi)
              </div>
              ${apt.healthNotes ? `<div class="form-helper" style="margin-top: 4px; font-style: italic;">Lưu ý: "${Lumiere.escapeHtml(apt.healthNotes)}"</div>` : ''}
            </div>
          </div>
          <div class="history-item-footer">
            <div>
              <span class="form-helper">Giá dịch vụ:</span>
              <span style="font-size: 1.125rem; font-weight: 700; color: var(--color-primary-dark); margin-left: 6px;">
                ${Lumiere.formatCurrency(apt.totalPrice)}
              </span>
            </div>
            <div style="display: flex; gap: var(--space-sm);">
              ${apt.canCancel && (apt.status === 'pending' || apt.status === 'confirmed') ? `
                <button class="btn btn-secondary btn-sm" onclick="Lumiere.AppointmentsListPage.cancelAppointment('${apt.appointmentCode}')">
                  Hủy Lịch
                </button>
              ` : ''}
              ${apt.canReview && apt.status === 'completed' ? `
                <button class="btn btn-gold btn-sm" onclick="Lumiere.ReviewModal.open('service', '${apt.services[0]?.name}', '${apt.appointmentCode}')">
                  Đánh Giá
                </button>
              ` : ''}
              <a href="appointment-detail.html?code=${apt.appointmentCode}" class="btn btn-primary btn-sm">Xem Chi Tiết</a>
            </div>
          </div>
        </div>
      `).join('');
    },

    bindFilter() {
      const filterBtns = document.querySelectorAll('.appointment-status-filter button');
      filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          filterBtns.forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          const filter = btn.getAttribute('data-status') || 'all';
          this.render(filter);
        });
      });
    },

    cancelAppointment(code) {
      if (confirm('Quy định: Quý khách chỉ có thể hủy lịch hẹn trước ít nhất 2 giờ. Bạn có chắc chắn muốn hủy lịch hẹn này?')) {
        let custom = JSON.parse(localStorage.getItem('lumiere_custom_appointments') || '[]');
        let apt = custom.find(a => a.appointmentCode === code);
        if (apt) {
          apt.status = 'cancelled';
          apt.statusLabel = 'Đã Hủy';
          apt.statusClass = 'badge-cancelled';
          apt.canCancel = false;
          localStorage.setItem('lumiere_custom_appointments', JSON.stringify(custom));
        } else {
          // If in demo data
          const demoApt = window.LumiereData.appointments.find(a => a.appointmentCode === code);
          if (demoApt) {
            demoApt.status = 'cancelled';
            demoApt.statusLabel = 'Đã Hủy';
            demoApt.statusClass = 'badge-cancelled';
            demoApt.canCancel = false;
          }
        }
        Lumiere.Toast.show('Đã hủy lịch hẹn thành công theo yêu cầu!', 'info');
        this.render();
      }
    }
  };

  // -------------------------------------------------------------------------
  // 11. APPOINTMENT DETAIL CONTROLLER (appointment-detail.html)
  // -------------------------------------------------------------------------
  const AppointmentDetailPage = {
    init() {
      const container = document.getElementById('appointment-detail-view');
      if (!container) return;

      const urlParams = new URLSearchParams(window.location.search);
      const code = urlParams.get('code') || 'BK-20261111-041';

      const custom = JSON.parse(localStorage.getItem('lumiere_custom_appointments') || '[]');
      let apt = custom.find(a => a.appointmentCode === code) ||
                window.LumiereData.appointments.find(a => a.appointmentCode === code) ||
                window.LumiereData.appointments[0];

      this.render(apt);
    },

    render(apt) {
      document.getElementById('apt-code').textContent = apt.appointmentCode;
      document.getElementById('apt-date').textContent = apt.date;
      document.getElementById('apt-timeslot').textContent = apt.timeSlot;

      const badge = document.getElementById('apt-status-badge');
      if (badge) {
        badge.textContent = apt.statusLabel;
        badge.className = `badge ${apt.statusClass}`;
      }

      document.getElementById('apt-therapist-name').textContent = apt.therapistName;
      const avatar = document.getElementById('apt-therapist-avatar');
      if (avatar) avatar.src = apt.therapistAvatar;

      document.getElementById('apt-duration').textContent = `${apt.totalDuration} phút trị liệu (+${apt.bufferDuration} phút nghỉ ngơi & vệ sinh phòng)`;
      document.getElementById('apt-health-notes').textContent = apt.healthNotes || 'Không có yêu cầu đặc biệt';
      document.getElementById('apt-total-price').textContent = Lumiere.formatCurrency(apt.totalPrice);

      const servicesList = document.getElementById('apt-services-list');
      if (servicesList && apt.services) {
        servicesList.innerHTML = apt.services.map(s => `
          <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-sm) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div>
              <div style="font-weight: 600;">${Lumiere.escapeHtml(s.name)}</div>
              <div class="form-helper">Thời lượng: ${s.duration} phút</div>
            </div>
            <div style="font-weight: 700; color: var(--color-primary-dark);">
              ${Lumiere.formatCurrency(s.price)}
            </div>
          </div>
        `).join('');
      }

      // Cancel button
      const cancelBtn = document.getElementById('apt-cancel-btn');
      if (cancelBtn) {
        if (apt.canCancel && (apt.status === 'pending' || apt.status === 'confirmed')) {
          cancelBtn.style.display = 'inline-flex';
          cancelBtn.onclick = () => {
            AppointmentsListPage.cancelAppointment(apt.appointmentCode);
            setTimeout(() => window.location.reload(), 500);
          };
        } else {
          cancelBtn.style.display = 'none';
        }
      }

      // Review button
      const reviewBtn = document.getElementById('apt-review-btn');
      if (reviewBtn) {
        if (apt.canReview && apt.status === 'completed') {
          reviewBtn.style.display = 'inline-flex';
          reviewBtn.onclick = () => {
            ReviewModal.open('service', apt.services[0]?.name, apt.appointmentCode);
          };
        } else {
          reviewBtn.style.display = 'none';
        }
      }
    }
  };

  // -------------------------------------------------------------------------
  // 12. PROFILE & AUTH CONTROLLERS (profile.html, login.html, register.html)
  // -------------------------------------------------------------------------
  const ProfilePage = {
    init() {
      const form = document.getElementById('profile-form');
      if (!form) return;

      this.bindForms();
    },

    bindForms() {
      const profileForm = document.getElementById('profile-form');
      if (profileForm) {
        profileForm.addEventListener('submit', (e) => {
          e.preventDefault();
          Lumiere.Toast.show('Cập nhật thông tin cá nhân thành công!', 'success');
        });
      }

      const passwordForm = document.getElementById('password-form');
      if (passwordForm) {
        passwordForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const cur = document.getElementById('pwd-current').value;
          const neu = document.getElementById('pwd-new').value;
          const cnf = document.getElementById('pwd-confirm').value;

          if (neu.length < 6) {
            Lumiere.Toast.show('Mật khẩu mới phải có tối thiểu 6 ký tự!', 'danger');
            return;
          }

          if (neu !== cnf) {
            Lumiere.Toast.show('Mật khẩu xác nhận không khớp!', 'danger');
            return;
          }

          passwordForm.reset();
          Lumiere.Toast.show('Đổi mật khẩu thành công!', 'success');
        });
      }
    }
  };

  const AuthForms = {
    init() {
      // Password toggle buttons (legacy static demo fallback only)
      document.querySelectorAll('.password-toggle-btn[data-target]').forEach(btn => {
        btn.addEventListener('click', () => {
          const targetId = btn.getAttribute('data-target');
          const input = document.getElementById(targetId);
          if (input) {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
          }
        });
      });

      // Login form demo
      const loginForm = document.getElementById('customer-login-form');
      if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const emailOrPhone = document.getElementById('login-ident').value.trim();
          const password = document.getElementById('login-password').value;

          if (!emailOrPhone || !password) {
            Lumiere.Toast.show('Vui lòng nhập đầy đủ thông tin đăng nhập!', 'danger');
            return;
          }

          // Mock session
          localStorage.setItem('lumiere_user', JSON.stringify({
            name: 'Chị Hoàng Yến',
            email: 'hoangyen@example.com',
            phone: '0912 345 678',
            role: 'customer'
          }));

          Lumiere.Toast.show('Đăng nhập thành công! Đang chuyển hướng...', 'success');
          const urlParams = new URLSearchParams(window.location.search);
          const redirect = urlParams.get('redirect') || 'profile.html';
          setTimeout(() => window.location.href = redirect, 1000);
        });
      }

      // Register form demo
      const registerForm = document.getElementById('customer-register-form');
      if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const name = document.getElementById('reg-name').value.trim();
          const email = document.getElementById('reg-email').value.trim();
          const phone = document.getElementById('reg-phone').value.trim();
          const password = document.getElementById('reg-password').value;
          const confirmPwd = document.getElementById('reg-confirm-password').value;
          const terms = document.getElementById('reg-terms').checked;

          if (!name || !email || !phone || !password) {
            Lumiere.Toast.show('Vui lòng điền đầy đủ các thông tin bắt buộc!', 'danger');
            return;
          }

          if (phone.length < 10) {
            Lumiere.Toast.show('Số điện thoại không hợp lệ!', 'danger');
            return;
          }

          if (password.length < 6) {
            Lumiere.Toast.show('Mật khẩu phải từ 6 ký tự trở lên!', 'danger');
            return;
          }

          if (password !== confirmPwd) {
            Lumiere.Toast.show('Mật khẩu xác nhận không khớp!', 'danger');
            return;
          }

          if (!terms) {
            Lumiere.Toast.show('Vui lòng đồng ý với Điều khoản dịch vụ & Chính sách bảo mật!', 'warning');
            return;
          }

          Lumiere.Toast.show('Đăng ký tài khoản thành công! Đang chuyển sang trang Đăng nhập...', 'success');
          setTimeout(() => window.location.href = 'login.html', 1500);
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 13. REVIEW MODAL CONTROLLER
  // -------------------------------------------------------------------------
  const ReviewModal = {
    currentRating: 5,

    init() {
      const modal = document.getElementById('review-modal');
      if (!modal) return;

      const stars = document.querySelectorAll('#review-stars .star');
      stars.forEach(star => {
        star.addEventListener('click', () => {
          const rating = parseInt(star.getAttribute('data-value'), 10);
          this.setRating(rating);
        });
      });

      const form = document.getElementById('review-form');
      if (form) {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          const comment = document.getElementById('review-comment').value.trim();
          if (!comment) {
            Lumiere.Toast.show('Vui lòng chia sẻ cảm nhận của quý khách!', 'warning');
            return;
          }

          Lumiere.Toast.show('Cảm ơn quý khách đã gửi đánh giá trải nghiệm quý báu!', 'success');
          Lumiere.Modal.close('review-modal');
          form.reset();
          this.setRating(5);
        });
      }
    },

    setRating(rating) {
      this.currentRating = rating;
      const stars = document.querySelectorAll('#review-stars .star');
      stars.forEach((s, idx) => {
        if (idx < rating) {
          s.classList.add('active');
          s.textContent = '★';
        } else {
          s.classList.remove('active');
          s.textContent = '☆';
        }
      });
      const ratingInput = document.getElementById('review-rating-value');
      if (ratingInput) ratingInput.value = rating;
    },

    open(type, itemName, refCode) {
      const nameEl = document.getElementById('review-item-name');
      if (nameEl) nameEl.textContent = itemName;

      const typeEl = document.getElementById('review-item-type');
      if (typeEl) typeEl.textContent = type === 'service' ? 'Dịch vụ đã hoàn tất' : 'Sản phẩm đã mua';

      this.setRating(5);
      Lumiere.Modal.open('review-modal');
    }
  };

  // -------------------------------------------------------------------------
  // 14. HERO 3D PARALLAX INTERACTION (Home Page)
  // -------------------------------------------------------------------------
  const Hero3D = {
    init() {
      const section = document.getElementById('heroSection');
      const rig = document.getElementById('hero3dRig');
      if (!section || !rig) return;

      const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reducedMotion) return;

      let rafId = null;
      let targetX = 0;
      let targetY = 0;

      const applyTilt = () => {
        rig.style.setProperty('--tilt-x', `${targetX.toFixed(2)}deg`);
        rig.style.setProperty('--tilt-y', `${targetY.toFixed(2)}deg`);
        rafId = null;
      };

      section.addEventListener('pointermove', (e) => {
        if (e.pointerType === 'touch') return;
        const rect = section.getBoundingClientRect();
        const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        const ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
        targetY = nx * 10;
        targetX = -ny * 8;
        if (!rafId) {
          rafId = window.requestAnimationFrame(applyTilt);
        }
      });

      section.addEventListener('pointerleave', () => {
        targetX = 0;
        targetY = 0;
        if (!rafId) {
          rafId = window.requestAnimationFrame(applyTilt);
        }
      });
    }
  };

  // -------------------------------------------------------------------------
  // INITIALIZATION DISPATCHER
  // -------------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', () => {
    Hero3D.init();
    Cart.updateBadge();
    ProductCatalog.init();
    ProductDetail.init();
    CartPage.init();
    CheckoutPage.init();
    OrderSuccessPage.init();
    OrderTrackingPage.init();
    OrdersListPage.init();
    OrderDetailPage.init();
    AppointmentsListPage.init();
    AppointmentDetailPage.init();
    ProfilePage.init();
    AuthForms.init();
    ReviewModal.init();
  });

  // Export
  window.Lumiere.Cart = Cart;
  window.Lumiere.OrdersListPage = OrdersListPage;
  window.Lumiere.AppointmentsListPage = AppointmentsListPage;
  window.Lumiere.ReviewModal = ReviewModal;

})();
