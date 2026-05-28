<?php
$stats = $pageData['stats'] ?? ['properties' => 0, 'locations' => 0, 'hosts' => 0];
?>
<!-- Header -->
<header class="about-header">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">Our Story</h1>
        <p class="lead opacity-75">Redefining real estate with integrity, passion, and modern technology.</p>
    </div>
</header>

<!-- Mission & Why Choose Us -->
<section class="py-5 mt-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 d-inline-block fw-semibold">Who We Are</span>
                <h2 class="fw-bold mb-4">Mission &amp; Vision</h2>
                <p class="text-muted fs-5 mb-4">At Real Spaces, we believe that everyone deserves a place they can call home. Our mission is to bridge the gap between dream properties and happy families through transparency and expert guidance.</p>
                <p class="text-muted mb-4">Founded in 2014, we have grown from a small local agency to a premier real estate platform, serving thousands of clients across NYC and beyond. We leverage cutting-edge technology to make property searching a seamless and enjoyable experience.</p>
                <div class="row g-4 mt-2">
                    <div class="col-6">
                        <div class="p-3 border-start border-primary border-4 bg-white shadow-sm rounded-end">
                            <h3 class="fw-bold text-primary mb-0"><?= $stats['properties'] ?>+</h3>
                            <p class="small text-muted mb-0">Active Properties</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border-start border-primary border-4 bg-white shadow-sm rounded-end">
                            <h3 class="fw-bold text-primary mb-0"><?= $stats['hosts'] ?>+</h3>
                            <p class="small text-muted mb-0">Verified Hosts</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border-start border-primary border-4 bg-white shadow-sm rounded-end">
                            <h3 class="fw-bold text-primary mb-0"><?= $stats['locations'] ?>+</h3>
                            <p class="small text-muted mb-0">Locations</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border-start border-primary border-4 bg-white shadow-sm rounded-end">
                            <h3 class="fw-bold text-primary mb-0">98%</h3>
                            <p class="small text-muted mb-0">Client Satisfaction</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Why Choose Us?</h2>
                <div class="accordion accordion-premium" id="whyChooseUs">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="fas fa-users-cog me-3 text-primary"></i> We are real people
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#whyChooseUs">
                            <div class="accordion-body text-muted">
                                Our team consists of dedicated professionals who live and work in the neighborhoods we serve. We bring a human touch to every transaction.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <i class="fas fa-handshake me-3 text-primary"></i> Friendly Agents to deal with
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#whyChooseUs">
                            <div class="accordion-body text-muted">
                                Deal with agents who actually care. Our staff is trained to prioritize your needs and maintain a friendly, professional relationship throughout the process.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <i class="fas fa-bell me-3 text-primary"></i> Smart Notifications
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#whyChooseUs">
                            <div class="accordion-body text-muted">
                                Stay updated with our automated alert system for rent payments, price drops, and new listings that match your criteria.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                <i class="fas fa-shield-alt me-3 text-primary"></i> Safe &amp; Verified Listings
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#whyChooseUs">
                            <div class="accordion-body text-muted">
                                Every property on our platform is vetted by our team. We verify ownership documents and conduct due diligence so you never have to worry about fraudulent listings.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 d-inline-block fw-semibold">Our Foundation</span>
            <h2 class="fw-bold">Our Core Values</h2>
            <p class="text-muted mx-auto" style="max-width:520px;">The principles that guide every decision we make and every relationship we build.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center h-100">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:64px;height:64px;font-size:1.6rem;">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Integrity</h5>
                    <p class="text-muted small mb-0">We are honest and transparent in every deal, every time. No hidden fees, no surprises — just straight talk and reliable service.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center h-100">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:64px;height:64px;font-size:1.6rem;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Client First</h5>
                    <p class="text-muted small mb-0">Your goals are our goals. We listen before we suggest, and we celebrate with you when you find the perfect property.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center h-100">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:64px;height:64px;font-size:1.6rem;">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Innovation</h5>
                    <p class="text-muted small mb-0">We continuously invest in smart technology — from virtual tours to AI-powered property matching — to give you an edge.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center h-100">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:64px;height:64px;font-size:1.6rem;">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Community</h5>
                    <p class="text-muted small mb-0">We are invested in the neighbourhoods we operate in. A stronger community means better homes and happier lives for everyone.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Timeline / Journey -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 d-inline-block fw-semibold">Our Journey</span>
            <h2 class="fw-bold">A Decade of Growth</h2>
            <p class="text-muted">From a two-person startup to NYC's most trusted real estate platform.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="position-relative ps-4 border-start border-2 border-primary">
                    <?php
                    $milestones = [
                        ['year' => '2014', 'title' => 'Founded in Brooklyn',       'desc' => 'Real Spaces launched as a boutique agency in Brooklyn, NY with just 2 agents and a bold vision to make real estate human again.'],
                        ['year' => '2016', 'title' => 'First 100 Clients',          'desc' => 'We crossed 100 happy clients and expanded our team to 10 specialists, opening our first dedicated office.'],
                        ['year' => '2018', 'title' => 'Technology Platform Launch', 'desc' => 'We launched our online property platform, giving buyers, sellers, and renters a seamless digital-first experience.'],
                        ['year' => '2020', 'title' => 'Virtual Tour Feature',       'desc' => 'In response to global changes, we introduced immersive 3D virtual tours — a feature that became our most-loved innovation.'],
                        ['year' => '2022', 'title' => '1,000+ Properties Sold',     'desc' => 'We celebrated a major milestone, having helped over 1,000 families find their perfect home across the tri-state area.'],
                        ['year' => '2024', 'title' => 'Host Marketplace Launch',    'desc' => 'We opened the platform to independent hosts, creating a two-sided marketplace connecting property owners with quality tenants.'],
                    ];
                    foreach ($milestones as $m): ?>
                    <div class="d-flex mb-4 position-relative">
                        <div class="position-absolute" style="left:-1.6rem;top:.25rem;">
                            <div class="bg-primary rounded-circle border border-3 border-white shadow-sm" style="width:1.1rem;height:1.1rem;"></div>
                        </div>
                        <div class="ms-3">
                            <span class="badge bg-primary rounded-pill mb-1"><?= htmlspecialchars($m['year']) ?></span>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($m['title']) ?></h5>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($m['desc']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 d-inline-block fw-semibold">Leadership</span>
            <h2 class="fw-bold">Meet the Team</h2>
            <p class="text-muted">The people behind your premium real estate experience.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $team = [
                ['name' => 'Marcus Bennett',  'role' => 'CEO &amp; Co-Founder',        'icon' => 'fa-user-tie',  'bio' => '15+ years in real estate. Marcus drives strategy and ensures every client gets an exceptional experience.'],
                ['name' => 'Priya Sharma',    'role' => 'CTO &amp; Co-Founder',        'icon' => 'fa-laptop-code','bio' => 'Former Google engineer. Priya built the technology that powers our smart listings and matching engine.'],
                ['name' => 'David Okonkwo',   'role' => 'Head of Sales',               'icon' => 'fa-chart-line', 'bio' => 'David\'s team consistently closes deals 30% faster than the industry average through personal care and deep market knowledge.'],
                ['name' => 'Sophia Reyes',    'role' => 'Head of Client Relations',    'icon' => 'fa-comments',   'bio' => 'Sophia ensures every interaction with Real Spaces leaves clients feeling heard, valued, and excited about their journey.'],
            ];
            foreach ($team as $member): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="feature-card text-center h-100">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:76px;height:76px;font-size:2rem;">
                        <i class="fa <?= $member['icon'] ?>"></i>
                    </div>
                    <h5 class="fw-bold mb-1"><?= $member['name'] ?></h5>
                    <p class="text-primary small fw-semibold mb-2"><?= $member['role'] ?></p>
                    <p class="text-muted small mb-3"><?= htmlspecialchars($member['bio']) ?></p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="text-muted hover-primary"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-muted hover-primary"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= htmlspecialchars($userPageUrl('agents'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary rounded-pill px-5">
                View All Agents <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 d-inline-block fw-semibold">Got Questions?</span>
            <h2 class="fw-bold">Frequently Asked Questions</h2>
            <p class="text-muted">Everything you need to know about our services.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-premium" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I list my property?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                You can list your property by clicking the "List Property" button in the navigation menu. Simply fill out the form with your property details and images.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is there a fee for listing?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Basic listings are free. We also offer premium listing packages for better visibility and faster sales. Check our pricing page for more info.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How can I contact an agent?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Every property detail page has a contact form for the assigned agent. You can also visit our Agents page to view profiles and contact details.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Are properties verified before listing?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Yes. Our compliance team reviews every submitted property before it goes live. We verify ownership and ensure all details are accurate.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Can I rent and buy on the same platform?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Absolutely. Real Spaces supports both rentals and sales. Use the grid listing filters to switch between property types to find exactly what you are looking for.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="py-5" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Ready to find your next home?</h2>
        <p class="opacity-75 mb-4 mx-auto" style="max-width:500px;">Join thousands of happy clients who trusted Real Spaces to guide them home.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-light text-primary fw-semibold rounded-pill px-5 py-2">
                Browse Properties
            </a>
            <a href="<?= htmlspecialchars($userPageUrl('contact'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-light rounded-pill px-5 py-2">
                Get in Touch
            </a>
        </div>
    </div>
</section>