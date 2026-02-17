<?php // Vista: Perfil de usuario ?>
<div class="container section">
  <!-- Encabezado -->
  <div style="margin-bottom:32px;">
    <h1 style="font-family:var(--font-serif);font-size:2rem;margin-bottom:6px;">Mi Perfil</h1>
    <p style="color:var(--gray);font-size:14px;">Gestiona tu información y preferencias</p>
  </div>

  <div style="display:grid;grid-template-columns:1fr 2fr;gap:40px;align-items:start;">
    
    <!-- ══ INFORMACIÓN PERSONAL ═════════════════ -->
    <div>
      <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
        <h2 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:20px;">Información Personal</h2>
        
        <form method="POST" action="/mi-perfil">
          <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
          
          <div class="form-group">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="name" class="form-control" 
                   value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" 
                   value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly
                   style="background:var(--cream);cursor:not-allowed;">
            <small style="color:var(--gray);font-size:12px;">El email no se puede cambiar</small>
          </div>

          <div class="form-group">
            <label class="form-label">Teléfono</label>
            <input type="tel" name="phone" class="form-control" 
                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                   placeholder="Celular de contacto">
          </div>

          <div class="form-group">
            <label class="form-label">Dirección</label>
            <textarea name="address" class="form-control" rows="3" 
                      placeholder="Dirección de envío"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Ciudad</label>
            <input type="text" name="city" class="form-control" 
                   value="<?= htmlspecialchars($user['city'] ?? '') ?>"
                   placeholder="Ciudad de residencia">
          </div>

          <button type="submit" class="btn btn-primary btn-block">Actualizar Perfil</button>
        </form>
      </div>
    </div>

    <!-- ══ ACTIVIDAD RECIENTE ═════════════════ -->
    <div>
      <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);margin-bottom:24px;">
        <h2 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:20px;">Pedidos Recientes</h2>
        
        <?php if (!empty($recent_orders)): ?>
          <div style="display:flex;flex-direction:column;gap:16px;">
            <?php foreach ($recent_orders as $order): ?>
            <div style="border:1px solid #e5e5e5;border-radius:8px;padding:16px;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                <div>
                  <strong>Pedido #<?= str_pad((string)$order['id'], 6, '0', STR_PAD_LEFT) ?></strong>
                  <span style="color:var(--gray);font-size:14px;margin-left:8px;"><?= date('d/m/Y', strtotime($order['created_at'])) ?></span>
                </div>
                <span class="badge badge-<?= $order['status'] ?>">
                  <?= ucfirst($order['status']) ?>
                </span>
              </div>
              <div style="font-size:14px;color:var(--gray);">
                Total: <strong style="color:var(--bark);">$<?= number_format((float)$order['total'], 0, ',', '.') ?></strong>
              </div>
              <a href="/mis-pedidos/<?= $order['id'] ?>" class="btn btn-outline btn-sm" style="margin-top:8px;">Ver detalles</a>
            </div>
            <?php endforeach; ?>
          </div>
          <a href="/mis-pedidos" class="btn btn-secondary btn-block" style="margin-top:16px;">Ver todos mis pedidos</a>
        <?php else: ?>
          <div style="text-align:center;padding:40px 20px;color:var(--gray);">
            <div style="font-size:48px;margin-bottom:16px;">📦</div>
            <p>Aún no tienes pedidos</p>
            <a href="/productos" class="btn btn-primary" style="margin-top:12px;">Ir al catálogo</a>
          </div>
        <?php endif; ?>
      </div>

      <!-- Enlaces rápidos -->
      <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
        <h3 style="font-family:var(--font-serif);font-size:1.1rem;margin-bottom:16px;">Accesos Rápidos</h3>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <a href="/mis-pedidos" class="btn btn-outline" style="text-align:left;">📋 Mis Pedidos</a>
          <a href="/mis-favoritos" class="btn btn-outline" style="text-align:left;">❤️ Mis Favoritos</a>
          <a href="/carrito" class="btn btn-outline" style="text-align:left;">🛒 Mi Carrito</a>
          <a href="/logout" class="btn btn-outline" style="text-align:left;">🚪 Cerrar Sesión</a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.badge-pending { background: #fff3cd; color: #856404; }
.badge-paid { background: #d1ecf1; color: #0c5460; }
.badge-preparing { background: #d4edda; color: #155724; }
.badge-shipped { background: #cce5ff; color: #004085; }
.badge-delivered { background: #d4edda; color: #155724; }
.badge-cancelled { background: #f8d7da; color: #721c24; }
</style>
