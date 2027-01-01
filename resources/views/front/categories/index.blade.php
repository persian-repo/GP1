
@extends('layouts.front')

@section('title', 'دسته‌بندی‌ها')

@section('content')

<style>
    .categories-page {
        padding: 1.5rem 0 2.5rem;
    }

    /* Header */
    .page-head {
        margin-bottom: 1.5rem;
    }

    .page-head h1 {
        font-size: 1.35rem;
        font-weight: 750;
        color: var(--ink);
        margin: 0 0 .4rem;
    }

    .page-head p {
        color: var(--muted);
        font-size: .88rem;
        margin: 0;
    }

    /* Categories layout */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 2rem;
    }

    .category-card {
        min-width: 0;
        border-bottom: 1px solid var(--divider);
        padding: 1rem 0;
    }

    /* Main category */
    .category-main {
        display: flex;
        align-items: center;
        gap: .85rem;
        color: var(--ink);
        text-decoration: none;
        min-width: 0;
    }

    .category-main:hover {
        color: var(--accent-dark);
        text-decoration: none;
    }

    .category-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: var(--radius);
        background: var(--paper);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        color: var(--muted);
    }

    .category-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .category-info {
        flex: 1;
        min-width: 0;
    }

    .category-title {
        font-size: .98rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
        line-height: 1.7;
    }

    .category-count {
        color: var(--muted);
        font-size: .76rem;
        margin: .15rem 0 0;
    }

    .category-arrow {
        color: #b8b8b2;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: transform .15s, color .15s;
    }

    .category-main:hover .category-arrow {
        color: var(--accent);
        transform: translateX(-3px);
    }

    /* Subcategories */
    .category-children {
        margin-top: .8rem;
        padding-right: calc(48px + .85rem);
    }

    .category-children ul {
        list-style: none;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .35rem .5rem;
        padding: 0;
        margin: 0;
    }

    .child-link {
        display: block;
        padding: .45rem .55rem;
        border-radius: var(--radius);
        color: var(--muted);
        font-size: .8rem;
        line-height: 1.6;
        background: var(--paper);
        text-decoration: none;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: color .15s, background .15s;
    }

    .child-link:hover {
        color: var(--accent-dark);
        background: var(--accent-light);
        text-decoration: none;
    }

    /* Empty state */
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
        color: var(--muted);
        background: var(--surface);
        border-radius: var(--radius-lg);
    }

    /* Mobile */
    @media (max-width: 640px) {
        .categories-page {
            padding-top: 1rem;
        }

        .page-head {
            margin-bottom: 1rem;
        }

        .page-head h1 {
            font-size: 1.2rem;
        }

        .categories-grid {
            grid-template-columns: 1fr;
            column-gap: 0;
        }

        .category-card {
            padding: .9rem 0;
        }

        .category-icon {
            width: 44px;
            height: 44px;
        }

        .category-title {
            font-size: .94rem;
        }

        .category-children {
            padding-right: calc(44px + .85rem);
            margin-top: .7rem;
        }

        .category-children ul {
            gap: .35rem;
        }
    }
</style>

<div class="categories-page">

    <div class="page-head">
        <h1>دسته‌بندی‌ها</h1>
        <p>محصولات را بر اساس دسته‌بندی مرور کنید</p>
    </div>

    @if($rootCategories->isEmpty())

        <div class="empty-state">
            هیچ دسته‌بندی فعالی وجود ندارد.
        </div>

    @else

        <div class="categories-grid">

            @foreach($rootCategories as $category)

                <div class="category-card">

                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="category-main">

                        <div class="category-icon">

                            @if($category->icon_url)
                                <img
                                    src="{{ $category->icon_url }}"
                                    alt="{{ $category->title }}"
                                    loading="lazy"
                                    onerror="this.remove(); this.nextElementSibling.style.display='flex';"
                                >
                            @endif

                            <svg
                                width="23"
                                height="23"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                style="{{ $category->icon_url ? 'display:none;' : 'display:flex;' }}"
                            >
                                <path d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                                <path d="M6 6h.008v.008H6V6z"/>
                            </svg>

                        </div>

                        <div class="category-info">
                            <h2 class="category-title">
                                {{ $category->title }}
                            </h2>

                            @if($category->children->isNotEmpty())
                                <p class="category-count">
                                    {{ $category->children->count() }} زیردسته
                                </p>
                            @endif
                        </div>

                        <span class="category-arrow" aria-hidden="true">‹</span>

                    </a>

                    @if($category->children->isNotEmpty())

                        <div class="category-children">
                            <ul>
                                @foreach($category->children as $child)
                                    <li>
                                        <a href="{{ route('categories.show', $child->slug) }}"
                                           class="child-link">
                                            {{ $child->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    @endif

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection
