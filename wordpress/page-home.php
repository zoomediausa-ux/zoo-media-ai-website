<?php
/**
 * Template Name: Home Page
 * Description: Custom home page template for Zoo Media AI
 * 
 * @package ZooMediaAI
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
    </div>
    <div class="container hero-content">
        <div class="hero-badge">
            <span class="badge-dot"></span>
            AI-Powered Marketing Agency
        </div>
        <h1 class="hero-title">
            Your Brand.<br>
            <span class="gradient-text">Amplified by AI.</span>
        </h1>
        <p class="hero-subtitle">
            We combine human creativity with artificial intelligence to deliver marketing 
            that actually works — content, campaigns, and conversions at scale.
        </p>
        <div class="hero-cta">
            <a href="#contact" class="btn btn-primary btn-lg">
                Book Free Consultation
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M4.167 10h11.666m0 0L10 4.167M15.833 10L10 15.833" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a href="#services" class="btn btn-outline btn-lg">Explore Services</a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <span class="stat-number" data-count="500">0</span>
                <span class="stat-label">Clients Served</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat">
                <span class="stat-number" data-count="10">0</span>
                <span class="stat-label">Million+ Impressions</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat">
                <span class="stat-number">3x</span>
                <span class="stat-label">Average ROI</span>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services" id="services">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">What We Do</span>
            <h2 class="section-title">Three Pillars of<br><span class="gradient-text">Digital Dominance</span></h2>
            <p class="section-subtitle">Strategy, execution, and distribution — handled end-to-end by our AI-assisted team.</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><path d="M16 2L2 9l14 7 14-7-14-7zM2 23l14 7 14-7M2 16l14 7 14-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <h3>Business Strategy & Planning</h3>
                <p>AI-powered market research, competitive analysis, and strategic roadmaps tailored to your goals and budget.</p>
                <ul class="service-features">
                    <li>Market opportunity analysis</li>
                    <li>Competitive positioning</li>
                    <li>Revenue model design</li>
                    <li>Growth roadmapping</li>
                </ul>
            </div>
            <div class="service-card featured">
                <div class="service-badge">Most Popular</div>
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><path d="M16 2v28M2 16h28" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="16" cy="16" r="6" stroke="currentColor" stroke-width="2"/></svg>
                </div>
                <h3>Implementation & Tactics</h3>
                <p>Full-stack execution of your marketing strategy with AI-assisted content creation, automation, and optimization.</p>
                <ul class="service-features">
                    <li>Content creation at scale</li>
                    <li>Marketing automation setup</li>
                    <li>Ad campaign management</li>
                    <li>Conversion optimization</li>
                </ul>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><path d="M28 16c0 6.627-5.373 12-12 12S4 22.627 4 16 9.373 4 16 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M28 4v12h-12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <h3>Distribution & Amplification</h3>
                <p>Multi-channel distribution ensuring your message reaches the right audience at the right time, every time.</p>
                <ul class="service-features">
                    <li>Social media management</li>
                    <li>Email marketing campaigns</li>
                    <li>SEO & content distribution</li>
                    <li>Paid media management</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="how-it-works" id="how-it-works">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Our Process</span>
            <h2 class="section-title">Simple. Strategic.<br><span class="gradient-text">Effective.</span></h2>
        </div>
        <div class="process-steps">
            <div class="step">
                <div class="step-number">01</div>
                <div class="step-content">
                    <h3>Discovery Call</h3>
                    <p>15-minute consultation to understand your business, goals, and current challenges. No pitch, just listening.</p>
                </div>
            </div>
            <div class="step-connector"></div>
            <div class="step">
                <div class="step-number">02</div>
                <div class="step-content">
                    <h3>Strategy Design</h3>
                    <p>We build your custom marketing plan with AI-assisted research and human strategic oversight.</p>
                </div>
            </div>
            <div class="step-connector"></div>
            <div class="step">
                <div class="step-number">03</div>
                <div class="step-content">
                    <h3>Execution</h3>
                    <p>Our team + AI tools implement your strategy across all channels with weekly reporting and optimization.</p>
                </div>
            </div>
            <div class="step-connector"></div>
            <div class="step">
                <div class="step-number">04</div>
                <div class="step-content">
                    <h3>Scale & Optimize</h3>
                    <p>Double down on what works. We continuously refine campaigns to maximize ROI and growth.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="pricing" id="pricing">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Investment</span>
            <h2 class="section-title">Transparent Pricing.<br><span class="gradient-text">Real Results.</span></h2>
            <p class="section-subtitle">Choose the plan that fits your stage. All plans include strategy, execution, and reporting.</p>
        </div>
        <div class="pricing-grid">
            <div class="pricing-card">
                <div class="pricing-header">
                    <h3>Starter</h3>
                    <div class="pricing-price">
                        <span class="currency">$</span>
                        <span class="amount">299</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="pricing-desc">Perfect for solopreneurs and small businesses getting started with AI marketing.</p>
                </div>
                <ul class="pricing-features">
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Social media management (2 platforms)</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>8 AI-generated content pieces/month</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Basic analytics dashboard</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Monthly strategy call</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Email support</li>
                </ul>
                <a href="#contact" class="btn btn-outline btn-full">Get Started</a>
            </div>
            <div class="pricing-card featured">
                <div class="pricing-badge">Most Popular</div>
                <div class="pricing-header">
                    <h3>Growth</h3>
                    <div class="pricing-price">
                        <span class="currency">$</span>
                        <span class="amount">649</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="pricing-desc">For businesses ready to scale with comprehensive AI-powered marketing.</p>
                </div>
                <ul class="pricing-features">
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Social media management (4 platforms)</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>20 AI-generated content pieces/month</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Advanced analytics & reporting</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Bi-weekly strategy calls</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Email marketing campaigns</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Priority support</li>
                </ul>
                <a href="#contact" class="btn btn-primary btn-full">Get Started</a>
            </div>
            <div class="pricing-card">
                <div class="pricing-header">
                    <h3>Enterprise</h3>
                    <div class="pricing-price">
                        <span class="currency">$</span>
                        <span class="amount">999</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="pricing-desc">Full-service AI marketing department for businesses demanding market leadership.</p>
                </div>
                <ul class="pricing-features">
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>All platforms + custom integrations</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Unlimited AI-generated content</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Custom analytics & BI dashboards</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Weekly strategy calls</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Dedicated account manager</li>
                    <li><svg width="20" height="20" viewBox="0 0 20 20"><path d="M16.667 5l-7.917 7.917L5 9.167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>24/7 priority support</li>
                </ul>
                <a href="#contact" class="btn btn-outline btn-full">Contact Us</a>
            </div>
        </div>
        <div class="pricing-note">
            <p>Need a custom solution? <a href="#contact">Let's talk</a> about your specific requirements.</p>
        </div>
    </div>
</section>

<!-- Results Section -->
<section class="results" id="results">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Proof</span>
            <h2 class="section-title">Results That<br><span class="gradient-text">Speak for Themselves</span></h2>
        </div>
        <div class="results-grid">
            <div class="result-card">
                <div class="result-icon">📈</div>
                <div class="result-number">340%</div>
                <div class="result-label">Average Increase in Lead Generation</div>
            </div>
            <div class="result-card">
                <div class="result-icon">⏱️</div>
                <div class="result-number">60%</div>
                <div class="result-label">Reduction in Content Production Time</div>
            </div>
            <div class="result-card">
                <div class="result-icon">💰</div>
                <div class="result-number">3.2x</div>
                <div class="result-label">Average Marketing ROI</div>
            </div>
            <div class="result-card">
                <div class="result-icon">🎯</div>
                <div class="result-number">89%</div>
                <div class="result-label">Client Retention Rate</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="contact">
    <div class="container">
        <div class="cta-box">
            <div class="cta-content">
                <h2>Ready to Amplify Your Brand?</h2>
                <p>Book a free 15-minute consultation. We'll analyze your current marketing and show you exactly how AI can transform your results.</p>
                <div class="cta-buttons">
                    <a href="https://calendly.com/zoomediai/consultation" class="btn btn-light btn-lg" target="_blank">
                        Book Free Consultation
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M4.167 10h11.666m0 0L10 4.167M15.833 10L10 15.833" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
                <p class="cta-guarantee">✓ No commitment required &nbsp;|&nbsp; ✓ Custom strategy included &nbsp;|&nbsp; ✓ Results-focused approach</p>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
