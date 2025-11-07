<?php include 'app/views/shares/header.php'; ?>

<h1 class="mb-4 fw-bold"><i class="fas fa-warehouse me-2"></i>Thống kê tổng hợp</h1>

<!-- 🔹 A. THỐNG KÊ NHANH -->
<div class="row g-3 mb-4">
  <div class="col-lg-3 col-md-6">
    <div class="card text-white bg-primary shadow h-100">
      <div class="card-body text-center">
        <h6><i class="fas fa-boxes me-1"></i> Sản phẩm tồn kho</h6>
        <h3 class="fw-bold"><?= number_format($totalStock) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="card text-white bg-warning shadow h-100">
      <div class="card-body text-center">
        <h6><i class="fas fa-truck-loading me-1"></i> Nhà cung cấp</h6>
        <h3 class="fw-bold"><?= $totalSuppliers ?></h3>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="card text-white bg-dark shadow h-100">
      <div class="card-body text-center">
        <h6><i class="fas fa-coins me-1"></i> Doanh thu tháng <?= date('m') ?></h6>
        <h4 class="fw-bold"><?= number_format($revenue ?? 0) ?> đ</h4>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="card text-white bg-success shadow h-100">
      <div class="card-body text-center">
        <h6><i class="fas fa-fire me-1"></i> Bán chạy nhất</h6>
        <div class="small"><?= $bestSelling['name'] ?? 'Chưa có dữ liệu' ?></div>
        <div>Số lượng: <strong><?= $bestSelling['sold'] ?? 0 ?></strong></div>
      </div>
    </div>
  </div>
</div>

<!-- 🔹 B. BIỂU ĐỒ -->
<div class="row g-3 mb-3">
  <div class="col-lg-6 col-md-12">
    <div class="card p-3 shadow-sm h-100">
      <h6 class="mb-3"><i class="fas fa-chart-line me-1"></i> Phiếu xuất theo tháng</h6>
      <div style="height: 250px;"><canvas id="exportLineChart"></canvas></div>
    </div>
  </div>
  <div class="col-lg-6 col-md-12">
    <div class="card p-3 shadow-sm h-100">
      <h6 class="mb-3"><i class="fas fa-file-import me-1"></i> Phiếu nhập theo sản phẩm</h6>
      <div style="height: 250px;"><canvas id="importBarChart"></canvas></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6 col-md-12">
    <div class="card p-3 shadow-sm h-100">
      <h6 class="mb-3"><i class="fas fa-box-open me-1"></i> Phiếu xuất theo sản phẩm</h6>
      <div style="height: 250px;"><canvas id="exportBarChart"></canvas></div>
    </div>
  </div>
  <div class="col-lg-6 col-md-12">
    <div class="card p-3 shadow-sm h-100">
      <h6 class="mb-3"><i class="fas fa-chart-pie me-1"></i> Tỉ lệ sản phẩm theo danh mục</h6>
      <div style="height: 250px;"><canvas id="pieChart"></canvas></div>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  function getMaxYAxis(values) {
    const max = Math.max(...values);
    return (max <= 10) ? 10 : Math.ceil(max / 10) * 10;
  }

  // 1. Phiếu xuất theo tháng
  const exportLabels = <?= json_encode(array_column($exportStats, 'month')) ?>;
  const exportValues = <?= json_encode(array_column($exportStats, 'count')) ?>;
  const maxYExport = getMaxYAxis(exportValues);
  new Chart(document.getElementById('exportLineChart'), {
    type: 'line',
    data: {
      labels: exportLabels,
      datasets: [{
        label: 'Phiếu xuất',
        data: exportValues,
        borderColor: '#ff5722',
        tension: 0.4,
        fill: false
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: { beginAtZero: true, max: maxYExport }
      }
    }
  });

  // 2. Phiếu nhập theo sản phẩm
  fetch('/webbanhang/stats/importProductChart')
    .then(res => res.json())
    .then(data => {
      const labels = data.map(x => x.product_name);
      const counts = data.map(x => x.total_quantity);
      const maxY = getMaxYAxis(counts);

      new Chart(document.getElementById('importBarChart'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Số phiếu nhập',
            data: counts,
            backgroundColor: '#8bc34a',
            maxBarThickness: 40
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: { y: { beginAtZero: true, max: maxY } }
        }
      });
    });

  // 3. Phiếu xuất theo sản phẩm
  fetch('/webbanhang/stats/exportProductChart')
    .then(res => res.json())
    .then(data => {
      const labels = data.map(x => x.product_name);
      const counts = data.map(x => x.total_quantity);
      const maxY = getMaxYAxis(counts);

      new Chart(document.getElementById('exportBarChart'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Số phiếu xuất',
            data: counts,
            backgroundColor: '#3f51b5',
            maxBarThickness: 40
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: { y: { beginAtZero: true, max: maxY } }
        }
      });
    });

  // 4. Pie chart
  new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: <?= json_encode(array_column($categoryStats, 'category')) ?>,
      datasets: [{
        data: <?= json_encode(array_column($categoryStats, 'total')) ?>,
        backgroundColor: ['#f44336', '#2196f3', '#ffc107', '#4caf50', '#9c27b0']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
</script>

<?php include 'app/views/shares/footer.php'; ?>
