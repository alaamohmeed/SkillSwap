/**
 * SkillSwap — Modern JavaScript Utilities & UI Controllers
 */

document.addEventListener('DOMContentLoaded', () => {
  // Mobile & Tablet Slidebar Controller
  const sidebarToggle = document.getElementById('mobileSidebarToggle');
  const sidebar = document.querySelector('.app-sidebar');
  const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
  let sidebarOverlay = document.getElementById('sidebarOverlay');

  if (!sidebarOverlay && sidebar) {
    sidebarOverlay = document.createElement('div');
    sidebarOverlay.className = 'sidebar-overlay';
    sidebarOverlay.id = 'sidebarOverlay';
    document.body.appendChild(sidebarOverlay);
  }

  function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('open');
    if (sidebarOverlay) sidebarOverlay.classList.add('active');
    document.body.classList.add('sidebar-open');
  }

  function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('open');
    if (sidebarOverlay) sidebarOverlay.classList.remove('active');
    document.body.classList.remove('sidebar-open');
  }

  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      if (sidebar.classList.contains('open')) {
        closeSidebar();
      } else {
        openSidebar();
      }
    });
  }

  if (sidebarCloseBtn) {
    sidebarCloseBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      closeSidebar();
    });
  }

  if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', () => {
      closeSidebar();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
      closeSidebar();
    }
  });

  // Close sidebar on clicking a nav link in mobile/tablet mode
  if (sidebar) {
    sidebar.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 1024) {
          closeSidebar();
        }
      });
    });
  }

  // Language Dropdown Controller (Picture 2 Model)
  function setupLangPicker(btnId, wrapperId) {
    const btn = document.getElementById(btnId);
    const wrapper = document.getElementById(wrapperId);
    if (!btn || !wrapper) return;

    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = wrapper.classList.contains('open');
      document.querySelectorAll('.lang-picker-wrapper.open').forEach(el => {
        if (el !== wrapper) el.classList.remove('open');
      });
      wrapper.classList.toggle('open', !isOpen);
      btn.setAttribute('aria-expanded', !isOpen);
    });
  }

  setupLangPicker('publicLangBtn', 'publicLangPicker');
  setupLangPicker('sidebarLangBtn', 'sidebarLangPicker');

  // Custom Select Dropdown Controller (Matches Language Switcher Model)
  function initCustomSelects() {
    document.querySelectorAll('select.custom-dropdown-select').forEach(nativeSelect => {
      if (nativeSelect.nextElementSibling && nativeSelect.nextElementSibling.classList.contains('custom-select-wrapper')) {
        return;
      }

      nativeSelect.style.position = 'absolute';
      nativeSelect.style.opacity = '0';
      nativeSelect.style.pointerEvents = 'none';
      nativeSelect.style.width = '0';
      nativeSelect.style.height = '0';
      nativeSelect.tabIndex = -1;

      const wrapper = document.createElement('div');
      wrapper.className = 'custom-select-wrapper';

      const trigger = document.createElement('button');
      trigger.type = 'button';
      trigger.className = 'custom-select-trigger';
      trigger.setAttribute('aria-haspopup', 'listbox');
      trigger.setAttribute('aria-expanded', 'false');

      const selectedSpan = document.createElement('span');
      selectedSpan.className = 'selected-text';

      const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      chevron.setAttribute('class', 'custom-select-chevron');
      chevron.setAttribute('viewBox', '0 0 20 20');
      chevron.setAttribute('fill', 'none');
      chevron.setAttribute('stroke', 'currentColor');
      chevron.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8l4 4 4-4"/>';

      trigger.appendChild(selectedSpan);
      trigger.appendChild(chevron);

      const menu = document.createElement('div');
      menu.className = 'custom-select-menu';
      menu.setAttribute('role', 'listbox');

      function refreshOptions() {
        menu.innerHTML = '';
        const options = Array.from(nativeSelect.options);
        const selectedOption = nativeSelect.options[nativeSelect.selectedIndex] || options[0];
        selectedSpan.textContent = selectedOption ? selectedOption.text : '--';

        options.forEach(opt => {
          if (opt.disabled) return;
          const optDiv = document.createElement('div');
          optDiv.className = 'custom-select-option' + (opt.selected ? ' selected' : '');
          optDiv.setAttribute('role', 'option');
          optDiv.setAttribute('data-value', opt.value);

          // Split "Skill Name (Category)" into clean title and tag badge
          const match = opt.text.match(/^(.+?)\s*\((.+?)\)$/);
          if (match && opt.value !== '') {
            const titleSpan = document.createElement('span');
            titleSpan.className = 'option-title';
            titleSpan.textContent = match[1].trim();

            const tagSpan = document.createElement('span');
            tagSpan.className = 'option-tag';
            tagSpan.textContent = match[2].trim();

            optDiv.appendChild(titleSpan);
            optDiv.appendChild(tagSpan);
          } else {
            const titleSpan = document.createElement('span');
            titleSpan.className = 'option-title' + (opt.getAttribute('dir') === 'rtl' ? ' is-rtl' : '');
            titleSpan.textContent = opt.text;
            optDiv.appendChild(titleSpan);
          }

          optDiv.addEventListener('click', (e) => {
            e.stopPropagation();
            nativeSelect.value = opt.value;
            nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));
            selectedSpan.textContent = opt.text;
            menu.querySelectorAll('.custom-select-option').forEach(el => el.classList.remove('selected'));
            optDiv.classList.add('selected');
            wrapper.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
          });

          menu.appendChild(optDiv);
        });
      }

      refreshOptions();

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = wrapper.classList.contains('open');
        document.querySelectorAll('.custom-select-wrapper.open').forEach(el => {
          if (el !== wrapper) el.classList.remove('open');
        });
        document.querySelectorAll('.lang-picker-wrapper.open').forEach(el => el.classList.remove('open'));

        if (!isOpen) {
          // If this is the skill select inside a row that contains a level group, span across both Skill + Level!
          const row = wrapper.closest('.skill-add-form-row');
          if (row && nativeSelect.classList.contains('skill-select-field')) {
            const levelGroup = row.querySelector('.skill-level-group');
            if (levelGroup && window.innerWidth > 768) {
              const wrapperRect = wrapper.getBoundingClientRect();
              const levelRect = levelGroup.getBoundingClientRect();
              const isRtl = document.documentElement.dir === 'rtl' || document.body.dir === 'rtl';

              let spanWidth;
              if (isRtl) {
                // In RTL: Skill input is on the right, Level input is on the left
                spanWidth = (wrapperRect.right - levelRect.left);
              } else {
                // In LTR: Skill input is on the left, Level input is on the right
                spanWidth = (levelRect.right - wrapperRect.left);
              }

              if (spanWidth && spanWidth > wrapper.offsetWidth) {
                menu.style.width = Math.round(spanWidth) + 'px';
                menu.style.minWidth = Math.round(spanWidth) + 'px';
              }
            } else {
              menu.style.width = '100%';
              menu.style.minWidth = '100%';
            }
          } else {
            // For Level select and other selects, keep exact width of its own input
            menu.style.width = '100%';
            menu.style.minWidth = '100%';
          }
        }

        wrapper.classList.toggle('open', !isOpen);
        trigger.setAttribute('aria-expanded', !isOpen);
      });

      wrapper.appendChild(trigger);
      wrapper.appendChild(menu);
      nativeSelect.parentNode.insertBefore(wrapper, nativeSelect.nextSibling);

      nativeSelect.addEventListener('change', () => {
        const sel = nativeSelect.options[nativeSelect.selectedIndex];
        if (sel) {
          selectedSpan.textContent = sel.text;
          menu.querySelectorAll('.custom-select-option').forEach(el => {
            el.classList.toggle('selected', el.getAttribute('data-value') === sel.value);
          });
        }
      });
    });
  }

  initCustomSelects();

  // Close dropdowns on outside click or Escape
  document.addEventListener('click', (e) => {
    document.querySelectorAll('.lang-picker-wrapper.open').forEach(wrapper => {
      if (!wrapper.contains(e.target)) {
        wrapper.classList.remove('open');
        const btn = wrapper.querySelector('.lang-picker-btn');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    });

    document.querySelectorAll('.custom-select-wrapper.open').forEach(wrapper => {
      if (!wrapper.contains(e.target)) {
        wrapper.classList.remove('open');
        const trigger = wrapper.querySelector('.custom-select-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      }
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.custom-select-wrapper.open').forEach(wrapper => {
        wrapper.classList.remove('open');
        const trigger = wrapper.querySelector('.custom-select-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      });
    }
  });

  // Auto-dismiss flash messages after 6 seconds
  const flashAlerts = document.querySelectorAll('.flash-alert');
  flashAlerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateX(50px)';
      setTimeout(() => alert.remove(), 500);
    }, 6000);
  });

  // Modal Backdrop click to close
  document.querySelectorAll('.modal-backdrop').forEach(modal => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        closeModal(modal.id);
      }
    });
  });
});

