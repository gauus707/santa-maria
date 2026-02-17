<?php // Vista: Dashboard del usuario ?>
<div class="container section">
  <!-- Encabezado -->
  <div style="margin-bottom:32px;">
    <h1 style="font-family:var(--font-serif);font-size:2rem;margin-bottom:6px;">Mi Panel</h1>
    <p style="color:var(--gray);font-size:14px;">Gestiona tu cuenta y sigue tus pedidos</p>
  </div>

  <!-- Tabs de navegación -->
  <div style="background:white;border-radius:var(--radius);padding:8px;margin-bottom:32px;box-shadow:0 2px 8px var(--shadow);">
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <button onclick="showTab('profile')" id="tab-profile" class="tab-btn active">👤 Mi Perfil</button>
      <button onclick="showTab('orders')" id="tab-orders" class="tab-btn">📋 Mis Pedidos</button>
      <button onclick="showTab('purchases')" id="tab-purchases" class="tab-btn">🛍️ Compras Realizadas</button>
      <button onclick="showTab('favorites')" id="tab-favorites" class="tab-btn">❤️ Favoritos</button>
    </div>
  </div>

  <!-- ══ TAB 1: MI PERFIL ═════════════════ -->
  <div id="profile-content" class="tab-content active">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;">
      
      <!-- Información Personal -->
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

      <!-- Estadísticas -->
      <div>
        <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);margin-bottom:24px;">
          <h3 style="font-family:var(--font-serif);font-size:1.1rem;margin-bottom:16px;">📊 Mis Estadísticas</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:8px;">
              <div style="font-size:2rem;font-weight:800;color:var(--green-dark);"><?= $stats['total_orders'] ?? 0 ?></div>
              <div style="font-size:12px;color:var(--gray);">Pedidos Totales</div>
            </div>
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:8px;">
              <div style="font-size:2rem;font-weight:800;color:var(--green-dark);">$<?= number_format($stats['total_spent'] ?? 0, 0, ',', '.') ?></div>
              <div style="font-size:12px;color:var(--gray);">Total Gastado</div>
            </div>
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:8px;">
              <div style="font-size:2rem;font-weight:800;color:var(--green-dark);"><?= $stats['products_purchased'] ?? 0 ?></div>
              <div style="font-size:12px;color:var(--gray);">Productos Comprados</div>
            </div>
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:8px;">
              <div style="font-size:2rem;font-weight:800;color:var(--green-dark);"><?= $stats['favorites_count'] ?? 0 ?></div>
              <div style="font-size:12px;color:var(--gray);">Favoritos</div>
            </div>
          </div>
        </div>

        <!-- Accesos rápidos -->
        <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
          <h3 style="font-family:var(--font-serif);font-size:1.1rem;margin-bottom:16px;">🚀 Accesos Rápidos</h3>
          <div style="display:flex;flex-direction:column;gap:12px;">
            <a href="/carrito" class="btn btn-outline" style="text-align:left;">🛒 Mi Carrito</a>
            <a href="/productos" class="btn btn-outline" style="text-align:left;">🌿 Explorar Productos</a>
            <a href="/contacto" class="btn btn-outline" style="text-align:left;">📧 Contactar Soporte</a>
            <a href="/logout" class="btn btn-outline" style="text-align:left;">🚪 Cerrar Sesión</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ TAB 2: MIS PEDIDOS ═════════════════ -->
  <div id="orders-content" class="tab-content">
    <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <h2 style="font-family:var(--font-serif);font-size:1.2rem;">Mis Pedidos</h2>
        <div style="display:flex;gap:8px;">
          <button onclick="filterOrders('all')" class="filter-btn active">Todos</button>
          <button onclick="filterOrders('pending')" class="filter-btn">Pendientes</button>
          <button onclick="filterOrders('preparing')" class="filter-btn">En Proceso</button>
          <button onclick="filterOrders('delivered')" class="filter-btn">Entregados</button>
        </div>
      </div>

      <?php if (!empty($orders)): ?>
        <div style="display:flex;flex-direction:column;gap:16px;">
          <?php foreach ($orders as $order): ?>
          <div class="order-card" data-status="<?= $order['status'] ?>">
            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:16px;">
              <div>
                <h3 style="font-size:1.1rem;margin-bottom:4px;">Pedido #<?= str_pad((string)$order['id'], 6, '0', STR_PAD_LEFT) ?></h3>
                <p style="color:var(--gray);font-size:14px;margin:0;">
                  <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?> • <?= $order['item_count'] ?> productos
                </p>
              </div>
              <span class="badge badge-<?= $order['status'] ?>">
                <?= $this->getStatusLabel($order['status']) ?>
              </span>
            </div>

            <div style="display:grid;grid-template-columns:1fr auto;gap:16px;align-items:center;">
              <div>
                <div style="font-size:14px;color:var(--gray);margin-bottom:4px;">Total del pedido</div>
                <div style="font-size:1.2rem;font-weight:700;color:var(--bark);">
                  $<?= number_format((float)$order['total'], 0, ',', '.') ?>
                </div>
              </div>
              <div style="display:flex;gap:8px;">
                <button onclick="viewOrderDetails(<?= $order['id'] ?>)" class="btn btn-outline btn-sm">Ver Detalles</button>
                <?php if ($order['status'] === 'pending'): ?>
                  <button onclick="cancelOrder(<?= $order['id'] ?>)" class="btn btn-danger btn-sm">Cancelar</button>
                <?php endif; ?>
              </div>
            </div>

            <!-- Barra de progreso -->
            <div style="margin-top:16px;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                <span style="font-size:12px;color:var(--gray);">Estado del pedido</span>
                <span style="font-size:12px;color:var(--gray);"><?= $this->getStatusLabel($order['status']) ?></span>
              </div>
              <div style="background:#e5e5e5;height:6px;border-radius:3px;overflow:hidden;">
                <div class="progress-bar" data-status="<?= $order['status'] ?>"></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="text-align:center;padding:60px 20px;color:var(--gray);">
          <div style="font-size:48px;margin-bottom:16px;">📦</div>
          <h3 style="font-family:var(--font-serif);margin-bottom:8px;">Aún no tienes pedidos</h3>
          <p>Explora nuestro catálogo y realiza tu primera compra</p>
          <a href="/productos" class="btn btn-primary" style="margin-top:16px;">Ir al Catálogo</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- ══ TAB 3: COMPRAS REALIZADAS ═════════════════ -->
  <div id="purchases-content" class="tab-content">
    <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
      <h2 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:24px;">🛍️ Productos Comprados</h2>

      <?php if (!empty($purchased_products)): ?>
        <div class="products-grid">
          <?php foreach ($purchased_products as $product): ?>
          <div class="product-card">
            <img src="<?= htmlspecialchars($product['image_url'] ?? '/assets/img/product-placeholder.jpg') ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%;height:200px;object-fit:cover;border-radius:8px;margin-bottom:12px;">
            <div style="padding:12px;">
              <h4 style="font-size:1rem;margin-bottom:8px;"><?= htmlspecialchars($product['name']) ?></h4>
              <div style="font-size:14px;color:var(--gray);margin-bottom:8px;">
                Comprado: <?= date('d/m/Y', strtotime($product['purchase_date'])) ?>
              </div>
              <div style="font-size:14px;color:var(--gray);margin-bottom:8px;">
                Cantidad: <?= $product['quantity'] ?> unidades
              </div>
              <div style="font-size:16px;font-weight:700;color:var(--green-dark);">
                $<?= number_format((float)$product['unit_price'], 0, ',', '.') ?>
              </div>
              <button onclick="buyAgain(<?= $product['product_id'] ?>)" class="btn btn-primary btn-sm btn-block" style="margin-top:12px;">
                🔄 Comprar de Nuevo
              </button>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="text-align:center;padding:60px 20px;color:var(--gray);">
          <div style="font-size:48px;margin-bottom:16px;">🛍️</div>
          <h3 style="font-family:var(--font-serif);margin-bottom:8px;">Aún no has comprado productos</h3>
          <p>Explora nuestro catálogo y descubre productos herbales de calidad</p>
          <a href="/productos" class="btn btn-primary" style="margin-top:16px;">Ver Productos</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- ══ TAB 4: FAVORITOS ═════════════════ -->
  <div id="favorites-content" class="tab-content">
    <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:0 2px 8px var(--shadow);">
      <h2 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:24px;">❤️ Mis Favoritos</h2>

      <?php if (!empty($favorites)): ?>
        <div class="products-grid">
          <?php foreach ($favorites as $product): ?>
          <div class="product-card">
            <img src="<?= htmlspecialchars($product['image_url'] ?? '/assets/img/product-placeholder.jpg') ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%;height:200px;object-fit:cover;border-radius:8px;margin-bottom:12px;">
            <div style="padding:12px;">
              <h4 style="font-size:1rem;margin-bottom:8px;"><?= htmlspecialchars($product['name']) ?></h4>
              <div style="font-size:16px;font-weight:700;color:var(--green-dark);margin-bottom:12px;">
                $<?= number_format((float)$product['price'], 0, ',', '.') ?>
              </div>
              <div style="display:flex;gap:8px;">
                <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary btn-sm" style="flex:1;">🛒 Agregar</button>
                <button onclick="removeFavorite(<?= $product['id'] ?>)" class="btn btn-outline btn-sm">❌</button>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="text-align:center;padding:60px 20px;color:var(--gray);">
          <div style="font-size:48px;margin-bottom:16px;">❤️</div>
          <h3 style="font-family:var(--font-serif);margin-bottom:8px;">Aún no tienes favoritos</h3>
          <p>Guarda los productos que te gusten para comprarlos después</p>
          <a href="/productos" class="btn btn-primary" style="margin-top:16px;">Explorar Catálogo</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<style>
