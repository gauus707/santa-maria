<?php
$old    = $_SESSION['form_old'] ?? [];
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_old'], $_SESSION['form_errors']);
?>
<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:40px 24px;">
  <div style="background:white;border-radius:var(--radius);padding:40px;width:100%;max-width:460px;box-shadow:0 4px 24px var(--shadow);">

    <div style="text-align:center;margin-bottom:28px;">
      <div style="font-size:48px;margin-bottom:10px;">🌱</div>
      <h1 style="font-family:var(--font-serif);font-size:1.6rem;">Crea tu cuenta</h1>
      <p style="color:var(--gray);font-size:14px;margin-top:6px;">Únete a la comunidad herbal Santa Maria</p>
    </div>

    <form method="POST" action="/registro">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

      <div class="form-group">
        <label class="form-label" for="name">Nombre completo *</label>
        <input type="text" id="name" name="name" class="form-control"
               placeholder="Tu nombre" required
               value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        <?php if (!empty($errors['name'])): ?>
          <div class="form-error"><?= htmlspecialchars($errors['name'][0]) ?></div>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Correo electrónico *</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="tu@email.com" required
               value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        <?php if (!empty($errors['email'])): ?>
          <div class="form-error"><?= htmlspecialchars($errors['email'][0]) ?></div>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="phone">Teléfono (opcional)</label>
        <input type="tel" id="phone" name="phone" class="form-control"
               placeholder="3XX XXX XXXX"
               value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Contraseña *</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Mínimo 8 caracteres, 1 mayúscula y 1 número" required minlength="8">
        <?php if (!empty($errors['password'])): ?>
          <div class="form-error"><?= htmlspecialchars($errors['password'][0]) ?></div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary btn-block" style="padding:13px;">
        Crear mi cuenta gratis
      </button>

      <p style="font-size:11px;color:var(--gray);text-align:center;margin-top:12px;">
        Al registrarte aceptas nuestros <a href="/terminos" style="color:var(--green-mid);">Términos de Uso</a>
        y <a href="/privacidad" style="color:var(--green-mid);">Política de Privacidad</a>.
      </p>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--gray);">
      ¿Ya tienes cuenta? <a href="/login" style="color:var(--green-dark);font-weight:700;">Inicia sesión</a>
    </p>
  </div>
</div>
