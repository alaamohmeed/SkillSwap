<?php
/**
 * SkillSwap — Global Footer & Modals Template with Bilingual Support
 */
$is_ar = (get_current_lang() === 'ar');
?>

<?php if (is_student()): ?>
<!-- Swap Request Modal -->
<div class="modal-backdrop" id="swapRequestModal">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 class="modal-title"><?= $is_ar ? 'تقديم اقتراح تبادل مهارات' : 'Propose a Skill Swap' ?></h3>
      <button class="flash-close" onclick="closeModal('swapRequestModal')">&times;</button>
    </div>
    <form action="<?= base_url('api/send_request.php') ?>" method="POST">
      <div class="modal-body">
        <input type="hidden" name="receiver_id" id="modalReceiverId" value="">
        
        <p style="font-size: 0.95rem; color: var(--color-ink-muted); margin-bottom: 20px;">
          <?= $is_ar ? 'أنت تقدم عرض تبادل مع الزميل:' : 'You are proposing an exchange with:' ?> <strong id="modalReceiverName" style="color: var(--color-ink);"></strong>
        </p>

        <div class="form-group">
          <label class="form-label" style="color: var(--color-teal); font-weight: 700;">
            <?= $is_ar ? '١. ما هي المهارة التي ستقوم بتعليمها؟' : '1. What skill will YOU teach?' ?>
          </label>
          <select name="offered_skill_id" id="modalOfferedSkill" class="form-control form-select" required>
            <!-- Injected dynamically via JS -->
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" style="color: var(--color-amber); font-weight: 700;">
            <?= $is_ar ? '٢. ما هي المهارة التي ترغب بتعلّمها منه؟' : '2. What skill do you want THEM to teach you?' ?>
          </label>
          <select name="wanted_skill_id" id="modalWantedSkill" class="form-control form-select" required>
            <!-- Injected dynamically via JS -->
          </select>
        </div>

        <div class="form-group">
          <label class="form-label"><?= $is_ar ? 'رسالة تعريفية / ملاحظات (اختياري)' : 'Message / Introduction (Optional)' ?></label>
          <textarea name="message" rows="3" class="form-control" placeholder="<?= $is_ar ? 'مرحباً! اطلعت على ملفك وأود تبادل المهارات معك...' : 'Hi! I saw your profile and would love to exchange skills...' ?>"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('swapRequestModal')"><?= __('btn_cancel') ?></button>
        <button type="submit" class="btn btn-primary"><?= $is_ar ? 'إرسال طلب التبادل &larr;' : 'Send Swap Request &rarr;' ?></button>
      </div>
    </form>
  </div>
</div>

<!-- Session Scheduler Modal -->
<div class="modal-backdrop" id="sessionModal">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 class="modal-title"><?= $is_ar ? 'جدولة جلسة تعليمية' : 'Schedule Learning Session' ?></h3>
      <button class="flash-close" onclick="closeModal('sessionModal')">&times;</button>
    </div>
    <form action="<?= base_url('student/sessions.php') ?>" method="POST">
      <input type="hidden" name="action" value="create_session">
      <input type="hidden" name="swap_id" id="sessionSwapId" value="">
      <div class="modal-body">
        <p style="font-size: 0.95rem; color: var(--color-ink-muted); margin-bottom: 16px;">
          <?= $is_ar ? 'تحديد موعد للتعلم مع الزميل:' : 'Set up a time to connect and learn with:' ?> <strong id="sessionPartnerName" style="color: var(--color-ink);"></strong>
        </p>

        <div class="grid-2-cols-responsive">
          <div class="form-group">
            <label class="form-label"><?= $is_ar ? 'تاريخ الجلسة' : 'Session Date' ?></label>
            <input type="date" name="session_date" id="sessionDate" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= $is_ar ? 'الوقت' : 'Time' ?></label>
            <input type="time" name="session_time" class="form-control" value="15:00" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label"><?= $is_ar ? 'المكان أو رابط الاجتماع' : 'Location or Meeting Link' ?></label>
          <input type="text" name="location_or_link" class="form-control" placeholder="<?= $is_ar ? 'مثال: مكتبة الجامعة الطابق الثاني أو رابط Google Meet' : 'e.g. University Library or Google Meet link' ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label"><?= $is_ar ? 'ملاحظات / المحاور' : 'Notes / Agenda' ?></label>
          <textarea name="notes" rows="2" class="form-control" placeholder="<?= $is_ar ? 'المواضيع المراد تغطيتها خلال هذه الجلسة...' : 'Topics to cover in this session...' ?>"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('sessionModal')"><?= __('btn_cancel') ?></button>
        <button type="submit" class="btn btn-teal"><?= $is_ar ? 'تأكيد الموعد' : 'Confirm Schedule' ?></button>
      </div>
    </form>
  </div>
</div>

<!-- Rating Modal -->
<div class="modal-backdrop" id="ratingModal">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 class="modal-title"><?= $is_ar ? 'تقييم تجربة التبادل' : 'Rate Skill Exchange' ?></h3>
      <button class="flash-close" onclick="closeModal('ratingModal')">&times;</button>
    </div>
    <form action="<?= base_url('student/ratings.php') ?>" method="POST">
      <input type="hidden" name="action" value="submit_rating">
      <input type="hidden" name="swap_id" id="ratingSwapId" value="">
      <input type="hidden" name="rated_user_id" id="ratingPartnerId" value="">
      <input type="hidden" name="rating" id="ratingValue" value="5">

      <div class="modal-body" style="text-align: center;">
        <p style="font-size: 0.95rem; color: var(--color-ink-muted); margin-bottom: 20px;">
          <?= $is_ar ? 'كيف كانت تجربة التعلم مع الزميل:' : 'How was your learning experience with:' ?> <strong id="ratingPartnerName" style="color: var(--color-ink);"></strong>
        </p>

        <div class="star-picker-group" id="starPickerGroup" dir="ltr" style="display: inline-flex; justify-content: center; gap: 8px; margin-bottom: 6px;">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <button type="button" class="star-picker-btn active" data-star="<?= $i ?>" onclick="setStarRating(<?= $i ?>)" onmouseenter="previewStarRating(<?= $i ?>)" onmouseleave="resetStarPreview()">
              ★
            </button>
          <?php endfor; ?>
        </div>
        <div id="ratingLabel" style="font-size: 0.95rem; font-weight: 700; color: #F59E0B; margin-bottom: 18px; font-family: var(--font-mono);">
          5 / 5 ★
        </div>

        <div class="form-group" style="text-align: <?= $is_ar ? 'right' : 'left' ?>;">
          <label class="form-label"><?= $is_ar ? 'رأيك وملاحظاتك' : 'Your Review & Feedback' ?></label>
          <textarea name="comment" rows="3" class="form-control" placeholder="<?= $is_ar ? 'اكتب تقييماً مختصراً حول أسلوب الشرح والتعاون...' : 'Write a short testimonial about their teaching or collaboration...' ?>" required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('ratingModal')"><?= __('btn_cancel') ?></button>
        <button type="submit" class="btn btn-amber"><?= $is_ar ? 'إرسال التقييم' : 'Submit Review' ?></button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Core JavaScript -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>

</body>
</html>
