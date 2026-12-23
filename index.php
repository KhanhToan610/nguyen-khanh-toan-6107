<?php
require 'includes/db.php';
$pageTitle='Enochisa | Learning Space';
$latest=$pdo->query("SELECT id,title,summary,created_at FROM posts WHERE status='published' ORDER BY created_at DESC LIMIT 3")->fetchAll();
require 'includes/header.php';
?>
<section class="wrap hero">
 <div><div class="eyebrow">Xin chào, mình là Nguyễn Khánh Toàn</div>
 <h1>Learning today.<br><span>Building tomorrow.</span></h1>
 <p>Một không gian ghi lại hành trình học Công nghệ thông tin, khám phá trí tuệ nhân tạo và tìm hiểu cách công nghệ tạo nên những trải nghiệm trò chơi thú vị.</p>
 <a class="btn" href="about.php">Tìm hiểu về mình ↗</a> <a class="btn light" href="subjects.php">Khám phá nội dung</a></div>
 <div class="hero-card"><small>PERSONAL LEARNING JOURNAL · 2026</small><div class="big">01<span style="color:white">/</span>∞</div><div><strong>Learn · Explore · Create</strong><br><small>Ghi chép từng bước tiến bộ</small></div></div>
</section>
<section class="section"><div class="wrap"><div class="section-head"><div><div class="eyebrow">Explore</div><h2>Các khu vực nội dung</h2></div><span class="muted">Một hành trình, nhiều hướng khám phá.</span></div>
<div class="grid">
 <a class="tile" href="about.php"><span class="number">01 / PROFILE</span><h3>Về mình</h3><p>Thông tin cá nhân, định hướng học tập và sở thích công nghệ.</p></a>
 <a class="tile" href="subjects.php"><span class="number">02 / LEARNING</span><h3>Hành trình học tập</h3><p>Các môn đã học và những kiến thức nền tảng đang xây dựng.</p></a>
 <a class="tile" href="projects.php"><span class="number">03 / PROJECTS</span><h3>Sản phẩm & thực hành</h3><p>Lưu lại bài tập, thử nghiệm và dự án trong quá trình học.</p></a>
</div></div></section>
<section class="section"><div class="wrap"><div class="section-head"><div><div class="eyebrow">Latest notes</div><h2>Góc chia sẻ mới nhất</h2></div><a href="blog.php">Xem tất cả ↗</a></div>
<div class="grid"><?php if($latest): foreach($latest as $p): ?><article class="post-card"><span class="meta"><?= e(date('d/m/Y',strtotime($p['created_at']))) ?></span><h3><a href="post.php?id=<?= (int)$p['id'] ?>"><?= e($p['title']) ?></a></h3><p class="muted"><?= e($p['summary']) ?></p></article><?php endforeach; else: ?><div class="empty">Chưa có bài viết. Nội dung sẽ xuất hiện tại đây khi được đăng từ trang Admin.</div><?php endif; ?></div>
</div></section>
<?php require 'includes/footer.php'; ?>
