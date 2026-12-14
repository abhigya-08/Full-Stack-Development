<!DOCTYPE html>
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
				<div class="courses-view">
					<?php
					$courses = [
						[
							"title" => "Web Development",
							"description" => "Build websites using modern web technologies.",
							"image" => "web-dev.jpg",
							"alt-text" => "Web Development",
							"category"=>[
								"level" => "Beginner",
								"length" => "8 weeks"
							]
						],
						[
							"title" => "Object Oriented Programming",
							"description" => "Learn classes, objects, inheritance, and reusable code.",
							"image" => "oop.jpg",
							"alt-text" => "Object Oriented Programming",
							"category"=>[
								"level" => "Intermediate",
								"length" => "12 weeks"
							]
						],
						[
							"title" => "Mathematics",
							"description" => "Explore algebra, calculus, statistics and geometry.",
							"image" => "math.jpg",
							"alt-text" => "Mathematics",
							"category"=>[
								"level" => "Beginner",
								"length" => "9 weeks"
							]
						],
						[
							"title" => "Machine Learning",
							"description" => "Explore algorithms, data analysis, and intelligent systems that learn from data.",
							"image" => "ml.jpg",
							"alt-text" => "Machine Learning",
							"category"=>[
								"level" => "Expert",
								"length" => "14 weeks"
							]
						],
						[
							"title" => "game Development",
							"description" => "Learn game design, development, mechanics, and interactive experiences.",
							"image" => "game-dev.jpg",
							"alt-text" => "game Development",
							"category"=>[
								"level" => "Intermediate",
								"length" => "10 weeks"
							]
						],
						[
							"title" => "Database Systems",
							"description" => "Learn data storage, SQL, database design, and management.",
							"image" => "database.jpg",
							"alt-text" => "Database Systems",
							"category"=>[
								"level" => "Beginner",
								"length" => "8 weeks"
							]
						]
					];
					?>
					<?php foreach ($courses as $course): ?>
					<section class="course">
						<img src=<?=$course["image"]?> alt=<?=$course['alt-text']?>>
						<div class="courseBody">
							<h3><?=$course["title"]?></h3>
							<p><?=$course["description"]?></p>
							<div class="category">
								<span><?=$course['category']['level']?></span>
								<span><?=$course['category']['length']?></span>
							</div>
						</div>
					</section>
					<?php endforeach;?>
				</div>
				<div class="courseSummeries">
					<?php
					$courseSummaries = getCourseSummaries($courses);
					?>
					<?php foreach ($courseSummaries as $summary):?>
						<li><?=$summary?></li>
					<?php endforeach;?>
					<?php
					$totalWeeks = getTotalWeeks($courses);
					echo "<p>Total study time: " . formatDuration($totalWeeks);
					?>
				</div>
			</section>
			<section id="beginnerCourses">
				<h2>Beginner Courses</h2>
				<div class="courses-view">
					<?php
					$beginnerCourses = getCoursesByLevel($courses,"Beginner")
					?>
					<?php foreach ($beginnerCourses as $course): ?>
					<section class="course">
						<img src=<?=$course["image"]?> alt=<?=$course['alt-text']?>>
						<div class="courseBody">
							<h3><?=$course["title"]?></h3>
							<p><?=$course["description"]?></p>
							<div class="category">
								<span><?=$course['category']['level']?></span>
								<span><?=$course['category']['length']?></span>
							</div>
						</div>
					</section>
					<?php endforeach;?>
				</div>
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