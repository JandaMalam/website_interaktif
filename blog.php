<?php
// blog.php (FINAL FIXED)
include 'config/koneksi.php';
session_start();

// Helper highlight
function highlight_text($text, $q) {
    if ($q === '') return htmlspecialchars($text);
    $q_esc = preg_quote($q, '/');
    return preg_replace_callback("/($q_esc)/iu", function($m){
        return '<mark>' . htmlspecialchars($m[0]) . '</mark>';
    }, htmlspecialchars($text));
}

// --- Ambil parameter GET ---
$q        = trim((string)($_GET['q'] ?? ''));
$page     = max(1, intval($_GET['page'] ?? 1));
$perPage  = intval($_GET['perPage'] ?? 6);
if ($perPage <= 0) $perPage = 6; // ✅ aman dari nol

$offset   = ($page - 1) * $perPage;
$kategori = !empty($_GET['kategori']) ? intval($_GET['kategori']) : null;
$sort     = $_GET['sort'] ?? 'newest';
$tag_id   = !empty($_GET['tag']) ? intval($_GET['tag']) : null;

// --- Sorting ---
switch ($sort) {
  case 'oldest': $orderBy = "a.tanggal ASC"; break;
  case 'title':  $orderBy = "a.judul ASC"; break;
  default:       $orderBy = "a.tanggal DESC"; break;
}

// --- Filter status publish ---
$statusFilter = '';
$colRes = $conn->query("SHOW COLUMNS FROM artikel LIKE 'status'");
if ($colRes && $colRes->num_rows) {
    $statusFilter = " AND a.status='publish' ";
}

// --- WHERE Clause ---
$whereClauses = ["1=1" . $statusFilter];
$params = [];
$types = "";

if ($kategori) {
    $whereClauses[] = "a.kategori_id = ?";
    $params[] = $kategori;
    $types .= 'i';
}
if ($q !== '') {
    $whereClauses[] = "(a.judul LIKE ? OR a.isi LIKE ?)";
    $like = "%$q%";
    $params[] = $like;
    $params[] = $like;
    $types .= 'ss';
}
$extraJoin = "";
if ($tag_id) {
    $extraJoin .= " INNER JOIN artikel_tag atf ON atf.artikel_id=a.id ";
    $whereClauses[] = "atf.tag_id=?";
    $params[] = $tag_id;
    $types .= 'i';
}

$whereSql = implode(" AND ", $whereClauses);

// --- Hitung total data ---
$sqlCount = "SELECT COUNT(DISTINCT a.id) AS cnt FROM artikel a $extraJoin WHERE $whereSql";
$stmtCount = $conn->prepare($sqlCount);
if ($types) $stmtCount->bind_param($types, ...$params);
$stmtCount->execute();
$total = (int)$stmtCount->get_result()->fetch_assoc()['cnt'];
$stmtCount->close();

// --- Ambil data artikel ---
$sql = "SELECT DISTINCT a.*, k.nama_kategori
        FROM artikel a
        LEFT JOIN kategori k ON a.kategori_id=k.id
        $extraJoin
        WHERE $whereSql
        ORDER BY $orderBy
        LIMIT ?,?";
$params2 = $params;
$types2 = $types . 'ii';
$params2[] = $offset;
$params2[] = $perPage;

$stmt = $conn->prepare($sql);
if ($types2) $stmt->bind_param($types2, ...$params2);
$stmt->execute();
$res = $stmt->get_result();

$articles = [];
$articleIds = [];
while ($row = $res->fetch_assoc()) {
    $articles[] = $row;
    $articleIds[] = $row['id'];
}
$stmt->close();

// --- Ambil tag tiap artikel ---
$tagsByArticle = [];
if ($articleIds) {
    $chkTag = $conn->query("SHOW TABLES LIKE 'tag'")->num_rows;
    $chkLink = $conn->query("SHOW TABLES LIKE 'artikel_tag'")->num_rows;
    if ($chkTag && $chkLink) {
        $ph = implode(',', array_fill(0, count($articleIds), '?'));
        $typesTags = str_repeat('i', count($articleIds));
        $sqlTags = "SELECT at.artikel_id, t.id AS tag_id, t.nama_tag
                    FROM artikel_tag at
                    JOIN tag t ON t.id=at.tag_id
                    WHERE at.artikel_id IN ($ph)";
        $stmtT = $conn->prepare($sqlTags);
        $stmtT->bind_param($typesTags, ...$articleIds);
        $stmtT->execute();
        $rT = $stmtT->get_result();
        while ($tr = $rT->fetch_assoc()) {
            $tagsByArticle[$tr['artikel_id']][] = $tr;
        }
        $stmtT->close();
    }
}

// ✅ Pastikan tidak bagi nol
$pages = ($perPage > 0) ? max(1, ceil($total / $perPage)) : 1;

$judulHal = "Blog";
$queryString = $_GET;
unset($queryString['page']);
$baseUrl = 'blog.php';
if ($queryString) $baseUrl .= '?' . http_build_query($queryString);

