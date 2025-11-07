
<?php
require_once 'app/helpers/SessionHelper.php';
SessionHelper::start();

// Nếu đang gọi export CSV/Excel, bỏ qua toàn bộ header để chỉ in dữ liệu
$url   = $_GET['url'] ?? '';
$parts = explode('/', trim($url, '/'));
if (isset($parts[1]) && $parts[1] === 'export') {
    return;
}
$controller = $parts[0] ?? '';
$action     = $parts[1] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý kho hàng</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="/webbanhang/public/css/style.css">
  <style>
      :root {
  --primary-bg: #343a40;
  --primary-text: #ffffff;
  --accent: #f7b600;
  --hover-bg: rgba(247, 182, 0, 0.2);
  --content-bg: #f4f4f7;
  --shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  --transition: all 0.3s ease;
}

body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: var(--content-bg);
}

/* ==== SIDEBAR ==== */
#sidebar {
  position: fixed;
  top: 0; bottom: 0; left: 0;
  background: var(--primary-bg);
  color: var(--primary-text);
  width: 240px;
  transition: width 0.3s;
  z-index: 100;
  overflow-x: hidden;
}

#sidebar.collapsed {
  width: 60px;
}

#sidebar.collapsed:hover {
  width: 240px;
}

/* ==== BRAND ==== */
#sidebar .brand {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 1rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.brand img {
  width: 60px;
  height: auto;
  border-radius: 8px;
  margin-bottom: 0.5rem;
}

.brand-text {
  font-weight: bold;
  color: var(--accent);
  white-space: nowrap;
  transition: var(--transition);
}

#sidebar.collapsed .brand-text {
  opacity: 0;
  width: 0;
  margin: 0;
}

#sidebar.collapsed:hover .brand-text,
#sidebar.expanded .brand-text {
  opacity: 1;
  width: auto;
}

/* ==== SIDEBAR LINKS ==== */
#sidebar a {
  display: flex;
  align-items: center;
  padding: 0.75rem 1rem;
  color: var(--primary-text);
  text-decoration: none;
  transition: background 0.3s;
}

#sidebar a::before {
  content: attr(data-icon);
  display: inline-block;
  width: 24px;
  text-align: center;
  margin-right: 1rem;
  font-size: 1.2rem;
}

.label {
  white-space: nowrap;
  transition: var(--transition);
}

#sidebar.collapsed a .label {
  opacity: 0;
  width: 0;
  margin: 0;
}

#sidebar.collapsed:hover a .label,
#sidebar.expanded a .label {
  opacity: 1;
  width: auto;
  margin-left: 0.5rem;
}

#sidebar a:hover {
  background: var(--hover-bg);
  color: var(--primary-bg);
}

#sidebar a.active {
  background: var(--accent);
  color: var(--primary-bg) !important;
}

/* ==== TOGGLE BUTTON ==== */
.toggle-btn {
  position: fixed;
  top: 1rem;
  left: 1rem;
  background: var(--accent);
  color: var(--primary-bg);
  border: none;
  padding: 0.5rem 0.75rem;
  border-radius: 4px;
  font-size: 1.25rem;
  transition: transform 0.2s;
  z-index: 200;
}

.toggle-btn:hover {
  transform: scale(1.1);
}

/* ==== CONTENT SHIFT ==== */
.content {
  background-color: var(--content-bg);
  padding: 20px;
  border-radius: 10px;
  margin-left: 240px;
  transition: margin-left 0.3s;
}

#sidebar.collapsed ~ .content {
  margin-left: 60px;
}

#sidebar.collapsed:hover ~ .content,
#sidebar.expanded ~ .content {
  margin-left: 240px;
}

/* ==== HERO BANNER ==== */
.hero-banner {
  position: relative;
  height: 300px;
  overflow: hidden;
  border-radius: 1rem;
  margin: 0 0 30px 0;
  padding-top: 5px;
  box-shadow: var(--shadow);
  color: #fff;
  display: <?= ($controller === 'Product' && $action === '') ? 'block' : 'none' ?>;
}

.hero-banner::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 1;
}