.tab-btn {
  padding: 12px 20px;
  border: none;
  background: transparent;
  color: var(--gray);
  cursor: pointer;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  transition: all 0.2s;
}

.tab-btn:hover {
  background: var(--cream);
  color: var(--bark);
}

.tab-btn.active {
  background: var(--green-dark);
  color: white;
}

.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}

.order-card {
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 20px;
  transition: box-shadow 0.2s;
}

.order-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.filter-btn {
  padding: 8px 16px;
  border: 1px solid #e5e5e5;
  background: white;
  color: var(--gray);
  cursor: pointer;
  border-radius: 6px;
  font-size: 12px;
  transition: all 0.2s;
}

.filter-btn:hover {
  border-color: var(--green-dark);
  color: var(--green-dark);
}

.filter-btn.active {
  background: var(--green-dark);
  color: white;
  border-color: var(--green-dark);
}

.progress-bar {
  height: 100%;
  background: var(--green-dark);
  transition: width 0.3s ease;
  border-radius: 3px;
}

.progress-bar[data-status="pending"] { width: 20%; }
.progress-bar[data-status="paid"] { width: 35%; }
.progress-bar[data-status="preparing"] { width: 60%; }
.progress-bar[data-status="shipped"] { width: 85%; }
.progress-bar[data-status="delivered"] { width: 100%; }
</style>