/**
 * Modal Management
 */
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

/**
 * Demo Login Helper
 */
function fillDemo(role) {
  const emailInput = document.getElementById('email');
  const passwordInput = document.getElementById('password');
  
  if (role === 'admin') {
    if (emailInput) emailInput.value = 'admin@skillswap.edu';
    if (passwordInput) passwordInput.value = 'password123';
  } else if (role === 'student_alex') {
    if (emailInput) emailInput.value = 'alex.rivera@campus.edu';
    if (passwordInput) passwordInput.value = 'password123';
  } else if (role === 'student_elena') {
    if (emailInput) emailInput.value = 'elena.r@tech.edu';
    if (passwordInput) passwordInput.value = 'password123';
  }
  
  // Visual pulse
  if (emailInput) emailInput.focus();
}

/**
 * Tab Switching Controller
 */
function switchTab(evt, tabId) {
  const tabGroup = evt.currentTarget.closest('.tabs-container');
  if (!tabGroup) return;

  // Deactivate all tab buttons in this container
  tabGroup.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  // Hide all tab panes
  tabGroup.querySelectorAll('.tab-pane').forEach(pane => pane.style.display = 'none');

  // Activate clicked tab
  evt.currentTarget.classList.add('active');
  const targetPane = tabGroup.querySelector('#' + tabId);
  if (targetPane) {
    targetPane.style.display = 'block';
  }
}

