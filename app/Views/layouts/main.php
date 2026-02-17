<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Productos 100% naturales y orgánicos certificados INDIMA. Envío a toda Colombia.">
  <title><?= htmlspecialchars($title ?? 'Tienda Herbal Santa Maria') ?></title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Nunito:wght@300;400;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

  <style>
    /* ═══ RESET & TOKENS ══════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --green-dark:  #2D5A27;
      --green-mid:   #4A7C3F;
      --green-light: #D5E8D4;
      --cream:       #F5F0E8;
      --bark:        #3D2B1F;
      --terra:       #C4704A;
      --gold:        #C9A84C;
      --white:       #FFFFFF;
      --gray:        #7A6A5A;
      --shadow:      rgba(61,43,31,0.10);
      --radius:      12px;
      --font-serif:  'Playfair Display', Georgia, serif;
      --font-sans:   'Nunito', sans-serif;
      --font-mono:   'DM Mono', monospace;
    }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font-sans);
      background: var(--cream);
      color: var(--bark);
      line-height: 1.65;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ═══ NAVBAR ═══════════════════════════════════ */
    .navbar {
      background: var(--bark);
      padding: 0 24px;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 12px var(--shadow);
    }
    .navbar-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 68px;
    }
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: var(--cream);
    }
    .navbar-brand .logo-icon { font-size: 28px; }
    .navbar-brand .logo-text {
      font-family: var(--font-serif);
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--cream);
      line-height: 1.2;
    }
    .navbar-brand .logo-sub {
      font-size: 10px;
      color: var(--gold);
      font-family: var(--font-mono);
      letter-spacing: 1px;
    }
    .navbar-nav {
      display: flex;
      align-items: center;
      gap: 4px;
      list-style: none;
    }
    .navbar-nav a {
      color: rgba(245,240,232,0.85);
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 8px;
      transition: all 0.2s;
    }
    .navbar-nav a:hover { background: rgba(255,255,255,0.1); color: var(--cream); }
    .navbar-nav a.active { color: var(--gold); }
    .navbar-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .cart-btn {
      position: relative;
      background: var(--green-mid);
      color: var(--white);
      text-decoration: none;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: background 0.2s;
    }
    .cart-btn:hover { background: var(--green-dark); }
    .cart-badge {
      background: var(--terra);
      color: white;
      font-size: 11px;
      font-weight: 700;
      width: 20px; height: 20px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
    }

    /* ═══ FLASH MESSAGES ═══════════════════════════ */
    .flash-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .flash {
      padding: 12px 20px;
      border-radius: var(--radius);
      margin: 16px 0;
      font-size: 14px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .flash-success { background: #d5eeda; color: #1a5c2a; border-left: 4px solid var(--green-mid); }
    .flash-error   { background: #fdecea; color: #8b1a1a; border-left: 4px solid #e53935; }
    .flash-info    { background: #e3f2fd; color: #0d47a1; border-left: 4px solid #1976d2; }

    /* ═══ MAIN CONTENT ═════════════════════════════ */
    main { flex: 1; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .section { padding: 56px 0; }

    /* ═══ BUTTONS ══════════════════════════════════ */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 24px;
      border-radius: 8px;
      font-family: var(--font-sans);
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: all 0.2s;
    }
    .btn-primary   { background: var(--green-dark); color: white; }
    .btn-primary:hover { background: var(--green-mid); }
    .btn-secondary { background: var(--terra); color: white; }
    .btn-secondary:hover { opacity: 0.9; }
    .btn-outline   { background: transparent; border: 2px solid var(--green-dark); color: var(--green-dark); }
    .btn-outline:hover { background: var(--green-dark); color: white; }
    .btn-sm { padding: 7px 14px; font-size: 13px; }
    .btn-block { width: 100%; justify-content: center; }

    /* ═══ PRODUCT CARD ═════════════════════════════ */
    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 24px;
    }
    .product-card {
      background: white;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: 0 2px 12px var(--shadow);
      transition: transform 0.25s, box-shadow 0.25s;
      display: flex;
      flex-direction: column;
    }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 32px var(--shadow); }
    .product-card img {
      width: 100%; height: 220px;
      object-fit: cover;
    }
    .product-card-body { padding: 16px; flex: 1; }
    .product-card-cat {
      font-size: 11px;
      font-family: var(--font-mono);
      color: var(--green-mid);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 6px;
    }
    .product-card h3 {
      font-family: var(--font-serif);
      font-size: 1rem;
      margin-bottom: 8px;
      color: var(--bark);
    }
    .product-card h3 a { text-decoration: none; color: inherit; }
    .product-card h3 a:hover { color: var(--green-dark); }
    .indima-badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 10px;
      font-weight: 700;
      background: var(--green-light);
      color: var(--green-dark);
      padding: 3px 8px;
      border-radius: 10px;
      margin-bottom: 8px;
    }
    .stock-badge {
      font-size: 11px;
      font-weight: 600;
      padding: 2px 8px;
      border-radius: 10px;
    }
    .stock-ok   { background: #d5eeda; color: #1a5c2a; }
    .stock-low  { background: #fff3e0; color: #e65100; }
    .stock-out  { background: #fdecea; color: #8b1a1a; }
    .product-card-footer {
      padding: 12px 16px;
      border-top: 1px solid rgba(122,158,126,0.2);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .price {
      font-family: var(--font-serif);
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--green-dark);
    }

    /* ═══ FORMS ════════════════════════════════════ */
    .form-group { margin-bottom: 18px; }
    .form-label {
      display: block;
      font-size: 14px;
      font-weight: 700;
      color: var(--bark);
      margin-bottom: 6px;
    }
    .form-control {
      width: 100%;
      padding: 11px 14px;
      border: 2px solid rgba(122,158,126,0.35);
      border-radius: 8px;
      font-family: var(--font-sans);
      font-size: 14px;
      color: var(--bark);
      background: white;
      transition: border-color 0.2s;
    }
    .form-control:focus { outline: none; border-color: var(--green-mid); }
    .form-error { font-size: 12px; color: #c62828; margin-top: 4px; }

    /* ═══ PAGINATION ═══════════════════════════════ */
    .pagination {
      display: flex;
      gap: 8px;
      justify-content: center;
      margin-top: 40px;
      flex-wrap: wrap;
    }
    .pagination a, .pagination span {
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      color: var(--green-dark);
      border: 2px solid var(--green-light);
      transition: all 0.2s;
    }
    .pagination a:hover   { background: var(--green-dark); color: white; border-color: var(--green-dark); }
    .pagination .current  { background: var(--green-dark); color: white; border-color: var(--green-dark); }
    .pagination .disabled { opacity: 0.4; cursor: default; }

    /* ═══ FOOTER ════════════════════════════════════ */
    footer {
      background: var(--bark);
      color: rgba(245,240,232,0.7);
      padding: 48px 24px 24px;
      margin-top: auto;
    }
    .footer-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 2fr 1fr 1fr;
      gap: 40px;
      padding-bottom: 32px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .footer-brand h3 {
      font-family: var(--font-serif);
      color: var(--cream);
      font-size: 1.2rem;
      margin-bottom: 10px;
    }
    .footer-brand p { font-size: 13px; line-height: 1.7; }
    .footer-col h4 {
      color: var(--gold);
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 14px;
    }
    .footer-col ul { list-style: none; }
    .footer-col li { margin-bottom: 8px; }
    .footer-col a { color: rgba(245,240,232,0.65); text-decoration: none; font-size: 13px; transition: color 0.2s; }
    .footer-col a:hover { color: var(--cream); }
    .footer-bottom {
      max-width: 1200px;
      margin: 24px auto 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      flex-wrap: wrap;
      gap: 8px;
    }
    .footer-bottom .cert { color: var(--gold); font-weight: 700; }

    /* ═══ RESPONSIVE ═══════════════════════════════ */
    @media (max-width: 768px) {
      .navbar-nav { display: none; }
      .footer-inner { grid-template-columns: 1fr; gap: 24px; }
      .products-grid { grid-template-columns: 1fr 1fr; gap: 16px; }
    }
    @media (max-width: 480px) {
      .products-grid { grid-template-columns: 1fr; }
      .container { padding: 0 16px; }
    }
  </style>
</head>
<body>

<!-- ════ NAVBAR ════════════════════════════════ -->
<nav class="navbar">
  <div class="navbar-inner">
    <a href="/" class="navbar-brand">
      <span class="logo-icon">🌿</span>
      <div>
        <div class="logo-text">Santa Maria</div>
        <div class="logo-sub">Tienda Herbal</div>
      </div>
    </a>

    <ul class="navbar-nav">
      <li><a href="/">Inicio</a></li>
      <li><a href="/productos">Productos</a></li>
      <li><a href="/blog">Blog Herbal</a></li>
      <li><a href="/nosotros">Nosotros</a></li>
      <li><a href="/contacto">Contacto</a></li>
    </ul>

    <div class="navbar-actions">
      <?php if (!empty($currentUser)): ?>
        <a href="/mi-perfil" class="btn btn-outline btn-sm"><?= htmlspecialchars($currentUser['name']) ?></a>
        <a href="/logout" class="btn btn-sm" style="color:rgba(245,240,232,0.6);font-size:13px;">Salir</a>
      <?php else: ?>
        <a href="/login" class="btn btn-outline btn-sm">Ingresar</a>
      <?php endif; ?>

      <a href="/carrito" class="cart-btn">
        🛒
        <?php
          $cartCount = 0;
          if (!empty($currentUser)) {
              $cartM = new \App\Models\Cart();
              $cartCount = $cartM->countItems((int)$currentUser['id']);
          } elseif (!empty($_SESSION['cart'])) {
              $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
          }
        ?>
        <?php if ($cartCount > 0): ?>
          <span class="cart-badge"><?= $cartCount ?></span>
        <?php endif; ?>
      </a>
    </div>
  </div>
</nav>

<!-- ════ FLASH MESSAGES ════════════════════════ -->
<?php if (!empty($flash)): ?>
<div class="flash-container">
  <?php foreach ($flash as $type => $msg): ?>
    <div class="flash flash-<?= htmlspecialchars($type) ?>">
      <?php
        echo match($type) {
          'success' => '✅',
          'error'   => '⚠️',
          'info'    => 'ℹ️',
          default   => '📢',
        };
      ?>
      <?= htmlspecialchars($msg) ?>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ════ MAIN CONTENT ══════════════════════════ -->
<main>
  <?= $content ?>
</main>

<!-- ════ FOOTER ════════════════════════════════ -->
<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <h3>🌿 Tienda Herbal Santa Maria</h3>
      <p>Productos 100% naturales y orgánicos certificados INDIMA. Bienestar, sostenibilidad y confianza para tu familia.</p>
    </div>
    <div class="footer-col">
      <h4>Tienda</h4>
      <ul>
        <li><a href="/productos">Todos los productos</a></li>
        <li><a href="/productos?indima=1">Certificados INDIMA</a></li>
        <li><a href="/blog">Blog Herbal</a></li>
        <li><a href="/nosotros">Nosotros</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Mi Cuenta</h4>
      <ul>
        <li><a href="/mi-perfil">Mi Perfil</a></li>
        <li><a href="/mis-pedidos">Mis Pedidos</a></li>
        <li><a href="/carrito">Mi Carrito</a></li>
        <li><a href="/contacto">Contacto</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> Tienda Herbal Santa Maria — Colombia</span>
    <span>Certificación <span class="cert">INDIMA</span> · Pagos seguros con MercadoPago</span>
  </div>
</footer>

</body>
</html>
