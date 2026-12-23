<?php require 'includes/db.php'; $pageTitle='Học tập | Enochisa'; require 'includes/header.php';
$subjects=['Nhập môn lập trình C++','Phần cứng máy tính','Tin học ứng dụng','Toán cao cấp','Toán rời rạc','Cấu trúc dữ liệu và giải thuật','Cơ sở dữ liệu','Thiết kế web','Vật lý đại cương','Hệ quản trị cơ sở dữ liệu','PHP','Lập trình hướng đối tượng','Quản trị hệ thống mạng Windows'];
?>
<section class="wrap page-intro"><div class="eyebrow">02 / Learning path</div><h1>Hành trình học tập</h1><p class="muted">Những học phần đã tiếp cận trong quá trình học Công nghệ thông tin.</p></section>
<section class="wrap content"><div class="grid"><?php foreach($subjects as $i=>$s): ?><article class="tile"><span class="number"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?> / SUBJECT</span><h3><?= e($s) ?></h3><p>Kiến thức nền tảng ở mức cơ bản đến trung bình.</p></article><?php endforeach; ?></div></section>
<?php require 'includes/footer.php'; ?>
