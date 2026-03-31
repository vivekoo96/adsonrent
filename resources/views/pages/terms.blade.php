<x-layouts.app title="Terms of Service - Adsonrent">

@push('styles')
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
    .legal-toc h4 { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--gray); margin-bottom: 14px; }
    .legal-toc ul { display: flex; flex-direction: column; gap: 2px; }
    .legal-toc ul li a {
        display: block; padding: 7px 10px; border-radius: var(--radius-md);
        font-size: .825rem; color: var(--dark-600);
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
    .legal-body h2 { font-size: 1.35rem; font-weight: 700; color: var(--dark); margin: 36px 0 12px; padding-top: 36px; border-top: 1px solid var(--gray-200); }
    .legal-body h2:first-of-type { margin-top: 0; padding-top: 0; border-top: none; }
    .legal-body h3 { font-size: 1rem; font-weight: 700; color: var(--dark); margin: 20px 0 8px; }
    .legal-body p { color: var(--dark-600); line-height: 1.8; font-size: .9375rem; margin-bottom: 14px; }
    .legal-body ul { list-style: disc; padding-left: 20px; margin-bottom: 14px; }
    .legal-body ul li { color: var(--dark-600); font-size: .9375rem; line-height: 1.8; margin-bottom: 6px; }
    .legal-body strong { color: var(--dark); }
    .legal-body .warning-box {
        background: #fff7ed; border-left: 4px solid var(--warning);
        border-radius: 0 var(--radius-md) var(--radius-md) 0;
        padding: 16px 20px; margin: 20px 0;
    }
    .legal-body .warning-box p { color: #92400e; margin: 0; font-size: .9rem; }
    @media (max-width: 860px) {
        .legal-layout { grid-template-columns: 1fr; }
        .legal-toc { position: static; }
        .legal-body { padding: 28px 20px; }
    }
</style>
@endpush

<section class="legal-hero">
    <h1>Terms of Service</h1>
    <p>Please read these terms carefully before using Adsonrent.</p>
</section>

<div class="legal-layout">
    <aside class="legal-toc">
        <h4>Contents</h4>
        <ul>
            <li><a href="#acceptance">Acceptance</a></li>
            <li><a href="#accounts">User Accounts</a></li>
            <li><a href="#listing-rules">Listing Rules</a></li>
            <li><a href="#prohibited">Prohibited Content</a></li>
            <li><a href="#payment">Payment Terms</a></li>
            <li><a href="#ip">Intellectual Property</a></li>
            <li><a href="#disclaimer">Disclaimer</a></li>
            <li><a href="#liability">Liability</a></li>
            <li><a href="#termination">Termination</a></li>
            <li><a href="#disputes">Dispute Resolution</a></li>
            <li><a href="#governing">Governing Law</a></li>
            <li><a href="#changes">Changes</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </aside>

    <div class="legal-body">
        <span class="updated"><i class="fas fa-calendar"></i> Last updated: March 2026</span>

        <h2 id="acceptance">1. Acceptance of Terms</h2>
        <p>By accessing or using Adsonrent ("Platform", "Service", "we", "us", or "our"), you agree to be bound by these Terms of Service ("Terms"). If you do not agree to these Terms, you may not use the Platform. These Terms constitute a legally binding agreement between you and Adsonrent under the laws of India.</p>
        <p>If you are using the Platform on behalf of a business entity, you represent that you have authority to bind that entity to these Terms.</p>

        <h2 id="accounts">2. User Accounts</h2>
        <p>To access certain features of the Platform, you must create an account. You agree to:</p>
        <ul>
            <li>Provide accurate, current, and complete information during registration</li>
            <li>Maintain the security of your password and accept responsibility for all activities under your account</li>
            <li>Notify us immediately of any unauthorised use of your account</li>
            <li>Not share your account credentials with any third party</li>
            <li>Not create multiple accounts to circumvent restrictions or take advantage of offers</li>
        </ul>
        <p>You must be at least 18 years of age and legally capable of entering into a contract under Indian law to create an account.</p>

        <h2 id="listing-rules">3. Business Listing Rules</h2>
        <p>When creating or managing listings on Adsonrent, you agree to:</p>
        <ul>
            <li>Provide truthful, accurate, and up-to-date information about your business</li>
            <li>Only list businesses that you own or have explicit authority to represent</li>
            <li>Include only authentic images and materials that you have the right to use</li>
            <li>Respond promptly to enquiries received through the Platform</li>
            <li>Maintain your listing and update it when business details change</li>
            <li>Not post duplicate listings for the same business or location</li>
            <li>Comply with all applicable Indian laws, including GST requirements, FSSAI regulations (for food businesses), and sector-specific licensing requirements</li>
        </ul>
        <p>Adsonrent reserves the right to verify any listing and may request supporting documentation. Listings that cannot be verified may be suspended or removed.</p>

        <h2 id="prohibited">4. Prohibited Content</h2>
        <p>The following is strictly prohibited on Adsonrent:</p>
        <div class="warning-box">
            <p><strong>Violations of these rules may result in immediate account termination and may be reported to relevant Indian authorities.</strong></p>
        </div>
        <ul>
            <li>Listings for illegal products or services under Indian law</li>
            <li>Adult, obscene, or sexually explicit content</li>
            <li>Fraudulent, misleading, or deceptive business information</li>
            <li>Spam, unsolicited bulk communications, or pyramid schemes</li>
            <li>Content that infringes copyrights, trademarks, or other intellectual property rights</li>
            <li>Content that promotes violence, hatred, discrimination, or terrorism</li>
            <li>Counterfeit goods or services</li>
            <li>Businesses operating without required government licences or registrations</li>
            <li>Use of bots, scrapers, or automated tools to access the Platform without permission</li>
            <li>Attempts to hack, compromise, or interfere with Platform security</li>
        </ul>

        <h2 id="payment">5. Payment Terms</h2>
        <h3>Subscription Fees</h3>
        <p>Paid subscription plans are billed as described at the time of purchase. All prices are in Indian Rupees (₹) and inclusive of applicable taxes unless otherwise stated. We reserve the right to change our prices, but we will provide at least 30 days advance notice before applying new prices to your active subscription.</p>
        <h3>Payment Methods</h3>
        <p>We accept UPI, net banking, credit/debit cards, and other payment methods available through our payment processors. All transactions are processed securely by authorised payment gateways.</p>
        <h3>Refund Policy</h3>
        <p>Subscription payments are generally non-refundable. If you believe you have been charged in error, contact us within 7 days at <a href="mailto:billing@adsonrent.com" style="color:var(--primary);">billing@adsonrent.com</a>. Refunds are issued at our discretion in accordance with Indian Consumer Protection Act, 2019.</p>
        <h3>Auto-Renewal</h3>
        <p>Subscriptions auto-renew at the end of each billing period unless cancelled before the renewal date. You will receive a reminder email before renewal.</p>

        <h2 id="ip">6. Intellectual Property</h2>
        <p>The Adsonrent platform, including its design, code, trademarks, and content created by us, is our exclusive intellectual property. You retain ownership of the content you post (your business information, images, etc.) but grant us a non-exclusive, royalty-free, worldwide licence to display, distribute, and promote your listings on the Platform.</p>

        <h2 id="disclaimer">7. Disclaimer of Warranties</h2>
        <p>The Platform is provided on an "as is" and "as available" basis. We make no warranties, express or implied, regarding the accuracy, reliability, or availability of the Platform or the listings posted by third parties. We do not endorse any specific business, product, or service listed on the Platform.</p>

        <h2 id="liability">8. Limitation of Liability</h2>
        <p>To the maximum extent permitted by Indian law, Adsonrent shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the Platform, including but not limited to loss of profits, data, or business opportunities. Our total liability to you for any claim shall not exceed the amount you paid us in the 12 months preceding the claim.</p>

        <h2 id="termination">9. Termination</h2>
        <p>We may suspend or terminate your account and access to the Platform at any time, with or without notice, if we believe you have violated these Terms. Upon termination:</p>
        <ul>
            <li>Your listings will be removed from the Platform</li>
            <li>Active subscriptions will not be refunded (except as required by law)</li>
            <li>We may retain your data for legal and compliance purposes</li>
        </ul>
        <p>You may close your account at any time from your account settings. Account deletion is subject to our data retention obligations.</p>

        <h2 id="disputes">10. Dispute Resolution</h2>
        <p>In the event of a dispute arising from these Terms or your use of the Platform, you agree to first attempt to resolve the dispute informally by contacting us. If the dispute cannot be resolved informally within 30 days, either party may refer the matter to arbitration under the Arbitration and Conciliation Act, 1996, with proceedings conducted in English in Bengaluru, Karnataka.</p>

        <h2 id="governing">11. Governing Law</h2>
        <p>These Terms are governed by and construed in accordance with the laws of India. Any legal proceedings not subject to arbitration shall be brought exclusively in the courts of Bengaluru, Karnataka, India. You consent to the jurisdiction of such courts.</p>

        <h2 id="changes">12. Changes to Terms</h2>
        <p>We may update these Terms from time to time. We will notify you of material changes via email or a prominent notice on the Platform. Continued use of Adsonrent after changes take effect constitutes your acceptance of the revised Terms.</p>

        <h2 id="contact">13. Contact Us</h2>
        <p>For questions about these Terms, please contact us:</p>
        <ul>
            <li><strong>Email:</strong> <a href="mailto:legal@adsonrent.com" style="color:var(--primary);">legal@adsonrent.com</a></li>
            <li><strong>Address:</strong> Adsonrent, WeWork Prestige Atlanta, Koramangala, Bengaluru, Karnataka 560034, India</li>
        </ul>
    </div>
</div>

</x-layouts.app>
