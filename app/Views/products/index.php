<?php // Vista: Catálogo de productos ?>
<div class="container section">
  <!-- Encabezado -->
  <div style="margin-bottom:32px;">
    <h1 style="font-family:var(--font-serif);font-size:2rem;margin-bottom:6px;">
      <?= isset($category) ? htmlspecialchars($category['name']) : 'Catálogo Herbal' ?>
    </h1>
    <p style="color:var(--gray);font-size:14px;">
      <?= number_format($catalog['total']) ?> producto<?= $catalog['total'] !== 1 ? 's' : '' ?> encontrado<?= $catalog['total'] !== 1 ? 's' : '' ?>
    </p>
  </div>

  <div style="display:grid;grid-template-columns:260px 1fr;gap:40px;align-items:start;">

    <!-- ══ SIDEBAR FILTROS ══════════════════════ -->
    <aside>
      <form method="GET" action="/productos" id="filterForm"
            style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">

        <h3 style="font-family:var(--font-serif);margin-bottom:20px;font-size:1.1rem;">Filtros</h3>

        <!-- Búsqueda -->
        <div class="form-group">
          <label class="form-label">Buscar</label>
          <input type="text" name="q" class="form-control"
                 placeholder="Nombre, propiedades..."
                 value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
        </div>

        <!-- Categoría -->
        <div class="form-group">
          <label class="form-label">Categoría</label>
          <select name="categoria" class="form-control" onchange="this.form.submit()">
            <option value="">Todas</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['name']) ?> (<?= $cat['product_count'] ?>)
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Precio -->
        <div class="form-group">
          <label class="form-label">Precio (COP)</label>
          <div style="display:flex;gap:8px;">
            <input type="number" name="precio_min" class="form-control"
                   placeholder="Desde" style="width:50%"
                   value="<?= htmlspecialchars($filters['price_min'] ?? '') ?>">
            <input type="number" name="precio_max" class="form-control"
                   placeholder="Hasta" style="width:50%"
                   value="<?= htmlspecialchars($filters['price_max'] ?? '') ?>">
          </div>
        </div>

        <!-- INVIMA -->
        <div class="form-group" style="display:flex;align-items:center;gap:10px;">
          <input type="checkbox" name="invima" value="1" id="chk_invima"
                 <?= !empty($filters['invima']) ? 'checked' : '' ?>
                 style="width:18px;height:18px;accent-color:var(--green-dark);">
          <label for="chk_invima" style="font-size:14px;font-weight:600;cursor:pointer;">Solo certificados INVIMA</label>
        </div>

        <!-- En stock -->
        <div class="form-group" style="display:flex;align-items:center;gap:10px;">
          <input type="checkbox" name="en_stock" value="1" id="chk_stock"
                 <?= !empty($filters['in_stock']) ? 'checked' : '' ?>
                 style="width:18px;height:18px;accent-color:var(--green-dark);">
          <label for="chk_stock" style="font-size:14px;font-weight:600;cursor:pointer;">Solo en stock</label>
        </div>

        <!-- Ordenar -->
        <div class="form-group">
          <label class="form-label">Ordenar por</label>
          <select name="orden" class="form-control">
            <option value="newest"     <?= ($filters['order'] ?? '') === 'newest'     ? 'selected' : '' ?>>Más recientes</option>
            <option value="price_asc"  <?= ($filters['order'] ?? '') === 'price_asc'  ? 'selected' : '' ?>>Precio: menor a mayor</option>
            <option value="price_desc" <?= ($filters['order'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Precio: mayor a menor</option>
            <option value="name"       <?= ($filters['order'] ?? '') === 'name'       ? 'selected' : '' ?>>Nombre A-Z</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Aplicar filtros</button>
        <a href="/productos" style="display:block;text-align:center;margin-top:10px;font-size:13px;color:var(--gray);">Limpiar filtros</a>
      </form>
    </aside>

    <!-- ══ PRODUCTOS ════════════════════════════ -->
    <div>
      <?php if (empty($catalog['items'])): ?>
        <div style="text-align:center;padding:60px 24px;color:var(--gray);">
          <div style="font-size:56px;margin-bottom:16px;">🌿</div>
          <h3 style="font-family:var(--font-serif);margin-bottom:8px;">No encontramos productos</h3>
          <p>Intenta con otros filtros o explora todo el catálogo.</p>
          <a href="/productos" class="btn btn-primary" style="margin-top:20px;">Ver todo el catálogo</a>
        </div>
      <?php else: ?>
        <div class="products-grid">
          <?php foreach ($catalog['items'] as $product): ?>
            <?php include __DIR__ . '/_card.php'; ?>
          <?php endforeach; ?>
        </div>

        <!-- Paginación -->
        <?php if ($catalog['last_page'] > 1): ?>
        <div class="pagination">
          <?php if ($catalog['current_page'] > 1): ?>
            <a href="?<?= http_build_query(array_merge($filters, ['pagina' => $catalog['current_page'] - 1])) ?>">← Anterior</a>
          <?php endif; ?>

          <?php for ($p = max(1, $catalog['current_page'] - 2); $p <= min($catalog['last_page'], $catalog['current_page'] + 2); $p++): ?>
            <?php if ($p === $catalog['current_page']): ?>
              <span class="current"><?= $p ?></span>
            <?php else: ?>
              <a href="?<?= http_build_query(array_merge($filters, ['pagina' => $p])) ?>"><?= $p ?></a>
            <?php endif; ?>
          <?php endfor; ?>

          <?php if ($catalog['current_page'] < $catalog['last_page']): ?>
            <a href="?<?= http_build_query(array_merge($filters, ['pagina' => $catalog['current_page'] + 1])) ?>">Siguiente →</a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
