<x-layouts.app title="GDPR & Data Rights - Adsonrent">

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
    .legal-body ul { list-style: none; padding-left: 0; margin-bottom: 14px; }
    .legal-body ul li { color: var(--dark-600); font-size: .9375rem; line-height: 1.8; margin-bottom: 6px; }
    .legal-body strong { color: var(--dark); }

    /* Rights grid */
    .rights-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin: 24px 0;
    }
    .right-card {
        background: var(--light);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 24px;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .right-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .right-icon {
        width: 44px; height: 44px;
        border-radius: var(--radius-lg);
        background: var(--gradient);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; margin-bottom: 14px;
    }
    .right-card h3 { font-size: .95rem; font-weight: 700; margin-bottom: 6px; color: var(--dark); }
    .right-card p { font-size: .85rem; color: var(--gray); line-height: 1.65; margin: 0; }

    /* Request form card */
    .request-card {
        background: var(--primary-50);
        border: 1px solid var(--primary-100);
        border-radius: var(--radius-xl);
        padding: 28px;
        margin: 24px 0;
    }
    .request-card h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 10px; color: var(--dark); }
    .request-card p { font-size: .875rem; color: var(--dark-600); line-height: 1.7; margin-bottom: 14px; }
    .request-steps { display: flex; flex-direction: column; gap: 10px; }
    .request-step {
        display: flex; gap: 12px; align-items: flex-start;
        font-size: .875rem; color: var(--dark-600);
    }
    .step-num {
        width: 24px; height: 24px; border-radius: 50%;
        background: var(--primary); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: .75rem; font-weight: 700; flex-shrink: 0; margin-top: 1px;
    }

    /* Retention table */
    .retention-table-wrap { overflow-x: auto; margin: 20px 0; border-radius: var(--radius-lg); border: 1px solid var(--gray-200); }
    .retention-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .retention-table thead { background: var(--light); }
    .retention-table th { padding: 12px 16px; text-align: left; font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--gray); border-bottom: 1px solid var(--gray-200); }
    .retention-table td { padding: 12px 16px; color: var(--dark-600); border-bottom: 1px solid var(--gray-200); }
    .retention-table tr:last-child td { border-bottom: none; }
    .retention-table tr:hover td { background: var(--light); }

    @media (max-width: 860px) {
        .legal-layout { grid-template-columns: 1fr; }
        .legal-toc { position: static; }
        .legal-body { padding: 28px 20px; }
        .rights-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

<section class="legal-hero">
    <h1>GDPR &amp; Data Rights</h1>
    <p>Your rights over your personal data and how to exercise them.</p>
</section>

<div class="legal-layout">
    <aside class="legal-toc">
        <h4>Contents</h4>
        <ul>
            <li><a href="#overview">Overview</a></li>
            <li><a href="#rights">Your Rights</a></li>
            <li><a href="#exercise">How to Exercise Rights</a></li>
            <li><a href="#retention">Data Retention</a></li>
            <li><a href="#basis">Legal Basis</a></li>
            <li><a href="#transfers">Data Transfers</a></li>
            <li><a href="#dpo">Data Officer</a></li>
            <li><a href="#complaints">Complaints</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </aside>

    <div class="legal-body">
        <span class="updated"><i class="fas fa-calendar"></i> Last updated: March 2026</span>

        <h2 id="overview">Overview</h2>
        <p>Adsonrent respects your rights over your personal data. This page explains your data rights under the EU General Data Protection Regulation (GDPR), the UK GDPR, and the Indian Digital Personal Data Protection Act, 2023 (DPDP Act), and how you can exercise those rights.</p>
        <p>We are committed to transparency and ensuring you have meaningful control over your personal information. If you are a resident of the European Economic Area (EEA), the United Kingdom, or India, these rights apply to you.</p>

        <h2 id="rights">Your Data Rights</h2>

        <div class="rights-grid">
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-eye"></i></div>
                <h3>Right of Access</h3>
                <p>You have the right to obtain a copy of the personal data we hold about you, along with information about how and why we process it.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-pen-to-square"></i></div>
                <h3>Right to Correction</h3>
                <p>You have the right to request correction of inaccurate or incomplete personal data. You can update most of your information directly from your account settings.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-trash-can"></i></div>
                <h3>Right to Erasure</h3>
                <p>Also known as the "right to be forgotten". You can request deletion of your personal data, subject to our legal obligations to retain certain information.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-file-export"></i></div>
                <h3>Right to Portability</h3>
                <p>You have the right to receive your personal data in a structured, commonly used, machine-readable format, and to transmit it to another service provider.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-ban"></i></div>
                <h3>Right to Object</h3>
                <p>You have the right to object to processing of your personal data for direct marketing purposes or where processing is based on legitimate interests.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-pause-circle"></i></div>
                <h3>Right to Restriction</h3>
                <p>You have the right to request that we restrict the processing of your data under certain circumstances, such as while a correction request is being assessed.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-toggle-off"></i></div>
                <h3>Right to Withdraw Consent</h3>
                <p>Where processing is based on your consent (e.g., marketing emails), you have the right to withdraw that consent at any time without affecting prior processing.</p>
            </div>
            <div class="right-card">
                <div class="right-icon"><i class="fas fa-robot"></i></div>
                <h3>Automated Decision-Making</h3>
                <p>You have the right not to be subject to decisions made solely by automated processing that significantly affects you, and to request human review.</p>
            </div>
        </div>

        <h2 id="exercise">How to Exercise Your Rights</h2>
        <p>You can exercise your data rights by following these steps:</p>

        <div class="request-card">
            <h3><i class="fas fa-clipboard-list" style="color:var(--primary); margin-right:8px;"></i> Submitting a Data Request</h3>
            <p>To submit a data access, deletion, portability, or correction request:</p>
            <div class="request-steps">
                <div class="request-step">
                    <span class="step-num">1</span>
                    <span>Email us at <a href="mailto:privacy@adsonrent.com" style="color:var(--primary); font-weight:600;">privacy@adsonrent.com</a> with the subject line "Data Rights Request".</span>
                </div>
                <div class="request-step">
                    <span class="step-num">2</span>
                    <span>Include your full name, email address associated with your account, and a clear description of your request.</span>
                </div>
                <div class="request-step">
                    <span class="step-num">3</span>
                    <span>We may need to verify your identity before processing the request to protect your data from unauthorised access.</span>
                </div>
                <div class="request-step">
                    <span class="step-num">4</span>
                    <span>We will acknowledge your request within 72 hours and respond fully within 30 days (extendable by a further 60 days for complex requests).</span>
                </div>
            </div>
        </div>

        <p>For quick self-service actions, you can also:</p>
        <ul style="list-style: disc; padding-left: 20px;">
            <li>Update your profile information from <a href="{{ route('dashboard.profile') }}" style="color:var(--primary);">Account Settings</a></li>
            <li>Unsubscribe from marketing emails using the link at the bottom of any email</li>
            <li>Delete your account from Account Settings &gt; Danger Zone</li>
        </ul>

        <h2 id="retention">Data Retention Periods</h2>
        <p>We retain your personal data only for as long as necessary to fulfil the purposes described in our Privacy Policy. The table below summarises our standard retention periods:</p>
        <div class="retention-table-wrap">
            <table class="retention-table">
                <thead>
                    <tr>
                        <th>Data Category</th>
                        <th>Retention Period</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Account &amp; profile data</td>
                        <td>Duration of account + 2 years</td>
                        <td>Service provision, fraud prevention</td>
                    </tr>
                    <tr>
                        <td>Business listing data</td>
                        <td>Duration of listing + 1 year</td>
                        <td>Platform integrity, dispute resolution</td>
                    </tr>
                    <tr>
                        <td>Payment &amp; billing records</td>
                        <td>7 years</td>
                        <td>Indian financial regulations, GST compliance</td>
                    </tr>
                    <tr>
                        <td>Support communications</td>
                        <td>3 years</td>
                        <td>Customer service quality, dispute resolution</td>
                    </tr>
                    <tr>
                        <td>Usage &amp; analytics data</td>
                        <td>Up to 2 years (anonymised)</td>
                        <td>Platform improvement</td>
                    </tr>
                    <tr>
                        <td>Consent records</td>
                        <td>5 years from last consent action</td>
                        <td>Legal compliance, audit trail</td>
                    </tr>
                    <tr>
                        <td>Security &amp; access logs</td>
                        <td>90 days</td>
                        <td>Security monitoring, incident response</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p>After the applicable retention period, data is securely deleted or permanently anonymised.</p>

        <h2 id="basis">Legal Basis for Processing</h2>
        <p>We process your personal data on the following legal bases:</p>
        <ul style="list-style: disc; padding-left: 20px;">
            <li><strong>Contract Performance:</strong> Processing necessary to provide the services you have requested (e.g., managing your account and listings).</li>
            <li><strong>Legitimate Interests:</strong> Processing for fraud prevention, platform security, and improving our services.</li>
            <li><strong>Legal Obligation:</strong> Processing required to comply with Indian law, including tax regulations and law enforcement requests.</li>
            <li><strong>Consent:</strong> Processing for marketing communications and non-essential cookies, which you can withdraw at any time.</li>
        </ul>

        <h2 id="transfers">International Data Transfers</h2>
        <p>Your data is primarily processed and stored on servers located in India. Where we use third-party services that process data outside India (such as Google Analytics), we ensure appropriate safeguards are in place, including standard contractual clauses and data processing agreements, in compliance with applicable data protection law.</p>

        <h2 id="dpo">Data Protection Officer</h2>
        <p>We have appointed a Data Protection Officer (DPO) responsible for overseeing compliance with data protection law. If you have questions or concerns about our data practices:</p>
        <ul style="list-style: disc; padding-left: 20px;">
            <li><strong>Email:</strong> <a href="mailto:dpo@adsonrent.com" style="color:var(--primary);">dpo@adsonrent.com</a></li>
            <li><strong>Post:</strong> Data Protection Officer, Adsonrent, WeWork Prestige Atlanta, Koramangala, Bengaluru, Karnataka 560034, India</li>
        </ul>

        <h2 id="complaints">Filing a Complaint</h2>
        <p>If you are unhappy with how we have handled your data or a data rights request, you have the right to lodge a complaint:</p>
        <ul style="list-style: disc; padding-left: 20px;">
            <li><strong>India:</strong> Contact the Data Protection Board of India (once operational under the DPDP Act, 2023) or our Grievance Officer at <a href="mailto:grievance@adsonrent.com" style="color:var(--primary);">grievance@adsonrent.com</a>.</li>
            <li><strong>EEA / EU:</strong> Contact the supervisory authority in your country of residence.</li>
            <li><strong>UK:</strong> Contact the Information Commissioner's Office (ICO) at <a href="https://ico.org.uk" target="_blank" rel="noopener" style="color:var(--primary);">ico.org.uk</a>.</li>
        </ul>
        <p>We always encourage you to contact us first so we can try to resolve your concern directly.</p>

        <h2 id="contact">Contact Us</h2>
        <p>For any questions about your data rights or this page, please contact:</p>
        <ul style="list-style: disc; padding-left: 20px;">
            <li><strong>Email:</strong> <a href="mailto:privacy@adsonrent.com" style="color:var(--primary);">privacy@adsonrent.com</a></li>
            <li><strong>Contact Form:</strong> <a href="{{ route('contact') }}" style="color:var(--primary);">adsonrent.com/contact</a></li>
        </ul>
    </div>
</div>

</x-layouts.app>
