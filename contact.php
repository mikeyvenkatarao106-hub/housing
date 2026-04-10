<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Harbor Housing | Contact Us</title>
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
      background: linear-gradient(105deg, #F0F3E8 0%, #FEF9EC 100%);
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
      max-width: 680px;
      margin: 0 auto;
    }

    /* contact two column layout */
    .contact-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      margin: 70px 0 80px;
    }

    .contact-info {
      flex: 1;
      background: white;
      border-radius: 36px;
      padding: 40px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.02);
      border: 1px solid #EFECE3;
    }

    .contact-info h2 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .info-detail {
      margin: 32px 0;
    }

    .info-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      margin-bottom: 28px;
    }

    .info-icon {
      font-size: 1.6rem;
      min-width: 44px;
    }

    .info-item h4 {
      font-weight: 600;
      margin-bottom: 6px;
      font-size: 1.1rem;
    }

    .info-item p, .info-item a {
      color: #4A5B5E;
      text-decoration: none;
      transition: color 0.2s;
    }

    .info-item a:hover {
      color: #2C5F2D;
    }

    .social-links {
      margin-top: 40px;
      display: flex;
      gap: 24px;
    }

    .social-link {
      font-weight: 500;
      color: #2C5F2D;
      text-decoration: none;
      border-bottom: 1px solid #CDDDC4;
    }

    /* contact form */
    .contact-form {
      flex: 1;
      background: white;
      border-radius: 36px;
      padding: 40px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.02);
      border: 1px solid #EFECE3;
    }

    .contact-form h2 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 24px;
    }

    .form-group {
      margin-bottom: 24px;
    }

    label {
      display: block;
      font-weight: 500;
      margin-bottom: 8px;
      color: #1E2A2F;
    }

    input, select, textarea {
      width: 100%;
      padding: 14px 18px;
      border: 1px solid #DDD9CF;
      border-radius: 28px;
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      background-color: #FFFFFF;
      transition: 0.2s;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #2C5F2D;
      box-shadow: 0 0 0 3px rgba(44, 95, 45, 0.1);
    }

    .btn-submit {
      background-color: #2C5F2D;
      color: white;
      border: none;
      padding: 14px 32px;
      border-radius: 40px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.2s;
      width: auto;
      display: inline-block;
    }

    .btn-submit:hover {
      background-color: #1F4520;
      transform: translateY(-2px);
    }

    .form-note {
      font-size: 0.8rem;
      color: #7C8B8B;
      margin-top: 20px;
    }

    /* office map placeholder */
    .map-placeholder {
      background: #E7E9E0;
      border-radius: 28px;
      padding: 48px;
      text-align: center;
      margin: 20px 0 40px;
      color: #3F5A4A;
    }

    .faq-mini {
      margin-top: 40px;
      background: #F9F7EF;
      border-radius: 28px;
      padding: 32px;
    }

    .faq-question {
      font-weight: 700;
      margin-bottom: 8px;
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
      .contact-wrapper {
        gap: 32px;
      }
      .contact-info, .contact-form {
        padding: 28px;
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
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
      </ul>
    </div>
  </div>

  <main>
    <div class="page-header">
      <div class="container">
        <h1>Get in touch</h1>
        <p>Have questions about our properties, leasing process, or partnership opportunities? Our team is ready to help.</p>
      </div>
    </div>

    <div class="container">
      <div class="contact-wrapper">
        <!-- left column: contact info & office -->
        <div class="contact-info">
          <h2>Reach out directly</h2>
          <div class="info-detail">
            <div class="info-item">
              <div class="info-icon">📍</div>
              <div>
                <h4>Main office</h4>
                <p>410 Park Avenue South, Suite 4B<br>New York, NY 10016</p>
              </div>
            </div>
            <div class="info-item">
              <div class="info-icon">📞</div>
              <div>
                <h4>Phone</h4>
                <p><a href="tel:+12125559870">+1 (212) 555-9870</a><br>Mon–Fri, 9am – 6pm EST</p>
              </div>
            </div>
            <div class="info-item">
              <div class="info-icon">✉️</div>
              <div>
                <h4>Email</h4>
                <p><a href="mailto:hello@harborhousing.com">hello@harborhousing.com</a><br>Support: <a href="mailto:tenants@harborhousing.com">tenants@harborhousing.com</a></p>
              </div>
            </div>
          </div>

          <div class="map-placeholder">
            📍 Office location preview — Union Square district
          </div>

          <div class="social-links">
            <a href="#" class="social-link">LinkedIn</a>
            <a href="#" class="social-link">Instagram</a>
            <a href="#" class="social-link">X</a>
          </div>
        </div>

        <!-- right column: contact form -->
        <div class="contact-form">
          <h2>Send a message</h2>
          <form id="contactForm" action="#" method="POST">
            <div class="form-group">
              <label for="name">Full name *</label>
              <input type="text" id="name" name="name" required placeholder="James Carter">
            </div>
            <div class="form-group">
              <label for="email">Email address *</label>
              <input type="email" id="email" name="email" required placeholder="hello@example.com">
            </div>
            <div class="form-group">
              <label for="phone">Phone number</label>
              <input type="tel" id="phone" name="phone" placeholder="(212) 555-1234">
            </div>
            <div class="form-group">
              <label for="inquiry">Inquiry type *</label>
              <select id="inquiry" name="inquiry" required>
                <option value="">Select an option</option>
                <option value="rental">Rental availability</option>
                <option value="support">Tenant support</option>
                <option value="partnership">Partnership / investment</option>
                <option value="other">General question</option>
              </select>
            </div>
            <div class="form-group">
              <label for="message">Message *</label>
              <textarea id="message" name="message" rows="5" required placeholder="Tell us about your housing needs or question..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Submit inquiry</button>
            <div class="form-note">We’ll respond within 24 business hours. Your data is protected.</div>
          </form>
        </div>
      </div>

      <!-- FAQ quick answers -->
      <div class="faq-mini">
        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 24px;">Frequently asked questions</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px,1fr)); gap: 24px;">
          <div>
            <div class="faq-question">How can I schedule a tour?</div>
            <p style="color:#4F6F6F;">Fill out the contact form or call our leasing team. We offer both virtual and in-person tours.</p>
          </div>
          <div>
            <div class="faq-question">Are pets allowed in Harbor properties?</div>
            <p style="color:#4F6F6F;">Yes, most of our buildings are pet-friendly with reasonable policies. Ask about breed restrictions.</p>
          </div>
          <div>
            <div class="faq-question">Do you offer subsidized units?</div>
            <p style="color:#4F6F6F;">We partner with local housing authorities for mixed-income developments. Please inquire directly.</p>
          </div>
        </div>
      </div>

      <!-- additional office hours banner -->
      <div style="background: #FFFFFF; border-radius: 28px; padding: 24px 32px; margin: 50px 0 40px; border:1px solid #EBE8DF; text-align:center;">
        <p style="font-weight:500;">📍 Leasing centers open by appointment — walk-ins welcome Tue & Thu 1PM–4PM</p>
      </div>
    </div>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h4>Harbor Housing</h4>
          <p>Creating homes where communities thrive.</p>
        </div>
        <div class="footer-col">
          <h4>Quick links</h4>
          <a href="index.php">Home</a>
          <a href="solutions.php">Homes & solutions</a>
          <a href="about.php">About us</a>
        </div>
        <div class="footer-col">
          <h4>Legal</h4>
          <a href="#">Privacy policy</a>
          <a href="#">Fair housing notice</a>
          <a href="#">Accessibility</a>
        </div>
      </div>
      <div class="copyright">
        &copy; 2026 Harbor Housing. All rights reserved.
      </div>
    </div>
  </footer>

  <script>
    // simple form handling to avoid page reload (no emoji alerts)
    const form = document.getElementById('contactForm');
    if(form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();
        if(name && email && message) {
          alert('Thank you for reaching out. Our team will get back to you shortly.');
          form.reset();
        } else {
          alert('Please fill in all required fields (name, email, message).');
        }
      });
    }
  </script>
</body>
</html>