<?php // Vista: Página de inicio ?>

<!-- ════ HERO ════════════════════════════════ -->
<section style="background:linear-gradient(135deg, #2D5A27 0%, #4A7C3F 60%, #C4704A 100%); color:white; padding:80px 24px;">
  <div class="container" style="display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:center;">
    <div>
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:2px;color:var(--gold);margin-bottom:16px;text-transform:uppercase;">
        🌿 Certificado INVIMA
      </div>
      <h1 style="font-family:var(--font-serif);font-size:clamp(2rem,4vw,3rem);line-height:1.2;margin-bottom:20px;">
        Naturaleza pura<br><em style="color:var(--gold);">para tu bienestar</em>
      </h1>
      <p style="font-size:16px;opacity:0.9;margin-bottom:32px;line-height:1.7;">
        Productos herbales 100% naturales y orgánicos, seleccionados con rigor y certificados por INVIMA. Salud, sostenibilidad y confianza para tu familia.
      </p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;">
        <a href="/productos" class="btn btn-secondary" style="font-size:15px;padding:13px 28px;">Ver Catálogo →</a>
        <a href="/nosotros" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.4);font-size:15px;padding:13px 28px;">Conocernos</a>
      </div>
      <div style="display:flex;gap:24px;margin-top:32px;flex-wrap:wrap;">
        <div style="text-align:center;">
          <div style="font-size:1.8rem;font-weight:800;font-family:var(--font-serif);">100%</div>
          <div style="font-size:12px;opacity:0.7;">Natural</div>
        </div>
        <div style="text-align:center;">
          <div style="font-size:1.8rem;font-weight:800;font-family:var(--font-serif);">INVIMA</div>
          <div style="font-size:12px;opacity:0.7;">Certificado</div>
        </div>
        <div style="text-align:center;">
          <div style="font-size:1.8rem;font-weight:800;font-family:var(--font-serif);">🚚</div>
          <div style="font-size:12px;opacity:0.7;">Envío Colombia</div>
        </div>
      </div>
    </div>
    <div style="text-align:center;font-size:120px;">🌿</div>
  </div>
</section>

<!-- ════ CATEGORÍAS ══════════════════════════ -->
<?php if (!empty($categories)): ?>
<section class="section" style="background:var(--cream);">
  <div class="container">
    <h2 style="font-family:var(--font-serif);font-size:1.8rem;text-align:center;margin-bottom:8px;">Explora por categoría</h2>
    <p style="text-align:center;color:var(--gray);margin-bottom:36px;font-size:15px;">Encuentra el producto herbal que necesitas</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;">
      <?php foreach ($categories as $cat): ?>
      <a href="/categoria/<?= htmlspecialchars($cat['slug']) ?>"
         style="background:white;border-radius:var(--radius);padding:24px 16px;text-align:center;text-decoration:none;color:var(--bark);box-shadow:0 2px 8px var(--shadow);transition:transform 0.2s,box-shadow 0.2s;display:block;"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(61,43,31,0.15)'"
         onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px var(--shadow)'">
        <div style="font-size:36px;margin-bottom:10px;">🌱</div>
        <div style="font-family:var(--font-serif);font-size:1rem;font-weight:700;margin-bottom:4px;"><?= htmlspecialchars($cat['name']) ?></div>
        <div style="font-size:12px;color:var(--green-mid);"><?= $cat['product_count'] ?> productos</div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ════ PRODUCTOS DESTACADOS ════════════════ -->
<?php if (!empty($bestsellers)): ?>
<section class="section">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:16px;">
      <div>
        <h2 style="font-family:var(--font-serif);font-size:1.8rem;margin-bottom:4px;">Más vendidos</h2>
        <p style="color:var(--gray);font-size:14px;">Los favoritos de nuestra comunidad</p>
      </div>
      <a href="/productos" class="btn btn-outline">Ver todos →</a>
    </div>
    <div class="products-grid">
      <?php foreach ($bestsellers as $product): ?>
      <?php include __DIR__ . '/../products/_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ════ PROPUESTA DE VALOR ═══════════════════ -->
<section class="section" style="background:var(--bark);color:var(--cream);">
  <div class="container">
    <h2 style="font-family:var(--font-serif);font-size:1.8rem;text-align:center;margin-bottom:48px;color:var(--gold);">¿Por qué elegir Santa Maria?</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:32px;">
      <?php
        $features = [
          ['🌿','Natural y Orgánico','Materia prima 100% orgánica, sin químicos ni aditivos artificiales.'],
          ['✅','Certificado INVIMA','Todos nuestros productos cuentan con acreditación oficial de calidad.'],
          ['💚','Sostenible','Comprometidos con el planeta: empaques biodegradables y comercio justo.'],
          ['🎁','Kit Bienestar','Suscripción mensual personalizada con descuento exclusivo para suscriptores.'],
        ];
      ?>
      <?php foreach ($features as [$icon, $title, $desc]): ?>
      <div style="text-align:center;padding:24px 16px;">
        <div style="font-size:44px;margin-bottom:14px;"><?= $icon ?></div>
        <h3 style="font-family:var(--font-serif);font-size:1.1rem;margin-bottom:10px;color:var(--gold);"><?= $title ?></h3>
        <p style="font-size:14px;color:rgba(245,240,232,0.7);line-height:1.65;"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════ BANNER KIT BIENESTAR ═════════════════ -->
<section class="section" style="background:linear-gradient(135deg,var(--green-light),#fff8f0);">
  <div class="container" style="text-align:center;">
    <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:2px;color:var(--terra);margin-bottom:12px;text-transform:uppercase;">Suscripción mensual</div>
    <h2 style="font-family:var(--font-serif);font-size:2rem;margin-bottom:14px;color:var(--green-dark);">🎁 Kit Bienestar Herbal</h2>
    <p style="max-width:500px;margin:0 auto 28px;color:var(--gray);font-size:15px;line-height:1.7;">
      Recibe cada mes una selección curada de productos herbales personalizados según tus preferencias, con <strong>10% de descuento</strong> sobre el precio normal.
    </p>
    <a href="/suscripcion" class="btn btn-primary" style="font-size:15px;padding:13px 32px;">Suscribirme al Kit →</a>
  </div>
</section>
