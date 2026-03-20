<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Privacy Policy - Adsonrent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Privacy Policy - Adsonrent']); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .legal-hero {
        background: var(--gradient);
        padding: 56px 24px;
        text-align: center;
        color: #fff;
    }
    .legal-hero h1 { font-size: clamp(1.75rem, 4vw, 2.5rem); font-weight: 800; margin-bottom: 10px; }
    .legal-hero p { opacity: .88; font-size: .95rem; }
    .legal-layout {
        max-width: 1100px;
        margin: 0 auto;
        padding: 56px 24px;
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 48px;
        align-items: start;
    }
    .legal-toc {
        position: sticky;
        top: 88px;
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 24px;
        box-shadow: var(--shadow-sm);
    }
    .legal-toc h4 {
        font-size: .8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--gray);
        margin-bottom: 14px;
    }
    .legal-toc ul { display: flex; flex-direction: column; gap: 2px; }
    .legal-toc ul li a {
        display: block;
        padding: 7px 10px;
        border-radius: var(--radius-md);
        font-size: .825rem;
        color: var(--dark-600);
        transition: background var(--transition), color var(--transition);
    }
    .legal-toc ul li a:hover { background: var(--primary-50); color: var(--primary); }
    .legal-body { background: #fff; border: 1px solid var(--gray-200); border-radius: var(--radius-2xl); padding: 48px; box-shadow: var(--shadow-sm); }
    .legal-body .updated {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--primary-50); color: var(--primary);
        font-size: .8rem; font-weight: 600;
        padding: 5px 14px; border-radius: 999px; margin-bottom: 32px;
    }
    .legal-body h2 {
        font-size: 1.35rem; font-weight: 700; color: var(--dark);
        margin: 36px 0 12px; padding-top: 36px;
        border-top: 1px solid var(--gray-200);
    }
    .legal-body h2:first-of-type { margin-top: 0; padding-top: 0; border-top: none; }
    .legal-body p { color: var(--dark-600); line-height: 1.8; font-size: .9375rem; margin-bottom: 14px; }
    .legal-body ul { list-style: disc; padding-left: 20px; margin-bottom: 14px; }
    .legal-body ul li { color: var(--dark-600); font-size: .9375rem; line-height: 1.8; margin-bottom: 6px; }
    .legal-body strong { color: var(--dark); }
    .legal-body .highlight-box {
        background: var(--primary-50); border-left: 4px solid var(--primary);
        border-radius: 0 var(--radius-md) var(--radius-md) 0;
        padding: 16px 20px; margin: 20px 0;
    }
    .legal-body .highlight-box p { color: var(--dark-600); margin: 0; font-size: .9rem; }
    @media (max-width: 860px) {
        .legal-layout { grid-template-columns: 1fr; }
        .legal-toc { position: static; }
        .legal-body { padding: 28px 20px; }
    }
</style>
<?php $__env->stopPush(); ?>

<section class="legal-hero">
    <h1>Privacy Policy</h1>
    <p>How Adsonrent collects, uses, and protects your information.</p>
</section>

