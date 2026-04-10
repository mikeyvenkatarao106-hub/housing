<?php
// challenges.php - Housing Challenges Page
// Dynamic page title and meta description for SEO
$page_title = "Housing Challenges | Understanding Urban Housing Crisis";
$page_description = "Explore the critical challenges facing modern housing: affordability crisis, climate resilience, urban density, and construction sustainability. Data-driven insights for better solutions.";

// Include header (you can create header.php later)
// For now, we'll keep the full HTML but with PHP includes structure
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="description" content="<?php echo $page_description; ?>">
    <meta name="keywords" content="housing challenges, affordable housing crisis, climate resilient housing, urban density, sustainable construction">
    <title><?php echo $page_title; ?> | Habitat Vision</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Additional page-specific styles */
        .challenge-card {
            background: white;
            border-radius: 28px;
            padding: 32px;
            margin-bottom: 32px;
            border: 1px solid #F0E3D8;
            transition: all 0.3s ease;
        }
        .challenge-card:hover {
            transform: translateX(8px);
            border-color: #C17B4C;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
        }
        .challenge-number {
            font-size: 3rem;
            font-weight: 700;
            color: #C17B4C;
            opacity: 0.3;
            font-family: 'Playfair Display', serif;
            line-height: 1;
            margin-bottom: 16px;
        }
        .stat-badge {
            background: #F1E8DF;
            padding: 8px 16px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
            font-size: 0.85rem;
            color: #5C3E2B;
            margin-bottom: 20px;
        }
        .impact-meter {
            background: #F1E8DF;
            border-radius: 20px;
            height: 12px;
            margin: 20px 0;
            overflow: hidden;
        }
        .impact-fill {
            background: #C17B4C;
            height: 100%;
            border-radius: 20px;
            width: 0%;
            transition: width 1s ease;
        }
        .solution-link {
            color: #C17B4C;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
        }
        .solution-link:hover {
            gap: 12px;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-on-scroll {
            animation: fadeInUp 0.6s ease forwards;
        }
    </style>
</head>
<body>

<?php
// Navigation include (you can move this to header.php)
$active_page = 'challenges';
?>

<header>
    <div class="container">
        <div class="navbar">
            <a href="index.php" class="logo">Habitat<span>Vision</span></a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="problem.php">Problem</a></li>
                <li><a href="challenges.php" class="active">Challenges</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="images.php">Gallery</a></li>
            </ul>
        </div>
    </div>
</header>

<main>
    <!-- Page Header -->
    <div class="container">
        <div class="page-header">
            <h1>The housing challenges<br>we must address</h1>
            <div class="section-subhead" style="margin-left: auto; margin-right: auto;">
                Understanding the critical barriers to equitable, sustainable housing is the first step toward meaningful solutions.
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="container">
        <div class="stats-row">
            <div class="stat-item">
                <h3><?php echo number_format(28); ?>%</h3>
                <p>of households spend >30% income on housing</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format(3.8); ?>M</h3>
                <p>new housing units needed by 2030</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format(42); ?>%</h3>
                <p>of global CO2 from buildings</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format(1.6); ?>B</h3>
                <p>people lack adequate housing globally</p>
            </div>
        </div>
    </div>

    <!-- Main Challenges Section -->
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 16px;">Critical barriers to overcome</h2>
        <div class="section-subhead" style="text-align: center; margin-bottom: 48px;">Research-backed insights into today's housing crisis</div>

        <?php
        // PHP Array of challenges with dynamic data
        $challenges = [
            [
                'number' => '01',
                'title' => 'Affordability & Income Disparity',
                'badge' => 'Critical Priority',
                'description' => 'Rising construction costs, land scarcity, and stagnant wages have created an unprecedented affordability gap. In major metropolitan areas, home prices have outpaced income growth by over 300% in the last three decades.',
                'stat_text' => 'Housing wage gap',
                'stat_value' => 78,
                'stat_unit' => '%',
                'impacts' => ['Homelessness', 'Financial strain', 'Intergenerational poverty'],
                'link' => 'solutions.php#affordability'
            ],
            [
                'number' => '02',
                'title' => 'Climate Vulnerability',
                'badge' => 'Environmental Crisis',
                'description' => 'Existing housing stock was not designed for extreme weather events. Flooding, wildfires, heatwaves, and storms are rendering millions of homes uninhabitable while increasing insurance costs and displacement risks.',
                'stat_text' => 'Homes at climate risk',
                'stat_value' => 45,
                'stat_unit' => '%',
                'impacts' => ['Displacement', 'Infrastructure damage', 'Health emergencies'],
                'link' => 'solutions.php#climate'
            ],
            [
                'number' => '03',
                'title' => 'Urban Sprawl & Density Mismanagement',
                'badge' => 'Planning Challenge',
                'description' => 'Inefficient land use and exclusionary zoning have led to car-dependent suburbs, longer commutes, loss of agricultural land, and fragmented communities. Density restrictions worsen housing shortages.',
                'stat_text' => 'Additional density needed',
                'stat_value' => 35,
                'stat_unit' => '%',
                'impacts' => ['Traffic congestion', 'Carbon emissions', 'Social isolation'],
                'link' => 'solutions.php#density'
            ],
            [
                'number' => '04',
                'title' => 'Construction Waste & Carbon Footprint',
                'badge' => 'Sustainability Gap',
                'description' => 'Traditional construction methods generate massive waste and emissions. The building sector accounts for nearly 40% of global energy-related CO2, with concrete and steel production as major contributors.',
                'stat_text' => 'Construction waste reduction needed',
                'stat_value' => 65,
                'stat_unit' => '%',
                'impacts' => ['Resource depletion', 'Landfill pressure', 'High embodied carbon'],
                'link' => 'solutions.php#materials'
            ],
            [
                'number' => '05',
                'title' => 'Housing Stock Deterioration',
                'badge' => 'Maintenance Crisis',
                'description' => 'Aging infrastructure in many communities leads to health hazards like lead paint, mold, poor insulation, and inefficient systems. Retrofitting existing buildings is urgent but underfunded.',
                'stat_text' => 'Homes needing major repairs',
                'stat_value' => 52,
                'stat_unit' => '%',
                'impacts' => ['Health issues', 'Energy waste', 'Disrepair cycle'],
                'link' => 'solutions.php#retrofit'
            ]
        ];

        // Loop through challenges and display them
        foreach ($challenges as $index => $challenge):
        ?>
        <div class="challenge-card animate-on-scroll" style="animation-delay: <?php echo $index * 0.1; ?>s;">
            <div class="challenge-number"><?php echo $challenge['number']; ?></div>
            <div class="stat-badge"><?php echo $challenge['badge']; ?></div>
            <h3 style="font-size: 1.8rem; margin-bottom: 16px;"><?php echo $challenge['title']; ?></h3>
            <p style="color: #5A4738; line-height: 1.6; margin-bottom: 20px;"><?php echo $challenge['description']; ?></p>
            
            <div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-weight: 500;"><?php echo $challenge['stat_text']; ?></span>
                    <span style="font-weight: 700; color: #C17B4C;"><?php echo $challenge['stat_value'] . $challenge['stat_unit']; ?></span>
                </div>
                <div class="impact-meter">
                    <div class="impact-fill" data-width="<?php echo $challenge['stat_value']; ?>"></div>
                </div>
            </div>
            
            <div style="margin: 20px 0;">
                <strong style="color: #3B2E24;">Key impacts:</strong>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 12px;">
                    <?php foreach ($challenge['impacts'] as $impact): ?>
                    <span style="background: #F6EDE4; padding: 6px 14px; border-radius: 30px; font-size: 0.85rem;"><?php echo $impact; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <a href="<?php echo $challenge['link']; ?>" class="solution-link">
                Explore solutions →
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Call to Action: Join the conversation -->
    <div class="container">
        <div class="cta-banner" style="background: linear-gradient(105deg, #5C3E2B 0%, #7A5A44 100%);">
            <h2>Ready to tackle these challenges together?</h2>
            <p>Collaborate with policymakers, developers, and communities to create housing that works for everyone and the planet.</p>
            <a href="contact.php" class="btn-primary btn-light">Join the movement →</a>
        </div>
    </div>

    <!-- Resource Download Section -->
    <div class="container">
        <div style="text-align: center; margin: 60px 0 40px;">
            <h2>Deepen your understanding</h2>
            <div class="section-subhead" style="margin-bottom: 32px;">Access research reports and policy briefs</div>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                <?php
                $resources = [
                    ['name' => 'Housing Affordability Report 2025', 'size' => '2.4 MB'],
                    ['name' => 'Climate Resilient Building Standards', 'size' => '1.8 MB'],
                    ['name' => 'Urban Density Framework', 'size' => '3.1 MB']
                ];
                foreach ($resources as $resource):
                ?>
                <a href="#" class="btn-outline" style="display: inline-flex; align-items: center; gap: 8px;">
                    <span>📄</span> <?php echo $resource['name']; ?> (<?php echo $resource['size']; ?>)
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<!-- Footer -->
<?php include 'footer.php'; ?>

<script>
    // Animate impact meters on scroll
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const fills = entry.target.querySelectorAll('.impact-fill');
                fills.forEach(fill => {
                    const width = fill.getAttribute('data-width');
                    if (width) {
                        fill.style.width = width + '%';
                    }
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.challenge-card').forEach(card => {
        observer.observe(card);
    });
    
    // Scroll animation for cards
    const animateObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-on-scroll');
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.challenge-card').forEach(card => {
        animateObserver.observe(card);
    });
</script>

</body>
</html>