<script>
function showTab(tabName) {
  // Ocultar todos los contenidos
  document.querySelectorAll('.tab-content').forEach(content => {
    content.classList.remove('active');
  });
  
  // Desactivar todos los tabs
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.classList.remove('active');
  });
  
  // Mostrar el tab seleccionado
  document.getElementById(tabName + '-content').classList.add('active');
  document.getElementById('tab-' + tabName).classList.add('active');
}

function filterOrders(status) {
  // Actualizar botones
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.classList.remove('active');
  });
  event.target.classList.add('active');
  
  // Filtrar pedidos
  document.querySelectorAll('.order-card').forEach(card => {
    if (status === 'all' || card.dataset.status === status) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}

function viewOrderDetails(orderId) {
  // TODO: Implementar modal de detalles
  window.location.href = '/mis-pedidos/' + orderId;
}

function cancelOrder(orderId) {
  if (confirm('¿Estás seguro de que quieres cancelar este pedido?')) {
    // TODO: Implementar cancelación
    console.log('Cancelar pedido:', orderId);
  }
}

function buyAgain(productId) {
  window.location.href = '/productos/' + productId;
}

function addToCart(productId) {
  // TODO: Implementar agregar al carrito
  console.log('Agregar al carrito:', productId);
}

function removeFavorite(productId) {
  if (confirm('¿Quitar este producto de favoritos?')) {
    // TODO: Implementar eliminación de favoritos
    console.log('Eliminar favorito:', productId);
  }
}
</script>
