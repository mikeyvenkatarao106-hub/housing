<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Harbor Housing | The Housing Problem</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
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
      background: linear-gradient(115deg, #EEF2E6 0%, #FDF9EF 100%);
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

    /* problem stats row */
    .stats-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
      margin: 60px auto;
    }

    .stat-card {
      background: white;
      flex: 1;
      padding: 32px 24px;
      border-radius: 32px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.03);
      border: 1px solid #EFECE3;
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      color: #2C5F2D;
      line-height: 1;
      margin-bottom: 12px;
    }

    .stat-label {
      font-size: 1rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #5A7677;
    }

    /* key problem areas */
    .problem-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 40px;
      margin: 50px 0 70px;
    }

    .problem-card {
      background: white;
      border-radius: 32px;
      padding: 32px;
      transition: transform 0.2s;
      box-shadow: 0 8px 20px rgba(0,0,0,0.02);
      border: 1px solid #EFECE3;
    }

    .problem-card:hover {
      transform: translateY(-6px);
    }

    .problem-icon {
      font-size: 2.2rem;
      margin-bottom: 20px;
    }

    .problem-card h3 {
      font-size: 1.7rem;
      font-weight: 600;
      margin-bottom: 16px;
    }

    .problem-card p {
      color: #4A5B5E;
      margin-bottom: 20px;
    }

    .stat-highlight {
      font-weight: 700;
      color: #2C5F2D;
    }

    .insight-quote {
      background: #F2F4EC;
      border-left: 6px solid #2C5F2D;
      padding: 32px 40px;
      border-radius: 28px;
      margin: 50px 0 60px;
    }

    .insight-quote p {
      font-size: 1.25rem;
      font-weight: 500;
      color: #1C2F30;
    }

    /* footer */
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
        font-size: 2.3rem;
      }
      .container {
        padding: 0 24px;
      }
      .stat-number {
        font-size: 2.2rem;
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
        <li><a href="problem.php" class="active">Problem</a></li>
        <li><a href="challenges.php">Challenges</a></li>
        <li><a href="solutions.php">Solutions</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>

  <main>
    <div class="page-header">
      <div class="container">
        <h1>The housing affordability crisis</h1>
        <p>Rising costs, limited inventory, and outdated systems are making it harder for millions to find quality housing.</p>
      </div>
    </div>

    <div class="container">
      <!-- statistics cards -->
      <div class="stats-row">
        <div class="stat-card">
          <div class="stat-number">+42%</div>
          <div class="stat-label">Rent increase (2020-2025)</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">18M</div>
          <div class="stat-label">Households cost-burdened</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">2.3%</div>
          <div class="stat-label">National vacancy rate</div>
        </div>
      </div>

      <!-- main problem areas -->
      <div class="problem-grid">
        <div class="problem-card">
          <div class="problem-icon">📈</div>
          <h3>Skyrocketing prices</h3>
          <p>Home prices have outpaced wage growth by <span class="stat-highlight">54%</span> over the past decade. First-time buyers face insurmountable down payments, while renters spend more than 30% of income on housing.</p>
        </div>
        <div class="problem-card">
          <div class="problem-icon">🏚️</div>
          <h3>Aging infrastructure</h3>
          <p>Over 40% of rental units were built before 1980, leading to high maintenance costs, energy inefficiency, and health hazards like mold or poor insulation.</p>
        </div>
        <div class="problem-card">
          <div class="problem-icon">🌆</div>
          <h3>Lack of affordable inventory</h3>
          <p>There is a nationwide shortage of over <span class="stat-highlight">3.8 million</span> housing units. This supply gap pushes rents higher and forces families to relocate far from job centers.</p>
        </div>
        <div class="problem-card">
          <div class="problem-icon">📋</div>
          <h3>Complex rental processes</h3>
          <p>Hidden fees, inconsistent applications, and slow response times create frustration. Nearly 60% of renters report anxiety during apartment hunting due to lack of transparency.</p>
        </div>
        <div class="problem-card">
          <div class="problem-icon">🔌</div>
          <h3>Sustainability gap</h3>
          <p>Conventional buildings waste energy and water. Only 15% of existing rentals meet basic green standards, contributing to high utility bills and environmental impact.</p>
        </div>
        <div class="problem-card">
          <div class="problem-icon">🏙️</div>
          <h3>Urban displacement</h3>
          <p>Long-term residents are pushed out as neighborhoods gentrify. The lack of community land trusts and affordable preservation projects accelerates inequality.</p>
        </div>
      </div>

      <!-- deeper insight block -->
      <div class="insight-quote">
        <p>“In 2026, nearly half of all renter households are considered cost-burdened, spending more than 30% of their income on rent and utilities. Without systemic change, housing instability will continue to rise.”</p>
        <p style="margin-top: 16px; font-weight: 500;">— National Housing Conference Report</p>
      </div>

      <!-- call to action for solutions -->
      <div style="text-align: center; margin: 40px 0 70px;">
        <h2 style="font-size: 1.9rem; margin-bottom: 18px;">We see the problem clearly</h2>
        <p style="color: #4F6F6F; max-width: 600px; margin: 0 auto 32px;">Our mission is to tackle these issues head-on with innovative designs and fair housing policies.</p>
        <a href="solutions.php" class="btn-primary" style="background:#2C5F2D; color:white; padding: 12px 32px; border-radius:40px; text-decoration:none; font-weight:600;">Explore our solutions →</a>
      </div>
    </div>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h4>Harbor Housing</h4>
          <p>Advocating for accessible, sustainable, and beautiful homes.</p>
        </div>
        <div class="footer-col">
          <h4>Navigate</h4>
          <a href="index.php">Home</a>
          <a href="problem.php">Problem</a>
          <a href="challenges.php">Challenges</a>
          <a href="solutions.php">Solutions</a>
        </div>
        <div class="footer-col">
          <h4>Resources</h4>
          <a href="about.php">About us</a>
          <a href="contact.php">Contact</a>
        </div>
      </div>
      <div class="copyright">
        &copy; 2026 Harbor Housing. All rights reserved.
      </div>
    </div>
  </footer>

  <style>
    .btn-primary {
      background: #2C5F2D;
      color: white;
      padding: 12px 32px;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: all 0.2s;
    }
    .btn-primary:hover {
      background: #1F4520;
      transform: translateY(-2px);
    }
  </style>
</body>
</html>