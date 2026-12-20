<!DOCTYPE html>
<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.course_id, m.title, m.description, m.image, m.alt_text, m.level, m.length, m.MainImage'
    . $fromSql . $whereSql
    . ' ORDER BY m.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$courses = [];
foreach ($rows as $r) {
    $r['alt-text'] = $r['alt_text'];
    $r['category'] = ['level' => $r['level'], 'length' => $r['length']];
    $courses[] = $r;
}
?>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>The Learning Zone</title>
	<link rel="Stylesheet" href="style.css">
</head>
<body>
	<?php
	require_once 'functions.php';
	?>
	<header id="site-header">
		<span id="logo">TLZ</span>

		<nav id="nav-bar">
			<ul class="nav-links">
				<li><a href="#courses">Courses</a></li>
				<li><a href="#resources">Resources</a></li>
				<li><a href="#tutorials">Tutorials</a></li>
				<li><a href="#about">About Us</a></li>
			</ul>	
		</nav>
	</header>
	<main>
		<div class="content">
			<section class="hero">
				<figure class="hero-fig">
					<img src="hero-image.jpg" alt="Image">
					<figcaption>Learn Better. Grow Faster. Achieve More.</figcaption>
				</figure>
				<div class="hero-info">
					<p>YOUR JOURNEY TO KNOWLEDGE STARTS HERE</p>
					<h1> The Learning Zone</h1>
					<p>Discover a world of knowledge with carefully curated learning resources, practical tutorials, free courses, and study materials. Everything you need to support your academic journey, all in one place.</p>
				</div>
			</section>
			<section id="courses">
				<h2>Explore Courses</h2>
				<a href="add.php" class="btn add-bth">Add Course</a>
				<form method="get" action="index.php">
    				<input type="search" name="q" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
    				<select name="filter">
        				<option value="">All</option>
        				<?php foreach (['Beginner', 'Intermediate', 'Expert'] as $l): ?>
            				<option value="<?= $l ?>" <?= $filter === $l ? 'selected' : '' ?>><?= $l ?></option>
        				<?php endforeach; ?>
    				</select>
    				<button type="submit">Search</button>
    				<a href="index.php">Reset</a>
				</form>
				<div class="courses-view">
					<?php foreach ($rows as $row): ?>
						<section class="course">
							<?php
							$src = !empty($row['MainImage'])
    							? 'uploads/' . rawurlencode($row['MainImage'])
    							: rawurlencode($row['image']);
							?>
							<img src="<?= $src ?>" alt="<?= htmlspecialchars($row['title']) ?>">
							<div class="courseBody">
								<h3><?= htmlspecialchars($row['title']) ?></h3>
								<p><?= htmlspecialchars($row['description'] ?? '') ?></p>
								<div class="category">
									<span><?= htmlspecialchars($row['level']) ?></span>
									<span><?= htmlspecialchars($row['length']) ?></span>
								</div>
								<div class='Edit-Delete'>
									<a href="edit.php?id=<?= urlencode($row['course_id']) ?>" class='btn edit-btn'>Edit</a>
									<a href="delete.php?id=<?= urlencode($row['course_id']) ?>" class='btn delete-btn'>Delete</a>
								</div>
							</div>
						</section>
					<?php endforeach; ?>
				</div>
				<?php
				for ($i = 1; $i <= $totalPages; $i++) {
    				$linkParams = ['page' => $i];
    				if ($search !== '') {
        				$linkParams['q'] = $search;
    				}
    				if ($filter !== '') {
        				$linkParams['filter'] = $filter;
    				}
    				$url = 'index.php?' . http_build_query($linkParams);
    				echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
				}
				?>
			</section>
			<section id="resources">
				<h2>Useful Resources</h2>
				<div class="resources-view">
					<?php
					$resources = [
						[
							"title" => "Practice Materials",
							"description" => "Worksheets, exercises, assignments, sample questions, and past examination papers."
						],
						[
							"title" => "Tests & Quizes",
							"description" => "Interactive quizzes, memory cards, vocabulary practice, and topic-based challenges."
						],
						[
							"title" => "Practical Resources",
							"description" => "Coding exercises, templates, project files, case studies, and downloadable datasets."
						]
					]
					?>
					<?php foreach ($resources as $resource):?>
					<section class="resource">
						<h3><?=$resource['title']?></h3>
						<p><?=$resource['description']?><p>
					</section>
					<?php endforeach;?>
				</div>
			</section>
			<section id="tutorials">
				<h2>Tutorials</h2>
				<div class="tutorials-view">
					<section class="tutorial">
						<h3>Video tutorial</h3>
						<p>Introductory learning video</p>
						<video controls>
							<source src="video_tutorial.mp4" type="video/mp4">
							Your browser does not support the video tag...
						</video>
					</section>
					<section class="tutorial">
						<h3>Audio tutorial</h3>
						<p>Introductory learning audio</p>
						<audio controls>
							<source src="audio_tutorial.mp3" type="audio/mpeg">
						</audio>
					</section>
				</div>
			</section>
		</div>
		<aside id="about">
			<h2>About Us</h2>
			<p>
				<b>The Learning zone</b> is a student learning platform for students to improve learning through digitalized methods. We are provide courses, practice resources, tutorials and many more features to enhance your study.
			</p>
			<h3>Our Goal</h3>
			<p>Make studying easier and more efficient.</p>
		</aside>
	</main>
	<footer>
		<h5>The Learning Zone</h5>
		<p>Efficient platform Better Learning</p>
		<p>© 2026 The Learning Zone. All rights reserved.</p>
	</footer>
</body>
</html>