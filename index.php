<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnimeStream - Watch Anime Online Free</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .welcome-text {
            color: #b3b3b3;
            font-size: 0.9rem;
        }
        .welcome-text span {
            color: #5a2e91;
            font-weight: 600;
        }
        .btn-logout {
            background-color: transparent;
            color: #b3b3b3;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid #444;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background-color: #e74c3c;
            color: white;
            border-color: #e74c3c;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        
        <div class="logo" w\>
            <a href="index.php">
            <i class="fas fa-play-circle"></i>
            Anime <span>Stream</span></a>
        </div>
        
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon">
            <i class="fas fa-bars"></i>
        </label>

        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Movies</a></li>
            <li><a href="#">TV Series</a></li>
            <li><a href="#">Most Popular</a></li>
            <li><a href="#">Top Airing</a></li>
        </ul>

        <div class="search-container">
            <input type="text" placeholder="Search anime...">
            <i class="fas fa-search"></i>
        </div>

        <!-- Dynamic navbar: show username + logout if logged in, else show Sign In -->
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <div class="user-menu">
                <p class="welcome-text">Hi, <span><?= htmlspecialchars($_SESSION['username']) ?></span></p>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        <?php else: ?>
            <a href="login.html" class="btn-signin">Sign In</a>
        <?php endif; ?>

        <div class="share-icon"></div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1>Solo Leveling</h1>
            <p>In a world where hunters, humans who possess magical abilities, must battle deadly monsters to protect the human race from certain annihilation, a notoriously weak hunter named Sung Jinwoo finds himself in a struggle for survival.</p>
            <a href="watch (1).html" class="btn-watch">
                <i class="fas fa-play"></i> Watch Now
            </a>
        </div>
    </header>

    <main class="container">
        <!-- Main Content -->
        <div class="main-content">
            
            <!-- Trending Section -->
            <section>
                <div class="section-title">
                    <h2>Trending Anime</h2>
                    <a href="#" class="view-all">View All <i class="fas fa-chevron-right"></i></a>
                </div>
                <div class="anime-grid">
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 12</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.9</span>
                            <img src="jujutsu kaisen.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Jujutsu Kaisen</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 1071</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 9.2</span>
                            <img src="one-piece.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>One Piece</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">Movie</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.5</span>
                            <img src="demon-slayer.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Demon Slayer</h3>
                            <div class="anime-meta"><span>Movie</span><span>117 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 12</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.7</span>
                            <img src="chainsaw-man.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Chainsaw Man</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 12</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.7</span>
                            <img src="mao.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Mao</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.9</span>
                            <img src="naruto.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Naruto Shippuden</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 9.1</span>
                            <img src="fullmetal.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Fullmetal Alchemist: Brotherhood</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 6.9</span>
                            <img src="sword-art.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Sword Art Online</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 6.7</span>
                            <img src="my-hero.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Boku no Hero Academia</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 7.5</span>
                            <img src="mob.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Mob Psycho 100</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 5.5</span>
                            <img src="Kimi.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Kimi no Na wa.</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 9.1</span>
                            <img src="hunter.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Hunter x Hunter (2011)</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.4</span>
                            <img src="psycho.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Psycho-Pass</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 7.0</span>
                            <img src="tokyo-ghoul.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Tokyo Ghoul</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <span class="rating-tag"><i class="fas fa-star"></i> 8.5</span>
                            <img src="aot.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Attack on Titan</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Recently Updated Section -->
            <section>
                <div class="section-title">
                    <h2>Recently Updated</h2>
                    <a href="#" class="view-all">View All <i class="fas fa-chevron-right"></i></a>
                </div>
                <div class="anime-grid">
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 08</span>
                            <img src="spy-x-family.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Spy x Family</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 25</span>
                            <img src="aot.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Attack on Titan</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 04</span>
                            <img src="bleach.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Bleach: TYBW</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                    <div class="anime-card">
                        <div class="poster-wrapper">
                            <span class="episode-tag">EP 12</span>
                            <img src="blue-lock.jpg" alt="Anime Poster">
                        </div>
                        <div class="anime-info">
                            <h3>Blue Lock</h3>
                            <div class="anime-meta"><span>TV</span><span>24 min</span></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3>Top Anime</h3>
                <ul class="top-anime-list">
                    <li>
                        <span class="rank">01</span>
                        <img src="jujutsu kaisen.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>Jujutsu Kaisen</h4><span>TV • 24 eps</span></div>
                    </li>
                    <li>
                        <span class="rank">02</span>
                        <img src="one-piece.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>One Piece</h4><span>TV • 1000+ eps</span></div>
                    </li>
                    <li>
                        <span class="rank">03</span>
                        <img src="chainsaw-man.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>Chainsaw Man</h4><span>TV • 12 eps</span></div>
                    </li>
                    <li>
                        <span class="rank">04</span>
                        <img src="enter.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>Enter the Garden</h4><span>TV • 12 eps</span></div>
                    </li>
                    <li>
                        <span class="rank">05</span>
                        <img src="bking.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>B.king</h4><span>TV • 12 eps</span></div>
                    </li>
                    <li>
                        <span class="rank">06</span>
                        <img src="mao.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>Mao</h4><span>TV • 12 eps</span></div>
                    </li>
                    <li>
                        <span class="rank">07</span>
                        <img src="class.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>Classroom of Elite</h4><span>TV • 12 eps</span></div>
                    </li>
                    <li>
                        <span class="rank">08</span>
                        <img src="chainsaw-man.jpg" class="top-thumb" alt="thumb">
                        <div class="top-info"><h4>Chainsaw Man</h4><span>TV • 12 eps</span></div>
                    </li>
                </ul>
            </div>

            <div class="section">
                <div class="releases"><h3>Spring Season 2026</h3></div>
                <a href="#">
                    <img width="2560" height="1429" src="win.jpg" class="image wp-image-59303 attachment-full size-full" alt="spring anime 2026" style="max-width: 100%; height: auto;" title="Winter Season 2025" decoding="async" loading="lazy">
                </a>
            </div>

            <div class="sidebar-section">
                <h3>Genres</h3>
                <div class="genre-list">
                    <a href="#" class="genre-tag">Action</a>
                    <a href="#" class="genre-tag">Adventure</a>
                    <a href="#" class="genre-tag">Comedy</a>
                    <a href="#" class="genre-tag">Drama</a>
                    <a href="#" class="genre-tag">Fantasy</a>
                    <a href="#" class="genre-tag">Horror</a>
                    <a href="#" class="genre-tag">Mystery</a>
                    <a href="#" class="genre-tag">Romance</a>
                    <a href="#" class="genre-tag">Sci-Fi</a>
                    <a href="#" class="genre-tag">Sports</a>
                    <a href="#" class="genre-tag">Thriller</a>
                </div>
            </div>
        </aside>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <div class="logo">
                    <i class="fas fa-play-circle"></i>
                    Anime<span>Stream</span>
                    <div class="share-icon"></div>
                </div>
                <p style="margin-top: 15px; color: var(--text-muted); font-size: 0.85rem;">
                    AnimeStream is a free anime streaming website where you can watch English subbed and dubbed anime online.
                </p>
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
                        <li><a href="#">Home</a></li>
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
            &copy; 2026 AnimeStream. All rights reserved. This site does not store any files on its server.
            <p>Made with &#10084; by Rajdeep</p>
        </div>
    </footer>

</body>
</html>
