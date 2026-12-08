<?php
// app/views/partials/customer/sidebar-avatar.php
$sessionAvatar = session_get('user_avatar');
$sessionName = (string) session_get('user_name', 'U');
?>
<img
  src="<?= e(user_avatar_url($sessionAvatar, session_get('user_role', 'customer'))) ?>"
  alt="<?= e($sessionName) ?>"
  style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid <?= !empty($sessionAvatar) ? 'var(--color-accent-gold, #C4A470)' : '#D0D5DD' ?>; display: inline-block; margin-bottom: 8px; background: #E4E6EB;"
>
