<?php
// solutions.php - Housing Solutions Page
$page_title = "Housing Solutions | Sustainable & Affordable Housing Innovations";
$page_description = "Discover innovative solutions to housing challenges: passive house design, modular construction, community land trusts, green retrofits, and policy recommendations.";

// PHP array for solution categories
$solutions = [
    'design' => [
        'title' => 'Passive House & Net-Zero Design',
        'icon' => '🏗️',
        'description' => 'Buildings that produce as much energy as they consume through superior insulation, airtight construction, and renewable integration.',
        'features' => [
            'Triple-glazed windows',
            'Heat recovery ventilation',
            'Solar-ready orientation',
            'Thermal bridge-free design'
        ],
        'savings' => '75% energy reduction',
        'color' => '#C17B4C'
    ],
    'materials' => [
        'title' => 'Low-Carbon & Circular Materials',
        'icon' => '♻️',
        'description' => 'Sustainable material choices that reduce embodied carbon and enable deconstruction and reuse at end-of-life.',
        'features' => [
            'Cross-laminated timber',
            'Recycled steel framing',
            'Hempcrete insulation',
            'Low-VOC finishes'
        ],
        'savings' => '42% less embodied carbon',
        'color' => '#6B8A5E'
    ],
    'community' => [
        'title' => 'Community Land Trusts',
        'icon' => '🤝',
        'description' => 'Nonprofit organizations that acquire and steward land for permanently affordable housing, removing land from speculative markets.',
        'features' => [
            'Perpetual affordability',
            'Resident governance',
            'Shared equity models',
            'Anti-displacement protection'
        ],
        'savings' => '30-50% lower home prices',
        'color' => '#5C7A9E'
    ],
    'density' => [
        'title' => 'Gentle Density & Missing Middle',
        'icon' => '🏘️',
        'description' => 'Duplexes, triplexes, courtyard apartments, and accessory dwelling units that fit within existing neighborhoods.',
        'features' => [
            'Zoning reform support',
            'Infill development',
            'Walkable transit-oriented design',
            'Mixed-income integration'
        ],
        'savings' => '3x housing units per acre',
        'color' => '#A58E6F'
    ],
    'retrofit' => [
        'title' => 'Deep Energy Retrofits',
        'icon' => '🔧',
        'description' => 'Comprehensive upgrades to existing buildings that dramatically improve efficiency, comfort, and health.',
        'features' => [
            'Exterior insulation',
            'Heat pump installation',
            'Air sealing',
            'Ventilation upgrades'
        ],
        'savings' => '60% energy use reduction',
        'color' => '#8B6B4F'
    ],
    'policy' => [
        'title' => 'Inclusive Zoning & Housing Policy',
        'icon' => '📋',
        'description' => 'Policy frameworks that mandate affordable units, streamline approvals, and incentivize sustainable development.',
        'features' => [
            'Inclusionary zoning',
            'Impact fee waivers',
            'Fast-track permitting',
            'Density bonuses'
        ],
        'savings' => '40% faster approvals',
        'color' => '#C17B4C'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="description" content="<?php echo $page_description; ?>">
    <meta name="keywords" content="sustainable housing solutions, affordable housing, passive house, modular construction, green building, housing policy">
    <title><?php echo $page_title; ?> | Habitat Vision</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .solution-card {
            background: white;
            border-radius: 32px;
            padding: 36px;
            margin-bottom: 40px;
            border: 1px solid #F0E3D8;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        .solution-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 45px -20px rgba(0,0,0,0.15);
        }
        .solution-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .feature-list {
            list-style: none;
            margin: 24px 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }
        .feature-list li {
            padding-left: 24px;
            position: relative;
        }
        .feature-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #C17B4C;
            font-weight: bold;
        }
        .savings-badge {
            background: #F1E8DF;
            border-radius: 40px;
            padding: 8px 20px;
            display: inline-block;
            font-weight: 700;
            color: #5C3E2B;
            margin: 16px 0;
        }
        .case-study {
            background: #FEF9F0;
            border-radius: 24px;
            padding: 24px;
            margin-top: 24px;
            border-left: 4px solid #C17B4C;
        }
        .pillar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
            margin: 48px 0;
        }
        .pillar {
            text-align: center;
            padding: 24px;
            background: white;
            border-radius: 28px;
            border: 1px solid #F0E3D8;
        }
        .pillar-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #C17B4C;
            font-family: 'Playfair Display', serif;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .solution-card {
            opacity: 0;
            animation: slideUp 0.6s ease forwards;
        }
        .solution-card:nth-child(1) { animation-delay: 0.1s; }
        .solution-card:nth-child(2) { animation-delay: 0.2s; }
        .solution-card:nth-child(3) { animation-delay: 0.3s; }
        .solution-card:nth-child(4) { animation-delay: 0.4s; }
        .solution-card:nth-child(5) { animation-delay: 0.5s; }
        .solution-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="navbar">
            <a href="index.php" class="logo">Habitat<span>Vision</span></a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="problem.php">Problem</a></li>
                <li><a href="challenges.php">Challenges</a></li>
                <li><a href="solutions.php" class="active">Solutions</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="images.php">Gallery</a></li>
            </ul>
        </div>
    </div>
