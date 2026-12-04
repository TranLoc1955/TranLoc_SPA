/**
 * ==========================================================================
 * LUMIÈRE SPA — STAFF PORTAL CONTROLLER
 * Vanilla JavaScript — Dashboard, Appointments, Schedule & Status Transitions
 * ==========================================================================
 */

window.LumiereStaff = window.LumiereStaff || {};

(function() {
  'use strict';

  const STORAGE_KEY = 'lumiere_staff_appointments';

  // -------------------------------------------------------------------------
  // 1. APPOINTMENT DATA STORE & RBAC TRANSITIONS
  // -------------------------------------------------------------------------
  const StaffStore = {
    getAppointments() {
      try {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored) {
          return JSON.parse(stored);
        }
      } catch (e) {}

      // Fallback to demo data
      const initial = window.LumiereStaffData ? window.LumiereStaffData.appointments : [];
      this.saveAppointments(initial);
      return initial;
    },

    saveAppointments(list) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
    },

    getByCode(code) {
      const list = this.getAppointments();
      return list.find(a => a.appointmentCode === code) || null;
    },

    getTodayAppointments() {
      const list = this.getAppointments();
      return list.filter(a => a.isToday || a.rawDate === '2026-11-11');
    },

    getKPIs() {
      const list = this.getAppointments();
      const todayList = list.filter(a => a.isToday || a.rawDate === '2026-11-11');

      return {
        todayTotal: todayList.length,
        todayPending: todayList.filter(a => a.status === 'confirmed').length,
        todayInProgress: todayList.filter(a => a.status === 'in_progress').length,
        todayCompleted: todayList.filter(a => a.status === 'completed').length,
        allTotal: list.length
      };
    },

    /**
     * RBAC Status Transition for Staff:
     * Staff ONLY has rights to:
     * - 'confirmed' -> 'in_progress' (Bắt đầu liệu trình)
     * - 'in_progress' -> 'completed' (Hoàn tất liệu trình)
     * Staff CANNOT cancel or mark no_show! (Reserved for Admin)
     */
    updateStatus(code, newStatus) {
      const list = this.getAppointments();
      const apt = list.find(a => a.appointmentCode === code);
      if (!apt) return false;

      // Validate allowed transitions
      if (apt.status === 'confirmed' && newStatus === 'in_progress') {
        apt.status = 'in_progress';
        apt.statusLabel = 'Đang Phục Vụ';
        apt.statusClass = 'badge-in-progress';
      } else if (apt.status === 'in_progress' && newStatus === 'completed') {
        apt.status = 'completed';
        apt.statusLabel = 'Đã Hoàn Thành';
        apt.statusClass = 'badge-completed';
      } else {
        return false;
      }

      this.saveAppointments(list);
      return true;
    }
  };

  // -------------------------------------------------------------------------
  // 2. STAFF DASHBOARD CONTROLLER (dashboard.html)
  // -------------------------------------------------------------------------
  const DashboardController = {
    init() {
      const container = document.getElementById('staff-dashboard-root');
      if (!container) return;

      this.renderKPIs();
      this.renderFocalCard();
      this.renderTodayTable();
      this.renderUpcomingList();
    },

    renderKPIs() {
      const kpis = StaffStore.getKPIs();
      const elTodayTotal = document.getElementById('kpi-today-total');
      const elTodayPending = document.getElementById('kpi-today-pending');
      const elTodayCompleted = document.getElementById('kpi-today-completed');
      const elTotalAssigned = document.getElementById('kpi-total-assigned');

      if (elTodayTotal) elTodayTotal.textContent = kpis.todayTotal;
      if (elTodayPending) elTodayPending.textContent = kpis.todayPending;
      if (elTodayCompleted) elTodayCompleted.textContent = kpis.todayCompleted;
      if (elTotalAssigned) elTotalAssigned.textContent = kpis.allTotal;
    },

    renderFocalCard() {
      const container = document.getElementById('staff-focal-card-container');
      if (!container) return;

      const todayList = StaffStore.getTodayAppointments();

      // Priority 1: Appointment currently in_progress
      let focal = todayList.find(a => a.status === 'in_progress');

      // Priority 2: Next confirmed appointment
      if (!focal) {
        focal = todayList.find(a => a.status === 'confirmed');
      }

      // Priority 3: Fallback to last completed or null
      if (!focal) {
        focal = todayList[0];
      }

      if (!focal) {
        container.innerHTML = `
          <div class="card" style="text-align: center; padding: var(--space-2xl);">
            <h4>Không có ca phục vụ nào trong ngày hôm nay</h4>
            <p style="color: var(--color-text-muted);">Quý kỹ thuật viên có thể xem lịch làm việc của các ngày tiếp theo.</p>
          </div>
        `;
        return;
      }

      const isInProgress = focal.status === 'in_progress';
      const isConfirmed = focal.status === 'confirmed';
      const isCompleted = focal.status === 'completed';

      container.innerHTML = `
        <div class="focal-appointment-card">
          <div class="focal-badge-top">
            ${isInProgress ? '⚡ Đang trong ca phục vụ' : (isConfirmed ? '★ Ca Phục Vụ Tiếp Theo' : '✓ Ca Phục Vụ Gần Nhất')}
          </div>

          <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-md);">
            <div>
              <span class="history-item-code" style="font-size: 1.1rem;">${focal.appointmentCode}</span>
              <h2 class="focal-client-name">${Lumiere.escapeHtml(focal.customerName)}</h2>
              <div style="font-size: 14.5px; color: var(--color-text-muted);">
                SĐT: <strong>${focal.customerPhone}</strong> &bull; Phòng: <strong style="color: var(--color-primary-dark);">${focal.room}</strong>
              </div>
            </div>

            <div style="text-align: right;">
              <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-primary-dark); font-family: monospace;">
                ⏱ ${focal.timeSlot}
              </div>
              <span class="badge ${focal.statusClass}" style="margin-top: 4px;">${focal.statusLabel}</span>
            </div>
          </div>

          <div style="background-color: var(--color-bg-primary); padding: var(--space-md); border-radius: var(--radius-md); margin-bottom: var(--space-md);">
            <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-text-muted); margin-bottom: 4px;">Liệu trình thực hiện</div>
            <h4 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: 4px;">
              ${Lumiere.escapeHtml(focal.services[0]?.name || 'Liệu trình Spa')}
            </h4>
            <div class="form-helper">
              Thời lượng: <strong>${focal.totalDuration} phút</strong> (+${focal.bufferDuration} phút nghỉ ngơi & chuẩn bị)
            </div>
          </div>

          ${focal.healthNotes ? `
            <div class="health-notes-box">
              <div class="health-notes-title">
                <span>⚠️ Ghi chú thể trạng của khách hàng:</span>
              </div>
              <div>"${Lumiere.escapeHtml(focal.healthNotes)}"</div>
            </div>
          ` : ''}

          <!-- RBAC Action Buttons -->
          <div class="staff-action-btns">
            ${isConfirmed ? `
              <button type="button" class="btn btn-primary btn-staff-action" onclick="LumiereStaff.promptTransition('${focal.appointmentCode}', 'in_progress', 'Bắt đầu phục vụ khách hàng?')">
                ▶ BẮT ĐẦU PHỤC VỤ (IN PROGRESS)
              </button>
            ` : ''}

            ${isInProgress ? `
              <button type="button" class="btn btn-primary btn-staff-action" style="background-color: var(--color-success); border-color: var(--color-success);" onclick="LumiereStaff.promptTransition('${focal.appointmentCode}', 'completed', 'Xác nhận hoàn thành liệu trình?')">
                ✓ HOÀN THÀNH LIỆU TRÌNH (COMPLETED)
              </button>
            ` : ''}

            ${isCompleted ? `
              <div style="display: flex; align-items: center; gap: 8px; color: var(--color-success); font-weight: 600;">
                ✓ Đã hoàn thành liệu trình này chu đáo.
              </div>
            ` : ''}

            <a href="appointment-detail.html?code=${focal.appointmentCode}" class="btn btn-secondary btn-staff-action" style="min-width: 140px;">
              Xem Hồ Sơ Chi Tiết
            </a>
          </div>
        </div>
      `;
    },

    renderTodayTable() {
      const tbody = document.getElementById('staff-today-tbody');
      if (!tbody) return;

      const todayList = StaffStore.getTodayAppointments();

      if (todayList.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="6" style="text-align: center; padding: var(--space-xl); color: var(--color-text-muted);">
              Hôm nay không có lịch hẹn nào.
            </td>
          </tr>
        `;
        return;
      }

      tbody.innerHTML = todayList.map(apt => `
        <tr>
          <td><strong style="font-family: monospace;">${apt.appointmentCode}</strong></td>
          <td style="font-weight: 700; color: var(--color-primary-dark);">${apt.timeSlot}</td>
          <td>
            <strong>${Lumiere.escapeHtml(apt.customerName)}</strong>
            <div class="form-helper">${apt.customerPhone}</div>
          </td>
          <td>
            <div>${Lumiere.escapeHtml(apt.services[0]?.name || 'Dịch vụ')}</div>
            <div class="form-helper">${apt.room} &bull; ${apt.totalDuration}p</div>
          </td>
          <td><span class="badge ${apt.statusClass}">${apt.statusLabel}</span></td>
          <td>
            <a href="appointment-detail.html?code=${apt.appointmentCode}" class="btn btn-secondary btn-sm">Chi Tiết</a>
          </td>
        </tr>
      `).join('');
    },

    renderUpcomingList() {
      const container = document.getElementById('staff-upcoming-list');
      if (!container) return;

      const list = StaffStore.getAppointments().filter(a => !a.isToday && a.status === 'confirmed').slice(0, 4);

      if (list.length === 0) {
        container.innerHTML = `<div class="form-helper" style="padding: var(--space-md);">Chưa có lịch hẹn mới.</div>`;
        return;
      }

      container.innerHTML = list.map(apt => `
        <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-sm) 0; border-bottom: 1px solid var(--color-border-subtle);">
          <div>
            <div style="font-weight: 600; font-size: 13.5px;">${Lumiere.escapeHtml(apt.customerName)}</div>
            <div class="form-helper">${apt.date} &bull; ${apt.timeSlot} &bull; ${apt.services[0]?.name}</div>
          </div>
          <a href="appointment-detail.html?code=${apt.appointmentCode}" class="btn btn-text btn-sm">Xem &rarr;</a>
        </div>
      `).join('');
    }
  };

  // -------------------------------------------------------------------------
  // 3. STAFF APPOINTMENT LIST CONTROLLER (appointments.html)
  // -------------------------------------------------------------------------
  const AppointmentListController = {
    currentSearch: '',
    currentDateFilter: 'all',
    currentStatusFilter: 'all',
    currentPage: 1,
    pageSize: 6,

    init() {
      const container = document.getElementById('staff-appointments-tbody');
      if (!container) return;

      this.bindControls();
      this.render();
    },

    bindControls() {
      // Search input
      const searchInput = document.getElementById('staff-apt-search');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          this.currentSearch = e.target.value.trim().toLowerCase();
          this.currentPage = 1;
          this.render();
        });
      }

      // Date filter
      const dateSelect = document.getElementById('staff-apt-date-filter');
      if (dateSelect) {
        dateSelect.addEventListener('change', (e) => {
          this.currentDateFilter = e.target.value;
          this.currentPage = 1;
          this.render();
        });
      }

      // Status filter pills
      document.querySelectorAll('.staff-status-filter button').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.staff-status-filter button').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          this.currentStatusFilter = btn.getAttribute('data-status') || 'all';
          this.currentPage = 1;
          this.render();
        });
      });
    },

    render() {
      const tbody = document.getElementById('staff-appointments-tbody');
      const countEl = document.getElementById('staff-apt-count');
      const paginationEl = document.getElementById('staff-apt-pagination');
      if (!tbody) return;

      let list = StaffStore.getAppointments();

      // Filter search
      if (this.currentSearch) {
        list = list.filter(a =>
          a.appointmentCode.toLowerCase().includes(this.currentSearch) ||
          a.customerName.toLowerCase().includes(this.currentSearch) ||
          a.customerPhone.includes(this.currentSearch)
        );
      }

      // Filter date
      if (this.currentDateFilter === 'today') {
        list = list.filter(a => a.isToday || a.rawDate === '2026-11-11');
      } else if (this.currentDateFilter === 'upcoming') {
        list = list.filter(a => a.rawDate >= '2026-11-11' && a.status !== 'completed');
      } else if (this.currentDateFilter === 'past') {
        list = list.filter(a => a.rawDate < '2026-11-11' || a.status === 'completed');
      }

      // Filter status
      if (this.currentStatusFilter !== 'all') {
        list = list.filter(a => a.status === this.currentStatusFilter);
      }

      if (countEl) {
        countEl.textContent = `Hiển thị ${list.length} lịch hẹn phân công cho KTV`;
      }

      if (list.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="7" style="text-align: center; padding: var(--space-2xl); color: var(--color-text-muted);">
              Không tìm thấy lịch hẹn nào theo điều kiện lọc.
            </td>
          </tr>
        `;
        if (paginationEl) paginationEl.innerHTML = '';
        return;
      }

      // Pagination slice
      const totalPages = Math.ceil(list.length / this.pageSize);
      const startIdx = (this.currentPage - 1) * this.pageSize;
      const paginated = list.slice(startIdx, startIdx + this.pageSize);

      tbody.innerHTML = paginated.map(apt => `
        <tr>
          <td><strong style="font-family: monospace;">${apt.appointmentCode}</strong></td>
          <td>
            <strong>${Lumiere.escapeHtml(apt.customerName)}</strong>
            <div class="form-helper">${apt.customerPhone}</div>
          </td>
          <td>
            <div>${Lumiere.escapeHtml(apt.services[0]?.name || 'Liệu trình')}</div>
            <div class="form-helper">${apt.room}</div>
          </td>
          <td>${apt.date}</td>
          <td style="font-weight: 600;">${apt.timeSlot}</td>
          <td><span class="badge ${apt.statusClass}">${apt.statusLabel}</span></td>
          <td>
            <div style="display: flex; gap: var(--space-xs);">
              ${apt.status === 'confirmed' ? `
                <button type="button" class="btn btn-secondary btn-sm" onclick="LumiereStaff.promptTransition('${apt.appointmentCode}', 'in_progress', 'Bắt đầu phục vụ khách hàng?')">
                  Bắt đầu
                </button>
              ` : ''}
              ${apt.status === 'in_progress' ? `
                <button type="button" class="btn btn-primary btn-sm" style="background-color: var(--color-success); border-color: var(--color-success);" onclick="LumiereStaff.promptTransition('${apt.appointmentCode}', 'completed', 'Xác nhận hoàn tất liệu trình?')">
                  Hoàn tất
                </button>
              ` : ''}
              <a href="appointment-detail.html?code=${apt.appointmentCode}" class="btn btn-secondary btn-sm">Xem</a>
            </div>
          </td>
        </tr>
      `).join('');

      // Render pagination
      if (paginationEl && totalPages > 1) {
        let pagesHtml = '';
        for (let i = 1; i <= totalPages; i++) {
          pagesHtml += `
            <button type="button" class="pill-btn ${i === this.currentPage ? 'active' : ''}" onclick="LumiereStaff.AppointmentListController.setPage(${i})">
              ${i}
            </button>
          `;
        }
        paginationEl.innerHTML = pagesHtml;
      } else if (paginationEl) {
        paginationEl.innerHTML = '';
      }
    },

    setPage(page) {
      this.currentPage = page;
      this.render();
    }
  };

  // -------------------------------------------------------------------------
  // 4. STAFF APPOINTMENT DETAIL CONTROLLER (appointment-detail.html)
  // -------------------------------------------------------------------------
  const AppointmentDetailController = {
    init() {
      const container = document.getElementById('staff-apt-detail-root');
      if (!container) return;

      const urlParams = new URLSearchParams(window.location.search);
      const code = urlParams.get('code') || 'BK-20261111-041';

      const apt = StaffStore.getByCode(code);
      if (!apt) {
        container.innerHTML = `
          <div class="empty-state" style="padding: var(--space-3xl) 0;">
            <h3>Không tìm thấy lịch hẹn "${code}"</h3>
            <p style="color: var(--color-text-muted);">Lịch hẹn không tồn tại hoặc đã bị điều phối sang kỹ thuật viên khác.</p>
            <a href="appointments.html" class="btn btn-secondary">Quay lại danh sách lịch hẹn</a>
          </div>
        `;
        return;
      }

      this.render(apt);
    },

    render(apt) {
      document.getElementById('sad-code').textContent = apt.appointmentCode;
      document.getElementById('sad-date').textContent = apt.date;
      document.getElementById('sad-timeslot').textContent = apt.timeSlot;
      document.getElementById('sad-room').textContent = apt.room;

      const badge = document.getElementById('sad-status-badge');
      if (badge) {
        badge.textContent = apt.statusLabel;
        badge.className = `badge ${apt.statusClass}`;
      }

      document.getElementById('sad-cust-name').textContent = apt.customerName;
      document.getElementById('sad-cust-phone').textContent = apt.customerPhone;
      document.getElementById('sad-cust-email').textContent = apt.customerEmail || 'Chưa cung cấp';
      document.getElementById('sad-notes').textContent = apt.healthNotes || 'Không có yêu cầu đặc biệt';

      // Services list
      const servicesList = document.getElementById('sad-services-list');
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

      document.getElementById('sad-total-duration').textContent = `${apt.totalDuration} phút (+${apt.bufferDuration} phút buffer)`;
      document.getElementById('sad-total-price').textContent = Lumiere.formatCurrency(apt.totalPrice);

      // Action buttons depending on state
      const actionsContainer = document.getElementById('sad-actions-container');
      if (actionsContainer) {
        if (apt.status === 'confirmed') {
          actionsContainer.innerHTML = `
            <button type="button" class="btn btn-primary" onclick="LumiereStaff.promptTransition('${apt.appointmentCode}', 'in_progress', 'Bắt đầu phục vụ khách hàng?')">
              ▶ BẮT ĐẦU PHỤC VỤ (IN PROGRESS)
            </button>
          `;
        } else if (apt.status === 'in_progress') {
          actionsContainer.innerHTML = `
            <button type="button" class="btn btn-primary" style="background-color: var(--color-success); border-color: var(--color-success);" onclick="LumiereStaff.promptTransition('${apt.appointmentCode}', 'completed', 'Xác nhận hoàn thành liệu trình?')">
              ✓ HOÀN THÀNH LIỆU TRÌNH (COMPLETED)
            </button>
          `;
        } else if (apt.status === 'completed') {
          actionsContainer.innerHTML = `
            <div style="color: var(--color-success); font-weight: 600;">
              ✓ Liệu trình đã hoàn thành xuất sắc.
            </div>
          `;
        } else {
          actionsContainer.innerHTML = `
            <div class="form-helper">
              Lịch hẹn đang ở trạng thái "${apt.statusLabel}". Kỹ thuật viên không có thao tác bổ sung.
            </div>
          `;
        }
      }
    }
  };

  // -------------------------------------------------------------------------
  // 5. STAFF SCHEDULE CONTROLLER (schedule.html)
  // -------------------------------------------------------------------------
  const ScheduleController = {
    currentView: 'week', // 'week' | 'day'

    init() {
      const container = document.getElementById('staff-schedule-root');
      if (!container) return;

      this.render();
      this.bindViewToggles();
    },

    bindViewToggles() {
      const btnWeek = document.getElementById('sched-btn-week');
      const btnDay = document.getElementById('sched-btn-day');

      btnWeek?.addEventListener('click', () => {
        this.currentView = 'week';
        btnWeek.classList.add('active');
        btnDay?.classList.remove('active');
        this.render();
      });

      btnDay?.addEventListener('click', () => {
        this.currentView = 'day';
        btnDay.classList.add('active');
        btnWeek?.classList.remove('active');
        this.render();
      });
    },

    render() {
      const weekViewContainer = document.getElementById('sched-week-view');
      const dayViewContainer = document.getElementById('sched-day-view');

      if (this.currentView === 'week') {
        if (weekViewContainer) weekViewContainer.style.display = 'grid';
        if (dayViewContainer) dayViewContainer.style.display = 'none';
        this.renderWeekly();
      } else {
        if (weekViewContainer) weekViewContainer.style.display = 'none';
        if (dayViewContainer) dayViewContainer.style.display = 'block';
        this.renderDaily();
      }
    },

    renderWeekly() {
      const container = document.getElementById('sched-week-view');
      if (!container) return;

      const schedule = window.LumiereStaffData.weeklySchedule || [];
      const appointments = StaffStore.getAppointments();

      container.innerHTML = schedule.map(col => {
        // Find appointments matching this date
        const dayApts = appointments.filter(a => a.rawDate === col.date);

        return `
          <div class="schedule-day-column ${col.isToday ? 'today' : ''} ${!col.isWorking ? 'day-off' : ''}">
            <div class="schedule-day-header">
              <div style="font-size: 13px; color: var(--color-text-muted);">${col.dayName}</div>
              <div style="font-size: 1.25rem; font-family: var(--font-serif); font-weight: 700; color: var(--color-primary-dark);">
                ${col.displayDate}
              </div>
              <div style="font-size: 11px; margin-top: 2px;">
                ${col.isWorking ? `<span style="color: var(--color-success); font-weight: 600;">Ca trực: ${col.shift}</span>` : `<span style="color: var(--color-text-light);">Nghỉ phép</span>`}
              </div>
            </div>

            <div class="schedule-day-events">
              ${!col.isWorking ? `
                <div style="text-align: center; padding: var(--space-xl) var(--space-xs); color: var(--color-text-light); font-size: 12px;">
                  Ngày nghỉ đã duyệt
                </div>
              ` : (dayApts.length === 0 ? `
                <div style="text-align: center; padding: var(--space-lg) var(--space-xs); color: var(--color-text-light); font-size: 12px;">
                  Trống lịch hẹn
                </div>
              ` : dayApts.map(apt => `
                <div class="schedule-event-pill ${apt.status === 'completed' ? 'completed' : ''}" onclick="window.location.href='appointment-detail.html?code=${apt.appointmentCode}'">
                  <div style="font-weight: 700; color: var(--color-primary-dark);">${apt.startTime} - ${apt.endTime}</div>
                  <div style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${Lumiere.escapeHtml(apt.customerName)}</div>
                  <div class="form-helper" style="font-size: 10.5px;">${Lumiere.escapeHtml(apt.services[0]?.name || '')}</div>
                </div>
              `).join(''))}
            </div>
          </div>
        `;
      }).join('');
    },

    renderDaily() {
      const container = document.getElementById('sched-day-timeline');
      if (!container) return;

      const todayApts = StaffStore.getTodayAppointments();

      container.innerHTML = `
        <div style="background-color: var(--color-surface); border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
          <div style="margin-bottom: var(--space-lg); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle); display: flex; justify-content: space-between; align-items: center;">
            <div>
              <h3 style="font-family: var(--font-serif); font-size: 1.35rem; color: var(--color-primary-dark); margin: 0;">Lịch Phục Vụ Hôm Nay (11/11/2026)</h3>
              <div class="form-helper">Ca Sáng 08:30 – 17:30 &bull; Phòng VIP 02</div>
            </div>
            <span class="badge badge-confirmed">3 ca phục vụ</span>
          </div>

          <div style="display: flex; flex-direction: column; gap: var(--space-md);">
            ${todayApts.map(apt => `
              <div style="display: flex; gap: var(--space-lg); align-items: center; padding: var(--space-md); background-color: var(--color-bg-primary); border-radius: var(--radius-md); border-left: 4px solid var(--color-primary-dark);">
                <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary-dark); font-family: monospace; min-width: 120px;">
                  ${apt.timeSlot}
                </div>
                <div style="flex: 1;">
                  <h4 style="font-size: 1.1rem; margin-bottom: 2px;">
                    <a href="appointment-detail.html?code=${apt.appointmentCode}" style="color: var(--color-primary-dark); text-decoration: underline;">
                      ${Lumiere.escapeHtml(apt.customerName)}
                    </a>
                  </h4>
                  <div class="form-helper">
                    Liệu trình: <strong>${Lumiere.escapeHtml(apt.services[0]?.name)}</strong> &bull; Phòng: ${apt.room}
                  </div>
                  ${apt.healthNotes ? `<div style="font-size: 12px; color: #8C6A30; margin-top: 4px;">⚠️ ${Lumiere.escapeHtml(apt.healthNotes)}</div>` : ''}
                </div>
                <div>
                  <span class="badge ${apt.statusClass}">${apt.statusLabel}</span>
                </div>
              </div>
            `).join('')}
          </div>
        </div>
      `;
    }
  };

  // -------------------------------------------------------------------------
  // 6. STAFF PROFILE CONTROLLER (profile.html)
  // -------------------------------------------------------------------------
  const ProfileController = {
    init() {
      const form = document.getElementById('staff-profile-form');
      if (!form) return;

      this.bindForms();
    },

    bindForms() {
      const profileForm = document.getElementById('staff-profile-form');
      if (profileForm) {
        profileForm.addEventListener('submit', (e) => {
          e.preventDefault();
          Lumiere.Toast.show('Cập nhật thông tin chuyên viên thành công!', 'success');
        });
      }

      const passwordForm = document.getElementById('staff-password-form');
      if (passwordForm) {
        passwordForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const p1 = document.getElementById('stf-pwd-new').value;
          const p2 = document.getElementById('stf-pwd-confirm').value;

          if (p1.length < 6) {
            Lumiere.Toast.show('Mật khẩu mới phải từ 6 ký tự!', 'warning');
            return;
          }
          if (p1 !== p2) {
            Lumiere.Toast.show('Mật khẩu xác nhận không khớp!', 'warning');
            return;
          }

          passwordForm.reset();
          Lumiere.Toast.show('Đổi mật khẩu tài khoản Kỹ thuật viên thành công!', 'success');
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 7. NOTIFICATIONS CONTROLLER
  // -------------------------------------------------------------------------
  const NotificationController = {
    init() {
      const trigger = document.getElementById('staff-notif-trigger');
      const dropdown = document.getElementById('staff-notif-dropdown');
      if (!trigger || !dropdown) return;

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('active');
      });

      document.addEventListener('click', (e) => {
        if (!e.target.closest('#staff-notif-dropdown') && !e.target.closest('#staff-notif-trigger')) {
          dropdown.classList.remove('active');
        }
      });

      this.render();
    },

    render() {
      const listContainer = document.getElementById('staff-notif-list');
      if (!listContainer) return;

      const notifs = window.LumiereStaffData.notifications || [];

      listContainer.innerHTML = notifs.map(n => `
        <div class="notification-item ${!n.isRead ? 'unread' : ''}" onclick="LumiereStaff.markNotificationRead(${n.id})">
          <div style="font-weight: 600; color: var(--color-primary-dark); margin-bottom: 2px;">
            ${!n.isRead ? '● ' : ''}${Lumiere.escapeHtml(n.title)}
          </div>
          <div style="color: var(--color-text-muted); font-size: 12.5px; line-height: 1.35;">${Lumiere.escapeHtml(n.message)}</div>
          <div style="font-size: 11px; color: var(--color-text-light); margin-top: 4px;">${n.time}</div>
        </div>
      `).join('');
    },

    markAllRead() {
      const notifs = window.LumiereStaffData.notifications || [];
      notifs.forEach(n => n.isRead = true);
      const badge = document.querySelector('.notification-badge');
      if (badge) badge.style.display = 'none';
      this.render();
      Lumiere.Toast.show('Đã đánh dấu tất cả thông báo là đã đọc', 'info');
    }
  };

  // -------------------------------------------------------------------------
  // 8. GENERAL STAFF NAVIGATION (Sidebar toggle, etc.)
  // -------------------------------------------------------------------------
  const NavigationController = {
    init() {
      const hamburger = document.getElementById('staff-sidebar-toggle');
      const sidebar = document.getElementById('staff-sidebar');
      if (hamburger && sidebar) {
        hamburger.addEventListener('click', () => {
          sidebar.classList.toggle('active');
        });
      }
    }
  };

  // -------------------------------------------------------------------------
  // 9. STATUS TRANSITION DIALOG TRIGGER
  // -------------------------------------------------------------------------
  let pendingTransition = null;

  function promptTransition(code, newStatus, message) {
    pendingTransition = { code, newStatus };

    const modal = document.getElementById('staff-status-modal');
    if (modal) {
      document.getElementById('staff-status-modal-msg').textContent = message;
      document.getElementById('staff-status-modal-code').textContent = code;
      Lumiere.Modal.open('staff-status-modal');
    } else {
      if (confirm(message)) {
        confirmTransition();
      }
    }
  }

  function confirmTransition() {
    if (!pendingTransition) return;
    const { code, newStatus } = pendingTransition;

    const success = StaffStore.updateStatus(code, newStatus);
    Lumiere.Modal.close('staff-status-modal');

    if (success) {
      const actionName = newStatus === 'in_progress' ? 'Bắt đầu liệu trình' : 'Hoàn thành liệu trình';
      Lumiere.Toast.show(`${actionName} cho lịch hẹn ${code} thành công!`, 'success');

      // Refresh whatever view is currently active
      DashboardController.init();
      AppointmentListController.render();
      AppointmentDetailController.init();
      ScheduleController.render();
    } else {
      Lumiere.Toast.show('Thao tác không hợp lệ hoặc bạn không có quyền cập nhật trạng thái này!', 'danger');
    }

    pendingTransition = null;
  }

  // -------------------------------------------------------------------------
  // DISPATCHER ON DOM LOAD
  // -------------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', () => {
    NavigationController.init();
    NotificationController.init();
    DashboardController.init();
    AppointmentListController.init();
    AppointmentDetailController.init();
    ScheduleController.init();
    ProfileController.init();
  });

  // Export
  window.LumiereStaff.Store = StaffStore;
  window.LumiereStaff.promptTransition = promptTransition;
  window.LumiereStaff.confirmTransition = confirmTransition;
  window.LumiereStaff.markNotificationRead = (id) => {
    const n = window.LumiereStaffData.notifications.find(x => x.id === id);
    if (n) n.isRead = true;
    NotificationController.render();
  };
  window.LumiereStaff.markAllNotificationsRead = () => NotificationController.markAllRead();
  window.LumiereStaff.AppointmentListController = AppointmentListController;

})();
