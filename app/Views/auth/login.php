<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body style="max-width:480px;margin:3rem auto;font-family:system-ui">
  <h2>Login</h2>

  <!-- Tampilkan pesan error sekali (flashdata) -->
  <?php if (session()->getFlashdata('err')): ?>
    <div style="background:#fee;border:1px solid #f99;padding:.75rem;margin:.5rem 0">
      <?= esc(session()->getFlashdata('err')) ?>
    </div>
  <?php endif; ?>

  <!-- Form Login -->
  <form method="post" action="/login">
    <div style="margin:.5rem 0">
      <label>Email</label><br>
      <input type="text" name="email" required style="width:100%;padding:.5rem">
    </div>

    <div style="margin:.5rem 0">
      <label>Password</label><br>
      <input type="password" name="password" required style="width:100%;padding:.5rem">
    </div>

    <button type="submit" style="padding:.5rem 1rem">Login</button>
  </form>
</body>
</html>
