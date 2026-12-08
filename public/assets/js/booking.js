/**
 * ==========================================================================
 * LUMIÈRE SPA — 6-STEP SMART BOOKING WIZARD CONTROLLER
 * Pure Vanilla JavaScript — State Management & Interaction
 * ==========================================================================
 */

window.Lumiere = window.Lumiere || {};

(function() {
  'use strict';

  const BASE_URL = (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '').replace(/\/+$/, '');
  const DEFAULT_AVATAR_URL = BASE_URL + '/assets/images/default-avatar.svg';

  // -------------------------------------------------------------------------
  // 1. BOOKING STATE MANAGEMENT
  // -------------------------------------------------------------------------
  const BookingState = {
    currentStep: 1,
    services: [], // Array of service objects
    employee: {
      mode: 'auto', // 'auto' | 'manual'
      employeeId: null,
      name: 'Để hệ thống tự động phân công Chuyên viên phù hợp nhất',
      title: 'Hệ thống tự động chọn chuyên viên tay nghề cao và sẵn sàng phục vụ',
      avatar: DEFAULT_AVATAR_URL
    },
    appointment: {
      date: null, // 'YYYY-MM-DD'
      displayDate: '', // 'Thứ Tư, 11/11/2026'
      timeSlot: null, // '14:30'
      endTime: null, // '15:45'
      timeString: '' // '14:30 - 15:45'
    },
    customer: {
      fullName: '',
      email: '',
      phone: '',
      note: ''
    },
    calendarMonth: new Date(),
    simulateConflict: false,

    // Computations
    getTotalPrice() {
      return this.services.reduce((sum, s) => sum + s.price, 0);
    },

    getServiceDuration() {
      return this.services.reduce((sum, s) => sum + s.duration, 0);
    },

    getBufferDuration() {
      return this.services.length > 0 ? 15 : 0;
    },

    getTotalDuration() {
      return this.getServiceDuration() + this.getBufferDuration();
    },

    getRequiredCategories() {
      const cats = new Set();
      this.services.forEach(s => cats.add(s.category));
      return Array.from(cats);
    }
  };

  // -------------------------------------------------------------------------
  // 2. BOOKING CONTROLLER
  // -------------------------------------------------------------------------
  const BookingController = {
    init() {
      const wizardRoot = document.getElementById('booking-wizard-root');
      if (!wizardRoot) return;

      this.prefillUserIfLoggedIn();
      this.handleUrlServicePreselect();
      this.bindProgressClicks();
      this.bindNavigationButtons();
      this.bindGuestAuthModal();

      // Render step 1 initial view
      this.renderStep1();
      this.updateSummary();
      this.updateProgressBar();
    },

    // -----------------------------------------------------------------------
    // PREFILL & URL PARAMS
    // -----------------------------------------------------------------------
    prefillUserIfLoggedIn() {
      try {
        const user = JSON.parse(localStorage.getItem('lumiere_user'));
        if (user) {
          BookingState.customer.fullName = user.name || 'Chị Hoàng Yến';
          BookingState.customer.email = user.email || 'hoangyen@example.com';
          BookingState.customer.phone = user.phone || '0912 345 678';
        }
      } catch (e) {
        // guest
      }
    },

    handleUrlServicePreselect() {
      const urlParams = new URLSearchParams(window.location.search);
      const serviceId = parseInt(urlParams.get('service_id'), 10);
      if (serviceId && window.LumiereData && window.LumiereData.services) {
        const found = window.LumiereData.services.find(s => s.id === serviceId);
        if (found) {
          BookingState.services = [found];
        }
      }
    },

    // -----------------------------------------------------------------------
    // PROGRESS BAR & STEP NAVIGATION
    // -----------------------------------------------------------------------
    updateProgressBar() {
      const step = BookingState.currentStep;
      const progressTrack = document.getElementById('booking-progress-fill');
      if (progressTrack) {
        const percentage = ((step - 1) / 5) * 100;
        progressTrack.style.width = `${percentage}%`;
      }

      document.querySelectorAll('.booking-step-btn').forEach(btn => {
        const btnStep = parseInt(btn.getAttribute('data-step'), 10);
        btn.classList.remove('active', 'completed');

        if (btnStep < step) {
          btn.classList.add('completed');
          btn.disabled = false;
        } else if (btnStep === step) {
          btn.classList.add('active');
          btn.disabled = false;
        } else {
          btn.disabled = true;
        }
      });
    },

    bindProgressClicks() {
      document.querySelectorAll('.booking-step-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const targetStep = parseInt(btn.getAttribute('data-step'), 10);
          if (targetStep < BookingState.currentStep) {
            this.goToStep(targetStep);
          }
        });
      });
    },

    bindNavigationButtons() {
      // Prev button
      const prevBtn = document.getElementById('wizard-prev-btn');
      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          if (BookingState.currentStep > 1) {
            this.goToStep(BookingState.currentStep - 1);
          }
        });
      }

      // Next button
      const nextBtn = document.getElementById('wizard-next-btn');
      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          this.handleNextStep();
        });
      }
    },

    goToStep(stepNumber) {
      if (stepNumber < 1 || stepNumber > 6) return;

      // Hide all panes
      document.querySelectorAll('.booking-step-pane').forEach(pane => {
        pane.style.display = 'none';
      });

      // Show target pane
      const targetPane = document.getElementById(`booking-step-${stepNumber}`);
      if (targetPane) {
        targetPane.style.display = 'block';
      }

      BookingState.currentStep = stepNumber;
      this.updateProgressBar();
      this.updateSummary();

      // Render step specific contents
      if (stepNumber === 1) this.renderStep1();
      else if (stepNumber === 2) this.renderStep2();
      else if (stepNumber === 3) this.renderStep3();
      else if (stepNumber === 4) this.renderStep4();
      else if (stepNumber === 5) this.renderStep5();
      else if (stepNumber === 6) this.renderStep6();

      // Adjust navigation buttons
      const prevBtn = document.getElementById('wizard-prev-btn');
      const nextBtn = document.getElementById('wizard-next-btn');
      const navContainer = document.getElementById('wizard-actions-bar');

      if (stepNumber === 1) {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) {
          nextBtn.style.display = 'inline-flex';
          nextBtn.textContent = 'Tiếp Tục: Chọn Chuyên Viên >';
        }
      } else if (stepNumber === 2) {
        if (prevBtn) prevBtn.style.display = 'inline-flex';
        if (nextBtn) {
          nextBtn.style.display = 'inline-flex';
          nextBtn.textContent = 'Tiếp Tục: Chọn Ngày & Giờ >';
        }
      } else if (stepNumber === 3) {
        if (prevBtn) prevBtn.style.display = 'inline-flex';
        if (nextBtn) {
          nextBtn.style.display = 'inline-flex';
          nextBtn.textContent = 'Tiếp Tục: Nhập Thông Tin >';
        }
      } else if (stepNumber === 4) {
        if (prevBtn) prevBtn.style.display = 'inline-flex';
        if (nextBtn) {
          nextBtn.style.display = 'inline-flex';
          nextBtn.textContent = 'Tiếp Tục: Xem Lại & Xác Nhận >';
        }
      } else if (stepNumber === 5) {
        if (prevBtn) prevBtn.style.display = 'inline-flex';
        if (nextBtn) {
          nextBtn.style.display = 'inline-flex';
          nextBtn.textContent = 'Xác Nhận Đặt Lịch Hẹn ✧';
        }
      } else if (stepNumber === 6) {
        // Hide standard bottom nav in step 6
        if (navContainer) navContainer.style.display = 'none';
      }

      // Smooth scroll to top of wizard
      const wizardRoot = document.getElementById('booking-wizard-root');
      if (wizardRoot) {
        wizardRoot.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    },

    handleNextStep() {
      const step = BookingState.currentStep;

      // VALIDATE STEP 1: At least 1 service
      if (step === 1) {
        if (BookingState.services.length === 0) {
          Lumiere.Toast.show('Quý khách vui lòng chọn ít nhất 01 dịch vụ để tiếp tục!', 'warning');
          return;
        }
        this.goToStep(2);
      }

      // VALIDATE STEP 2: Employee chosen
      else if (step === 2) {
        if (!BookingState.employee) {
          Lumiere.Toast.show('Vui lòng chọn Kỹ thuật viên hoặc Tự động phân công!', 'warning');
          return;
        }
        this.goToStep(3);
      }

      // VALIDATE STEP 3: Date and Time chosen + Guest Auth Gate
      else if (step === 3) {
        if (!BookingState.appointment.date || !BookingState.appointment.timeSlot) {
          Lumiere.Toast.show('Vui lòng chọn ngày và khung giờ hẹn mong muốn!', 'warning');
          return;
        }

        // GUEST AUTH GATE: Check if user is logged in
        const user = localStorage.getItem('lumiere_user');
        if (!user) {
          // Open guest auth modal
          Lumiere.Modal.open('booking-auth-modal');
          return;
        }

        this.goToStep(4);
      }

      // VALIDATE STEP 4: Customer Information Form
      else if (step === 4) {
        const nameInput = document.getElementById('bk-customer-name');
        const phoneInput = document.getElementById('bk-customer-phone');
        const emailInput = document.getElementById('bk-customer-email');
        const noteInput = document.getElementById('bk-customer-note');

        const name = nameInput ? nameInput.value.trim() : '';
        const phone = phoneInput ? phoneInput.value.trim() : '';
        const email = emailInput ? emailInput.value.trim() : '';
        const note = noteInput ? noteInput.value.trim() : '';

        // Validation checks
        if (!name) {
          this.setFieldError('bk-customer-name', 'Vui lòng nhập họ và tên của quý khách');
          return;
        } else {
          this.clearFieldError('bk-customer-name');
        }

        if (!phone || phone.length < 10) {
          this.setFieldError('bk-customer-phone', 'Số điện thoại phải từ 10 chữ số');
          return;
        } else {
          this.clearFieldError('bk-customer-phone');
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
          this.setFieldError('bk-customer-email', 'Địa chỉ email không đúng định dạng');
          return;
        } else {
          this.clearFieldError('bk-customer-email');
        }

        BookingState.customer.fullName = name;
        BookingState.customer.phone = phone;
        BookingState.customer.email = email;
        BookingState.customer.note = note;

        this.goToStep(5);
      }

      // VALIDATE STEP 5: Confirm & Check simulated race condition
      else if (step === 5) {
        this.openConfirmDialog();
      }
    },

    setFieldError(inputId, errorMsg) {
      const input = document.getElementById(inputId);
      if (!input) return;
      input.classList.add('input-error');

      let errorEl = input.parentElement.querySelector('.form-error-msg');
      if (!errorEl) {
        errorEl = document.createElement('div');
        errorEl.className = 'form-error-msg';
        errorEl.style.color = 'var(--color-danger)';
        errorEl.style.fontSize = '12px';
        errorEl.style.marginTop = '4px';
        input.parentElement.appendChild(errorEl);
      }
      errorEl.textContent = errorMsg;
      input.focus();
    },

    clearFieldError(inputId) {
      const input = document.getElementById(inputId);
      if (!input) return;
      input.classList.remove('input-error');
      const errorEl = input.parentElement.querySelector('.form-error-msg');
      if (errorEl) errorEl.remove();
    },

    // -----------------------------------------------------------------------
    // BƯỚC 1: SELECT SERVICES
    // -----------------------------------------------------------------------
    renderStep1() {
      const listContainer = document.getElementById('bk-services-list');
      if (!listContainer) return;

      const services = window.LumiereData.services || [];
      const searchInput = document.getElementById('bk-service-search');
      const currentSearch = searchInput ? searchInput.value.trim().toLowerCase() : '';
      const activeFilterBtn = document.querySelector('.bk-service-filter-pills .pill-btn.active');
      const currentCategory = activeFilterBtn ? activeFilterBtn.getAttribute('data-filter') : 'all';

      let filtered = services;
      if (currentCategory && currentCategory !== 'all') {
        filtered = filtered.filter(s => s.category === currentCategory);
      }
      if (currentSearch) {
        filtered = filtered.filter(s =>
          s.name.toLowerCase().includes(currentSearch) ||
          s.description.toLowerCase().includes(currentSearch)
        );
      }

      if (filtered.length === 0) {
        listContainer.innerHTML = `
          <div class="empty-state" style="padding: var(--space-2xl) 0;">
            <div style="font-size: 2rem; color: var(--color-accent-gold); margin-bottom: var(--space-xs);">✧</div>
            <h4>Không tìm thấy liệu trình phù hợp</h4>
            <p style="color: var(--color-text-muted);">Vui lòng thử từ khóa tìm kiếm hoặc danh mục khác.</p>
          </div>
        `;
        return;
      }

      listContainer.innerHTML = filtered.map(s => {
        const isSelected = BookingState.services.some(sel => sel.id === s.id);
        return `
          <div class="service-select-card ${isSelected ? 'selected' : ''}" data-service-id="${s.id}">
            <div class="service-select-checkbox">
              ${isSelected ? '✓' : ''}
            </div>
            <img src="${s.image}" alt="${Lumiere.escapeHtml(s.name)}" class="service-select-img" loading="lazy">
            <div class="service-select-info">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: var(--space-xs); margin-bottom: 4px;">
                <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0; color: var(--color-primary-dark);">
                  ${Lumiere.escapeHtml(s.name)}
                </h4>
                <span style="font-weight: 700; color: var(--color-primary-dark); font-size: 1.1rem; white-space: nowrap;">
                  ${Lumiere.formatCurrency(s.price)}
                </span>
              </div>
              <p style="color: var(--color-text-muted); font-size: 13.5px; margin-bottom: var(--space-xs); line-height: 1.4;">
                ${Lumiere.escapeHtml(s.description)}
              </p>
              <div style="display: flex; align-items: center; gap: var(--space-md); font-size: 12.5px;">
                <span class="badge" style="background-color: rgba(52, 67, 54, 0.08); color: var(--color-primary-dark);">
                  ⏱ ${s.duration} phút
                </span>
                <span style="color: var(--color-text-light);">
                  Danh mục: <strong>${s.categoryName}</strong>
                </span>
              </div>
            </div>
          </div>
        `;
      }).join('');

      // Bind card click event
      listContainer.querySelectorAll('.service-select-card').forEach(card => {
        card.addEventListener('click', () => {
          const sid = parseInt(card.getAttribute('data-service-id'), 10);
          this.toggleService(sid);
        });
      });

      // Bind search & filter events once
      if (!this._step1EventsBound) {
        this._step1EventsBound = true;

        if (searchInput) {
          searchInput.addEventListener('input', () => this.renderStep1());
        }

        document.querySelectorAll('.bk-service-filter-pills .pill-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            document.querySelectorAll('.bk-service-filter-pills .pill-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            this.renderStep1();
          });
        });
      }
    },

    toggleService(serviceId) {
      const existingIdx = BookingState.services.findIndex(s => s.id === serviceId);
      if (existingIdx !== -1) {
        BookingState.services.splice(existingIdx, 1);
      } else {
        const service = window.LumiereData.services.find(s => s.id === serviceId);
        if (service) {
          BookingState.services.push(service);
        }
      }

      this.renderStep1();
      this.updateSummary();
    },

    // -----------------------------------------------------------------------
    // BƯỚC 2: SELECT EMPLOYEE
    // -----------------------------------------------------------------------
    renderStep2() {
      const container = document.getElementById('bk-employee-list');
      if (!container) return;

      const requiredCategories = BookingState.getRequiredCategories();
      const staffList = window.LumiereData.staff || [];

      // Auto-assign option card
      const isAutoSelected = BookingState.employee.mode === 'auto';
      let html = `
        <div class="employee-select-card auto-assign-card ${isAutoSelected ? 'selected' : ''}" data-emp-id="auto">
          <div style="width: 64px; height: 64px; border-radius: var(--radius-full); background: rgba(196, 164, 112, 0.15); display: grid; place-content: center; font-size: 1.5rem; color: var(--color-accent-gold); flex-shrink: 0; border: 2px dashed var(--color-accent-gold);">
            ✧
          </div>
          <div style="flex: 1;">
            <div style="display: flex; align-items: center; gap: 6px;">
              <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0; color: var(--color-primary-dark);">
                Tự Động Phân Công Chuyên Viên Phù Hợp Nhất
              </h4>
              <span class="badge" style="background-color: var(--color-accent-gold); color: #242625; font-size: 11px;">Khuyên dùng</span>
            </div>
            <p style="color: var(--color-text-muted); font-size: 13.5px; margin: 4px 0 0; line-height: 1.4;">
              Hệ thống sẽ lựa chọn kỹ thuật viên có chuyên môn tay nghề cao nhất sẵn sàng phục vụ theo khung giờ quý khách chọn.
            </p>
          </div>
          <div class="employee-select-radio"></div>
        </div>

        <div style="margin: var(--space-xl) 0 var(--space-md); font-size: 14px; font-weight: 600; color: var(--color-primary-dark); display: flex; align-items: center; justify-content: space-between;">
          <span>HOẶC CHỌN KỸ THUẬT VIÊN THEO NGUYỆN VỌNG:</span>
          <span style="font-size: 12px; font-weight: normal; color: var(--color-text-muted);">
            Dịch vụ đã chọn yêu cầu: <strong>${requiredCategories.join(', ')}</strong>
          </span>
        </div>
      `;

      // Render individual staff cards
      html += staffList.map(emp => {
        // Check specialty compatibility
        const empSpecialties = emp.specialties || [];
        const isCompatible = requiredCategories.every(cat => empSpecialties.includes(cat));
        const isSelected = BookingState.employee.mode === 'manual' && BookingState.employee.employeeId === emp.id;

        return `
          <div class="employee-select-card ${isSelected ? 'selected' : ''} ${!isCompatible ? 'incompatible' : ''}" 
               data-emp-id="${emp.id}" 
               data-compatible="${isCompatible}">
            <img src="${emp.avatar}" alt="${Lumiere.escapeHtml(emp.name)}" class="employee-select-avatar">
            <div style="flex: 1;">
              <div style="display: flex; align-items: center; gap: var(--space-sm); flex-wrap: wrap;">
                <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0; color: var(--color-primary-dark);">
                  ${Lumiere.escapeHtml(emp.name)}
                </h4>
                <span style="color: var(--color-accent-gold); font-size: 13px;">★★★★★ (${emp.rating})</span>
              </div>
              <div class="form-helper" style="color: var(--color-primary); font-weight: 500; margin-top: 2px;">
                ${Lumiere.escapeHtml(emp.title)} &bull; ${emp.experience}
              </div>
              <p style="color: var(--color-text-muted); font-size: 13px; margin: 4px 0 0; line-height: 1.35;">
                ${Lumiere.escapeHtml(emp.bio)}
              </p>
              <div style="font-size: 12px; margin-top: 4px;">
                Chuyên môn: <strong style="color: var(--color-text-main);">${emp.specialtyNames || 'Massage & Chăm sóc da'}</strong>
              </div>
              ${!isCompatible ? `
                <div style="color: var(--color-danger); font-size: 12px; margin-top: 4px; font-weight: 600;">
                  ⚠️ Kỹ thuật viên chưa phụ trách một số liệu trình quý khách đã chọn.
                </div>
              ` : ''}
            </div>
            <div class="employee-select-radio"></div>
          </div>
        `;
      }).join('');

      container.innerHTML = html;

      // Bind selection clicks
      container.querySelectorAll('.employee-select-card').forEach(card => {
        card.addEventListener('click', () => {
          const empId = card.getAttribute('data-emp-id');
          const isCompatible = card.getAttribute('data-compatible') !== 'false';

          if (empId === 'auto') {
            BookingState.employee = {
              mode: 'auto',
              employeeId: null,
              name: 'Tự động phân công Chuyên viên phù hợp',
              title: 'Hệ thống tự động sắp xếp chuyên viên tay nghề cao',
              avatar: DEFAULT_AVATAR_URL
            };
            this.renderStep2();
            this.updateSummary();
          } else if (isCompatible) {
            const found = staffList.find(e => e.id === parseInt(empId, 10));
            if (found) {
              BookingState.employee = {
                mode: 'manual',
                employeeId: found.id,
                name: found.name,
                title: found.title,
                avatar: found.avatar
              };
              this.renderStep2();
              this.updateSummary();
            }
          } else {
            Lumiere.Toast.show('Chuyên viên này chưa có chuyên môn phù hợp với đầy đủ các dịch vụ quý khách đã chọn!', 'warning');
          }
        });
      });
    },

    // -----------------------------------------------------------------------
    // BƯỚC 3: SELECT DATE & TIME
    // -----------------------------------------------------------------------
    renderStep3() {
      this.renderCalendar();
      this.renderTimeSlots();
    },

    renderCalendar() {
      const monthTitle = document.getElementById('bk-calendar-month-title');
      const daysGrid = document.getElementById('bk-calendar-days');
      if (!daysGrid || !monthTitle) return;

      const current = BookingState.calendarMonth;
      const year = current.getFullYear();
      const month = current.getMonth(); // 0-based

      const monthNames = [
        'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
        'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
      ];
      monthTitle.textContent = `${monthNames[month]} Năm ${year}`;

      // Calculate days in month
      const firstDayOfMonth = new Date(year, month, 1);
      const daysInMonth = new Date(year, month + 1, 0).getDate();

      // In Vietnam: Monday is day 1, Sunday is day 7
      let startingDay = firstDayOfMonth.getDay();
      startingDay = startingDay === 0 ? 6 : startingDay - 1; // 0 = Mon, 6 = Sun

      const today = new Date();
      today.setHours(0, 0, 0, 0);

      let html = '';

      // Blank slots before day 1
      for (let i = 0; i < startingDay; i++) {
        html += '<div class="calendar-day-btn" style="visibility: hidden;"></div>';
      }

      // Month days
      for (let day = 1; day <= daysInMonth; day++) {
        const dateObj = new Date(year, month, day);
        dateObj.setHours(0, 0, 0, 0);

        const isPast = dateObj < today;
        const isToday = dateObj.getTime() === today.getTime();
        const dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const isSelected = BookingState.appointment.date === dateString;

        html += `
          <button type="button" 
                  class="calendar-day-btn ${isToday ? 'today' : ''} ${isSelected ? 'selected' : ''}" 
                  data-date="${dateString}" 
                  ${isPast ? 'disabled' : ''}>
            ${day}
          </button>
        `;
      }

      daysGrid.innerHTML = html;

      // Bind calendar nav buttons once
      if (!this._calendarNavBound) {
        this._calendarNavBound = true;

        document.getElementById('bk-calendar-prev')?.addEventListener('click', () => {
          BookingState.calendarMonth.setMonth(BookingState.calendarMonth.getMonth() - 1);
          this.renderCalendar();
        });

        document.getElementById('bk-calendar-next')?.addEventListener('click', () => {
          BookingState.calendarMonth.setMonth(BookingState.calendarMonth.getMonth() + 1);
          this.renderCalendar();
        });
      }

      // Bind date clicks
      daysGrid.querySelectorAll('.calendar-day-btn:not(:disabled)').forEach(btn => {
        btn.addEventListener('click', () => {
          const selectedDateStr = btn.getAttribute('data-date');
          BookingState.appointment.date = selectedDateStr;

          // Format readable date (e.g., "Thứ Tư, 11/11/2026")
          const [y, m, d] = selectedDateStr.split('-').map(Number);
          const dt = new Date(y, m - 1, d);
          const weekdayNames = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
          BookingState.appointment.displayDate = `${weekdayNames[dt.getDay()]}, ${String(d).padStart(2, '0')}/${String(m).padStart(2, '0')}/${y}`;

          // Reset time slot when changing date
          BookingState.appointment.timeSlot = null;
          BookingState.appointment.endTime = null;
          BookingState.appointment.timeString = '';

          this.renderCalendar();
          this.renderTimeSlots();
          this.updateSummary();
        });
      });
    },

    renderTimeSlots() {
      const container = document.getElementById('bk-timeslots-container');
      const noticeContainer = document.getElementById('bk-date-select-notice');
      if (!container) return;

      if (!BookingState.appointment.date) {
        if (noticeContainer) noticeContainer.style.display = 'block';
        container.style.display = 'none';
        return;
      }

      if (noticeContainer) noticeContainer.style.display = 'none';
      container.style.display = 'block';

      // Realistic mock time slot groups
      const morningSlots = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30'];
      const afternoonSlots = ['13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'];
      const eveningSlots = ['17:30', '18:00', '18:30', '19:00'];

      // Generate deterministic pseudo-unavailable slots based on date string
      const dateNum = parseInt(BookingState.appointment.date.replace(/-/g, ''), 10);
      const isUnavailable = (timeStr) => {
        const hash = (dateNum + timeStr.charCodeAt(1) + timeStr.charCodeAt(3)) % 5;
        return hash === 0; // 20% of slots randomly unavailable
      };

      const renderSlotBtn = (time) => {
        const unavailable = isUnavailable(time);
        const isSelected = BookingState.appointment.timeSlot === time;
        return `
          <button type="button" 
                  class="timeslot-btn ${isSelected ? 'selected' : ''} ${unavailable ? 'unavailable' : ''}" 
                  data-time="${time}" 
                  ${unavailable ? 'disabled' : ''}>
            ${time}
          </button>
        `;
      };

      document.getElementById('bk-morning-slots').innerHTML = morningSlots.map(renderSlotBtn).join('');
      document.getElementById('bk-afternoon-slots').innerHTML = afternoonSlots.map(renderSlotBtn).join('');
      document.getElementById('bk-evening-slots').innerHTML = eveningSlots.map(renderSlotBtn).join('');

      // Bind slot selection clicks
      container.querySelectorAll('.timeslot-btn:not(:disabled)').forEach(btn => {
        btn.addEventListener('click', () => {
          const time = btn.getAttribute('data-time');
          BookingState.appointment.timeSlot = time;

          // Compute end time based on total duration (service + buffer)
          const [startHour, startMin] = time.split(':').map(Number);
          const totalMinutes = BookingState.getTotalDuration() || 75;
          const endTotalMin = startHour * 60 + startMin + totalMinutes;
          const endHour = Math.floor(endTotalMin / 60);
          const endMin = endTotalMin % 60;
          const endTime = `${String(endHour).padStart(2, '0')}:${String(endMin).padStart(2, '0')}`;

          BookingState.appointment.endTime = endTime;
          BookingState.appointment.timeString = `${time} - ${endTime}`;

          this.renderTimeSlots();
          this.updateSummary();
        });
      });
    },

    // -----------------------------------------------------------------------
    // GUEST AUTH GATE MODAL
    // -----------------------------------------------------------------------
    bindGuestAuthModal() {
      // Login form in modal
      const loginForm = document.getElementById('bk-modal-login-form');
      if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const email = document.getElementById('bk-modal-login-email').value.trim();
          const password = document.getElementById('bk-modal-login-password').value;

          if (!email || !password) {
            Lumiere.Toast.show('Vui lòng nhập email và mật khẩu!', 'warning');
            return;
          }

          // Save session
          const user = {
            name: email.includes('hoangyen') ? 'Chị Hoàng Yến' : 'Quý Khách',
            email: email,
            phone: '0912 345 678',
            role: 'customer'
          };
          localStorage.setItem('lumiere_user', JSON.stringify(user));

          Lumiere.Toast.show('Đăng nhập thành công! Tiếp tục quy trình đặt lịch...', 'success');
          Lumiere.Modal.close('booking-auth-modal');

          BookingState.customer.fullName = user.name;
          BookingState.customer.email = user.email;
          BookingState.customer.phone = user.phone;

          setTimeout(() => {
            this.goToStep(4);
          }, 350);
        });
      }

      // Quick Demo login button
      const quickDemoBtn = document.getElementById('bk-modal-quick-demo-btn');
      if (quickDemoBtn) {
        quickDemoBtn.addEventListener('click', () => {
          const user = {
            name: 'Chị Hoàng Yến',
            email: 'khachhang@lumiere.vn',
            phone: '0912 345 678',
            role: 'customer'
          };
          localStorage.setItem('lumiere_user', JSON.stringify(user));

          Lumiere.Toast.show('Đăng nhập thành công với tài khoản Demo!', 'success');
          Lumiere.Modal.close('booking-auth-modal');

          BookingState.customer.fullName = user.name;
          BookingState.customer.email = user.email;
          BookingState.customer.phone = user.phone;

          setTimeout(() => {
            this.goToStep(4);
          }, 350);
        });
      }

      // Quick Register in modal
      const registerForm = document.getElementById('bk-modal-register-form');
      if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const name = document.getElementById('bk-modal-reg-name').value.trim();
          const phone = document.getElementById('bk-modal-reg-phone').value.trim();
          const email = document.getElementById('bk-modal-reg-email').value.trim();

          if (!name || !phone || !email) {
            Lumiere.Toast.show('Vui lòng điền đầy đủ các thông tin!', 'warning');
            return;
          }

          const user = { name, email, phone, role: 'customer' };
          localStorage.setItem('lumiere_user', JSON.stringify(user));

          Lumiere.Toast.show('Đăng ký tài khoản thành công!', 'success');
          Lumiere.Modal.close('booking-auth-modal');

          BookingState.customer.fullName = name;
          BookingState.customer.email = email;
          BookingState.customer.phone = phone;

          setTimeout(() => {
            this.goToStep(4);
          }, 350);
        });
      }
    },

    // -----------------------------------------------------------------------
    // BƯỚC 4: CUSTOMER INFORMATION
    // -----------------------------------------------------------------------
    renderStep4() {
      const nameInput = document.getElementById('bk-customer-name');
      const phoneInput = document.getElementById('bk-customer-phone');
      const emailInput = document.getElementById('bk-customer-email');
      const noteInput = document.getElementById('bk-customer-note');

      if (nameInput) nameInput.value = BookingState.customer.fullName || '';
      if (phoneInput) phoneInput.value = BookingState.customer.phone || '';
      if (emailInput) emailInput.value = BookingState.customer.email || '';
      if (noteInput) noteInput.value = BookingState.customer.note || '';

      // Live bind to update state
      if (!this._step4InputBound) {
        this._step4InputBound = true;
        nameInput?.addEventListener('input', (e) => {
          BookingState.customer.fullName = e.target.value.trim();
          this.clearFieldError('bk-customer-name');
        });
        phoneInput?.addEventListener('input', (e) => {
          BookingState.customer.phone = e.target.value.trim();
          this.clearFieldError('bk-customer-phone');
        });
        emailInput?.addEventListener('input', (e) => {
          BookingState.customer.email = e.target.value.trim();
          this.clearFieldError('bk-customer-email');
        });
        noteInput?.addEventListener('input', (e) => {
          BookingState.customer.note = e.target.value.trim();
        });
      }
    },

    // -----------------------------------------------------------------------
    // BƯỚC 5: REVIEW & CONFIRM
    // -----------------------------------------------------------------------
    renderStep5() {
      // 1. Services section
      const servicesTbody = document.getElementById('bk-review-services-tbody');
      if (servicesTbody) {
        servicesTbody.innerHTML = BookingState.services.map(s => `
          <tr>
            <td style="display: flex; align-items: center; gap: var(--space-sm);">
              <img src="${s.image}" alt="${Lumiere.escapeHtml(s.name)}" style="width: 44px; height: 44px; border-radius: var(--radius-sm); object-fit: cover;">
              <div>
                <strong>${Lumiere.escapeHtml(s.name)}</strong>
                <div class="form-helper">${s.categoryName}</div>
              </div>
            </td>
            <td>${s.duration} phút</td>
            <td style="font-weight: 700; color: var(--color-primary-dark); text-align: right;">
              ${Lumiere.formatCurrency(s.price)}
            </td>
          </tr>
        `).join('');
      }

      document.getElementById('bk-review-service-duration').textContent = `${BookingState.getServiceDuration()} phút`;
      document.getElementById('bk-review-buffer-duration').textContent = `+15 phút (Chuẩn bị phòng & Thưởng trà thảo mộc)`;
      document.getElementById('bk-review-total-duration').textContent = `${BookingState.getTotalDuration()} phút`;
      document.getElementById('bk-review-total-price').textContent = Lumiere.formatCurrency(BookingState.getTotalPrice());

      // 2. Employee section
      document.getElementById('bk-review-emp-name').textContent = BookingState.employee.name;
      document.getElementById('bk-review-emp-title').textContent = BookingState.employee.title;
      const empAvatar = document.getElementById('bk-review-emp-avatar');
      if (empAvatar) empAvatar.src = BookingState.employee.avatar;

      // 3. Appointment time section
      document.getElementById('bk-review-date').textContent = BookingState.appointment.displayDate || 'Chưa chọn';
      document.getElementById('bk-review-time').textContent = BookingState.appointment.timeString || 'Chưa chọn';

      // 4. Customer section
      document.getElementById('bk-review-cust-name').textContent = BookingState.customer.fullName;
      document.getElementById('bk-review-cust-phone').textContent = BookingState.customer.phone;
      document.getElementById('bk-review-cust-email').textContent = BookingState.customer.email;
      document.getElementById('bk-review-cust-note').textContent = BookingState.customer.note || 'Không có ghi chú đặc biệt';
    },

    openConfirmDialog() {
      // Show confirmation dialog before booking
      const modal = document.getElementById('booking-confirm-modal');
      if (modal) {
        document.getElementById('bk-modal-confirm-date').textContent = BookingState.appointment.displayDate;
        document.getElementById('bk-modal-confirm-time').textContent = BookingState.appointment.timeString;
        document.getElementById('bk-modal-confirm-emp').textContent = BookingState.employee.name;
        document.getElementById('bk-modal-confirm-total').textContent = Lumiere.formatCurrency(BookingState.getTotalPrice());
        Lumiere.Modal.open('booking-confirm-modal');
      } else {
        this.executeBookingSubmit();
      }
    },

    executeBookingSubmit() {
      Lumiere.Modal.close('booking-confirm-modal');

      // Check simulated race condition conflict
      const conflictToggle = document.getElementById('bk-simulate-conflict-toggle');
      if (conflictToggle && conflictToggle.checked) {
        Lumiere.Toast.show(
          'Khung giờ vừa có người đặt trước! Hệ thống đã giữ nguyên Dịch vụ và Chuyên viên của bạn, vui lòng chọn lại giờ hẹn mới.',
          'warning'
        );
        // Reset time slot only
        BookingState.appointment.timeSlot = null;
        BookingState.appointment.endTime = null;
        BookingState.appointment.timeString = '';
        setTimeout(() => {
          this.goToStep(3);
        }, 800);
        return;
      }

      // Generate demo booking code: BK-YYYYMMDD-XXX
      const now = new Date();
      const code = 'BK-' + now.toISOString().slice(0, 10).replace(/-/g, '') + '-' + Math.floor(100 + Math.random() * 900);

      // Save to demo appointments in localStorage
      const newAppointment = {
        appointmentCode: code,
        date: BookingState.appointment.displayDate || new Date().toLocaleDateString('vi-VN'),
        timeSlot: BookingState.appointment.timeString || '14:30 - 15:45',
        rawDate: BookingState.appointment.date,
        therapistName: BookingState.employee.name,
        therapistAvatar: BookingState.employee.avatar,
        services: BookingState.services.map(s => ({
          name: s.name,
          duration: s.duration,
          price: s.price
        })),
        totalDuration: BookingState.getServiceDuration(),
        bufferDuration: BookingState.getBufferDuration(),
        totalPrice: BookingState.getTotalPrice(),
        healthNotes: BookingState.customer.note || 'Không có yêu cầu đặc biệt',
        status: 'pending',
        statusLabel: 'Chờ Spa Duyệt',
        statusClass: 'badge-pending',
        canCancel: true,
        canReview: false
      };

      const customAppointments = JSON.parse(localStorage.getItem('lumiere_custom_appointments') || '[]');
      customAppointments.unshift(newAppointment);
      localStorage.setItem('lumiere_custom_appointments', JSON.stringify(customAppointments));

      BookingState.generatedCode = code;
      this.goToStep(6);
    },

    // -----------------------------------------------------------------------
    // BƯỚC 6: BOOKING COMPLETE
    // -----------------------------------------------------------------------
    renderStep6() {
      const code = BookingState.generatedCode || 'BK-20261109-041';
      document.getElementById('bk-complete-code').textContent = code;
      document.getElementById('bk-complete-date').textContent = BookingState.appointment.displayDate;
      document.getElementById('bk-complete-time').textContent = BookingState.appointment.timeString;
      document.getElementById('bk-complete-emp').textContent = BookingState.employee.name;
      document.getElementById('bk-complete-duration').textContent = `${BookingState.getTotalDuration()} phút (đã bao gồm 15 phút buffer)`;
      document.getElementById('bk-complete-total').textContent = Lumiere.formatCurrency(BookingState.getTotalPrice());
      document.getElementById('bk-complete-cust-name').textContent = BookingState.customer.fullName;
      document.getElementById('bk-complete-cust-phone').textContent = BookingState.customer.phone;

      // Services list in receipt
      const servicesList = document.getElementById('bk-complete-services-list');
      if (servicesList) {
        servicesList.innerHTML = BookingState.services.map(s => `
          <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 4px;">
            <span>${Lumiere.escapeHtml(s.name)} (${s.duration}p)</span>
            <strong>${Lumiere.formatCurrency(s.price)}</strong>
          </div>
        `).join('');
      }
    },

    // -----------------------------------------------------------------------
    // PERSISTENT BOOKING SUMMARY COMPONENT
    // -----------------------------------------------------------------------
    updateSummary() {
      const summaryList = document.getElementById('bk-summary-services-list');
      const emptyState = document.getElementById('bk-summary-empty-state');
      const content = document.getElementById('bk-summary-content');

      if (!summaryList) return;

      if (BookingState.services.length === 0) {
        if (emptyState) emptyState.style.display = 'block';
        if (content) content.style.display = 'none';
        return;
      }

      if (emptyState) emptyState.style.display = 'none';
      if (content) content.style.display = 'block';

      // Services item list
      summaryList.innerHTML = BookingState.services.map(s => `
        <div class="summary-item-row">
          <div style="max-width: 200px;">
            <div style="font-weight: 600; color: var(--color-primary-dark); font-size: 13px;">${Lumiere.escapeHtml(s.name)}</div>
            <div class="form-helper">${s.duration} phút</div>
          </div>
          <span style="font-weight: 600;">${Lumiere.formatCurrency(s.price)}</span>
        </div>
      `).join('');

      // Duration & Buffers
      document.getElementById('bk-summary-service-time').textContent = `${BookingState.getServiceDuration()} phút`;
      document.getElementById('bk-summary-buffer-time').textContent = `+15 phút (Buffer Time)`;
      document.getElementById('bk-summary-total-time').textContent = `${BookingState.getTotalDuration()} phút`;

      // Employee summary
      document.getElementById('bk-summary-employee-name').textContent = BookingState.employee.name;

      // Date & Time summary
      const dateEl = document.getElementById('bk-summary-datetime');
      if (dateEl) {
        if (BookingState.appointment.displayDate && BookingState.appointment.timeString) {
          dateEl.textContent = `${BookingState.appointment.displayDate} • ${BookingState.appointment.timeString}`;
        } else if (BookingState.appointment.displayDate) {
          dateEl.textContent = `${BookingState.appointment.displayDate} (Chưa chọn giờ)`;
        } else {
          dateEl.textContent = 'Chưa chọn ngày giờ';
        }
      }

      // Total price
      document.getElementById('bk-summary-total-price').textContent = Lumiere.formatCurrency(BookingState.getTotalPrice());
    }
  };

  // -------------------------------------------------------------------------
  // INITIALIZATION ON DOM LOAD
  // -------------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', () => {
    BookingController.init();
  });

  // Export
  window.Lumiere.BookingController = BookingController;
  window.Lumiere.BookingState = BookingState;

})();
