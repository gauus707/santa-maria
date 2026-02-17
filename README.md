# 🌿 Tienda Herbal Santa Maria — Plataforma Web MVC PHP

E-commerce de productos herbales naturales con patrón **MVC + REST API + JWT**.

---

## 📋 Requisitos

| Componente | Versión mínima |
|-----------|---------------|
| PHP       | 8.2+          |
| MySQL     | 8.0+          |
| Apache    | 2.4+ (XAMPP)  |
| Composer  | 2.x           |

---

## ⚡ Instalación en XAMPP (paso a paso)

### 1. Copiar el proyecto

```bash
# Copiar la carpeta completa a:
C:\xampp\htdocs\santa-maria\
```

### 2. Instalar dependencias PHP

```bash
cd C:\xampp\htdocs\santa-maria
composer install
```

### 3. Crear la base de datos

1. Abrir **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Crear base de datos: `santa_maria` con charset `utf8mb4`
3. Importar el archivo: `database/schema.sql`

### 4. Configurar el entorno

```bash
# Editar el archivo .env con tus datos:
DB_HOST=localhost
DB_NAME=santa_maria
DB_USER=root
DB_PASS=           # Dejar vacío en XAMPP por defecto
APP_URL=http://localhost/santa-maria/public
```

### 5. Habilitar mod_rewrite en XAMPP

Editar `C:\xampp\apache\conf\httpd.conf`:
- Buscar: `AllowOverride None` (dentro de `<Directory "C:/xampp/htdocs">`)
- Cambiar a: `AllowOverride All`
- Reiniciar Apache desde el panel de XAMPP

### 6. Abrir la aplicación

```
http://localhost/santa-maria/public
```

---

## 🔑 Usuarios de prueba

| Rol           | Email                        | Contraseña   |
|---------------|------------------------------|--------------|
| Administrador | admin@santamariaherbal.co    | Admin2026!   |
| Cliente demo  | cliente@demo.com             | Cliente2026! |

---

## 📁 Estructura del Proyecto

```
santa-maria/
├── app/
│   ├── Core/           ← Router, Database, Controller, Model base
│   ├── Controllers/    ← Controladores web y API
│   │   └── Api/        ← Controladores REST (JWT)
│   ├── Models/         ← Modelos de BD (User, Product, Cart, Order...)
│   ├── Views/          ← Plantillas PHP
│   │   ├── layouts/    ← Layout principal (main.php)
│   │   ├── auth/       ← Login, registro, recuperar clave
│   │   ├── products/   ← Catálogo, detalle, tarjeta
│   │   ├── cart/       ← Carrito de compras
│   │   └── home/       ← Página de inicio
│   └── Middleware/     ← Auth, Admin, CSRF
├── config/             ← Variables de configuración
├── database/           ← Schema SQL y migraciones
├── public/             ← Document root (index.php + .htaccess)
├── vendor/             ← Dependencias Composer (autogenerado)
├── composer.json
└── .env                ← ⚠️ Nunca subir a git
```

---

## 🌐 API REST

Base URL: `http://localhost/santa-maria/public/api/v1`

### Autenticación
```
POST /auth/register   → Crear cuenta
POST /auth/login      → Login → retorna JWT
POST /auth/logout     → Cerrar sesión
```

### Productos
```
GET    /products           → Catálogo (filtros: q, categoria, indima, precio_min, precio_max)
GET    /products/{id}      → Detalle de producto
POST   /products           → Crear (requiere JWT admin)
PUT    /products/{id}      → Actualizar (requiere JWT admin)
DELETE /products/{id}      → Eliminar (requiere JWT admin)
```

### Carrito
```
GET    /cart          → Ver carrito (requiere JWT)
POST   /cart/add      → Agregar ítem
PUT    /cart/{id}     → Actualizar cantidad
DELETE /cart/{id}     → Eliminar ítem
```

### Pedidos
```
GET  /orders          → Mis pedidos (requiere JWT)
POST /orders          → Crear pedido desde carrito
GET  /orders/{id}     → Detalle de pedido
```

### Ejemplo de petición con JWT:
```bash
curl -X POST http://localhost/santa-maria/public/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@santamariaherbal.co","password":"Admin2026!"}'

# Usar el token retornado:
curl http://localhost/santa-maria/public/api/v1/cart \
  -H "Authorization: Bearer {token}"
```

---

## 🔒 Seguridad implementada

- ✅ **Bcrypt** (costo 12) para contraseñas
- ✅ **CSRF tokens** en todos los formularios POST
- ✅ **PDO Prepared Statements** — sin SQL Injection
- ✅ **htmlspecialchars()** en todas las vistas — sin XSS
- ✅ **JWT HS256** para autenticación de la API
- ✅ **Rate limiting** básico para login (5 intentos)
- ✅ **session_regenerate_id()** al autenticarse
- ✅ **Headers de seguridad** en .htaccess

---

## 📌 Próximos módulos a desarrollar

- [ ] `CheckoutController` + flujo de pago MercadoPago
- [ ] `OrderController` + seguimiento de pedidos
- [ ] `AdminController` + panel de administración
- [ ] `UserController` + perfil y favoritos
- [ ] `BlogController` + artículos herbales
- [ ] `Api/PaymentApiController` + webhook MercadoPago
- [ ] Subida de imágenes de productos
- [ ] Envío de emails con PHPMailer

---

## 🚀 Comandos útiles

```bash
# Iniciar servidor de desarrollo sin Apache
composer start
# → Visitar: http://localhost:8000

# Verificar sintaxis PHP
php -l app/Core/Router.php

# Ver logs de error
tail -f C:\xampp\apache\logs\error.log
```

---

*Tienda Herbal Santa Maria — Medellín, Colombia 🌿*
