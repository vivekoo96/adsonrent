<x-layouts.app title="About Us - Adsonrent">

@push('styles')
<style>
    /* ── Page Hero ── */
    .about-hero {
        background: var(--gradient);
        padding: 80px 24px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .about-hero h1 {
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 800;
        margin-bottom: 16px;
        position: relative;
    }
    .about-hero p {
        font-size: 1.125rem;
        opacity: .88;
        max-width: 600px;
        margin: 0 auto;
        position: relative;
    }

    /* ── Section Shared ── */
    .section {
        max-width: 1100px;
        margin: 0 auto;
        padding: 72px 24px;
    }
    .section-label {
        display: inline-block;
        background: var(--primary-50);
        color: var(--primary);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }
    .section-title {
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 16px;
    }
    .section-sub {
        color: var(--gray);
        font-size: 1.05rem;
        max-width: 640px;
        line-height: 1.75;
    }

    /* ── Stats ── */
    .stats-section {
        background: #fff;
        border-bottom: 1px solid var(--gray-200);
    }
    .stats-grid {
        max-width: 1100px;
        margin: 0 auto;
        padding: 56px 24px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        text-align: center;
    }
    .stat-card {
        background: var(--light);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 32px 20px;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .stat-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-lg);
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.25rem;
        margin: 0 auto 16px;
    }
    .stat-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 2rem;
        font-weight: 800;
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.1;
    }
    .stat-label {
        color: var(--gray);
        font-size: .875rem;
        margin-top: 6px;
        font-weight: 500;
    }

    /* ── Story ── */
    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 64px;
        align-items: center;
    }
    .story-text p {
        color: var(--dark-600);
        line-height: 1.8;
        margin-bottom: 16px;
    }
    .story-image-block {
        background: var(--gradient);
        border-radius: var(--radius-2xl);
        padding: 48px;
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .story-image-block::after {
        content: '';
        position: absolute;
        bottom: -30px;
        right: -30px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }
    .story-image-block i {
        font-size: 4rem;
        margin-bottom: 20px;
        display: block;
        opacity: .9;
    }
    .story-image-block h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .story-image-block p {
        opacity: .85;
        font-size: .95rem;
        line-height: 1.7;
    }

    /* ── Values ── */
    .values-section {
        background: var(--light);
        border-top: 1px solid var(--gray-200);
        border-bottom: 1px solid var(--gray-200);
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-top: 48px;
    }
    .value-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 32px 24px;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .value-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-3px);
    }
    .value-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-lg);
        background: var(--primary-50);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 18px;
    }
    .value-card h3 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--dark);
    }
    .value-card p {
        color: var(--gray);
        font-size: .875rem;
        line-height: 1.65;
    }

    /* ── Team ── */
    .team-banner {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-2xl);
        padding: 48px;
        display: flex;
        align-items: center;
        gap: 32px;
        margin-top: 48px;
    }
    .team-avatars {
        display: flex;
        flex-shrink: 0;
    }
    .team-avatars span {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 3px solid #fff;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .9rem;
        font-weight: 700;
        margin-left: -14px;
    }
    .team-avatars span:first-child { margin-left: 0; }
    .team-text h3 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .team-text p {
        color: var(--gray);
        font-size: .95rem;
        line-height: 1.7;
    }

    /* ── CTA ── */
    .cta-section {
        background: var(--gradient);
        padding: 80px 24px;
        text-align: center;
        color: #fff;
    }
    .cta-section h2 {
        font-size: clamp(1.75rem, 4vw, 2.5rem);
        font-weight: 800;
        margin-bottom: 14px;
    }
    .cta-section p {
        font-size: 1.05rem;
        opacity: .88;
        margin-bottom: 32px;
    }
    .btn-white {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: var(--primary);
        font-weight: 700;
        font-size: 1rem;
        padding: 14px 32px;
        border-radius: var(--radius-lg);
        transition: opacity var(--transition), transform var(--transition);
    }
    .btn-white:hover { opacity: .92; transform: translateY(-2px); }

    @media (max-width: 900px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .story-grid { grid-template-columns: 1fr; }
        .values-grid { grid-template-columns: repeat(2, 1fr); }
        .team-banner { flex-direction: column; text-align: center; }
    }
    @media (max-width: 540px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .values-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Hero --}}
<section class="about-hero">
    <h1>About Adsonrent</h1>
    <p>Adsonrent — India Ka Apna Business Marketplace</p>
</section>

{{-- Intro --}}
<section class="section" style="padding-bottom: 0;">
    <div style="text-align:center; max-width:800px; margin:0 auto;">
        <p class="section-sub" style="margin: 0 auto; font-size: 1.2rem;">
            We built Adsonrent with one simple belief: every Indian business deserves to be found. Whether you are a CA in Jaipur, a textile exporter in Surat, a web developer in Bangalore, or a plumber in Lucknow — your customers are searching for you online. Adsonrent makes sure they find you.
        </p>
    </div>
</section>

{{-- Mission --}}
<section class="section">
    <div class="story-grid" style="grid-template-columns: 1fr; text-align: center;">
        <div class="story-text" style="max-width: 800px; margin: 0 auto;">
            <span class="section-label">Our Mission</span>
            <h2 class="section-title">Connecting Indian Businesses</h2>
            <p style="font-size: 1.1rem; color: var(--gray); line-height: 1.75;">To connect every Indian business — big or small — with the customers who need them most. We are building India's most trusted business marketplace where verified sellers meet genuine buyers.</p>
        </div>
    </div>
</section>

{{-- Why Adsonrent --}}
<div class="values-section">
    <div class="section">
        <div style="text-align:center; margin-bottom:0;">
            <span class="section-label">Features</span>
            <h2 class="section-title">Why Adsonrent?</h2>
        </div>

        <div class="values-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-bolt"></i></div>
                <h3>Free to list</h3>
                <p>Start your profile in under 5 minutes</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-shield-check"></i></div>
                <h3>Verified businesses</h3>
                <p>Real GST and email verified sellers</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-map-location-dot"></i></div>
                <h3>India-wide reach</h3>
                <p>500+ cities, 20+ categories</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-comments"></i></div>
                <h3>Direct connect</h3>
                <p>Buyers contact sellers directly, no middlemen</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-rocket"></i></div>
                <h3>Grow faster</h3>
                <p>Featured listings get 10x more visibility</p>
            </div>
        </div>
    </div>
</div>

{{-- India Ka Apna --}}
<section class="section" style="text-align: center; max-width: 900px; margin: 0 auto;">
    <span class="section-label">Digital Showroom</span>
    <h2 class="section-title">India Ka Apna Business Marketplace</h2>
    <p class="section-sub" style="margin: 0 auto;">
        Adsonrent sirf ek directory nahi hai — ye aapka digital showroom hai. Yahan aap apni services list karo, apne products showcase karo, aur directly apne customers se connect karo. Free mein shuru karo, aur jab aapka business badhne lage — hamare Pro aur Elite plans se aur bhi aage niklo.
    </p>

    <div style="margin-top: 40px; font-weight: 600; font-size: 1.1rem; color: var(--primary);">
        Contact: hello@adsonrent.com  |  adsonrent.com
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <h2>List Your Business Today — It's Free</h2>
    <p>Join thousands of Indian businesses already growing with Adsonrent. No credit card required.</p>
    <a href="{{ route('register') }}" class="btn-white">
        <i class="fas fa-plus"></i> Create Free Listing
    </a>
</section>

</x-layouts.app>
