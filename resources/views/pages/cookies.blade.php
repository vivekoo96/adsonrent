<x-layouts.app title="Cookie Policy - Adsonrent">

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
        position: sticky; top: 88px;
        background: #fff; border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl); padding: 24px; box-shadow: var(--shadow-sm);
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
    .legal-body p { color: var(--dark-600); line-height: 1.8; font-size: .9375rem; margin-bottom: 14px; }
    .legal-body ul { list-style: disc; padding-left: 20px; margin-bottom: 14px; }
    .legal-body ul li { color: var(--dark-600); font-size: .9375rem; line-height: 1.8; margin-bottom: 6px; }
    .legal-body strong { color: var(--dark); }

    /* Cookie type badges */
    .cookie-type-badge {
        display: inline-block; padding: 3px 10px; border-radius: 999px;
        font-size: .75rem; font-weight: 700; margin-left: 8px; vertical-align: middle;
    }
    .badge-essential { background: #ecfdf5; color: #065f46; }
    .badge-functional { background: var(--primary-50); color: var(--primary); }
    .badge-analytics { background: #fff7ed; color: #92400e; }
    .badge-marketing { background: #fdf2f8; color: #86198f; }

    /* Cookie table */
    .cookie-table-wrap { overflow-x: auto; margin: 20px 0; border-radius: var(--radius-lg); border: 1px solid var(--gray-200); }
    .cookie-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .cookie-table thead { background: var(--light); }
    .cookie-table th {
        padding: 12px 16px; text-align: left;
        font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em;
        color: var(--gray); border-bottom: 1px solid var(--gray-200);
    }
    .cookie-table td { padding: 12px 16px; color: var(--dark-600); border-bottom: 1px solid var(--gray-200); vertical-align: top; }
    .cookie-table tr:last-child td { border-bottom: none; }
    .cookie-table tr:hover td { background: var(--light); }
    .cookie-table td code {
        background: var(--gray-100); padding: 2px 6px; border-radius: 4px;
        font-size: .8rem; color: var(--dark);
    }

    @media (max-width: 860px) {
        .legal-layout { grid-template-columns: 1fr; }
        .legal-toc { position: static; }
        .legal-body { padding: 28px 20px; }
    }
</style>
@endpush

<section class="legal-hero">
    <h1>Cookie Policy</h1>
    <p>How Adsonrent uses cookies and how you can control them.</p>
</section>

<div class="legal-layout">
    <aside class="legal-toc">
        <h4>Contents</h4>
        <ul>
            <li><a href="#what">What Are Cookies</a></li>
            <li><a href="#why">Why We Use Cookies</a></li>
            <li><a href="#types">Types of Cookies</a></li>
            <li><a href="#table">Cookie Reference</a></li>
            <li><a href="#third-party">Third-Party Cookies</a></li>
            <li><a href="#control">Managing Cookies</a></li>
            <li><a href="#consent">Your Consent</a></li>
            <li><a href="#changes">Changes</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </aside>

    <div class="legal-body">
        <span class="updated"><i class="fas fa-calendar"></i> Last updated: March 2026</span>

        <h2 id="what">What Are Cookies?</h2>
        <p>Cookies are small text files placed on your device (computer, tablet, or mobile) when you visit a website. They are widely used to make websites work more efficiently, to remember your preferences, and to provide information to website owners. Cookies do not contain viruses or executable code.</p>
        <p>Similar technologies such as web beacons, pixels, and local storage may also be used for analogous purposes and are covered by this policy.</p>

        <h2 id="why">Why We Use Cookies</h2>
        <p>Adsonrent uses cookies to:</p>
        <ul>
            <li>Keep you logged in to your account securely</li>
            <li>Remember your preferences and settings</li>
            <li>Understand how visitors use our platform so we can improve it</li>
            <li>Detect and prevent fraud and security threats</li>
            <li>Measure the effectiveness of our marketing campaigns</li>
            <li>Provide relevant content and advertisements</li>
        </ul>

        <h2 id="types">Types of Cookies We Use</h2>
        <p><strong>Essential Cookies</strong> <span class="cookie-type-badge badge-essential">Essential</span><br>
        These cookies are strictly necessary for the Platform to function. They enable core features such as security, account login, and page navigation. Without these cookies, the Platform cannot work correctly. These cannot be disabled.</p>

        <p><strong>Functional Cookies</strong> <span class="cookie-type-badge badge-functional">Functional</span><br>
        These cookies remember your preferences — such as language settings, preferred city or region, and display options — to give you a more personalised experience.</p>

        <p><strong>Analytics Cookies</strong> <span class="cookie-type-badge badge-analytics">Analytics</span><br>
        We use analytics cookies (including Google Analytics) to collect anonymised data about how users interact with our Platform. This helps us understand which features are popular, identify usability issues, and improve our service. No personally identifiable data is shared with analytics providers.</p>

        <p><strong>Marketing Cookies</strong> <span class="cookie-type-badge badge-marketing">Marketing</span><br>
        These cookies track your browsing habits to serve you more relevant advertisements on Adsonrent and on third-party platforms. You can opt out of marketing cookies at any time.</p>

        <h2 id="table">Cookie Reference Table</h2>
        <div class="cookie-table-wrap">
            <table class="cookie-table">
                <thead>
                    <tr>
                        <th>Cookie Name</th>
                        <th>Type</th>
                        <th>Purpose</th>
                        <th>Duration</th>
                        <th>Provider</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>adsonrent_session</code></td>
                        <td><span class="cookie-type-badge badge-essential">Essential</span></td>
                        <td>Maintains your login session securely</td>
                        <td>Session</td>
                        <td>Adsonrent</td>
                    </tr>
                    <tr>
                        <td><code>XSRF-TOKEN</code></td>
                        <td><span class="cookie-type-badge badge-essential">Essential</span></td>
                        <td>Cross-site request forgery protection</td>
                        <td>Session</td>
                        <td>Adsonrent</td>
                    </tr>
                    <tr>
                        <td><code>remember_web_*</code></td>
                        <td><span class="cookie-type-badge badge-essential">Essential</span></td>
                        <td>"Remember Me" persistent login</td>
                        <td>400 days</td>
                        <td>Adsonrent</td>
                    </tr>
                    <tr>
                        <td><code>adsonrent_prefs</code></td>
                        <td><span class="cookie-type-badge badge-functional">Functional</span></td>
                        <td>Stores display preferences (city, language)</td>
                        <td>1 year</td>
                        <td>Adsonrent</td>
                    </tr>
                    <tr>
                        <td><code>cookie_consent</code></td>
                        <td><span class="cookie-type-badge badge-functional">Functional</span></td>
                        <td>Records your cookie consent choices</td>
                        <td>1 year</td>
                        <td>Adsonrent</td>
                    </tr>
                    <tr>
                        <td><code>_ga</code></td>
                        <td><span class="cookie-type-badge badge-analytics">Analytics</span></td>
                        <td>Distinguishes unique users (anonymised)</td>
                        <td>2 years</td>
                        <td>Google Analytics</td>
                    </tr>
                    <tr>
                        <td><code>_ga_*</code></td>
                        <td><span class="cookie-type-badge badge-analytics">Analytics</span></td>
                        <td>Persists session state for Google Analytics 4</td>
                        <td>2 years</td>
                        <td>Google Analytics</td>
                    </tr>
                    <tr>
                        <td><code>_gid</code></td>
                        <td><span class="cookie-type-badge badge-analytics">Analytics</span></td>
                        <td>Distinguishes users within a 24-hour window</td>
                        <td>24 hours</td>
                        <td>Google Analytics</td>
                    </tr>
                    <tr>
                        <td><code>rzp_*</code></td>
                        <td><span class="cookie-type-badge badge-essential">Essential</span></td>
                        <td>Razorpay payment session security</td>
                        <td>Session</td>
                        <td>Razorpay</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 id="third-party">Third-Party Cookies</h2>
        <p>Some cookies on our Platform are set by third-party services we use, including:</p>
        <ul>
            <li><strong>Google Analytics</strong> — for anonymised usage analytics. See Google's <a href="https://policies.google.com/privacy" target="_blank" rel="noopener" style="color:var(--primary);">Privacy Policy</a>.</li>
            <li><strong>Razorpay / Stripe</strong> — for secure payment processing. These cookies are essential and cannot be disabled if you use paid features.</li>
            <li><strong>Google Fonts / Cloudflare</strong> — for delivering website assets. These may set performance cookies.</li>
        </ul>
        <p>We do not have direct control over third-party cookies. Please refer to the respective providers' privacy and cookie policies for more information.</p>

        <h2 id="control">Managing and Disabling Cookies</h2>
        <p>You can control and manage cookies in several ways:</p>
        <ul>
            <li><strong>Browser Settings:</strong> Most browsers allow you to view, delete, and block cookies. Refer to your browser's help documentation for instructions (Chrome, Firefox, Safari, Edge, Opera).</li>
            <li><strong>Cookie Consent Banner:</strong> When you first visit Adsonrent, you can accept or decline non-essential cookie categories using our consent banner.</li>
            <li><strong>Google Analytics Opt-Out:</strong> Install the <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener" style="color:var(--primary);">Google Analytics Opt-out Browser Add-on</a>.</li>
        </ul>
        <p>Please note that disabling essential cookies will prevent parts of the Platform from functioning correctly, including login and payment features.</p>

        <h2 id="consent">Your Consent</h2>
        <p>When you first visit Adsonrent, we ask for your consent to set non-essential cookies. You can withdraw or modify your consent at any time by clicking "Cookie Settings" in the footer of our website. Your preferences are stored for 12 months, after which we will ask for consent again.</p>

        <h2 id="changes">Changes to This Policy</h2>
        <p>We may update this Cookie Policy to reflect changes in the cookies we use or for legal and regulatory reasons. We will notify you of material changes via the Platform. The "Last updated" date at the top of this page indicates when the policy was last revised.</p>

        <h2 id="contact">Contact Us</h2>
        <p>If you have any questions about our use of cookies, please contact us at <a href="mailto:privacy@adsonrent.com" style="color:var(--primary);">privacy@adsonrent.com</a> or visit our <a href="{{ route('contact') }}" style="color:var(--primary);">Contact page</a>.</p>
    </div>
</div>

</x-layouts.app>