$breadcrumbs = [
  ['url' => 'index.php', 'label' => 'Home'],
  ['url' => 'blog.php', 'label' => 'Blog']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($judulHal) ?> - Website Interaktif</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar">
  <div class="container">
    <div class="logo">Website Interaktif</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">Tentang</a></li>
      <li><a href="blog.php" class="active">Blog</a></li>
    </ul>
  </div>
</nav>

<div class="blog-header">
  <h2>Blog & Artikel</h2>
  <p>Temukan artikel menarik dan inspiratif.</p>
</div>

<div class="blog-container">
  <aside class="sidebar">
    <h3>Kategori</h3>
    <a class="item <?= empty($_GET['kategori']) ? 'active' : '' ?>" href="blog.php">Semua</a>
    <?php
      $kres = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
      while ($krow = $kres->fetch_assoc()):
    ?>
      <a class="item <?= (!empty($_GET['kategori']) && $_GET['kategori'] == $krow['id']) ? 'active' : '' ?>"
         href="blog.php?<?= http_build_query(array_merge($_GET, ['kategori'=>$krow['id'], 'page'=>1])) ?>">
         <?= htmlspecialchars($krow['nama_kategori']); ?>
      </a>
    <?php endwhile; ?>

    <?php
    $tagCheck = $conn->query("SHOW TABLES LIKE 'tag'")->num_rows ?? 0;
    if ($tagCheck):
      $tres = $conn->query("SELECT t.*, COUNT(at.tag_id) AS cnt FROM tag t LEFT JOIN artikel_tag at ON at.tag_id=t.id GROUP BY t.id ORDER BY cnt DESC LIMIT 10");
      if ($tres->num_rows):
        echo "<hr><h4>Tags Populer</h4>";
        while ($trr = $tres->fetch_assoc()) {
          echo '<a href="blog.php?'.http_build_query(array_merge($_GET,['tag'=>$trr['id'],'page'=>1])).'" class="tag">'.htmlspecialchars($trr['nama_tag']).'</a>';
        }
      endif;
    endif;
    ?>
  </aside>

  <main>
    <div class="breadcrumbs">
      <?php foreach($breadcrumbs as $i => $b): ?>
        <?php if ($i>0) echo " • "; ?>
        <a href="<?= htmlspecialchars($b['url']) ?>"><?= htmlspecialchars($b['label']) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="controls">
      <form method="get" class="search-box">
        <?php foreach($_GET as $k=>$v){ if(in_array($k,['q','page'])) continue; echo '<input type="hidden" name="'.htmlspecialchars($k).'" value="'.htmlspecialchars($v).'">'; } ?>
        <input type="text" name="q" placeholder="Cari artikel..." value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Cari</button>
      </form>

      <form method="get" class="sort-box">
        <?php foreach($_GET as $k=>$v){ if(in_array($k,['sort','page'])) continue; echo '<input type="hidden" name="'.htmlspecialchars($k).'" value="'.htmlspecialchars($v).'">'; } ?>
        <select name="sort" onchange="this.form.submit()">
          <option value="newest" <?= $sort=='newest'?'selected':'' ?>>Terbaru</option>
          <option value="oldest" <?= $sort=='oldest'?'selected':'' ?>>Terlama</option>
          <option value="title" <?= $sort=='title'?'selected':'' ?>>Judul (A-Z)</option>
        </select>
      </form>
    </div>

    <div class="blog-list">
      <?php if (!empty($articles)): foreach ($articles as $row): ?>
        <article class="blog-card">
          <div class="blog-image">
            <?php if (!empty($row['gambar'])): ?>
              <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
            <?php else: ?>
              <img src="assets/no-image.jpg" alt="No Image">
            <?php endif; ?>
          </div>
          <div class="blog-content">
            <h3><?= highlight_text($row['judul'], $q); ?></h3>
            <div class="blog-date">
              <?= date('d M Y', strtotime($row['tanggal'])); ?> |
              <?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?>
            </div>
            <p class="blog-preview"><?= highlight_text(mb_strimwidth(strip_tags($row['isi']), 0, 180, '...'), $q); ?></p>
            <?php if (!empty($tagsByArticle[$row['id']])): ?>
              <?php foreach ($tagsByArticle[$row['id']] as $t): ?>
                <span class="tag"><?= htmlspecialchars($t['nama_tag']); ?></span>
              <?php endforeach; ?>
            <?php endif; ?>
            <div style="margin-top:10px;">
              <a href="detail.php?id=<?= $row['id'] ?>" class="btn">Baca Selengkapnya →</a>
            </div>
          </div>
        </article>
      <?php endforeach; else: ?>
        <p>Tidak ada artikel ditemukan.</p>
      <?php endif; ?>
    </div>

    <?php if ($pages > 1): ?>
      <div class="pagination">
        <?php
        $base = $baseUrl;
        $sep = (strpos($base,'?')===false)?'?':'&';
        ?>
        <?php if ($page>1): ?>
          <a href="<?= $base.$sep.'page='.($page-1) ?>">« Prev</a>
        <?php endif; ?>
        <?php for($i=1;$i<=$pages;$i++): ?>
          <a class="<?= $i==$page?'active':'' ?>" href="<?= $base.$sep.'page='.$i ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page<$pages): ?>
          <a href="<?= $base.$sep.'page='.($page+1) ?>">Next »</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<footer class="footer">
  &copy; <?= date('Y') ?> Website Interaktif. Semua Hak Dilindungi.
</footer>
</body>
</html>