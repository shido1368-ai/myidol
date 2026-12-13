<?php
declare(strict_types=1);

use MyIdol\Database\Connection;

require_once dirname(__DIR__) . '/src/bootstrap.php';

$databaseReady = false;
try {
    Connection::create()->query('SELECT 1')->fetchColumn();
    $databaseReady = true;
} catch (Throwable $error) {
    error_log('[MyIdol] Database connection check failed: ' . $error->getMessage());
}

$statusText = $databaseReady ? 'Đã kết nối cơ sở dữ liệu' : 'Chưa kết nối cơ sở dữ liệu';
$statusClass = $databaseReady ? 'status status--ok' : 'status status--pending';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Nền tảng MyIdol hỗ trợ streamer và người hâm mộ.">
    <title>MyIdol — Kết nối streamer và người hâm mộ</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/" aria-label="MyIdol trang chủ">
            <span class="brand__mark" aria-hidden="true">M</span>
            <span>myidol</span>
        </a>
        <span class="header-note">Không gian kết nối streamer và người hâm mộ</span>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero__copy">
                <p class="eyebrow">NỀN TẢNG LIVESTREAM</p>
                <h1 id="hero-title">Gần streamer bạn yêu thích hơn.</h1>
                <p class="hero__description">MyIdol đang được xây dựng để giúp streamer quản lý lịch livestream và tạo thêm những khoảnh khắc kết nối với người hâm mộ.</p>
                <div class="hero__actions">
                    <a class="button button--primary" href="#features">Khám phá nền tảng</a>
                    <span class="coming-soon">Đang trong giai đoạn phát triển</span>
                </div>
            </div>
            <div class="hero-card" aria-label="Các tính năng MyIdol đang được lên kế hoạch">
                <div class="hero-card__top"><span class="live-dot"></span><span>MYIDOL COMMUNITY</span></div>
                <div class="avatar-row" aria-hidden="true"><span class="avatar avatar--one">S</span><span class="avatar avatar--two">F</span><span class="avatar avatar--three">♡</span></div>
                <p class="hero-card__title">Những buổi live đáng nhớ</p>
                <p class="hero-card__text">Lịch hẹn, trò chuyện và cộng đồng fan — cùng phát triển tại một nơi.</p>
                <div class="hero-card__footer"><span>Streamer</span><span>Fan</span><span>Cộng đồng</span></div>
            </div>
        </section>

        <section id="features" class="features" aria-labelledby="features-title">
            <div class="section-heading">
                <p class="eyebrow">MYIDOL CÓ GÌ</p>
                <h2 id="features-title">Một nơi cho cả cộng đồng</h2>
            </div>
            <div class="feature-grid">
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">01</span><h3>Lịch livestream</h3><p>Theo dõi lịch và các khung giờ streamer mở đặt trước.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">02</span><h3>Kết nối fan</h3><p>Follow streamer và cập nhật hoạt động của cộng đồng.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">03</span><h3>Không gian trò chuyện</h3><p>Cùng xây dựng cộng đồng an toàn, tôn trọng và vui vẻ.</p></article>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <span>© <?= date('Y') ?> MyIdol</span>
        <span class="<?= $statusClass ?>"><span class="status__dot" aria-hidden="true"></span><?= htmlspecialchars($statusText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </footer>
</body>
</html>
