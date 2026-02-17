<?php // Vista: Carrito de compras ?>
<div class="container section">
  <h1 style="font-family:var(--font-serif);font-size:2rem;margin-bottom:32px;">🛒 Mi Carrito</h1>

  <?php if (empty($summary['items'])): ?>
    <div style="text-align:center;padding:80px 24px;color:var(--gray);">
      <div style="font-size:64px;margin-bottom:20px;">🛒</div>
      <h2 style="font-family:var(--font-serif);margin-bottom:10px;">Tu carrito está vacío</h2>
      <p style="margin-bottom:24px;">Explora nuestro catálogo y agrega productos naturales.</p>
      <a href="/productos" class="btn btn-primary">Ver Catálogo →</a>
    </div>

  <?php else: ?>
    <div style="display:grid;grid-template-columns:1fr 340px;gap:32px;align-items:start;">

      <!-- ══ LISTA DE ÍTEMS ═══════════════════ -->
      <div>
        <?php foreach ($summary['items'] as $item): ?>
        <div style="background:white;border-radius:var(--radius);padding:20px;margin-bottom:16px;box-shadow:0 2px 8px var(--shadow);display:flex;gap:16px;align-items:center;">
          <img src="<?= htmlspecialchars($item['image_url'] ?? '/assets/img/product-placeholder.jpg') ?>"
               alt="<?= htmlspecialchars($item['name']) ?>"
               style="width:90px;height:90px;object-fit:cover;border-radius:8px;flex-shrink:0;">

          <div style="flex:1;min-width:0;">
            <h3 style="font-family:var(--font-serif);font-size:1rem;margin-bottom:4px;">
              <a href="/productos/<?= htmlspecialchars($item['slug'] ?? '') ?>"
                 style="color:var(--bark);text-decoration:none;"><?= htmlspecialchars($item['name']) ?></a>
            </h3>
            <div style="font-size:13px;color:var(--gray);margin-bottom:10px;">
              Precio unitario: $<?= number_format($item['price'], 0, ',', '.') ?>
            </div>

            <!-- Actualizar cantidad -->
            <form method="POST" action="/carrito/actualizar" style="display:flex;align-items:center;gap:10px;">
              <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
              <input type="hidden" name="item_id"     value="<?= (int) $item['id'] ?>">
              <div style="display:flex;align-items:center;border:2px solid var(--green-light);border-radius:8px;overflow:hidden;">
                <button type="button" onclick="adjustQty(this,-1)"
                        style="background:none;border:none;padding:6px 12px;cursor:pointer;font-size:16px;color:var(--green-dark);">−</button>
                <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>"
                       min="1" max="99" data-price="<?= (float) $item['price'] ?>"
                       style="width:50px;text-align:center;border:none;font-family:var(--font-sans);font-size:14px;font-weight:700;outline:none;">
                <button type="button" onclick="adjustQty(this,1)"
                        style="background:none;border:none;padding:6px 12px;cursor:pointer;font-size:16px;color:var(--green-dark);">+</button>
              </div>
              <button type="submit" class="btn btn-outline btn-sm">Actualizar</button>
            </form>
          </div>

          <div style="text-align:right;flex-shrink:0;">
            <div style="font-family:var(--font-serif);font-size:1.2rem;font-weight:700;color:var(--green-dark);margin-bottom:8px;">
              $<?= number_format($item['subtotal'], 0, ',', '.') ?>
            </div>
            <form method="POST" action="/carrito/eliminar">
              <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
              <input type="hidden" name="item_id"     value="<?= (int) $item['id'] ?>">
              <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--gray);font-size:12px;text-decoration:underline;">
                Eliminar
              </button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>

        <form method="POST" action="/carrito/vaciar" style="text-align:right;margin-top:8px;">
          <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
          <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--gray);font-size:13px;text-decoration:underline;"
                  onclick="return confirm('¿Vaciar el carrito?')">
            Vaciar carrito
          </button>
        </form>
      </div>

      <!-- ══ RESUMEN DEL PEDIDO ══════════════ -->
      <div style="background:white;border-radius:var(--radius);padding:28px;box-shadow:0 2px 8px var(--shadow);position:sticky;top:90px;">
        <h2 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:20px;">Resumen del pedido</h2>

        <div style="border-bottom:1px solid var(--green-light);padding-bottom:16px;margin-bottom:16px;">
          <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:10px;">
            <span style="color:var(--gray);">Subtotal (<?= $summary['count'] ?> producto<?= $summary['count'] !== 1 ? 's' : '' ?>)</span>
            <span>$<?= number_format($summary['subtotal'], 0, ',', '.') ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:14px;">
            <span style="color:var(--gray);">Envío</span>
            <?php if ($summary['shipping'] === 0): ?>
              <span style="color:var(--green-dark);font-weight:700;">¡Gratis!</span>
            <?php else: ?>
              <span>$<?= number_format($summary['shipping'], 0, ',', '.') ?></span>
            <?php endif; ?>
          </div>
          <?php if ($summary['shipping'] > 0): ?>
          <p style="font-size:11px;color:var(--gray);margin-top:8px;">
            💡 Agrega $<?= number_format(150000 - $summary['subtotal'], 0, ',', '.') ?> más para envío gratis
          </p>
          <?php endif; ?>
        </div>

        <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:800;margin-bottom:24px;">
          <span>Total</span>
          <span style="color:var(--green-dark);font-family:var(--font-serif);">
            $<?= number_format($summary['total'], 0, ',', '.') ?> COP
          </span>
        </div>

        <?php if (!empty($currentUser)): ?>
          <a href="/checkout" class="btn btn-primary btn-block" style="padding:14px;font-size:15px;">
            Proceder al pago →
          </a>
        <?php else: ?>
          <a href="/login" class="btn btn-primary btn-block" style="padding:14px;font-size:15px;">
            Inicia sesión para pagar
          </a>
          <p style="font-size:12px;color:var(--gray);text-align:center;margin-top:10px;">
            ¿No tienes cuenta? <a href="/registro" style="color:var(--green-mid);">Regístrate gratis</a>
          </p>
        <?php endif; ?>

        <a href="/productos" style="display:block;text-align:center;margin-top:14px;font-size:13px;color:var(--gray);">
          ← Seguir comprando
        </a>
      </div>
    </div>
  <?php endif; ?>
</div>

<script>
function adjustQty(btn, delta) {
  const input = btn.parentElement.querySelector('input[type=number]');
  const newVal = Math.max(1, parseInt(input.value) + delta);
  input.value = newVal;
}
</script>
