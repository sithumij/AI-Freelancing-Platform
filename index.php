
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge AI | AI Freelancing Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">
                SkillBridge <span>AI.</span>
            </a>

            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="projects/">Projects</a></li>
                <li><a href="freelancer/">Freelancers</a></li>
                <li><a href="auth/login.php">Login</a></li>
                <li><a href="auth/register.php" class="nav-button">Join Now</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="hero">
            <div class="hero-content">

                <p class="hero-label">YOUR GATEWAY TO AI OPPORTUNITIES</p>

                <h1>
                    Build the Future with
                    <span>AI Talent.</span>
                </h1>

                <p class="hero-description">
                    Connect with talented AI freelancers, discover exciting
                    projects and bring your innovative ideas to life.
                </p>

                <form class="search-bar" action="search.php" method="GET">
                    <select name="category" aria-label="Search category">
                        <option value="projects">Projects</option>
                        <option value="freelancers">Freelancers</option>
                        <option value="skills">AI Skills</option>
                    </select>

                    <input
                        type="search"
                        name="q"
                        placeholder="Search projects, freelancers or AI skills..."
                        aria-label="Search"
                        required
                    >

                    <button type="submit">Search</button>
                </form>

                <div class="hero-buttons">
                    <a href="projects/" class="primary-button">
                        Explore Projects →
                    </a>

                    <a href="freelancer/" class="secondary-button">
                        Find Freelancers
                    </a>
                </div>

                <div class="hero-points">
                    <span>✓ Discover talent</span>
                    <span>✓ Manage projects</span>
                    <span>✓ Grow together</span>
                </div>

            </div>
        </section>

        <section class="features">

            <p class="section-label">WHAT WE OFFER</p>

            <h2>Everything You Need in One Place</h2>

            <p class="section-description">
                A platform designed to connect AI professionals
                with organizations and exciting opportunities.
            </p>

            <div class="feature-container">

                <div class="feature-card">
                    <div class="feature-icon">✦</div>
                    <h3>Find AI Freelancers</h3>
                    <p>
                        Discover talented professionals with
                        different artificial intelligence skills.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">▣</div>
                    <h3>Post Projects</h3>
                    <p>
                        Share your project requirements and
                        connect with suitable AI freelancers.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">↗</div>
                    <h3>Manage Projects</h3>
                    <p>
                        Track project progress, manage proposals
                        and monitor project assignments.
                    </p>
                </div>

            </div>
        </section>

        <section class="cta">
            <h2>Ready to Start Your Next AI Project?</h2>
            <p>
                Join SkillBridge AI and connect with opportunities
                in the world of artificial intelligence.
            </p>
            <a href="auth/register.php" class="primary-button">
                Get Started →
            </a>
        </section>

    </main>

    <footer class="footer">
        <div class="footer-container">

            <div class="footer-about">
                <a href="index.php" class="footer-logo">
                    SkillBridge <span>AI.</span>
                </a>
                <p>
                    Connecting AI talent with opportunities.
                    Discover skilled professionals and bring
                    innovative ideas to life.
                </p>
            </div>

            <div class="footer-links">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="projects/">Explore Projects</a>
                <a href="freelancer/">Find Freelancers</a>
                <a href="auth/register.php">Join Now</a>
            </div>

            <div class="footer-links">
                <h3>For Members</h3>
                <a href="auth/login.php">Login</a>
                <a href="auth/register.php">Create Account</a>
                <a href="projects/">Browse Projects</a>
                <a href="freelancer/">Browse Freelancers</a>
            </div>

            <div class="footer-contact">
                <h3>Contact Us</h3>
                <p>Email: <a href="mailto:skillbridgeai@gmail.com">skillbridgeai@gmail.com</a></p>
                <p>Platform: AI Freelancing Marketplace</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 SkillBridge AI. All rights reserved.</p>
            <p>Connecting AI Talent with Opportunities.</p>
        </div>
    </footer>

</body>
</html>