<div class="legal-layout">
    <aside class="legal-toc">
        <h4>Contents</h4>
        <ul>
            <li><a href="#overview">Overview</a></li>
            <li><a href="#collection">Data Collection</a></li>
            <li><a href="#usage">How We Use Data</a></li>
            <li><a href="#sharing">Third Parties</a></li>
            <li><a href="#cookies">Cookies</a></li>
            <li><a href="#retention">Data Retention</a></li>
            <li><a href="#rights">Your Rights</a></li>
            <li><a href="#security">Security</a></li>
            <li><a href="#children">Children</a></li>
            <li><a href="#it-act">IT Act 2000</a></li>
            <li><a href="#changes">Changes</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </aside>

    <div class="legal-body">
        <span class="updated"><i class="fas fa-calendar"></i> Last updated: March 2026</span>

        <h2 id="overview">Overview</h2>
        <p>Adsonrent ("we", "our", or "us") operates India's professional B2B business directory at adsonrent.com. This Privacy Policy explains how we collect, use, share, and protect your personal information when you use our platform, and outlines your rights under Indian law including the Information Technology Act, 2000 ("IT Act") and the Digital Personal Data Protection Act, 2023 ("DPDP Act").</p>
        <div class="highlight-box">
            <p><strong>Key principle:</strong> We only collect information that we genuinely need to provide our services. We never sell your personal data to third parties.</p>
        </div>

        <h2 id="collection">Data We Collect</h2>
        <p>We collect information you provide directly and data generated through your use of our platform:</p>
        <ul>
            <li><strong>Account Information:</strong> Name, email address, phone number, password (hashed), and profile details.</li>
            <li><strong>Business Listing Data:</strong> Business name, address, description, category, contact information, images, and other listing details you provide.</li>
            <li><strong>Payment Information:</strong> Billing name, address, and transaction IDs. Card numbers are processed by our payment partners and never stored on our servers.</li>
            <li><strong>Usage Data:</strong> Pages visited, search queries, IP address, browser type, device type, and timestamps.</li>
            <li><strong>Communications:</strong> Messages sent through our contact forms or support system.</li>
            <li><strong>Cookies &amp; Tracking:</strong> As described in our Cookie Policy.</li>
        </ul>

        <h2 id="usage">How We Use Your Data</h2>
        <p>We use the data we collect to:</p>
        <ul>
            <li>Create and manage your account and business listings</li>
            <li>Process payments and manage subscriptions</li>
            <li>Communicate with you about your account, listings, and support requests</li>
            <li>Improve our platform, detect fraud, and ensure platform security</li>
            <li>Send you relevant platform updates and promotional communications (you may opt out at any time)</li>
            <li>Comply with our legal obligations under Indian law</li>
            <li>Display your business listing to other users of the platform</li>
        </ul>

        <h2 id="sharing">Sharing with Third Parties</h2>
        <p>We do not sell your personal data. We may share data with trusted third parties in the following circumstances:</p>
        <ul>
            <li><strong>Payment Processors:</strong> Razorpay, Stripe, or other gateways to process transactions securely.</li>
            <li><strong>Analytics Providers:</strong> Aggregated, anonymised analytics to understand platform usage (e.g., Google Analytics).</li>
            <li><strong>Email Service Providers:</strong> To deliver transactional and marketing emails.</li>
            <li><strong>Hosting &amp; Infrastructure:</strong> Cloud infrastructure providers who store your data on servers in compliance with Indian data localisation requirements.</li>
            <li><strong>Legal Requirements:</strong> When required by law, court order, or a government authority under Indian jurisdiction.</li>
        </ul>
        <p>All third-party service providers are contractually bound to handle your data securely and only for the purposes specified.</p>

        <h2 id="cookies">Cookies</h2>
        <p>We use cookies and similar technologies to operate our platform, remember your preferences, and analyse usage. Please refer to our <a href="<?php echo e(route('cookies')); ?>" style="color:var(--primary);">Cookie Policy</a> for full details on the cookies we use and how to control them.</p>

        <h2 id="retention">Data Retention</h2>
        <p>We retain your personal data for as long as your account is active or as needed to provide services. Specifically:</p>
        <ul>
            <li>Account data is retained for the duration of your account plus 2 years after deletion.</li>
            <li>Payment and transaction records are retained for 7 years in compliance with Indian financial regulations.</li>
            <li>Support communications are retained for 3 years.</li>
            <li>Usage and analytics data is retained in anonymised form for up to 5 years.</li>
        </ul>

        <h2 id="rights">Your Rights</h2>
        <p>Under the Digital Personal Data Protection Act, 2023 and applicable law, you have the right to:</p>
        <ul>
            <li><strong>Access:</strong> Request a copy of the personal data we hold about you.</li>
            <li><strong>Correction:</strong> Request correction of inaccurate or incomplete data.</li>
            <li><strong>Erasure:</strong> Request deletion of your personal data, subject to legal retention requirements.</li>
            <li><strong>Portability:</strong> Request your data in a machine-readable format.</li>
            <li><strong>Withdraw Consent:</strong> Withdraw consent for marketing communications at any time.</li>
            <li><strong>Grievance Redressal:</strong> Raise a complaint with our Data Protection Officer.</li>
        </ul>
        <p>To exercise these rights, please visit our <a href="<?php echo e(route('gdpr')); ?>" style="color:var(--primary);">Data Rights page</a> or email us at <a href="mailto:privacy@adsonrent.com" style="color:var(--primary);">privacy@adsonrent.com</a>.</p>

        <h2 id="security">Security</h2>
        <p>We implement industry-standard security measures including SSL/TLS encryption, hashed passwords (bcrypt), regular security audits, access controls, and intrusion detection systems. However, no internet transmission is completely secure. We encourage you to use a strong, unique password for your Adsonrent account.</p>

        <h2 id="children">Children's Privacy</h2>
        <p>Adsonrent is a professional B2B platform intended for users aged 18 and above. We do not knowingly collect personal data from children under 18. If you believe a child has provided us with personal information, please contact us immediately and we will delete it.</p>

        <h2 id="it-act">Compliance with IT Act 2000 &amp; DPDP Act 2023</h2>
        <p>Adsonrent complies with the Information Technology Act, 2000 and its amendments, including the IT (Reasonable Security Practices and Procedures and Sensitive Personal Data or Information) Rules, 2011, and the Digital Personal Data Protection Act, 2023. We maintain a published Grievance Officer as required under Section 5(9) of the IT Act.</p>
        <p><strong>Grievance Officer:</strong> For any privacy concerns or complaints, you may contact our Grievance Officer at <a href="mailto:grievance@adsonrent.com" style="color:var(--primary);">grievance@adsonrent.com</a>. Grievances will be acknowledged within 24 hours and resolved within 30 days.</p>

        <h2 id="changes">Changes to This Policy</h2>
        <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. We will notify you of material changes via email or a prominent notice on our platform. Continued use of Adsonrent after changes take effect constitutes acceptance of the updated policy.</p>

        <h2 id="contact">Contact Us</h2>
        <p>If you have questions about this Privacy Policy or how we handle your data, please contact us:</p>
        <ul>
            <li><strong>Email:</strong> <a href="mailto:privacy@adsonrent.com" style="color:var(--primary);">privacy@adsonrent.com</a></li>
            <li><strong>Address:</strong> Adsonrent, WeWork Prestige Atlanta, Koramangala, Bengaluru, Karnataka 560034, India</li>
            <li><strong>Contact Form:</strong> <a href="<?php echo e(route('contact')); ?>" style="color:var(--primary);">adsonrent.com/contact</a></li>
        </ul>
    </div>
</div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/pages/privacy.blade.php ENDPATH**/ ?>