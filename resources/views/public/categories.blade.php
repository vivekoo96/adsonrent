<x-layouts.app title="All Categories – {{ settings('site_name', 'Adsonrent') }}">

    @push('styles')
    <style>
        /* ── Page hero ───────────────────────────────────────────── */
        .page-hero {
            background: var(--gradient);
            padding: 56px 24px;
            text-align: center;
            clip-path: ellipse(120% 100% at 50% 0%);
        }

        .page-hero h1 {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 10px;
        }

        .page-hero p {
            color: rgba(255,255,255,.85);
            font-size: 1rem;
            max-width: 520px;
            margin: 0 auto;
        }

        /* ── Container ───────────────────────────────────────────── */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 64px 24px;
        }

        /* ── Section header ──────────────────────────────────────── */
        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 32px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .section-label {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .section-title {
            font-size: clamp(1.4rem, 3vw, 1.875rem);
            font-weight: 800;
            color: var(--dark);
        }

        .section-title span { color: var(--primary); }

        /* ── Category grid ───────────────────────────────────────── */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .cat-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            padding: 28px 20px 24px;
            text-align: center;
            transition: transform var(--transition-slow), box-shadow var(--transition-slow), border-color var(--transition);
            cursor: pointer;
        }

        .cat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .cat-icon-wrap {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border-radius: var(--radius-xl);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
            transition: background var(--transition-slow), color var(--transition-slow), transform var(--transition-slow);
        }

        .cat-card:hover .cat-icon-wrap {
            background: var(--gradient);
            color: #fff;
            transform: scale(1.1);
        }

        .cat-name {
            font-size: .975rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .cat-description {
            font-size: .8rem;
            color: var(--gray);
            line-height: 1.5;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cat-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .75rem;
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-50);
            padding: 3px 10px;
            border-radius: 999px;
            transition: background var(--transition), color var(--transition);
        }

        .cat-card:hover .cat-count {
            background: var(--primary);
            color: #fff;
        }

        /* ── Pagination ──────────────────────────────────────────── */
        .pagination-wrap {
            display: flex;
            justify-content: center;
            margin-top: 48px;
        }

        .pagination-wrap .pagination {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .pagination-wrap .page-item .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            font-size: .875rem;
            font-weight: 500;
            color: var(--dark-600);
            background: #fff;
            transition: background var(--transition), color var(--transition), border-color var(--transition);
        }

        .pagination-wrap .page-item.active .page-link,
        .pagination-wrap .page-item .page-link:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .pagination-wrap .page-item.disabled .page-link {
            opacity: .4;
            pointer-events: none;
        }

        /* ── Empty state ─────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 80px 24px;
        }

        .empty-icon {
            font-size: 3.5rem;
            color: var(--gray-300);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray);
            font-size: .9rem;
        }

        @media (max-width: 640px) {
            .categories-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 14px; }
            .container { padding: 40px 16px; }
            .page-hero { padding: 48px 16px; }
        }
    </style>
    @endpush

    {{-- Page hero --}}
    <div class="page-hero">
        <h1>Browse All Categories</h1>
        <p>Explore businesses and listings organised by industry across India.</p>
    </div>

    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-label"><i class="fas fa-grid-2"></i> All Industries</div>
                <h2 class="section-title">Business <span>Categories</span></h2>
            </div>
            @if($categories->total() > 0)
                <span style="font-size:.875rem; color:var(--gray);">
                    {{ number_format($categories->total()) }} categories found
                </span>
            @endif
        </div>

        @if($categories->count())
            <div class="categories-grid">
                @foreach($categories as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}" class="cat-card">
                        <div class="cat-icon-wrap">
                            @if($cat->icon)
                                <i class="{{ str_starts_with($cat->icon, 'fa') ? $cat->icon : 'fas fa-'.$cat->icon }}"></i>
                            @else
                                <i class="fas fa-briefcase"></i>
                            @endif
                        </div>
                        <div class="cat-name">{{ $cat->name }}</div>
                        @if($cat->description)
                            <p class="cat-description">{{ $cat->description }}</p>
                        @endif
                        @if(isset($cat->listings_count))
                            <span class="cat-count">
                                <i class="fas fa-list"></i>
                                {{ number_format($cat->listings_count) }} listings
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($categories->hasPages())
                <div class="pagination-wrap">
                    {{ $categories->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
                <h3>No Categories Yet</h3>
                <p>Categories will appear here once they are added by the admin.</p>
            </div>
        @endif
    </div>

</x-layouts.app>
