<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Harbor Housing | About Us – Mission & Team</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', system-ui, 'Segoe UI', Roboto, sans-serif;
      background-color: #FEFCF5;
      color: #1E2A2F;
      line-height: 1.5;
    }

    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 32px;
    }

    /* navigation */
    .navbar {
      background-color: #FFFFFF;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.03);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .nav-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      padding: 18px 0;
    }

    .logo a {
      font-size: 1.8rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      text-decoration: none;
      color: #2C5F2D;
    }

    .logo a:hover {
      color: #1E3F1F;
    }

    .nav-links {
      display: flex;
      gap: 32px;
      list-style: none;
    }

    .nav-links a {
      text-decoration: none;
      font-weight: 500;
      color: #2C3E3F;
      transition: color 0.2s;
      font-size: 1rem;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: #2C5F2D;
      border-bottom: 2px solid #2C5F2D;
      padding-bottom: 4px;
    }

    /* page header */
    .page-header {
      background: linear-gradient(105deg, #EFF3E8 0%, #FEF9EC 100%);
      padding: 70px 0 60px;
      text-align: center;
    }

    .page-header h1 {
      font-size: 3rem;
      font-weight: 800;
      color: #1E2A2F;
      margin-bottom: 16px;
    }

    .page-header p {
      font-size: 1.2rem;
      color: #4F6F6F;
      max-width: 720px;
      margin: 0 auto;
    }

    /* mission section */
    .mission-section {
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      margin: 80px 0;
      align-items: center;
    }

    .mission-text {
      flex: 1;
    }

    .mission-text h2 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 24px;
    }

    .mission-text p {
      color: #4A5B5E;
      margin-bottom: 24px;
      font-size: 1.05rem;
    }

    .mission-stats {
      display: flex;
      gap: 32px;
      margin-top: 32px;
    }

    .stat-item {
      text-align: left;
    }

    .stat-number {
      font-size: 2.2rem;
      font-weight: 800;
      color: #2C5F2D;
    }

    .mission-image {
      flex: 1;
      border-radius: 36px;
      overflow: hidden;
      box-shadow: 0 20px 30px -12px rgba(0,0,0,0.08);
    }

    .mission-image img {
      width: 100%;
      height: auto;
      display: block;
      object-fit: cover;
    }

    /* values grid */
    .values-section {
      background: #F9F7EF;
      border-radius: 48px;
      padding: 60px 48px;
      margin: 40px 0 60px;
    }

    .values-title {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 48px;
    }

    .values-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 40px;
    }

    .value-card {
      text-align: center;
    }

    .value-icon {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .value-card h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 12px;
    }

    .value-card p {
      color: #4F6F6F;
    }

    /* team section */
    .team-section {
      margin: 70px 0 60px;
    }

    .team-title {
      font-size: 2rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 48px;
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 40px;
    }

    .team-member {
      background: white;
      border-radius: 32px;
      padding: 32px 24px;
      text-align: center;
      transition: transform 0.2s;
      box-shadow: 0 8px 20px rgba(0,0,0,0.02);
      border: 1px solid #EFECE3;
    }

    .team-member:hover {
      transform: translateY(-6px);
    }

    .member-photo {
      width: 130px;
      height: 130px;
      background: #E2E6D9;
      border-radius: 50%;
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      font-weight: 500;
      color: #2C5F2D;
    }

    .team-member h3 {
      font-size: 1.4rem;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .member-title {
      color: #2C5F2D;
      font-weight: 600;
      margin-bottom: 12px;
    }

    .member-bio {
      color: #5C6F6F;
      font-size: 0.9rem;
    }

    /* timeline / journey */
    .journey {
      background: white;
      border-radius: 40px;
      padding: 48px;
      margin: 50px 0;
      border: 1px solid #EFECE3;
    }

    .journey h3 {
      font-size: 1.8rem;
      margin-bottom: 32px;
      text-align: center;
    }

    .timeline {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 20px;
    }

    .milestone {
      flex: 1;
      text-align: center;
      padding: 16px;
    }

    .year {
      font-size: 1.6rem;
      font-weight: 800;
      color: #2C5F2D;
    }

    /* cta */
    .cta-about {
      background: #2C5F2D;
      color: white;
      border-radius: 48px;
      padding: 56px 40px;
      text-align: center;
      margin: 40px 0 70px;
    }

    .btn-primary {
      background-color: white;
      color: #2C5F2D;
      border: none;
      padding: 12px 32px;
      border-radius: 40px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.2s;
      display: inline-block;
      text-decoration: none;
    }

    .btn-primary:hover {
      background-color: #FEFCF5;
      transform: translateY(-2px);
    }

    footer {
      background: #1C2B2C;
      color: #D9E0DF;
      padding: 50px 0 30px;
      margin-top: 40px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }

    .footer-col h4 {
      color: white;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .footer-col a, .footer-col p {
      color: #C2CFCE;
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
    }

    .copyright {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid #3F5554;
      font-size: 0.85rem;
    }

    @media (max-width: 800px) {
      .nav-wrapper {
        flex-direction: column;
        gap: 18px;
      }
      .page-header h1 {
        font-size: 2.2rem;
      }
      .container {
        padding: 0 24px;
      }
      .values-section {
        padding: 40px 24px;
      }
      .mission-section {
        gap: 32px;
      }
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="container nav-wrapper">
      <div class="logo"><a href="index.php">Harbor Housing</a></div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="problem.php">Problem</a></li>
        <li><a href="challenges.php">Challenges</a></li>
        <li><a href="solutions.php">Solutions</a></li>
        <li><a href="about.php" class="active">About</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>

  <main>
    <div class="page-header">
      <div class="container">
        <h1>About Harbor Housing</h1>
        <p>We believe that quality housing is a foundation for thriving communities. Our work is driven by empathy, innovation, and a deep commitment to equity.</p>
      </div>
    </div>

    <div class="container">
      <!-- mission + story -->
      <div class="mission-section">
        <div class="mission-text">
          <h2>Our mission: housing as a platform for well-being</h2>
          <p>Founded in 2020, Harbor Housing set out to challenge the status quo of rental living. We combine thoughtful design, technology, and resident-first policies to create spaces where people genuinely want to live.</p>
          <p>From retrofitting older buildings with green technology to developing mixed-income communities, every project is guided by a single question: how can we make housing more accessible, sustainable, and human-centered?</p>
          <div class="mission-stats">
            <div class="stat-item"><div class="stat-number">2,800+</div><div>residents served</div></div>
            <div class="stat-item"><div class="stat-number">14</div><div>cities nationwide</div></div>
            <div class="stat-item"><div class="stat-number">97%</div><div>lease renewal rate</div></div>
          </div>
        </div>
        <div class="mission-image">
          <img src="https://placehold.co/600x500/DDE5D3/2C5F2D?text=Community+Meeting+Space" alt="Modern communal space with residents and plants">
        </div>
      </div>

      <!-- core values -->
      <div class="values-section">
        <div class="values-title">Principles that guide us</div>
        <div class="values-grid">
          <div class="value-card">
            <div class="value-icon">🌱</div>
            <h3>Sustainability</h3>
            <p>We prioritize low-carbon materials, energy efficiency, and green spaces in every development.</p>
          </div>
          <div class="value-card">
            <div class="value-icon">🤝</div>
            <h3>Inclusive access</h3>
            <p>Affordable units, transparent leasing, and partnerships with local housing advocates.</p>
          </div>
          <div class="value-card">
            <div class="value-icon">📈</div>
            <h3>Continuous innovation</h3>
            <p>Smart building technology and data-driven operations to improve resident experience.</p>
          </div>
          <div class="value-card">
            <div class="value-icon">🏘️</div>
            <h3>Community first</h3>
            <p>Events, shared amenities, and resident councils that foster genuine belonging.</p>
          </div>
        </div>
      </div>

      <!-- leadership team -->
      <div class="team-section">
        <div class="team-title">Leadership & visionaries</div>
        <div class="team-grid">
          <div class="team-member">
            <div class="member-photo">EM</div>
            <h3>Elena M. Cruz</h3>
            <div class="member-title">Chief Executive Officer</div>
            <div class="member-bio">Former urban policy director with 15+ years in affordable housing development.</div>
          </div>
          <div class="team-member">
            <div class="member-photo">DR</div>
            <h3>David R. Kim</h3>
            <div class="member-title">Head of Design & Innovation</div>
            <div class="member-bio">Architect focused on sustainable modular construction and adaptive reuse.</div>
          </div>
          <div class="team-member">
            <div class="member-photo">SW</div>
            <h3>Sophia Williams</h3>
            <div class="member-title">Chief Operating Officer</div>
            <div class="member-bio">Previously led operations for national property management firms.</div>
          </div>
          <div class="team-member">
            <div class="member-photo">MJ</div>
            <h3>Marcus Johnson</h3>
            <div class="member-title">Community Partnerships</div>
            <div class="member-bio">Builds relationships with nonprofits, tenant unions, and local governments.</div>
          </div>
        </div>
      </div>

      <!-- journey timeline -->
      <div class="journey">
        <h3>Our journey toward better housing</h3>
        <div class="timeline">
          <div class="milestone"><div class="year">2020</div><div>Founded in Brooklyn, first adaptive reuse project</div></div>
          <div class="milestone"><div class="year">2022</div><div>Launched green retrofit program, cut energy use by 34%</div></div>
          <div class="milestone"><div class="year">2024</div><div>Expanded to 5 new markets, introduced tenant financial wellness program</div></div>
          <div class="milestone"><div class="year">2026</div><div>Certified B Corp pending, goal of 2,000 new affordable units by 2028</div></div>
        </div>
      </div>

      <!-- call to action -->
      <div class="cta-about">
        <h2 style="font-size: 2rem; margin-bottom: 16px;">Join our mission</h2>
        <p style="margin-bottom: 28px; max-width: 550px; margin-left: auto; margin-right: auto;">Whether you're a resident, investor, or advocate — let's build homes that work for everyone.</p>
        <a href="contact.php" class="btn-primary">Get in touch →</a>
      </div>
    </div>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h4>Harbor Housing</h4>
          <p>Building communities with integrity and care.</p>
        </div>
        <div class="footer-col">
          <h4>Learn</h4>
          <a href="about.php">Our story</a>
          <a href="solutions.php">Housing solutions</a>
          <a href="challenges.php">Industry challenges</a>
        </div>
        <div class="footer-col">
          <h4>Connect</h4>
          <a href="contact.php">Contact us</a>
          <a href="#">Press & media</a>
        </div>
      </div>
      <div class="copyright">
        &copy; 2026 Harbor Housing. All rights reserved.
      </div>
    </div>
  </footer>
</body>
</html>