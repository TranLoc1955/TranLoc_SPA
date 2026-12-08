/**
 * public/assets/js/chatbot.js
 * LUMIÈRE AI Chatbot Widget Client Controller
 * Pure Vanilla JavaScript - No dependencies
 */

(function () {
  'use strict';

  // Trạng thái cục bộ
  let isOpen = false;
  let isSending = false;
  let currentConversationId = sessionStorage.getItem('lumiere_active_conv_id') || null;

  // Lấy Base URL và CSRF Token từ thẻ meta
  const baseUrlMeta = document.querySelector('meta[name="base-url"]');
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');

  const BASE_URL = baseUrlMeta ? baseUrlMeta.getAttribute('content').replace(/\/+$/, '') : '';
  const CSRF_TOKEN = csrfMeta ? csrfMeta.getAttribute('content') : '';

  // Khởi tạo các DOM elements khi trang đã sẵn sàng
  document.addEventListener('DOMContentLoaded', initChatbot);

  function initChatbot() {
    const toggleBtn = document.getElementById('lumiere-chat-toggle');
    const chatWindow = document.getElementById('lumiere-chat-window');
    const btnClose = document.getElementById('chat-btn-close');
    const btnNew = document.getElementById('chat-btn-new');
    const btnHistory = document.getElementById('chat-btn-history');
    const btnHistoryClose = document.getElementById('chat-history-close');
    const btnSend = document.getElementById('chat-btn-send');
    const inputText = document.getElementById('chat-input-text');
    const chipsContainer = document.getElementById('chat-suggestion-chips');

    if (!toggleBtn || !chatWindow) return;

    // 1. Sự kiện Mở / Đóng cửa sổ chat
    toggleBtn.addEventListener('click', () => toggleChatWindow());
    if (btnClose) btnClose.addEventListener('click', () => toggleChatWindow(false));

    // 2. Sự kiện Tạo cuộc trò chuyện mới
    if (btnNew) btnNew.addEventListener('click', handleNewConversation);

    // 3. Sự kiện Xem lịch sử
    if (btnHistory) btnHistory.addEventListener('click', toggleHistoryDrawer);
    if (btnHistoryClose) btnHistoryClose.addEventListener('click', () => toggleHistoryDrawer(false));

    // 4. Sự kiện Gửi tin nhắn
    if (btnSend) btnSend.addEventListener('click', handleSendMessage);
    if (inputText) {
      inputText.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
          e.preventDefault();
          handleSendMessage();
        }
      });
      // Tự động co giãn chiều cao textarea theo nội dung
      inputText.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 90) + 'px';
      });
    }

    // 5. Sự kiện Click Gợi ý nhanh (Suggestion Chips)
    if (chipsContainer) {
      chipsContainer.addEventListener('click', function (e) {
        const chip = e.target.closest('.chip-btn');
        if (chip && inputText) {
          const prompt = chip.getAttribute('data-prompt') || chip.innerText;
          inputText.value = prompt;
          handleSendMessage();
        }
      });
    }

    // 5.1. Bắt sự kiện click chọn thẻ dịch vụ, chuyên viên, khung giờ (Interactive AI Booking Prompt)
    const messagesBox = document.getElementById('chat-messages');
    if (messagesBox) {
      messagesBox.addEventListener('click', function (e) {
        const promptTarget = e.target.closest('[data-chat-prompt]');
        if (promptTarget && inputText) {
          e.preventDefault();
          const prompt = promptTarget.getAttribute('data-chat-prompt');
          if (prompt) {
            inputText.value = prompt;
            handleSendMessage();
          }
        }
      });
    }

    // 6. Tự động phục hồi lịch sử cuộc trò chuyện nếu đang có session active
    if (currentConversationId) {
      restoreConversation(currentConversationId);
    }
  }

  /**
   * Bật / Tắt cửa sổ Chat
   */
  function toggleChatWindow(forceState) {
    const chatWindow = document.getElementById('lumiere-chat-window');
    const toggleBtn = document.getElementById('lumiere-chat-toggle');
    if (!chatWindow) return;

    isOpen = (typeof forceState === 'boolean') ? forceState : !isOpen;

    if (isOpen) {
      chatWindow.style.display = 'flex';
      chatWindow.setAttribute('aria-hidden', 'false');
      const input = document.getElementById('chat-input-text');
      if (input) setTimeout(() => input.focus(), 200);
      scrollToBottom();
    } else {
      chatWindow.style.display = 'none';
      chatWindow.setAttribute('aria-hidden', 'true');
    }
  }

  /**
   * Bật / Tắt Drawer Lịch sử
   */
  function toggleHistoryDrawer(forceState) {
    const drawer = document.getElementById('chat-history-drawer');
    if (!drawer) return;

    const shouldShow = (typeof forceState === 'boolean') ? forceState : (drawer.style.display === 'none');
    drawer.style.display = shouldShow ? 'flex' : 'none';

    if (shouldShow) {
      loadHistoryList();
    }
  }

  /**
   * Gửi tin nhắn đến Backend API
   */
  async function handleSendMessage() {
    if (isSending) return;

    const input = document.getElementById('chat-input-text');
    if (!input) return;

    const message = input.value.trim();
    if (!message) return;

    // Reset input
    input.value = '';
    input.style.height = 'auto';

    // Ẩn các suggestion chips sau câu hỏi đầu tiên
    const chips = document.getElementById('chat-suggestion-chips');
    if (chips) chips.style.display = 'none';

    // Thêm bong bóng tin nhắn của User vào giao diện
    appendMessage('user', message, getCurrentTime());
    scrollToBottom();

    // Hiển thị trạng thái đang soạn tin
    showTypingIndicator();
    isSending = true;
    setSendButtonState(false);

    try {
      const response = await fetch(BASE_URL + '/api/chatbot/send', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify({
          message: message,
          conversation_id: currentConversationId,
          csrf_token: CSRF_TOKEN
        })
      });

      const data = await response.json();
      hideTypingIndicator();

      if (data.success) {
        // Lưu ID hội thoại hiện tại
        if (data.conversation_id) {
          currentConversationId = data.conversation_id;
          sessionStorage.setItem('lumiere_active_conv_id', currentConversationId);
        }
        // Thêm tin nhắn của AI vào giao diện kèm Rich Cards nghiệp vụ
        appendMessage('assistant', data.reply, data.created_at || getCurrentTime(), data);
      } else {
        // Hiển thị lỗi thân thiện
        appendErrorMessage(data.error || 'Dạ rất tiếc, đã có sự cố gián đoạn kết nối. Quý khách vui lòng thử lại sau.');
      }
    } catch (err) {
      console.error('Chatbot request error:', err);
      hideTypingIndicator();
      appendErrorMessage('Không thể kết nối đến máy chủ. Quý khách vui lòng kiểm tra kết nối mạng và thử lại.');
    } finally {
      isSending = false;
      setSendButtonState(true);
      scrollToBottom();
      const txt = document.getElementById('chat-input-text');
      if (txt) txt.focus();
    }
  }

  /**
   * Bắt đầu cuộc trò chuyện mới
   */
  async function handleNewConversation() {
    if (isSending) return;

    // Reset ID hội thoại
    currentConversationId = null;
    sessionStorage.removeItem('lumiere_active_conv_id');

    // Dọn sạch tin nhắn và hiển thị lại lời chào ban đầu
    const messagesBox = document.getElementById('chat-messages');
    if (messagesBox) {
      messagesBox.innerHTML = `
        <div class="chat-msg chat-msg-bot chat-welcome">
          <div class="msg-avatar">🌿</div>
          <div class="msg-bubble">
            <div class="msg-text">
              Dạ em chào Quý khách! Em là <strong>TranLoc AI</strong>, trợ lý tư vấn chăm sóc sức khỏe & trị liệu tại <strong>TranLoc SPA</strong> 🌸.<br><br>
              Em có thể hỗ trợ Quý khách giải đáp thắc mắc về không gian, quy trình dịch vụ và hướng dẫn sử dụng website. Quý khách cần em tư vấn điều gì hôm nay ạ?
            </div>
            <span class="msg-time">${getCurrentTime()}</span>
          </div>
        </div>
        <div id="chat-suggestion-chips" class="chat-suggestion-chips">
          <button type="button" class="chip-btn" data-prompt="Giới thiệu về không gian và triết lý của TranLoc SPA">🌿 Về TranLoc SPA</button>
          <button type="button" class="chip-btn" data-prompt="Hướng dẫn tôi các bước đặt lịch hẹn dịch vụ Spa">💆‍♀️ Hướng dẫn đặt lịch</button>
          <button type="button" class="chip-btn" data-prompt="Hướng dẫn cách mua sản phẩm mỹ phẩm trên website">🧴 Hướng dẫn mua sắm</button>
          <button type="button" class="chip-btn" data-prompt="Spa mở cửa khung giờ nào và địa chỉ ở đâu?">⏰ Giờ mở cửa & Địa chỉ</button>
        </div>
      `;
    }

    // Đóng drawer lịch sử nếu đang mở
    toggleHistoryDrawer(false);

    const input = document.getElementById('chat-input-text');
    if (input) input.focus();
  }

  /**
   * Tải danh sách lịch sử các cuộc hội thoại
   */
  async function loadHistoryList() {
    const listEl = document.getElementById('chat-history-list');
    if (!listEl) return;

    listEl.innerHTML = '<div class="history-loading">Đang tải danh sách...</div>';

    try {
      const res = await fetch(BASE_URL + '/api/chatbot/conversations', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      const data = await res.json();

      if (data.success && data.conversations && data.conversations.length > 0) {
        let html = '';
        data.conversations.forEach(c => {
          const isCurrent = (currentConversationId && parseInt(currentConversationId) === parseInt(c.id));
          html += `
            <div class="history-item ${isCurrent ? 'active' : ''}" data-id="${c.id}">
              <div class="history-info" onclick="window.LumiereChat.selectConversation(${c.id})">
                <div class="history-title">${escapeHtml(c.title)}</div>
                <div class="history-meta">${formatDateTime(c.updated_at)} &bull; ${c.message_count} tin nhắn</div>
              </div>
              <button class="history-del-btn" title="Xóa cuộc trò chuyện này" onclick="window.LumiereChat.deleteConversation(event, ${c.id})">
                🗑️
              </button>
            </div>
          `;
        });
        listEl.innerHTML = html;
      } else {
        listEl.innerHTML = '<div class="history-empty">Chưa có lịch sử trò chuyện nào.</div>';
      }
    } catch (err) {
      console.error('History load error:', err);
      listEl.innerHTML = '<div class="history-empty">Không thể tải lịch sử trò chuyện.</div>';
    }
  }

  /**
   * Phục hồi / Chuyển sang cuộc trò chuyện cụ thể
   */
  async function restoreConversation(convId) {
    const messagesBox = document.getElementById('chat-messages');
    if (!messagesBox) return;

    try {
      const res = await fetch(BASE_URL + '/api/chatbot/conversations/' + convId, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      const data = await res.json();

      if (data.success && data.messages && data.messages.length > 0) {
        messagesBox.innerHTML = '';
        data.messages.forEach(m => {
          appendMessage(m.role, m.message, m.created_at);
        });
        currentConversationId = convId;
        sessionStorage.setItem('lumiere_active_conv_id', convId);
        scrollToBottom();
      }
    } catch (err) {
      console.warn('Could not restore conversation #' + convId, err);
      sessionStorage.removeItem('lumiere_active_conv_id');
      currentConversationId = null;
    }
  }

  /**
   * Xóa một cuộc hội thoại
   */
  async function deleteConversation(e, convId) {
    e.stopPropagation();
    if (!confirm('Bạn có chắc chắn muốn xóa cuộc trò chuyện này?')) return;

    try {
      const res = await fetch(BASE_URL + '/api/chatbot/conversations/' + convId, {
        method: 'DELETE',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': CSRF_TOKEN
        }
      });
      const data = await res.json();
      if (data.success) {
        if (currentConversationId && parseInt(currentConversationId) === parseInt(convId)) {
          handleNewConversation();
        }
        loadHistoryList();
      } else {
        alert(data.error || 'Không thể xóa cuộc trò chuyện.');
      }
    } catch (err) {
      console.error('Delete conv error:', err);
      alert('Có lỗi xảy ra khi xóa cuộc trò chuyện.');
    }
  }

  /**
   * Thêm bong bóng tin nhắn vào container (hỗ trợ Rich Cards cho AI)
   */
  function appendMessage(role, text, time, richData) {
    const messagesBox = document.getElementById('chat-messages');
    if (!messagesBox) return;

    const isBot = (role === 'assistant' || role === 'model');
    const msgDiv = document.createElement('div');
    msgDiv.className = 'chat-msg ' + (isBot ? 'chat-msg-bot' : 'chat-msg-user');

    const formattedText = isBot ? renderSimpleMarkdown(text) : escapeHtml(text).replace(/\n/g, '<br>');
    const richContentHtml = (isBot && richData) ? renderRichPayload(richData) : '';

    msgDiv.innerHTML = `
      ${isBot ? '<div class="msg-avatar">🌿</div>' : ''}
      <div class="msg-bubble">
        <div class="msg-text">${formattedText}</div>
        ${richContentHtml}
        <span class="msg-time">${time}</span>
      </div>
    `;

    messagesBox.appendChild(msgDiv);
  }

  /**
   * Sinh HTML hiển thị Thẻ dữ liệu thông minh (Products, Services, Comparison, Vouchers, Orders, Appointments)
   */
  function renderRichPayload(richData) {
    if (!richData) return '';
    const type = richData.rich_type;
    const items = Array.isArray(richData.items) ? richData.items : [];
    const comparison = richData.comparison;

    // 1. So sánh trực quan (Comparison Table)
    if (type === 'comparison' && comparison && Array.isArray(comparison.titles) && Array.isArray(comparison.rows)) {
      let thead = '<tr><th>Tiêu chí</th>' + comparison.titles.map(t => '<th>' + escapeHtml(t) + '</th>').join('') + '</tr>';
      let tbody = comparison.rows.map(r => {
        let cells = (r.values || []).map(v => '<td>' + escapeHtml(v) + '</td>').join('');
        return '<tr><td>' + escapeHtml(r.label) + '</td>' + cells + '</tr>';
      }).join('');
      return `
        <div class="chat-rich-wrapper">
          <div class="chat-comparison-box">
            <table class="chat-comparison-table">
              <thead>${thead}</thead>
              <tbody>${tbody}</tbody>
            </table>
          </div>
        </div>
      `;
    }

    // 2. Thẻ Sản phẩm (Product Cards)
    if (type === 'products' && items.length > 0) {
      let cardsHtml = items.map(p => {
        const thumb = p.thumbnail || '/assets/images/placeholder.jpg';
        const imgUrl = (thumb.startsWith('http') || thumb.startsWith('https')) ? thumb : (BASE_URL + thumb);
        const origPriceHtml = p.orig_formatted ? `<span class="chat-card-orig-price">${escapeHtml(p.orig_formatted)}</span>` : '';
        const badgeClass = p.stock_status === 'in_stock' ? 'chat-badge-in-stock' : (p.stock_status === 'low_stock' ? 'chat-badge-low-stock' : 'chat-badge-out-stock');
        return `
          <div class="chat-card">
            <div class="chat-card-img-wrap">
              <img src="${imgUrl}" alt="${escapeHtml(p.name)}" class="chat-card-img" loading="lazy" onerror="this.src='${BASE_URL}/assets/images/placeholder.jpg'">
            </div>
            <div class="chat-card-body">
              <span class="chat-card-category">${escapeHtml(p.category_name || 'Mỹ phẩm')}</span>
              <h4 class="chat-card-title" title="${escapeHtml(p.name)}">${escapeHtml(p.name)}</h4>
              <div class="chat-card-price-row">
                <span class="chat-card-price">${escapeHtml(p.price_formatted)}</span>
                ${origPriceHtml}
              </div>
              <span class="chat-badge ${badgeClass}">${escapeHtml(p.stock_label || 'Còn hàng')}</span>
              <div class="chat-card-actions">
                <a href="${BASE_URL}${p.url}" class="chat-card-btn chat-card-btn-outline" target="_blank">Chi tiết &rarr;</a>
              </div>
            </div>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-rich-scroll">
            ${cardsHtml}
          </div>
        </div>
      `;
    }

    // 3. Thẻ Dịch vụ Spa (Service Cards)
    if (type === 'services' && items.length > 0) {
      let cardsHtml = items.map(s => {
        const thumb = s.thumbnail || '/assets/images/placeholder.jpg';
        const imgUrl = (thumb.startsWith('http') || thumb.startsWith('https')) ? thumb : (BASE_URL + thumb);
        return `
          <div class="chat-card">
            <div class="chat-card-img-wrap">
              <img src="${imgUrl}" alt="${escapeHtml(s.name)}" class="chat-card-img" loading="lazy" onerror="this.src='${BASE_URL}/assets/images/placeholder.jpg'">
            </div>
            <div class="chat-card-body">
              <span class="chat-card-category">${escapeHtml(s.category_name || 'Spa Trị liệu')}</span>
              <h4 class="chat-card-title" title="${escapeHtml(s.name)}">${escapeHtml(s.name)}</h4>
              <div class="chat-card-price-row">
                <span class="chat-card-price">${escapeHtml(s.price_formatted)}</span>
              </div>
              <span class="chat-badge chat-badge-duration">⏱️ ${escapeHtml(s.duration_label || s.duration + ' phút')}</span>
              <div class="chat-card-actions">
                <a href="${BASE_URL}${s.url}" class="chat-card-btn chat-card-btn-outline" target="_blank">Xem</a>
                <a href="${BASE_URL}${s.booking_url}" class="chat-card-btn chat-card-btn-primary">Đặt lịch</a>
              </div>
            </div>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-rich-scroll">
            ${cardsHtml}
          </div>
        </div>
      `;
    }

    // 4. Thẻ Voucher ưu đãi
    if (type === 'vouchers' && items.length > 0) {
      let cardsHtml = items.map(v => {
        return `
          <div class="chat-voucher-card">
            <span class="chat-voucher-code">${escapeHtml(v.code)}</span>
            <span class="chat-voucher-discount">${escapeHtml(v.discount_text)}</span>
            <span class="chat-voucher-meta">${escapeHtml(v.min_order_text)} &bull; HSD: ${escapeHtml(v.end_date)}</span>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-rich-scroll">
            ${cardsHtml}
          </div>
        </div>
      `;
    }

    // 5. Thẻ Tra cứu Đơn hàng
    if (type === 'orders' && items.length > 0) {
      let cardsHtml = items.map(o => {
        return `
          <div class="chat-receipt-card">
            <div class="chat-receipt-header">
              <span class="chat-receipt-code">#${escapeHtml(o.order_code)}</span>
              <span class="chat-badge chat-badge-status ${escapeHtml(o.status)}">${escapeHtml(o.status_label)}</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Ngày đặt:</span>
              <span class="value">${escapeHtml(o.created_at)}</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Sản phẩm:</span>
              <span class="value">${escapeHtml(o.products)}</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Tổng tiền:</span>
              <span class="value" style="color:#B33D26;">${escapeHtml(o.total_formatted)}</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Thanh toán:</span>
              <span class="value">${escapeHtml(o.payment_status)}</span>
            </div>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          ${cardsHtml}
        </div>
      `;
    }

    // 6. Thẻ Tra cứu Lịch hẹn
    if (type === 'appointments' && items.length > 0) {
      let cardsHtml = items.map(a => {
        return `
          <div class="chat-receipt-card">
            <div class="chat-receipt-header">
              <span class="chat-receipt-code">#${escapeHtml(a.appointment_code)}</span>
              <span class="chat-badge chat-badge-status ${escapeHtml(a.status)}">${escapeHtml(a.status_label)}</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Thời gian:</span>
              <span class="value">${escapeHtml(a.date)} (${escapeHtml(a.time_slot)})</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Dịch vụ:</span>
              <span class="value">${escapeHtml(a.services)}</span>
            </div>
            <div class="chat-receipt-row">
              <span class="label">Chuyên viên:</span>
              <span class="value">${escapeHtml(a.employee_name)}</span>
            </div>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          ${cardsHtml}
        </div>
      `;
    }

    // 7. Nút Đăng nhập tra cứu an toàn
    if (type === 'auth_required') {
      return `
        <div class="chat-rich-wrapper">
          <div class="chat-auth-cta-box">
            <a href="${BASE_URL}/login" class="chat-auth-cta-btn">🔐 Đăng nhập tài khoản ngay</a>
          </div>
        </div>
      `;
    }

    // 8. AI Booking Assistant: Thẻ Dịch vụ Đặt lịch (booking_services)
    if (type === 'booking_services' && items.length > 0) {
      let cardsHtml = items.map(s => {
        const thumb = s.thumbnail || '/assets/images/placeholder.jpg';
        const imgUrl = (thumb.startsWith('http') || thumb.startsWith('https')) ? thumb : (BASE_URL + thumb);
        return `
          <div class="chat-card">
            <div class="chat-card-img-wrap">
              <img src="${imgUrl}" alt="${escapeHtml(s.name)}" class="chat-card-img" loading="lazy" onerror="this.src='${BASE_URL}/assets/images/placeholder.jpg'">
            </div>
            <div class="chat-card-body">
              <span class="chat-card-category">${escapeHtml(s.category_name || 'Spa Trị liệu')}</span>
              <h4 class="chat-card-title" title="${escapeHtml(s.name)}">${escapeHtml(s.name)}</h4>
              <div class="chat-card-price-row">
                <span class="chat-card-price">${escapeHtml(s.price_formatted)}</span>
              </div>
              <span class="chat-badge chat-badge-duration">⏱️ ${escapeHtml(s.duration_label || s.duration + ' phút')}</span>
              <div class="chat-card-actions">
                <button type="button" class="chat-card-btn chat-card-btn-primary" data-chat-prompt="Tôi chọn dịch vụ #${s.id} ${escapeHtml(s.name)}">+ Chọn Liệu Trình</button>
              </div>
            </div>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-rich-scroll">
            ${cardsHtml}
          </div>
        </div>
      `;
    }

    // 9. AI Booking Assistant: Thẻ Chuyên viên KTV (booking_employees)
    if (type === 'booking_employees' && items.length > 0) {
      let cardsHtml = items.map(emp => {
        const avatar = emp.avatar || '/assets/images/default-avatar.svg';
        const imgUrl = (avatar.startsWith('http') || avatar.startsWith('https') || avatar.startsWith('data:')) ? avatar : (BASE_URL + avatar);
        const promptText = emp.is_auto 
          ? 'Tôi chọn tự động phân công chuyên viên' 
          : `Tôi chọn chuyên viên #${emp.id} ${escapeHtml(emp.name)}`;

        return `
          <div class="chat-emp-card">
            <img src="${imgUrl}" alt="${escapeHtml(emp.name)}" class="chat-emp-avatar" onerror="this.src='${BASE_URL}/assets/images/default-avatar.svg'">
            <div class="chat-emp-name">${escapeHtml(emp.name)}</div>
            <div class="chat-emp-role">${escapeHtml(emp.role_title || 'Chuyên viên trị liệu')}</div>
            <div class="chat-emp-rating">★ ${emp.rating} (${emp.review_count} đánh giá)</div>
            <button type="button" class="chat-card-btn chat-card-btn-primary" style="width:100%; margin-top:auto;" data-chat-prompt="${promptText}">
              + Chọn Chuyên Viên
            </button>
          </div>
        `;
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-rich-scroll">
            ${cardsHtml}
          </div>
        </div>
      `;
    }

    // 10. AI Booking Assistant: Khung giờ trống (booking_slots)
    if (type === 'booking_slots' && items.length > 0) {
      let slotsHtml = items.map(slot => {
        if (slot.available) {
          return `<button type="button" class="chat-slot-badge available" data-chat-prompt="Tôi muốn đặt lúc ${slot.time}">${slot.time}</button>`;
        } else {
          return `<span class="chat-slot-badge disabled" title="Khung giờ này đã có khách hoặc ngoài ca trực">${slot.time}</span>`;
        }
      }).join('');

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-slot-container">
            <div style="font-size: 11.5px; font-weight: 700; color: var(--chat-sage-dark); margin-bottom: 6px;">
              ⏱️ Khung giờ trống sẵn sàng phục vụ:
            </div>
            <div class="chat-slot-grid">
              ${slotsHtml}
            </div>
          </div>
        </div>
      `;
    }

    // 11. AI Booking Assistant: Tóm tắt lịch hẹn (booking_summary / booking_redirect)
    if ((type === 'booking_summary' || type === 'booking_redirect') && (items.length > 0 || richData.booking_summary || richData.booking_state)) {
      const summary = items[0] || richData.booking_summary || richData.booking_state;
      const bookingUrl = richData.booking_url || summary.booking_url || (BASE_URL + '/booking');
      const services = Array.isArray(summary.services) ? summary.services : [];
      const serviceNames = services.map(s => escapeHtml(s.name)).join(', ') || 'Chưa chọn';

      return `
        <div class="chat-rich-wrapper">
          <div class="chat-booking-summary-box">
            <div class="chat-booking-summary-header">
              <span class="chat-booking-summary-title">✨ Tóm Tắt Lịch Hẹn Dự Kiến</span>
              <span class="chat-badge chat-badge-in-stock" style="margin-bottom:0;">Sẵn sàng</span>
            </div>
            <div class="chat-booking-summary-row">
              <span class="label">Liệu trình:</span>
              <span class="value">${serviceNames}</span>
            </div>
            <div class="chat-booking-summary-row">
              <span class="label">Chuyên viên:</span>
              <span class="value">${escapeHtml(summary.employee_name || 'Tự động phân công tối ưu')}</span>
            </div>
            <div class="chat-booking-summary-row">
              <span class="label">Thời gian:</span>
              <span class="value">${escapeHtml(summary.date || 'Chưa chọn ngày')} &bull; ${escapeHtml(summary.time || 'Chưa chọn giờ')}</span>
            </div>
            <div class="chat-booking-summary-row">
              <span class="label">Thời lượng:</span>
              <span class="value">${summary.total_duration || 0} phút (+15p đệm)</span>
            </div>
            <div class="chat-booking-summary-row total-price">
              <span class="label">Tổng chi phí:</span>
              <span class="value">${escapeHtml(summary.formatted_price || '0 đ')}</span>
            </div>
            <a href="${bookingUrl}" class="chat-booking-cta-btn" target="_blank">
              Tiếp Tục Đặt Lịch Trực Tuyến &rarr;
            </a>
          </div>
        </div>
      `;
    }

    return '';
  }

  /**
   * Hiển thị thông báo lỗi thân thiện
   */
  function appendErrorMessage(errorText) {
    const messagesBox = document.getElementById('chat-messages');
    if (!messagesBox) return;

    const errDiv = document.createElement('div');
    errDiv.className = 'chat-msg chat-msg-bot';
    errDiv.innerHTML = `
      <div class="msg-avatar" style="background:#FFF1F0; border-color:#FFA39E;">⚠️</div>
      <div class="msg-bubble" style="background:#FFF1F0; border-color:#FFA39E; color:#CF1322;">
        <div class="msg-text">${escapeHtml(errorText)}</div>
        <span class="msg-time">${getCurrentTime()}</span>
      </div>
    `;
    messagesBox.appendChild(errDiv);
  }

  /**
   * Hiển thị chỉ báo AI đang gõ tin nhắn (Typing Indicator)
   */
  function showTypingIndicator() {
    hideTypingIndicator(); // Tránh trùng lặp
    const messagesBox = document.getElementById('chat-messages');
    if (!messagesBox) return;

    const typingDiv = document.createElement('div');
    typingDiv.id = 'chat-typing-bubble';
    typingDiv.className = 'chat-msg chat-msg-bot';
    typingDiv.innerHTML = `
      <div class="msg-avatar">🌿</div>
      <div class="chat-typing-indicator">
        <span class="typing-dot"></span>
        <span class="typing-dot"></span>
        <span class="typing-dot"></span>
      </div>
    `;
    messagesBox.appendChild(typingDiv);
    scrollToBottom();
  }

  function hideTypingIndicator() {
    const typing = document.getElementById('chat-typing-bubble');
    if (typing) typing.remove();
  }

  function setSendButtonState(enabled) {
    const btn = document.getElementById('chat-btn-send');
    if (btn) btn.disabled = !enabled;
  }

  function scrollToBottom() {
    const box = document.getElementById('chat-messages');
    if (box) box.scrollTop = box.scrollHeight;
  }

  function getCurrentTime() {
    const d = new Date();
    return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
  }

  function formatDateTime(dateStr) {
    if (!dateStr) return '';
    try {
      const d = new Date(dateStr.replace(' ', 'T'));
      return String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0') + ' ' + 
             String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
    } catch {
      return dateStr;
    }
  }

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  /**
   * Parser Markdown an toàn (Không XSS) hỗ trợ in đậm, danh sách và liên kết an toàn
   */
  function renderSimpleMarkdown(raw) {
    if (!raw) return '';
    let text = escapeHtml(raw);

    // In đậm: **text**
    text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

    // In nghiêng: *text*
    text = text.replace(/\*(.*?)\*/g, '<em>$1</em>');

    // Đổi link dạng [Tên link](url) thành thẻ <a> an toàn
    text = text.replace(/\[(.*?)\]\((https?:\/\/[^\s\)]+|\/[^\s\)]+)\)/g, function (match, label, url) {
      return `<a href="${url}" target="_blank" rel="noopener noreferrer">${label}</a>`;
    });

    // Xuống dòng
    text = text.replace(/\n/g, '<br>');

    return text;
  }

  // Xuất API công khai ra window để gọi từ các sự kiện HTML onclick
  window.LumiereChat = {
    toggle: toggleChatWindow,
    selectConversation: function (id) {
      toggleHistoryDrawer(false);
      restoreConversation(id);
    },
    deleteConversation: deleteConversation
  };

})();