.hero-banner .hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  top: 50%;
  transform: translateY(-50%);
}

.hero-banner h1 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.hero-banner p {
  font-size: 1.2rem;
}

.hero-banner img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0;
  transition: opacity 1s ease-in-out;
  z-index: 0;
}

.hero-banner img.active {
  opacity: 1;
}

  </style>
</head>
<body>
 <?php if ($controller === 'Product' && $action === ''): ?>
<!-- 🔶 Thanh thông tin liên hệ SmartStock -->
  <?php if ($controller === 'Product' && $action === ''): ?>
  <div class="bg-dark text-white py-4 border-bottom shadow-sm">
    <div class="container">
      <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
        <div class="d-flex align-items-center mb-3">
          <img src="/webbanhang/public/logo.jpg" alt="Logo" style="height: 75px; border-radius: 12px;">
          <div style="margin-left: 15px;">
            <h4 class="text-warning fw-bold mb-1">SmartStock - Kho hàng thông minh</h4>
            <small class="text-light">Nền tảng quản lý tồn kho, nhập - xuất hàng hóa chuyên nghiệp</small>
          </div>
        </div>
        <div class="text-center flex-fill mb-3">
          <h5 class="text-uppercase fw-bold mb-2 text-light" style="letter-spacing: 0.35px;">Chuyên phân phối hàng chính hãng</h5>
          <div class="d-flex flex-wrap justify-content-center gap-4">
            <?php
            $brands = ['apple'=>'Apple','samsung'=>'Samsung','asus'=>'ASUS','dell'=>'Dell','hp'=>'HP','lenovo'=>'Lenovo','xiaomi'=>'Xiaomi','oppo'=>'OPPO','vivo'=>'Vivo','microsoft'=>'Microsoft'];
            foreach ($brands as $key => $name): ?>
              <div class="text-center" style="min-width: 40px;">
                <img src="/webbanhang/public/brands/<?= $key ?>.jpg" alt="<?= $name ?>" title="<?= $name ?>"
                     class="rounded shadow-sm mb-1" style="height: 32px; object-fit: contain;">
                <div class="text-light" style="font-size: 0.5rem;"><?= $name ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="d-flex gap-2 mb-3 align-items-start">
          <a href="https://www.facebook.com/TheGioiLaptopVN" target="_blank"><img src="/webbanhang/public/facebook.jpg" class="social-icon" alt="Facebook"></a>
          <a href="mailto:info@smartstock.com.vn"><img src="/webbanhang/public/mail.jpg" class="social-icon" alt="Email"></a>
<a href="https://zalo.me" target="_blank"><img src="/webbanhang/public/zalo.jpg" class="social-icon" alt="Zalo"></a>
        </div>
      </div>
      <hr class="text-secondary my-3">
      <div class="d-flex justify-content-between flex-wrap">
        <div>
          <p class="mb-1"><strong>📞 Tổng đài CSKH:</strong> <a href="tel:0966887444" class="text-warning">0966.887.444</a></p>
          <p class="mb-0"><strong>🛠️ Hỗ trợ kỹ thuật:</strong> <a href="tel:02866508683" class="text-warning">02866.508.683</a></p>
        </div>
        <div class="text-end">
          <p class="mb-1"><strong>📍 Văn phòng:</strong> <a href="https://www.google.com/maps/place/Thế+Giới+Laptop" target="_blank" class="text-light">123 Nguyễn Văn Cừ, Q.5</a></p>
          <p class="mb-0"><strong>🕒 Giờ làm việc:</strong> 08:00 – 17:30 (Thứ 2 – Thứ 7)</p>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>


<?php endif; ?>

<style>
  .social-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    box-shadow: 0 0 5px rgba(255,255,255,0.3);
    transition: transform 0.2s ease, box-shadow 0.3s;
    object-fit: cover;
  }
  .social-icon:hover {
    transform: scale(1.15);
    box-shadow: 0 0 10px rgba(255,193,7,0.6);
  }
</style>


<button class="btn toggle-btn d-md-none" onclick="toggleSidebar()">☰</button>

