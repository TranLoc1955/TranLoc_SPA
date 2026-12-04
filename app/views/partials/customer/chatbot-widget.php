<?php
// app/views/partials/customer/chatbot-widget.php
?>
<!-- Chatbot Floating Button -->
<div id="lumiere-chatbot-widget" class="lumiere-chatbot-container">
  
  <button id="lumiere-chat-toggle" class="chat-toggle-btn" aria-label="Mở Trợ lý AI <?= e(config('app.name', 'TranLoc SPA')) ?>" title="Trò chuyện cùng Trợ lý AI <?= e(config('app.name', 'TranLoc SPA')) ?>">
    <div class="chat-toggle-pulse"></div>
    <div class="chat-toggle-icon">
      <!-- Icon Sparkle / Bot -->
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/>
        <rect x="4" y="8" width="16" height="12" rx="4"/>
        <circle cx="9" cy="13" r="1.5" fill="currentColor"/>
        <circle cx="15" cy="13" r="1.5" fill="currentColor"/>
        <path d="M10 17h4"/>
      </svg>
    </div>
    <span class="chat-toggle-badge">AI</span>
  </button>

  <!-- Chat Popover Window -->
  <div id="lumiere-chat-window" class="chat-window" style="display: none;" aria-hidden="true">
    
    <!-- Header -->
    <div class="chat-header">
      <div class="chat-header-brand">
        <div class="chat-avatar">
          <span>🌿</span>
        </div>
        <div>
          <h3 class="chat-title">TranLoc AI</h3>
          <span class="chat-subtitle">
            <span class="online-indicator"></span> Trực tuyến &bull; Trợ lý Spa 24/7
          </span>
        </div>
      </div>
      <div class="chat-header-actions">
        <button id="chat-btn-new" class="chat-action-btn" title="Cuộc trò chuyện mới" aria-label="Cuộc trò chuyện mới">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </button>
        <button id="chat-btn-history" class="chat-action-btn" title="Lịch sử trò chuyện" aria-label="Lịch sử trò chuyện">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </button>
        <button id="chat-btn-close" class="chat-action-btn" title="Thu nhỏ cửa sổ" aria-label="Đóng cửa sổ">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
    </div>

    <!-- History Drawer (Slide in from top or side) -->
    <div id="chat-history-drawer" class="chat-history-drawer" style="display: none;">
      <div class="history-drawer-header">
        <span>Lịch Sử Cuộc Trò Chuyện</span>
        <button id="chat-history-close" class="chat-action-btn" title="Đóng lịch sử">✕</button>
      </div>
      <div id="chat-history-list" class="history-list">
        <div class="history-loading">Đang tải danh sách...</div>
      </div>
    </div>

    <!-- Messages Container -->
    <div id="chat-messages" class="chat-messages">
      
      <!-- Welcome Message Bubble -->
      <div class="chat-msg chat-msg-bot chat-welcome">
        <div class="msg-avatar">🌿</div>
        <div class="msg-bubble">
          <div class="msg-text">
            Dạ em chào Quý khách! Em là <strong>TranLoc AI</strong>, trợ lý tư vấn chăm sóc sức khỏe &amp; trị liệu tại <strong><?= e(config('app.name', 'TranLoc SPA')) ?></strong> 🌸.<br><br>
            Em có thể hỗ trợ Quý khách giải đáp thắc mắc về không gian, quy trình dịch vụ và hướng dẫn sử dụng website. Quý khách cần em tư vấn điều gì hôm nay ạ?
          </div>
          <span class="msg-time"><?= date('H:i') ?></span>
        </div>
      </div>

      <!-- Quick Suggestion Chips -->
      <div id="chat-suggestion-chips" class="chat-suggestion-chips">
        <button type="button" class="chip-btn" data-prompt="Giới thiệu về không gian và triết lý của TranLoc SPA">🌿 Về TranLoc SPA</button>
        <button type="button" class="chip-btn" data-prompt="Hướng dẫn tôi các bước đặt lịch hẹn dịch vụ Spa">💆‍♀️ Hướng dẫn đặt lịch</button>
        <button type="button" class="chip-btn" data-prompt="Hướng dẫn cách mua sản phẩm mỹ phẩm trên website">🧴 Hướng dẫn mua sắm</button>
        <button type="button" class="chip-btn" data-prompt="Spa mở cửa khung giờ nào và địa chỉ ở đâu?">⏰ Giờ mở cửa &amp; Địa chỉ</button>
      </div>

    </div>

    <!-- Medical Disclaimer Note -->
    <div class="chat-disclaimer">
      ✧ <em>TranLoc AI hỗ trợ thông tin Spa &amp; chăm sóc cơ thể; không thay thế chẩn đoán y khoa.</em>
    </div>

    <!-- Footer Input Bar -->
    <div class="chat-footer">
      <form id="lumiere-chat-form" class="chat-form" onsubmit="return false;">
        <textarea id="chat-input-text" class="chat-input" rows="1" placeholder="Nhập câu hỏi của bạn... (Nhấn Enter để gửi)" maxlength="1000"></textarea>
        <button type="button" id="chat-btn-send" class="chat-send-btn" title="Gửi tin nhắn" aria-label="Gửi tin nhắn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </form>
    </div>

  </div>

</div>