</header>

<main>
    <!-- Hero Section -->
    <div class="container">
        <div class="page-header" style="padding: 40px 0 30px;">
            <h1>Proven solutions for<br>a housing-secure future</h1>
            <div class="section-subhead" style="margin-left: auto; margin-right: auto;">
                From design innovation to policy reform — actionable strategies that work at scale.
            </div>
        </div>
    </div>

    <!-- Impact Metrics -->
    <div class="container">
        <div class="stats-row">
            <div class="stat-item">
                <h3><?php echo number_format(150000); ?>+</h3>
                <p>homes built using these methods</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format(45); ?>%</h3>
                <p>average cost reduction</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format(62); ?>%</h3>
                <p>lower carbon footprint</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format(28); ?></h3>
                <p>partner organizations</p>
            </div>
        </div>
    </div>

    <!-- Solutions Grid -->
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 16px;">Integrated solution framework</h2>
        <div class="section-subhead" style="text-align: center; margin-bottom: 48px;">Six interconnected approaches for systemic change</div>

        <?php foreach ($solutions as $key => $solution): ?>
        <div class="solution-card" id="<?php echo $key; ?>">
            <div class="solution-icon"><?php echo $solution['icon']; ?></div>
            <h2 style="font-size: 1.8rem; margin-bottom: 12px;"><?php echo $solution['title']; ?></h2>
            <p style="color: #5A4738; line-height: 1.6; max-width: 80%;"><?php echo $solution['description']; ?></p>
            
            <div class="savings-badge">
                💡 Key impact: <?php echo $solution['savings']; ?>
            </div>
            
            <ul class="feature-list">
                <?php foreach ($solution['features'] as $feature): ?>
                <li><?php echo $feature; ?></li>
                <?php endforeach; ?>
            </ul>
            
            <div class="case-study">
                <strong style="color: #C17B4C;">📋 Case study snapshot</strong>
                <p style="margin-top: 8px; font-size: 0.95rem;">
                    <?php
                    $case_studies = [
                        'design' => 'Evergreen Terraces achieved net-zero energy with 40% lower operating costs over 5 years.',
                        'materials' => 'Riverside Commons used CLT, reducing construction time by 30% and carbon by 52%.',
                        'community' => 'Oak Park CLT kept homes affordable for 200+ families, with zero foreclosures since 2015.',
                        'density' => 'Portland Missing Middle project added 85 units on 2 acres while preserving neighborhood character.',
                        'retrofit' => 'Denver deep retrofit cut energy bills by 68% for 150 low-income households.',
                        'policy' => 'Austin’s zoning reforms produced 4,500 affordable units in 3 years.'
                    ];
                    echo $case_studies[$key];
                    ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Implementation Pillars -->
    <div class="container">
        <div style="background: #F1E8DF; border-radius: 48px; padding: 56px 40px; margin: 40px 0;">
            <h2 style="text-align: center; margin-bottom: 16px;">How we implement change</h2>
            <div class="section-subhead" style="text-align: center; margin-bottom: 40px;">Multi-stakeholder approach for lasting impact</div>
            
            <div class="pillar-grid">
                <div class="pillar">
                    <div class="pillar-number">01</div>
                    <h3>Research</h3>
                    <p style="font-size: 0.9rem; color: #6B5A4E;">Data-driven analysis of local housing needs and constraints</p>
                </div>
                <div class="pillar">
                    <div class="pillar-number">02</div>
                    <h3>Design</h3>
                    <p style="font-size: 0.9rem; color: #6B5A4E;">Collaborative prototyping with communities and experts</p>
                </div>
                <div class="pillar">
                    <div class="pillar-number">03</div>
                    <h3>Finance</h3>
                    <p style="font-size: 0.9rem; color: #6B5A4E;">Blended capital, green bonds, and subsidy leverage</p>
                </div>
                <div class="pillar">
                    <div class="pillar-number">04</div>
                    <h3>Policy</h3>
                    <p style="font-size: 0.9rem; color: #6B5A4E;">Advocacy and technical assistance for regulatory reform</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Resource Library -->
    <div class="container">
        <div style="text-align: center; margin: 40px 0;">
            <h2>Solution implementation toolkit</h2>
            <div class="section-subhead" style="margin-bottom: 32px;">Free resources for developers, policymakers, and advocates</div>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                <?php
                $toolkits = [
                    'Passive House Design Guide',
                    'Modular Construction Playbook',
                    'Community Land Trust Manual',
                    'Retrofit Financial Calculator',
                    'Zoning Reform Template'
                ];
                foreach ($toolkits as $toolkit):
                ?>
                <a href="#" class="btn-outline" style="display: inline-flex; align-items: center; gap: 8px;">
                    📘 <?php echo $toolkit; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Consultation CTA -->
    <div class="container">
        <div class="cta-banner">
            <h2>Ready to implement these solutions?</h2>
            <p>Get expert guidance, technical assistance, and partnership opportunities tailored to your community or project.</p>
            <a href="contact.php" class="btn-primary btn-light">Schedule a consultation →</a>
        </div>
    </div>
</main>

<!-- Footer include -->
<?php include 'footer.php'; ?>

<script>
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>

</body>
</html>