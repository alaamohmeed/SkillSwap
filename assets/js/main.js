/**
 * SkillSwap — Modern JavaScript Utilities & UI Controllers
 */

document.addEventListener('DOMContentLoaded', () => {
  // Mobile sidebar toggle
  const sidebarToggle = document.getElementById('mobileSidebarToggle');
  const sidebar = document.querySelector('.app-sidebar');
  
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
      if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== sidebarToggle) {
        sidebar.classList.remove('open');
      }
    });
  }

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
 * Rating Modal Setup
 */
function openRatingModal(swapId, partnerId, partnerName) {
  const modal = document.getElementById('ratingModal');
  if (!modal) return;

  document.getElementById('ratingSwapId').value = swapId;
  document.getElementById('ratingPartnerId').value = partnerId;
  document.getElementById('ratingPartnerName').textContent = partnerName;

  // Reset stars
  setStarRating(5);

  openModal('ratingModal');
}

function setStarRating(stars) {
  const ratingInput = document.getElementById('ratingValue');
  if (ratingInput) ratingInput.value = stars;

  const starBtns = document.querySelectorAll('.star-picker-btn');
  starBtns.forEach((btn, idx) => {
    if (idx < stars) {
      btn.classList.add('active');
    } else {
      btn.classList.remove('active');
    }
  });
}
