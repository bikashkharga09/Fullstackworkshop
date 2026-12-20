<?php
require 'session_config.php';
require 'connect.php';

$search = textField($_GET, 'q');
$filter = textField($_GET, 'filter');
$page = max(1, (int) textField($_GET, 'page'));
$perPage = 10;

$where = ' WHERE title LIKE :search';
$params = ['search' => '%' . $search . '%'];
if ($filter !== '') {
    $where .= ' AND course_level = :level';
    $params['level'] = $filter;
}

$count = $pdo->prepare('SELECT COUNT(*) FROM Week4Courses' . $where);
$count->execute($params);
$total = $count->fetchColumn();
$pages = max(1, ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT * FROM Week4Courses' . $where .
       ' ORDER BY id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

require 'header.php';
?>
<main>
    <h1>Course modules</h1>
    <form class="search" method="get" action="index.php">
        <input type="search" name="q" placeholder="Search courses" aria-label="Course title"
               value="<?= htmlspecialchars($search) ?>">
        <select name="filter" aria-label="Level">
            <option value="">All levels</option>
            <option <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
            <option <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
        </select>
        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
    </form>

    <?php if (!$courses): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <section class="modules-grid">
        <?php foreach ($courses as $course): ?>
            <article>
                <?php if ($course['image']): ?>
                    <img src="uploads/<?= rawurlencode($course['image']) ?>" alt="">
                <?php endif; ?>
                <h2><?= htmlspecialchars($course['title']) ?></h2>
                <small>
                    <?= htmlspecialchars($course['course_level']) ?> /
                    <?= (int) $course['weeks'] ?> <?= $course['weeks'] == 1 ? 'week' : 'weeks' ?>
                </small>
                <p><?= htmlspecialchars($course['description']) ?></p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a>
                    <a class="delete" href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if ($pages > 1): ?>
        <nav class="pages" aria-label="Pages">
            Page
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <?php $link = http_build_query(['q' => $search, 'filter' => $filter, 'page' => $i]); ?>
                <a class="<?= $i == $page ? 'current' : '' ?>"
                   href="index.php?<?= htmlspecialchars($link) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</main>
</body>
</html>
