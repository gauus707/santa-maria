<?php // Vista: Login ?>
<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:40px 24px;">
  <div style="background:white;border-radius:var(--radius);padding:40px;width:100%;max-width:420px;box-shadow:0 4px 24px var(--shadow);">

    <div style="text-align:center;margin-bottom:32px;">
      <div style="font-size:48px;margin-bottom:10px;">🌿</div>
      <h1 style="font-family:var(--font-serif);font-size:1.6rem;">Bienvenido/a de vuelta</h1>
      <p style="color:var(--gray);font-size:14px;margin-top:6px;">Ingresa a tu cuenta de Santa Maria</p>
    </div>

    <form method="POST" action="/login">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

      <div class="form-group">
        <label class="form-label" for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="tu@email.com" required autofocus
               value="<?= htmlspecialchars($_SESSION['form_old']['email'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Contraseña</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Tu contraseña" required minlength="8">
        <a href="/recuperar-clave" style="font-size:12px;color:var(--green-mid);float:right;margin-top:4px;">¿Olvidaste tu contraseña?</a>
      </div>

      <div style="clear:both;"></div>

      <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;padding:13px;">
        Iniciar Sesión
      </button>
    </form>

    <p style="text-align:center;margin-top:24px;font-size:14px;color:var(--gray);">
      ¿No tienes cuenta?
      <a href="/registro" style="color:var(--green-dark);font-weight:700;">Regístrate gratis</a>
    </p>
  </div>
</div>
