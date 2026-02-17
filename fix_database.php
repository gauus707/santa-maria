<?php

declare(strict_types=1);

// ══════════════════════════════════════════════
//  Crear tablas faltantes para el sistema
// ══════════════════════════════════════════════

echo "🔧 Creando tablas faltantes...\n\n";

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    $pdo->exec("USE santa_maria");
    echo "✅ Conectado a la base de datos\n";
    
    // Tablas faltantes
    $tables = [
        // Ítems del carrito
        "CREATE TABLE IF NOT EXISTS cart_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uk_user_product (user_id, product_id),
            INDEX idx_user (user_id),
            CONSTRAINT fk_cart_user    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
            CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Pedidos
        "CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            status ENUM('pending','paid','preparing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
            subtotal DECIMAL(12,2) NOT NULL,
            shipping DECIMAL(10,2) NOT NULL DEFAULT 0,
            total DECIMAL(12,2) NOT NULL,
            shipping_name VARCHAR(100) DEFAULT NULL,
            shipping_phone VARCHAR(25) DEFAULT NULL,
            shipping_address TEXT DEFAULT NULL,
            shipping_city VARCHAR(100) DEFAULT NULL,
            payment_method VARCHAR(50) DEFAULT NULL,
            payment_id VARCHAR(100) DEFAULT NULL COMMENT 'ID de MercadoPago',
            tracking_code VARCHAR(100) DEFAULT NULL,
            notes TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            INDEX idx_user (user_id),
            INDEX idx_status (status),
            INDEX idx_date (created_at),
            CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Ítems de pedido
        "CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL,
            unit_price DECIMAL(10,2) NOT NULL,
            INDEX idx_order (order_id),
            INDEX idx_product (product_id),
            CONSTRAINT fk_item_order   FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
            CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    foreach ($tables as $sql) {
        $pdo->exec($sql);
        echo "✅ Tabla creada\n";
    }
    
    // Insertar algunos datos de prueba para pedidos
    $testOrders = [
        [1, 1, 18900, 5000, 23900, 'Juan Pérez', '3111234567', 'Calle 123 #45-67', 'Medellín', 'mercadopago', 'MP_TEST_123', 'ENV_001', 'Pedido de prueba', date('Y-m-d H:i:s')],
        [2, 2, 28000, 5000, 33000, 'María García', '3229876543', 'Av. 67 #89-12', 'Bogotá', 'nequi', 'NEQ_TEST_456', 'ENV_002', 'Envío urgente', date('Y-m-d H:i:s')]
    ];
    
    foreach ($testOrders as $order) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO orders (user_id, status, subtotal, shipping, total, shipping_name, shipping_phone, shipping_address, shipping_city, payment_method, payment_id, tracking_code, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($order);
    }
    
    // Ítems de pedidos de prueba
    $testOrderItems = [
        [1, 1, 1, 18900],
        [1, 3, 2, 28000],
        [2, 2, 1, 35000]
    ];
    
    foreach ($testOrderItems as $item) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
        $stmt->execute($item);
    }
    
    echo "\n🎉 ¡Tablas faltantes creadas correctamente!\n";
    echo "📊 Datos de prueba insertados\n";
    echo "🌐 La aplicación ahora debería funcionar sin errores\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
