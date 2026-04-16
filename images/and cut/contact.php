<!doctype html>
<html lang="zh-Hant-TW">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="傳香灶腳">
    <meta name="description" content="聯絡傳香灶腳，無論是手工芋粿、肉粽訂購或是大宗採購需求，歡迎隨時與我們聯繫。">
    <title>傳香灶腳-留言聯絡</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="css/custom.css">
</head>
<body>

    <header class="sticky-top shadow-sm">
      <nav class="navbar navbar-expand-lg navbar-dark bg-wood">
        <div class="container-fluid">
          <a class="navbar-brand fw-bold" href="index.html">
            <i class="material-icons" style="vertical-align: middle;">store</i> 傳香灶腳
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
              <li class="nav-item"><a class="nav-link" href="index.html">首頁</a></li>
              <li class="nav-item"><a class="nav-link" href="about.html">關於品牌</a></li>
              <li class="nav-item"><a class="nav-link" href="products.html">產品介紹</a></li>
              <li class="nav-item"><a class="nav-link" href="order.html">訂購資訊</a></li>
              <li class="nav-item"><a class="nav-link" href="safety.html">食安說明</a></li>
              <li class="nav-item"><a class="nav-link active" aria-current="page" href="contact.php">留言聯絡</a></li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h2 class="fw-bold" style="color: #5D4037;">
                        <i class="material-icons" style="vertical-align: middle; color: #D2691E; font-size: 2.5rem;">mail</i> 聯絡我們
                    </h2>
                    <p class="text-muted">有任何產品問題或大宗訂購需求，請填寫下方表單，我們將由專人與您聯繫。</p>
                </div>

                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form action="send_mail.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" style="color: #5D4037;">您的姓名</label>
                                    <input type="text" class="form-control" name="name" placeholder="範例：王小明" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" style="color: #5D4037;">聯絡電話</label>
                                    <input type="tel" class="form-control" name="phone" placeholder="範例：0912-345678" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="color: #5D4037;">電子信箱</label>
                                    <input type="email" class="form-control" name="email" placeholder="範例：service@example.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="color: #5D4037;">詢問類別</label>
                                    <select class="form-select" name="subject">
                                        <option selected>產品訂購諮詢</option>
                                        <option>大宗採購需求</option>
                                        <option>售後服務反應</option>
                                        <option>其他建議</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="color: #5D4037;">留言內容</label>
                                    <textarea class="form-control" name="message" rows="5" placeholder="請輸入您想詢問的詳細內容..."></textarea>
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <button type="submit" class="btn btn-lg text-white px-5 shadow-sm" style="background-color: #D2691E; border-radius: 50px;">
                                        確認送出留言
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row mt-5 text-center">
                    <div class="col-md-4">
                        <i class="material-icons" style="color: #D2691E;">phone_iphone</i>
                        <p class="fw-bold mt-2">聯絡專線</p>
                        <p>09xx-xxx-xxx</p>
                    </div>
                    <div class="col-md-4">
                        <i class="material-icons" style="color: #D2691E;">location_on</i>
                        <p class="fw-bold mt-2">服務據點</p>
                        <p>台中市（傳承三代的味道）</p>
                    </div>
                    <div class="col-md-4">
                        <i class="material-icons" style="color: #D2691E;">schedule</i>
                        <p class="fw-bold mt-2">營業時間</p>
                        <p>週一至週五 09:00 - 18:00</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="container mt-5">
        <hr>
        <div class="d-flex justify-content-between align-items-center pb-4">
            <p class="mb-0 text-muted">傳香灶腳 &copy; 2026 | 手工傳承，新鮮至上</p>
            <a href="#top" class="btn btn-sm text-white shadow-sm" style="background-color: #5D4037; border-radius: 30px;">
                <i class="material-icons" style="vertical-align: middle; font-size: 1rem;">arrow_upward</i>
            </a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>