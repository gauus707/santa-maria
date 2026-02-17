<?php
// Partial reutilizable: tarjeta de producto
// Variables esperadas: $product (array)
$stock = (int) $product['stock'];
$stockClass = $stock > 5 ? 'stock-ok' : ($stock > 0 ? 'stock-low' : 'stock-out');
$stockLabel = $stock > 5 ? 'En stock' : ($stock > 0 ? "Últimas {$stock}" : 'Agotado');
?>
<div class="product-card">
  <a href="/productos/<?= htmlspecialchars($product['slug']) ?>">
    <img
      src="<?= htmlspecialchars($product['image_url'] ?? '/assets/img/product-placeholder.jpg') ?>"
      alt="<?= htmlspecialchars($product['name']) ?>"
      loading="lazy"
    >
  </a>
  <div class="product-card-body">
    <div class="product-card-cat"><?= htmlspecialchars($product['category_name'] ?? '') ?></div>
    <?php if ($product['indima_cert']): ?>
      <div class="indima-badge">✅ INVIMA</div>
    <?php endif; ?>
    <h3><a href="/productos/<?= htmlspecialchars($product['slug']) ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
    <span class="stock-badge <?= $stockClass ?>"><?= $stockLabel ?></span>
  </div>
  <div class="product-card-footer">
    <span class="price">$<?= number_format((float)$product['price'], 0, ',', '.') ?></span>
    <?php if ($stock > 0): ?>
    <form method="POST" action="/carrito/agregar" style="display:inline;">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
      <input type="hidden" name="product_id"  value="<?= (int)$product['id'] ?>">
      <input type="hidden" name="quantity"     value="1">
      <button type="submit" class="btn btn-primary btn-sm">+ Carrito</button>
    </form>
    <?php else: ?>
      <span style="font-size:12px;color:var(--gray);">No disponible</span>
    <?php endif; ?>
  </div>
</div>
