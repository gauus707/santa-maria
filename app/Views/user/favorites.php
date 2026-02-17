<?php // Vista: Favoritos del usuario ?>
<div class="container section">
  <!-- Encabezado -->
  <div style="margin-bottom:32px;">
    <h1 style="font-family:var(--font-serif);font-size:2rem;margin-bottom:6px;">Mis Favoritos</h1>
    <p style="color:var(--gray);font-size:14px;">Productos que has guardado para comprar después</p>
  </div>

  <!-- Contenido -->
  <?php if (empty($favorites)): ?>
    <div style="background:white;border-radius:var(--radius);padding:60px 40px;text-align:center;box-shadow:0 2px 8px var(--shadow);">
      <div style="font-size:64px;margin-bottom:24px;">❤️</div>
      <h2 style="font-family:var(--font-serif);font-size:1.5rem;margin-bottom:12px;color:var(--bark);">Aún no tienes favoritos</h2>
      <p style="color:var(--gray);margin-bottom:24px;">Explora nuestro catálogo y guarda los productos que te gusten</p>
      <a href="/productos" class="btn btn-primary">Explorar Catálogo</a>
    </div>
  <?php else: ?>
    <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
      <div class="products-grid">
        <!-- Aquí se mostrarían los productos favoritos -->
        <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--gray);">
          <p>El sistema de favoritos estará disponible próximamente</p>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
