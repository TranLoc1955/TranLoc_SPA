<?php
// app/views/partials/customer/sidebar-avatar.php
$sessionAvatar = session_get('user_avatar');
$sessionName = (string) session_get('user_name', 'U');
?>
<?php if (!empty($sessionAvatar)): ?>
  <img
    src="<?= e(user_avatar_url($sessionAvatar)) ?>"
    alt="<?= e($sessionName) ?>"
    style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-accent-gold, #C4A470); display: inline-block; margin-bottom: 8px;"
  >
<?php else: ?>
  <div style="width: 64px; height: 64px; background: #F4EBE1; color: var(--color-primary-dark); font-size: 24px; font-weight: 700; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 8px;">
    <?= mb_substr($sessionName, 0, 1) ?>
  </div>
<?php endif; ?>
