<?php

declare(strict_types=1);

// ══════════════════════════════════════════════
//  Configuración automática MySQL para XAMPP
// ══════════════════════════════════════════════

echo "🔧 Configurando MySQL para Tienda Herbal Santa Maria...\n\n";

try {
    // 1. Conectar a MySQL sin base de datos específica
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "✅ Conexión a MySQL establecida\n";
    
    // 2. Crear base de datos si no existe
    $pdo->exec("CREATE DATABASE IF NOT EXISTS santa_maria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de datos 'santa_maria' creada\n";
    
    // 3. Seleccionar la base de datos
    $pdo->exec("USE santa_maria");
    
    // 4. Crear tablas
    $tables = [
        // Usuarios
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(25) DEFAULT NULL,
            address TEXT DEFAULT NULL,
            city VARCHAR(100) DEFAULT NULL,
            role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
            avatar VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            INDEX idx_email (email),
            INDEX idx_role (role)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Categorías
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(120) NOT NULL UNIQUE,
            description TEXT DEFAULT NULL,
            image_url VARCHAR(255) DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uk_slug (slug)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Productos
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NOT NULL,
            name VARCHAR(200) NOT NULL,
            slug VARCHAR(220) NOT NULL UNIQUE,
            description TEXT NOT NULL,
            properties TEXT DEFAULT NULL,
            usage_guide TEXT DEFAULT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            indima_cert BOOLEAN DEFAULT 0,
            image_url VARCHAR(255) DEFAULT NULL,
            is_active BOOLEAN DEFAULT 1,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }
    echo "✅ Tablas creadas\n";
    
    // 5. Insertar datos de ejemplo
    $categories = [
        ['Tés e Infusiones', 'tes-infusiones', 'Tés herbales e infusiones naturales'],
        ['Aceites Esenciales', 'aceites-esenciales', 'Aceites puros para aromaterapia'],
        ['Suplementos', 'suplementos', 'Extractos y tinturas herbales'],
        ['Cuidado Personal', 'cuidado-personal', 'Productos naturales para el cuidado corporal'],
        ['Hierbas Secas', 'hierbas-secas', 'Plantas medicinales secas certificadas']
    ];
    
    foreach ($categories as $cat) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute($cat);
    }
    echo "✅ Categorías insertadas\n";
    
    $products = [
        [1, 'Té de Manzanilla Premium', 'te-manzanilla-premium', 'Infusión de manzanilla 100% orgánica cultivada en los Andes colombianos.', 'Relajante, digestiva, antiinflamatoria. Rica en apigenina y flavonoides.', 'Infundir 1 bolsita en agua caliente (90°C) por 5 minutos. 2-3 tazas al día.', 18900, 50, 1, null, 1, date('Y-m-d H:i:s')],
        [1, 'Mezcla Relajante Noche', 'mezcla-relajante-noche', 'Combinación de valeriana, pasiflora y lúpulo para el descanso profundo.', 'Sedante suave, ansiolítica, favorece el sueño natural sin dependencia.', 'Una cucharada en agua caliente antes de dormir. No consumir con alcohol.', 24500, 35, 1, null, 1, date('Y-m-d H:i:s')],
        [2, 'Aceite Esencial de Lavanda', 'aceite-esencial-lavanda', 'Aceite esencial puro de lavanda angustifolia, destilado por arrastre de vapor.', 'Calmante, antiséptica, cicatrizante. Ideal para aromaterapia y masajes.', '3-5 gotas en difusor o diluido al 2% en aceite portador para masajes.', 35000, 28, 1, null, 1, date('Y-m-d H:i:s')],
        [3, 'Tintura de Equinácea', 'tintura-echinacea', 'Extracto hidroalcohólico de raíz de equinácea purpúrea al 40%.', 'Inmunoestimulante, antiinflamatoria, antiviral. Refuerza las defensas naturales.', '30 gotas en agua 3 veces al día. Ciclos de 8 semanas máximo.', 28000, 20, 1, null, 1, date('Y-m-d H:i:s')],
        [4, 'Jabón de Caléndula y Aloe', 'jabon-calendula-aloe', 'Jabón artesanal elaborado con flores de caléndula y gel de aloe vera fresco.', 'Cicatrizante, hidratante, suavizante. Apto para pieles sensibles.', 'Uso diario como jabón de manos y cuerpo. Conservar en lugar fresco.', 15000, 60, 0, null, 1, date('Y-m-d H:i:s')],
        [5, 'Hipérico (Hierba de San Juan)', 'hiperico-hierba-san-juan', 'Hierba seca de Hypericum perforatum certificada INDIMA para infusiones.', 'Antidepresiva suave, analgésica, cicatrizante externa.', 'Infusión: 1 cucharada en 200ml agua caliente, 10 min. Hasta 3 tazas al día.', 12500, 40, 1, null, 1, date('Y-m-d H:i:s')],
        [1, 'Té Verde Menta Jengibre', 'te-verde-menta-jengibre', 'Combinación energizante de té verde, menta fresca y jengibre picante.', 'Antioxidante, digestivo, termogénico. Estimula el metabolismo naturalmente.', 'Infundir 1 cucharadita en agua caliente (80°C) por 3 minutos. Ideal por la mañana.', 22000, 45, 1, null, 1, date('Y-m-d H:i:s')],
        [2, 'Aceite Esencial de Eucalipto', 'aceite-esencial-eucalipto', 'Aceite esencial 100% puro de eucalipto globulus, de cultivo orgánico.', 'Descongestionante, antiséptico, expectorante. Perfecto para vías respiratorias.', '2-3 gotas en inhalador o difusor. No aplicar directamente sobre la piel.', 28000, 32, 1, null, 1, date('Y-m-d H:i:s')]
    ];
    
    foreach ($products as $product) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO products (category_id, name, slug, description, properties, usage_guide, price, stock, indima_cert, image_url, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($product);
    }
    echo "✅ Productos insertados\n";
    
    // Usuarios
    $admin_password = password_hash('Admin2026!', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['Administrador', 'admin@santamariaherbal.co', $admin_password, 'admin', date('Y-m-d H:i:s')]);
    
    $customer_password = password_hash('Cliente2026!', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['Cliente Demo', 'cliente@demo.com', $customer_password, 'customer', date('Y-m-d H:i:s')]);
    
    echo "✅ Usuarios creados\n";
    
    // 6. Actualizar .env para MySQL
    $envContent = file_get_contents(__DIR__ . '/.env');
    $envContent = str_replace('APP_ENV=demo', 'APP_ENV=development', $envContent);
    file_put_contents(__DIR__ . '/.env', $envContent);
    
    echo "\n🎉 ¡Configuración MySQL completada!\n";
    echo "📍 Base de datos: santa_maria\n";
    echo "👤 Admin: admin@santamariaherbal.co / Admin2026!\n";
    echo "👤 Cliente: cliente@demo.com / Cliente2026!\n";
    echo "🌐 URL: http://localhost:8000\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "\n💡 Solución:\n";
    echo "1. Inicia XAMPP Control Panel\n";
    echo "2. Inicia el servicio MySQL\n";
    echo "3. Ejecuta este script nuevamente\n";
    exit(1);
}
