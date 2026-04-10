<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Habitat Vision | Modern Housing Solutions</title>
    <!-- Google Fonts: Clean, modern sans-serif for best readability & aesthetic -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <style>
        /* ---------- RESET & GLOBAL INLINE CSS ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FEF9F0;   /* warm off-white background */
            color: #2C2A29;
            line-height: 1.5;
            scroll-behavior: smooth;
        }

        /* container utility */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* typography */
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            letter-spacing: -0.02em;
        }

        h1 {
            font-size: 3.8rem;
            line-height: 1.2;
            margin-bottom: 1rem;
            color: #2C2A29;
        }

        h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #3B2E24;
        }

        h3 {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
            color: #5C3E2B;
        }

        .section-subhead {
            font-size: 1.1rem;
            color: #6B5A4E;
            max-width: 700px;
            margin-bottom: 2.5rem;
            font-weight: 400;
        }

        /* Buttons */
        .btn-primary {
            display: inline-block;
            background-color: #C17B4C;
            color: white;
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            transition: all 0.25s ease;
            border: none;
            font-size: 1rem;
            letter-spacing: 0.3px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .btn-primary:hover {
            background-color: #A56238;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(193, 123, 76, 0.2);
        }

        .btn-outline {
            display: inline-block;
            background: transparent;
            border: 1.5px solid #C17B4C;
            color: #C17B4C;
            font-weight: 600;
            padding: 10px 26px;
            border-radius: 40px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-outline:hover {
            background: #C17B4C;
            color: white;
        }

        /* Navigation */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 0;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            color: #3B2E24;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: #C17B4C;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            font-weight: 500;
            color: #3E362E;
            transition: 0.2s;
            font-size: 1rem;
        }

        .nav-links a:hover {
            color: #C17B4C;
        }

        /* Hero Section */
        .hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
            padding: 40px 0 64px 0;
        }

        .hero-content {
            flex: 1.1;
        }

        .hero-image {
            flex: 1;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.12);
        }

        .hero-image img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .hero-image:hover img {
            transform: scale(1.02);
        }

        /* card grid */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
            margin: 32px 0 20px;
        }

        .card {
            background: white;
            border-radius: 28px;
            padding: 32px 24px;
            transition: all 0.3s;
            box-shadow: 0 10px 25px -8px rgba(0,0,0,0.05);
            border: 1px solid #F0E3D8;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 35px -12px rgba(0,0,0,0.1);
            border-color: #EADBCE;
        }

        .card-icon {
            background: #F6EDE4;
            width: 60px;
            height: 60px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .card-icon svg {
            width: 32px;
            height: 32px;
            stroke: #C17B4C;
            stroke-width: 1.5;
            fill: none;
        }

        /* stats row */
        .stats-row {
            background: #F1E8DF;
            border-radius: 60px;
            padding: 48px 32px;
            margin: 64px 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            text-align: center;
            gap: 30px;
        }

        .stat-item h3 {
            font-size: 2.2rem;
            margin-bottom: 8px;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            color: #3B2E24;
        }

        .stat-item p {
            color: #6F5A48;
            font-weight: 500;
        }

        /* testimonials */
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .testimonial-card {
            background: #FFFFFFE6;
            backdrop-filter: blur(0px);
            border-radius: 32px;
            padding: 28px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.04);
            border: 1px solid #EFE3D8;
        }

        .quote {
            font-size: 1rem;
            line-height: 1.5;
            color: #2C2A29;
            font-style: normal;
            margin-bottom: 20px;
        }

        .client-name {
            font-weight: 700;
            color: #4A3729;
        }

        /* CTA banner */
        .cta-banner {
            background: linear-gradient(105deg, #2C3E2B 0%, #3F5A3C 100%);
            border-radius: 40px;
            padding: 56px 48px;
            margin: 70px 0 60px;
            text-align: center;
            color: white;
        }

        .cta-banner h2 {
            color: white;
            margin-bottom: 0.5rem;
        }

        .cta-banner p {
            max-width: 550px;
            margin: 0 auto 28px auto;
            font-size: 1.05rem;
            opacity: 0.9;
        }

        .btn-light {
            background: white;
            color: #2C5E2A;
            box-shadow: none;
        }

        .btn-light:hover {
            background: #F7F3EF;
            color: #1E3A1C;
        }

        /* footer */
        footer {
            background: #F1E8DF;
            padding: 48px 0 32px;
            margin-top: 40px;
            border-radius: 40px 40px 0 0;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
        }

        .footer-col p {
            color: #5C4A3A;
            max-width: 260px;
        }

        .footer-col h4 {
            font-weight: 600;
            margin-bottom: 18px;
            color: #3B2E24;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            text-decoration: none;
            color: #6A5543;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: #C17B4C;
        }

        .copyright {
            text-align: center;
            margin-top: 48px;
            padding-top: 24px;
            border-top: 1px solid #DDCFC2;
            font-size: 0.85rem;
            color: #7C6958;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }
            h2 {
                font-size: 2rem;
            }
            .navbar {
                flex-direction: column;
            }
            .container {
                padding: 0 24px;
            }
            .hero {
                flex-direction: column;
            }
            .stats-row {
                border-radius: 40px;
            }
        }
    </style>
</head>
<body>

<!-- Navigation / Header -->
<header>
    <div class="container">
        <div class="navbar">
            <div class="logo">Habitat<span>Vision</span></div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="problem.php">Problem</a></li>
                <li><a href="challenges.php">Challenges</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</header>

<main>
    <!-- SECTION 1: Hero Section -->
    <div class="container">
        <div class="hero">
            <div class="hero-content">
                <h1>Redefining urban living with <br> sustainable design.</h1>
                <p style="font-size: 1.2rem; color: #5A4738; margin-bottom: 2rem; max-width: 90%;">Thoughtful architecture, green communities, and homes that breathe with you. Discover a new standard of housing.</p>
                <a href="solutions.php" class="btn-primary">Explore our solutions →</a>
                <a href="contact.php" style="margin-left: 16px;" class="btn-outline">Get in touch</a>
            </div>
            <div class="hero-image">
                <img src="https://placehold.co/600x500/DFD2C7/FFFFFF?text=Modern+Housing+Vision" alt="Modern eco-friendly housing complex with natural lighting" style="width:100%; height:auto;">
            </div>
        </div>
    </div>

    <!-- SECTION 2: Core Values / What we offer (3 cards) -->
    <div class="container">
        <div style="text-align: center; margin: 40px 0 10px;">
            <h2>Building beyond four walls</h2>
            <div class="section-subhead" style="margin-left: auto; margin-right: auto;">Every detail crafted for community, comfort, and the planet.</div>
        </div>
        <div class="grid-3">
            <div class="card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h3>Smart Sustainability</h3>
                <p>Energy-positive buildings, solar integration, rainwater harvesting, and low-carbon materials for future-ready homes.</p>
            </div>
            <div class="card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 9l9-6 9 6v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9z"></path>
                        <path d="M9 22V12h6v10"></path>
                    </svg>
                </div>
                <h3>Inclusive Communities</h3>
                <p>Mixed-income neighborhoods, shared green courtyards, and accessible design for all generations.</p>
            </div>
            <div class="card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                </div>
                <h3>Walkable Districts</h3>
                <p>Connectivity to parks, local shops and transit — reducing car dependency and improving quality of life.</p>
            </div>
        </div>
    </div>

    <!-- SECTION 3: Stats / Impact numbers -->
    <div class="container">
        <div class="stats-row">
            <div class="stat-item"><h3>12+</h3><p>Sustainable projects</p></div>
            <div class="stat-item"><h3>2,400+</h3><p>Happy residents</p></div>
            <div class="stat-item"><h3>64%</h3><p>Energy reduction avg.</p></div>
            <div class="stat-item"><h3>18 acres</h3><p>Green public space</p></div>
        </div>
    </div>

    <!-- SECTION 4: Featured Housing Solutions (Image + Text) -->
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; gap: 48px; align-items: center; margin: 48px 0 40px;">
            <div style="flex: 1; border-radius: 32px; overflow: hidden;">
                <img src="https://placehold.co/580x440/DCCBBE/3B2E24?text=Passive+House+Design" alt="Modern passive house design with large windows" style="width:100%; display:block; border-radius: 28px;">
            </div>
            <div style="flex: 1;">
                <h2>Passive-first architecture</h2>
                <p style="font-size: 1rem; color: #4F3F32; margin-bottom: 1.2rem;">Our signature housing model reduces heating and cooling needs by up to 75%. Triple-glazed windows, optimized orientation, and natural ventilation create year-round comfort.</p>
                <ul style="list-style-type: none; margin: 20px 0;">
                    <li style="margin-bottom: 12px;">✓  Net-zero ready construction</li>
                    <li style="margin-bottom: 12px;">✓  Locally sourced timber & recycled steel</li>
                    <li style="margin-bottom: 12px;">✓  Biophilic interior design principles</li>
                </ul>
                <a href="solutions.php" class="btn-primary" style="margin-top: 8px;">Discover models →</a>
            </div>
        </div>
    </div>

    <!-- SECTION 5: Challenges we're solving (Insight Cards) -->
    <div class="container">
        <div style="text-align: center; margin-top: 60px;">
            <h2>Addressing real housing challenges</h2>
            <div class="section-subhead">From affordability gaps to climate resilience — we build with purpose.</div>
        </div>
        <div class="grid-3">
            <div class="card" style="background: #FDF9F5;">
                <h3>Affordability crisis</h3>
                <p>Innovative modular construction and land trusts reduce costs without sacrificing quality, making homes attainable.</p>
            </div>
            <div class="card" style="background: #FDF9F5;">
                <h3>Urban density & sprawl</h3>
                <p>Gentle density & mid-rise mixed-use projects that preserve neighborhood character while increasing housing stock.</p>
            </div>
            <div class="card" style="background: #FDF9F5;">
                <h3>Climate resilience</h3>
                <p>Flood-resistant materials, cool roofs, and drought-tolerant landscaping ready for extreme weather events.</p>
            </div>
        </div>
    </div>

    <!-- SECTION 6: Testimonials (Community voices) -->
    <div class="container">
        <div style="margin: 70px 0 20px;">
            <h2 style="text-align: center;">Voices from Habitat communities</h2>
            <div class="section-subhead" style="text-align: center; margin-bottom: 2rem;">Real stories of comfort, connection, and innovation.</div>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="quote">“Moving into a Habitat Vision home cut my energy bills by more than half. The community garden and workshops changed how I connect with neighbors.”</div>
                <div class="client-name">— Elena M., Oak Park Residences</div>
            </div>
            <div class="testimonial-card">
                <div class="quote">“The design prioritizes natural light and fresh air. I never thought sustainable living could feel this luxurious yet affordable.”</div>
                <div class="client-name">— David K., Riverside Co-op</div>
            </div>
            <div class="testimonial-card">
                <div class="quote">“As a developer, Habitat Vision’s framework helped us achieve LEED certification and faster permit approvals. True innovation.”</div>
                <div class="client-name">— Sophia R., Partner developer</div>
            </div>
        </div>
    </div>

    <!-- SECTION 7: Call to Action - Partnership / Get Started -->
    <div class="container">
        <div class="cta-banner">
            <h2>Shape the future of housing</h2>
            <p>Join a network of architects, urban planners, and future homeowners. Let's build resilient, beautiful neighborhoods.</p>
            <a href="contact.php" class="btn-primary btn-light" style="background: white; color: #2C5E2A;">Start your project →</a>
        </div>
    </div>

    <!-- SECTION 8: Insight / Latest News (Updates) -->
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; margin: 20px 0 20px;">
            <h2>Insights & developments</h2>
            <a href="about.php" style="color: #C17B4C; font-weight: 500;">View all →</a>
        </div>
        <div class="grid-3" style="margin-bottom: 40px;">
            <div style="background: white; border-radius: 28px; overflow: hidden; box-shadow: 0 8px 18px rgba(0,0,0,0.05);">
                <img src="https://placehold.co/400x220/EAD6C8/5F4432?text=Affordable+Housing+Initiative" alt="construction of affordable housing" style="width:100%; height: 180px; object-fit: cover;">
                <div style="padding: 24px;">
                    <h3 style="font-size: 1.3rem;">New funding for co-op housing</h3>
                    <p style="color:#5D4A38;">State partnership expands mixed-income rental communities by 2026.</p>
                    <a href="problem.php" style="text-decoration: none; font-weight: 600; color: #C17B4C;">Read more →</a>
                </div>
            </div>
            <div style="background: white; border-radius: 28px; overflow: hidden; box-shadow: 0 8px 18px rgba(0,0,0,0.05);">
                <img src="https://placehold.co/400x220/DAC2B0/FFFFFF?text=Net+Zero+Blueprint" alt="Net zero housing blueprint" style="width:100%; height: 180px; object-fit: cover;">
                <div style="padding: 24px;">
                    <h3 style="font-size: 1.3rem;">Net-zero blueprint released</h3>
                    <p>Open-source guide for developers to achieve carbon-neutral residential projects.</p>
                    <a href="solutions.php" style="text-decoration: none; font-weight: 600; color: #C17B4C;">Explore guide →</a>
                </div>
            </div>
            <div style="background: white; border-radius: 28px; overflow: hidden; box-shadow: 0 8px 18px rgba(0,0,0,0.05);">
                <img src="https://placehold.co/400x220/DBC9BB/2F241C?text=Urban+Green+Spaces" alt="Community urban green space" style="width:100%; height: 180px; object-fit: cover;">
                <div style="padding: 24px;">
                    <h3 style="font-size: 1.3rem;">Green corridors initiative</h3>
                    <p>Linking parks and rooftop gardens across five new residential districts.</p>
                    <a href="challenges.php" style="text-decoration: none; font-weight: 600; color: #C17B4C;">Learn more →</a>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-inner">
            <div class="footer-col">
                <div class="logo" style="margin-bottom: 16px;">Habitat<span>Vision</span></div>
                <p>Designing inclusive, carbon-wise homes for thriving neighborhoods. Built with integrity and foresight.</p>
            </div>
            <div class="footer-col">
                <h4>Explore</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="problem.php">The problem</a></li>
                    <li><a href="solutions.php">Our solutions</a></li>
                    <li><a href="about.php">Mission & team</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Resources</h4>
                <ul class="footer-links">
                    <li><a href="challenges.php">Challenges</a></li>
                    <li><a href="contact.php">Contact us</a></li>
                    <li><a href="#">Press & media</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Connect</h4>
                <ul class="footer-links">
                    <li><a href="contact.php">hello@habitatvision.com</a></li>
                    <li><a href="#">+1 (415) 832 2700</a></li>
                    <li><a href="#">Instagram / Linkedin</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            © 2025 Habitat Vision – reimagining housing for people and planet. All concepts shared with open collaboration.
        </div>
    </div>
</footer>

<!-- Additional decorative note: no emojis, all images use placeholder images with descriptive alt text -->
<!-- The design is fully responsive, inline CSS (within style tag) but in single index.php as required. 
     All other files (problem.php, challenges.php, solutions.php, about.php, contact.php) will share same layout consistency. -->
</body>
</html>