<nav id="sidebar" class="collapsed">
  <div class="brand">
    <img src="/webbanhang/public/a.jpg" alt="SmartStock Logo" style="border-radius: 18px;">
    <span class="brand-text">SmartStock</span>
  </div>
  <a href="/webbanhang/Product" data-icon="📦" class="<?= $controller==='Product' && !$action?'active':'' ?>">
    <span class="label">Sản phẩm</span>
  </a>
  <?php if (SessionHelper::isAdmin()): ?>
    <a href="/webbanhang/Product/add" data-icon="➕" class="<?= $controller==='Product' && $action==='add'?'active':'' ?>">
      <span class="label">Thêm SP</span>
    </a>
    <a href="/webbanhang/Category" data-icon="📂" class="<?= $controller==='Category'?'active':'' ?>">
      <span class="label">Danh mục hàng</span>
    </a>
    <a href="/webbanhang/Supplier" data-icon="🏭" class="<?= $controller==='Supplier'?'active':'' ?>">
      <span class="label">Nhà cung cấp</span>
    </a>
    <a href="/webbanhang/Import" data-icon="📥" class="<?= $controller==='Import'?'active':'' ?>">
      <span class="label">Phiếu nhập</span>
    </a>
    <a href="/webbanhang/Export" data-icon="📤" class="<?= $controller==='Export' ? 'active':'' ?>">
      <span class="label">Phiếu xuất</span>
    </a>
    <a href="/webbanhang/CustomerOrder" data-icon="📃" class="<?= $controller==='CustomerOrder'?'active':'' ?>">
  <span class="label">Đơn hàng KH</span>
</a>

    <a href="/webbanhang/Stats" data-icon="📊" class="<?= $controller==='Stats'?'active':'' ?>">
      <span class="label">Thống kê</span>
    </a>
    <a href="/webbanhang/User/list" data-icon="👨‍💼" class="<?= $controller==='User'?'active':'' ?>">
      <span class="label">Nhân viên</span>
    </a>
  <?php endif; ?>

  <?php if (SessionHelper::isLoggedIn()): ?>
    <a href="/webbanhang/Account/logout" data-icon="🚪"><span class="label">Đăng xuất</span></a>
  <?php else: ?>
    <a href="/webbanhang/Account/login" data-icon="🔑" class="<?= $controller==='Account' && $action==='login' ? 'active' : '' ?>">
      <span class="label">Đăng nhập</span>
    </a>
    <a href="/webbanhang/Account/register" data-icon="📝" class="<?= $controller==='Account' && $action==='register' ? 'active' : '' ?>">
      <span class="label">Đăng ký</span>
    </a>
  <?php endif; ?>
</nav>

<div class="content">
  <div class="hero-banner">
    <div class="hero-content">
      <h1 class="display-5 font-weight-bold">📦 SmartStock</h1>
      <p class="lead">Tối ưu kho hàng – Nâng tầm hiệu suất</p>
    </div>
    <img src="/webbanhang/public/11.jpg" class="active" alt="Slide 1">
    <img src="/webbanhang/public/13.jpg" alt="Slide 2">
    <img src="/webbanhang/public/12.jpg" alt="Slide 3">
  </div>

  <?php if (SessionHelper::isLoggedIn()): ?>
    <div class="alert alert-info text-center font-weight-bold mt-2">
      <?php if (SessionHelper::isAdmin()): ?>
        Xin chào <span class="text-primary">Admin <?= htmlspecialchars($_SESSION['user']->fullname ?? '') ?></span>, chào mừng đã trở lại!
      <?php else: ?>
        Xin chào <span class="text-primary"><?= htmlspecialchars($_SESSION['user']->fullname ?? 'người dùng') ?></span>, chào mừng bạn đã trở lại!
      <?php endif; ?>
    </div>
  <?php endif; ?>
<script>
  function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    sb.classList.toggle('collapsed');
    sb.classList.toggle('expanded');
  }

  let currentIndex = 0;
  const images = document.querySelectorAll('.hero-banner img');
  setInterval(() => {
    images[currentIndex].classList.remove('active');
    currentIndex = (currentIndex + 1) % images.length;
    images[currentIndex].classList.add('active');
  }, 3000);
</script>
