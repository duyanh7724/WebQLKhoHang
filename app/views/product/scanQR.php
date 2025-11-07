<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
  <div class="card shadow-lg rounded-4">
    <div class="card-header bg-success text-white">
      <h3 class="mb-0">📷 Quét mã QR để thêm sản phẩm</h3>
    </div>
    <div class="card-body">
      <div id="reader" style="width: 100%; max-width: 400px; margin: auto;"></div>
      <p id="result" class="mt-3 text-center fw-bold text-primary"></p>
      <div class="text-center mt-4">
        <a href="/webbanhang/Product/list" class="btn btn-secondary">🔙 Quay lại danh sách sản phẩm</a>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
  const html5QrCode = new Html5Qrcode("reader");

  function onScanSuccess(decodedText, decodedResult) {
    html5QrCode.stop();
    document.getElementById("result").innerText = "✅ Đã quét: " + decodedText;
    setTimeout(() => {
      window.location.href = "/webbanhang/Product/add?data=" + encodeURIComponent(decodedText);
    }, 1000);
  }

  html5QrCode.start(
    { facingMode: "environment" },
    {
      fps: 10,
      qrbox: { width: 250, height: 250 }
    },
    onScanSuccess,
    (errorMessage) => {
      // Có thể ghi log lỗi ở đây
    }
  );
</script>

<?php include 'app/views/shares/footer.php'; ?>