/**
 * Swap Request Modal Setup
 */
function openSwapModal(receiverId, receiverName, offeredSkillsJson, wantedSkillsJson) {
  const modal = document.getElementById('swapRequestModal');
  if (!modal) return;

  document.getElementById('modalReceiverId').value = receiverId;
  document.getElementById('modalReceiverName').textContent = receiverName;

  const offeredSelect = document.getElementById('modalOfferedSkill');
  const wantedSelect = document.getElementById('modalWantedSkill');

  // Populate options
  if (offeredSelect) {
    offeredSelect.innerHTML = '<option value="">-- Select skill you will teach --</option>';
    const offered = typeof offeredSkillsJson === 'string' ? JSON.parse(offeredSkillsJson) : offeredSkillsJson;
    offered.forEach(s => {
      const opt = document.createElement('option');
      opt.value = s.id;
      opt.textContent = `${s.name} (${s.level || 'Teaching'})`;
      offeredSelect.appendChild(opt);
    });
  }

  if (wantedSelect) {
    wantedSelect.innerHTML = '<option value="">-- Select skill you want to learn --</option>';
    const wanted = typeof wantedSkillsJson === 'string' ? JSON.parse(wantedSkillsJson) : wantedSkillsJson;
    wanted.forEach(s => {
      const opt = document.createElement('option');
      opt.value = s.id;
      opt.textContent = s.name;
      wantedSelect.appendChild(opt);
    });
  }

  openModal('swapRequestModal');
}

/**
 * Session Scheduler Modal Setup
 */
function openSessionModal(swapId, partnerName) {
  const modal = document.getElementById('sessionModal');
  if (!modal) return;

  document.getElementById('sessionSwapId').value = swapId;
  document.getElementById('sessionPartnerName').textContent = partnerName;
  
  // Set default date to tomorrow
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  const dateInput = document.getElementById('sessionDate');
  if (dateInput) {
    dateInput.value = tomorrow.toISOString().split('T')[0];
  }

  openModal('sessionModal');
}

/**
 * Rating Modal Setup & Interactive Star Controller
 */
let currentSelectedRating = 5;

function openRatingModal(swapId, partnerId, partnerName) {
  const modal = document.getElementById('ratingModal');
  if (!modal) return;

  document.getElementById('ratingSwapId').value = swapId;
  document.getElementById('ratingPartnerId').value = partnerId;
  document.getElementById('ratingPartnerName').textContent = partnerName;

  // Reset stars to default 5
  setStarRating(5);

  openModal('ratingModal');
}

function setStarRating(stars) {
  currentSelectedRating = parseInt(stars, 10) || 5;
  const ratingInput = document.getElementById('ratingValue');
  if (ratingInput) ratingInput.value = currentSelectedRating;

  updateStarDisplay(currentSelectedRating);
}

function previewStarRating(stars) {
  updateStarDisplay(stars);
}

function resetStarPreview() {
  updateStarDisplay(currentSelectedRating);
}

function updateStarDisplay(stars) {
  const starBtns = document.querySelectorAll('.star-picker-btn');
  starBtns.forEach((btn, idx) => {
    const starNum = idx + 1;
    if (starNum <= stars) {
      btn.classList.add('active');
      btn.style.color = '#F59E0B';
    } else {
      btn.classList.remove('active');
      btn.style.color = '#CBD5E1';
    }
  });

  const ratingLabel = document.getElementById('ratingLabel');
  if (ratingLabel) {
    const labelsEn = {
      1: '1 / 5 ★ (Poor)',
      2: '2 / 5 ★ (Fair)',
      3: '3 / 5 ★ (Good)',
      4: '4 / 5 ★ (Very Good)',
      5: '5 / 5 ★ (Excellent)'
    };
    const labelsAr = {
      1: '١ / ٥ ★ (ضعيف)',
      2: '٢ / ٥ ★ (مقبول)',
      3: '٣ / ٥ ★ (جيد)',
      4: '٤ / ٥ ★ (جيد جداً)',
      5: '٥ / ٥ ★ (ممتاز)'
    };
    const isRtl = document.documentElement.getAttribute('dir') === 'rtl';
    const text = isRtl ? (labelsAr[stars] || stars + ' / ٥ ★') : (labelsEn[stars] || stars + ' / 5 ★');
    ratingLabel.textContent = text;
  }
}
