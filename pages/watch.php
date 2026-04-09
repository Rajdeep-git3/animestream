<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watching Solo Leveling Episode 12 - AnimeStream</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root {
            --primary-color: #5a2e91;
            --secondary-color: #1a1a1a;
            --bg-dark: #0f0f0f;
            --card-bg: #1e1e1e;
            --text-main: #ffffff;
            --text-muted: #b3b3b3;
            --transition: all 0.3s ease;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-dark); color: var(--text-main); line-height: 1.6; overflow-x: hidden; }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        .navbar { position: sticky; top: 0; z-index: 1000; background-color: rgba(26,26,26,0.95); padding: 1rem 5%; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,0.5); backdrop-filter: blur(10px); }
        .logo { font-size: 1.5rem; font-weight: 700; color: var(--primary-color); display: flex; align-items: center; gap: 10px; }
        .logo span { color: var(--text-main); }
        .nav-links { display: flex; gap: 20px; }
        .nav-links a { font-weight: 500; font-size: 0.9rem; transition: var(--transition); }
        .nav-links a:hover { color: var(--primary-color); }
        .search-container { position: relative; width: 300px; }
        .search-container input { width: 100%; padding: 8px 15px 8px 35px; border-radius: 20px; border: none; background-color: #333; color: white; outline: none; }
        .search-container i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        .user-menu { display: flex; align-items: center; gap: 12px; }
        .welcome-text { color: #b3b3b3; font-size: 0.9rem; }
        .welcome-text span { color: var(--primary-color); font-weight: 600; }
        .btn-logout { background-color: transparent; color: #b3b3b3; padding: 8px 18px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; border: 1px solid #444; transition: all 0.3s ease; }
        .btn-logout:hover { background-color: #e74c3c; color: white; border-color: #e74c3c; }
        .btn-signin { background-color: var(--primary-color); color: white; padding: 10px 24px; border-radius: 20px; font-weight: 600; transition: var(--transition); }
        .btn-signin:hover { background-color: #7a42c2; }

        #menu-toggle { display: none; }
        .menu-icon { display: none; font-size: 1.5rem; cursor: pointer; }

        .breadcrumbs { padding: 20px 5%; font-size: 0.85rem; color: var(--text-muted); }
        .breadcrumbs a:hover { color: var(--primary-color); }
        .breadcrumbs span { margin: 0 10px; }

        .watch-container { display: grid; grid-template-columns: 1fr 350px; gap: 30px; padding: 0 5%; margin-bottom: 50px; }
        .video-section { width: 100%; }
        .video-header { margin-bottom: 15px; }
        .video-header h1 { font-size: 1.5rem; font-weight: 600; }
        .video-header span { color: var(--primary-color); }

        .player-wrapper { position: relative; width: 100%; padding-top: 56.25%; background-color: #000; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .player-wrapper iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; }

        .episode-nav { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; background-color: var(--card-bg); padding: 15px 20px; border-radius: 10px; }
        .nav-btn { background-color: #333; padding: 8px 20px; border-radius: 5px; font-size: 0.9rem; font-weight: 500; transition: var(--transition); display: flex; align-items: center; gap: 10px; }
        .nav-btn:hover { background-color: var(--primary-color); }

        .episode-list-container { margin-top: 30px; background-color: var(--card-bg); border-radius: 10px; padding: 20px; }
        .episode-list-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #333; }
        .episode-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(60px, 1fr)); gap: 10px; max-height: 200px; overflow-y: auto; padding-right: 10px; }
        .episode-grid::-webkit-scrollbar { width: 5px; }
        .episode-grid::-webkit-scrollbar-track { background: #1a1a1a; }
        .episode-grid::-webkit-scrollbar-thumb { background: var(--primary-color); border-radius: 10px; }
        .ep-item { background-color: #333; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 5px; font-size: 0.85rem; font-weight: 500; transition: var(--transition); }
        .ep-item:hover, .ep-item.active { background-color: var(--primary-color); }
        .ep-item.active { box-shadow: 0 0 10px rgba(90,46,145,0.5); }

        .anime-details { margin-top: 40px; display: flex; gap: 30px; background-color: var(--card-bg); padding: 30px; border-radius: 10px; }
        .anime-details.has-bg { background-color: transparent; background-size: cover; background-position: center; position: relative; overflow: hidden; }
        .anime-details.has-bg::before { content: ''; position: absolute; inset: 0; background: rgba(0,0,0,0.6); border-radius: 10px; }
        .anime-details.has-bg > * { position: relative; z-index: 1; }
        .details-poster { width: 200px; flex-shrink: 0; }
        .details-poster img { width: 100%; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .details-info h2 { font-size: 1.8rem; margin-bottom: 10px; }
        .meta-row { display: flex; gap: 20px; margin-bottom: 15px; font-size: 0.9rem; color: var(--text-muted); }
        .meta-row span i { color: var(--primary-color); margin-right: 5px; }
        .genre-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .genre-tag { background-color: #333; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; transition: var(--transition); }
        .genre-tag:hover { background-color: var(--primary-color); }
        .description { font-size: 0.95rem; color: var(--text-muted); line-height: 1.8; }

        .sidebar-section { background-color: var(--card-bg); border-radius: 10px; padding: 20px; margin-bottom: 30px; }
        .sidebar-section h3 { font-size: 1.1rem; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #333; }
        .top-anime-list li { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .rank { font-size: 1.2rem; font-weight: 700; color: var(--text-muted); min-width: 25px; }
        .top-thumb { width: 50px; height: 70px; border-radius: 5px; object-fit: cover; }
        .top-info h4 { font-size: 0.85rem; margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .top-info span { font-size: 0.7rem; color: var(--text-muted); }

        .recommended-section { margin-top: 50px; }
        .section-title { margin-bottom: 20px; border-left: 4px solid var(--primary-color); padding-left: 15px; }
        .anime-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
        .anime-card { background-color: var(--card-bg); border-radius: 10px; overflow: hidden; transition: var(--transition); }
        .anime-card:hover { transform: translateY(-5px); }
        .poster-wrapper { position: relative; aspect-ratio: 2/3; overflow: hidden; }
        .poster-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: var(--transition); }
        .anime-card:hover .poster-wrapper img { scale: 1.1; }
        .anime-info { padding: 12px; }
        .anime-info h3 { font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        footer { background-color: var(--secondary-color); padding: 50px 5% 20px; margin-top: 50px; border-top: 1px solid #333; }
        .footer-content { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 30px; margin-bottom: 40px; }
        .footer-logo { flex: 1; min-width: 250px; }
        .footer-links { display: flex; gap: 50px; }
        .footer-col h4 { margin-bottom: 15px; font-size: 1rem; }
        .footer-col ul li { margin-bottom: 8px; font-size: 0.85rem; color: var(--text-muted); }
        .social-icons { display: flex; gap: 15px; margin-top: 20px; }
        .social-icons a { width: 35px; height: 35px; background-color: #333; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: var(--transition); }
        .social-icons a:hover { background-color: var(--primary-color); }
        .copyright { text-align: center; padding-top: 20px; border-top: 1px solid #333; font-size: 0.8rem; color: var(--text-muted); }

        .share-icon { background-image: url(https://media.tenor.com/KUXIWC9D5_UAAAAi/my-hero-academia-boku-no-hero-academia.gif); background-size: cover; background-position: center; width: 60px; height: 60px; flex-shrink: 0; border-radius: 50%; }

        @media (max-width: 1100px) {
            .watch-container { grid-template-columns: 1fr; }
            .sidebar { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        }
        @media (max-width: 768px) {
            .navbar { padding: 1rem 20px; }
            .nav-links { display: none; position: absolute; top: 100%; left: 0; width: 100%; background-color: var(--secondary-color); flex-direction: column; padding: 20px; gap: 15px; text-align: center; }
            #menu-toggle:checked ~ .nav-links { display: flex; }
            .menu-icon { display: block; }
            .search-container { width: 150px; }
            .anime-details { flex-direction: column; align-items: center; text-align: center; }
            .meta-row { justify-content: center; }
            .genre-tags { justify-content: center; }
            .sidebar { grid-template-columns: 1fr; }
            .footer-links { gap: 20px; flex-direction: column; }
        }
        @media (max-width: 480px) {
            .anime-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
            .video-header h1 { font-size: 1.2rem; }
            .nav-btn span { display: none; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <a href="../index.php">
                <i class="fas fa-play-circle"></i>
                Anime<span> Stream</span>
            </a>
        </div>

        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon"><i class="fas fa-bars"></i></label>

        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="#">Movies</a></li>
            <li><a href="#">TV Series</a></li>
            <li><a href="#">Most Popular</a></li>
            <li><a href="#">Top Airing</a></li>
        </ul>

        <div class="search-container">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search anime...">
        </div>

        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <div class="user-menu">
                <p class="welcome-text">Hi, <span><?= htmlspecialchars($_SESSION['username']) ?></span></p>
                <a href="../backend/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        <?php else: ?>
            <a href="../login.php" class="btn-signin">Sign In</a>
        <?php endif; ?>

        <div class="share-icon"></div>
    </nav>

    <div class="breadcrumbs">
        <a href="../index.php">Home</a> <span>/</span> <a href="#">TV Series</a> <span>/</span> <a href="#">Solo Leveling</a> <span>/</span> Episode 12
    </div>

    <main class="watch-container">
        <div class="main-content">

            <section class="video-section">
                <div class="video-header">
                    <h1>Solo Leveling - <span>Episode 12</span></h1>
                </div>
                <div class="player-wrapper">
                    <iframe src="https://gogoanime.me.uk/newplayer.php?id=solo-leveling-18718?ep=114721&type=hd-1&category=dub" frameborder="0" scrolling="no" allowfullscreen></iframe>
                </div>

                <div class="episode-nav">
                    <a href="#" class="nav-btn"><i class="fas fa-backward"></i> <span>Prev</span></a>
                    <div style="display:flex;gap:10px;">
                        <a href="#" class="nav-btn"><i class="fas fa-list"></i> <span>All Episodes</span></a>
                        <a href="#" class="nav-btn"><i class="fas fa-comments"></i> <span>Comments</span></a>
                    </div>
                    <a href="#" class="nav-btn"><span>Next</span> <i class="fas fa-forward"></i></a>
                </div>

                <div class="episode-list-container">
                    <div class="episode-list-header">
                        <h3>List of Episodes</h3>
                        <span style="font-size:0.8rem;color:var(--text-muted);">Current: Ep 12</span>
                    </div>
                    <div class="episode-grid">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <a href="#" class="ep-item <?= $i === 12 ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                    </div>
                </div>
            </section>

            <section class="anime-details has-bg" style="background-image: url(https://aniyuki.com/wp-content/uploads/2025/02/aniyuki-solo-leveling-gif-8.gif);">
                <div class="details-poster">
                    <img src="../assets/images/solo.jpg" alt="Solo Leveling">
                </div>
                <div class="details-info">
                    <h2>Solo Leveling</h2>
                    <div class="meta-row">
                        <span><i class="fas fa-star"></i> 9.1</span>
                        <span><i class="fas fa-calendar"></i> 2024</span>
                        <span><i class="fas fa-clock"></i> 24 min</span>
                        <span><i class="fas fa-closed-captioning"></i> Sub | Dub</span>
                    </div>
                    <div class="genre-tags">
                        <a href="#" class="genre-tag">Action</a>
                        <a href="#" class="genre-tag">Adventure</a>
                        <a href="#" class="genre-tag">Fantasy</a>
                    </div>
                    <p class="description">In a world where hunters must battle deadly monsters, a notoriously weak hunter named Sung Jinwoo finds himself in a struggle for survival. A mysterious program called the System chooses him as its sole player, giving him the rare ability to level up in strength beyond any known limits.</p>
                </div>
            </section>

            <section class="recommended-section">
                <div class="section-title"><h3>You Might Also Like</h3></div>
                <div class="anime-grid">
                    <?php
                    $cards = [
                        ['jujutsu kaisen.jpg', 'Jujutsu Kaisen'],
                        ['chainsaw-man.jpg',   'Chainsaw Man'],
                        ['aot.jpg',            'Attack on Titan'],
                        ['bleach.jpg',         'Bleach: TYBW'],
                        ['mao.jpg',            'Mao'],
                        ['bking.jpg',          'B King'],
                        ['fullmetal.jpg',      'Fullmetal Alchemist'],
                        ['demon-slayer.jpg',   'Demon Slayer'],
                        ['naruto.jpg',         'Naruto'],
                        ['one-piece.jpg',      'One Piece'],
                    ];
                    foreach ($cards as $c): ?>
                        <a href="watch.php" class="anime-card">
                            <div class="poster-wrapper">
                                <img src="../assets/images/<?= $c[0] ?>" alt="<?= $c[1] ?>">
                            </div>
                            <div class="anime-info"><h3><?= $c[1] ?></h3></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="section-title" style="margin-top:40px;"><h3>HOTTEST PICKED ANIME</h3></div>
            <section class="anime-details has-bg" style="background-image: url(https://media.giphy.com/media/KUsBAKV7zBoc1rADlQ/giphy.gif);">
                <div class="details-poster">
                    <img src="../assets/images/demon.jpg" alt="Demon Slayer">
                </div>
                <div class="details-info">
                    <h2>Demon Slayer</h2>
                    <div class="meta-row">
                        <span><i class="fas fa-star"></i> 9.1</span>
                        <span><i class="fas fa-calendar"></i> 2024</span>
                        <span><i class="fas fa-clock"></i> 24 min</span>
                        <span><i class="fas fa-closed-captioning"></i> Sub | Dub</span>
                    </div>
                    <div class="genre-tags">
                        <a href="#" class="genre-tag">Action</a>
                        <a href="#" class="genre-tag">Adventure</a>
                        <a href="#" class="genre-tag">Fantasy</a>
                    </div>
                </div>
            </section>

        </div>

        <aside class="sidebar">
            <div class="sidebar-section">
                <h3>Top Airing</h3>
                <ul class="top-anime-list">
                    <?php
                    $topAiring = [
                        ['jujutsu kaisen.jpg', 'Jujutsu Kaisen', '24 eps'],
                        ['one-piece.jpg',      'One Piece',       '1000+ eps'],
                        ['chainsaw-man.jpg',   'Chainsaw Man',    '12 eps'],
                        ['enter.jpg',          'Enter the Garden','12 eps'],
                        ['bking.jpg',          'B.King',          '12 eps'],
                        ['mao.jpg',            'Mao',             '12 eps'],
                        ['class.jpg',          'Classroom of Elite','12 eps'],
                        ['demon-slayer.jpg',   'Demon Slayer',    '12 eps'],
                    ];
                    foreach ($topAiring as $i => $a): ?>
                        <li>
                            <span class="rank"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
                            <img src="../assets/images/<?= $a[0] ?>" class="top-thumb" alt="<?= $a[1] ?>">
                            <div class="top-info"><h4><?= $a[1] ?></h4><span>TV • <?= $a[2] ?></span></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-section">
                <h3>Most Popular</h3>
                <ul class="top-anime-list">
                    <?php
                    $popular = [
                        ['aot.jpg',          'Attack on Titan', '75 eps'],
                        ['spy-x-family.jpg', 'Spy x Family',    '25 eps'],
                        ['chainsaw-man.jpg', 'Chainsaw Man',    '12 eps'],
                        ['enter.jpg',        'Enter the Garden','12 eps'],
                        ['bking.jpg',        'B.King',          '12 eps'],
                        ['mao.jpg',          'Mao',             '12 eps'],
                        ['class.jpg',        'Classroom of Elite','12 eps'],
                        ['chainsaw-man.jpg', 'Chainsaw Man',    '12 eps'],
                        ['demon-slayer.jpg', 'Demon Slayer',    '12 eps'],
                        ['enter.jpg',        'Enter the Garden','12 eps'],
                    ];
                    foreach ($popular as $i => $a): ?>
                        <li>
                            <span class="rank"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
                            <img src="../assets/images/<?= $a[0] ?>" class="top-thumb" alt="<?= $a[1] ?>">
                            <div class="top-info"><h4><?= $a[1] ?></h4><span>TV • <?= $a[2] ?></span></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-section">
                <h3>Genres</h3>
                <div class="genre-list" style="display:flex;flex-wrap:wrap;gap:8px;">
                    <?php foreach (['Action','Adventure','Comedy','Drama','Fantasy','Horror','Mystery','Romance','Sci-Fi','Sports','Thriller'] as $g): ?>
                        <a href="#" class="genre-tag"><?= $g ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <div class="logo">
                    <i class="fas fa-play-circle"></i>
                    Anime<span>Stream</span>
                </div>
                <p style="margin-top:15px;color:var(--text-muted);font-size:0.85rem;">AnimeStream is a free anime streaming website where you can watch English subbed and dubbed anime online.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-discord"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="#">Movies</a></li>
                        <li><a href="#">TV Series</a></li>
                        <li><a href="#">Popular</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2026 AnimeStream. All rights reserved.
            <p>Made with &#10084; by Rajdeep</p>
        </div>
    </footer>

</body>
</html>
