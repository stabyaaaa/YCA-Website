@extends('layouts.app', ['imageNav' => true])
@section('title', 'About Us')

@section('content')

@php
    if (! function_exists('cms')) {
        function cms($cms, $section, $field, $default = '') {
            return $cms[$section][$field] ?? $default;
        }
    }

    if (! function_exists('canEditCms')) {
        function canEditCms() {
            return auth()->check()
                && in_array(auth()->user()->role, ['admin', 'super_admin']);
        }
    }
@endphp

<style>

    /* ==================================================
       BRAND COLORS
    ================================================== */

    :root {
        --pink: #F31671;
        --orange: #E99210;
        --cyan: #019DDE;

        --slate-950: #020617;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-500: #64748b;
        --slate-200: #e2e8f0;
        --slate-100: #f1f5f9;
    }

    * {
        scroll-behavior: smooth;
    }

    .text-pink-brand { color: var(--pink); }
    .text-orange-brand { color: var(--orange); }
    .text-cyan-brand { color: var(--cyan); }

    .bg-pink-brand { background-color: var(--pink); }
    .bg-orange-brand { background-color: var(--orange); }
    .bg-cyan-brand { background-color: var(--cyan); }


    /* ==================================================
       PAGE CONTAINER
    ================================================== */

    .page-shell {
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
        width: 100%;
    }

    @media (min-width: 640px) {
        .page-shell {
            padding-left: 2rem;
            padding-right: 2rem;
        }
    }

    @media (min-width: 1024px) {
        .page-shell {
            padding-left: 3rem;
            padding-right: 3rem;
        }
    }


    /* ==================================================
       SECTION BACKGROUNDS
    ================================================== */

    #aboutHero {
        background:
            radial-gradient(
                ellipse at top right,
                rgba(1,157,222,0.10),
                transparent 45%
            ),
            radial-gradient(
                ellipse at bottom left,
                rgba(243,22,113,0.05),
                transparent 40%
            ),
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f8fcff 55%,
                #edf7fd 100%
            );
    }

    #who-we-are {
        background:
            radial-gradient(
                ellipse at bottom right,
                rgba(1,157,222,0.10),
                transparent 45%
            ),
            linear-gradient(
                135deg,
                #eaf3fa 0%,
                #f0f7fc 50%,
                #e5f0f8 100%
            );

        border-top: 1px solid rgba(1,157,222,0.08);
    }

    #our-framework {
        background:
            radial-gradient(
                ellipse at top right,
                rgba(1,157,222,0.17),
                transparent 45%
            ),
            radial-gradient(
                ellipse at bottom left,
                rgba(243,22,113,0.12),
                transparent 40%
            ),
            linear-gradient(
                135deg,
                #0f172a 0%,
                #12243d 50%,
                #0b1426 100%
            );
    }

    #why-exists {
        background:
            radial-gradient(
                ellipse at top right,
                rgba(233,146,16,0.10),
                transparent 45%
            ),
            radial-gradient(
                ellipse at bottom left,
                rgba(243,22,113,0.07),
                transparent 40%
            ),
            linear-gradient(
                135deg,
                #fff8f3 0%,
                #fffcf9 50%,
                #fff3eb 100%
            );
    }


    /* ==================================================
       BRAND SEPARATORS
    ================================================== */

    .brand-divider {
        height: 3px;
        background: linear-gradient(
            90deg,
            var(--pink),
            var(--orange),
            var(--cyan)
        );
    }

    .brand-gradient-text {
        background: linear-gradient(
            100deg,
            #d91462 0%,
            #b96508 48%,
            #0077ad 100%
        );

        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }


    /* ==================================================
       BUTTONS
    ================================================== */

    .environment-plan-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 1rem 1.75rem;

        border: 1px solid #019dde;
        border-radius: 1rem;

        color: #0077ad;
        background: #ffffff;

        font-weight: 600;
        text-decoration: none;

        transition: all 0.25s ease;
    }

    .environment-plan-btn:hover {
        background: #0077ad;
        color: #ffffff;
        border-color: #0077ad;

        transform: translateY(-2px);

        box-shadow:
            0 10px 25px rgba(1,157,222,0.18);
    }


    /* ==================================================
       ANIMATIONS
    ================================================== */

    @keyframes heroZoom {
        from {
            transform: scale(1.08);
        }

        to {
            transform: scale(1);
        }
    }

    .animate-hero-zoom {
        animation: heroZoom 18s ease-out forwards;
    }

    .animate-on-scroll {
        opacity: 0;
        transform: translateY(40px);

        transition:
            opacity 0.9s cubic-bezier(0.22,1,0.36,1),
            transform 0.9s cubic-bezier(0.22,1,0.36,1);
    }

    .animate-on-scroll.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .card-hover {
        transition: all 0.35s ease;
    }

    .card-hover:hover {
        transform: translateY(-8px);

        box-shadow:
            0 20px 45px -14px rgba(15,23,42,0.18);
    }


    /* ==================================================
       FRAMEWORK GLASS CARDS
    ================================================== */

    .glass-card {
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);

        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.15);

        transition: all 0.35s ease;
    }

    .glass-card:hover {
        background: rgba(255,255,255,0.12);
        border-color: rgba(1,157,222,0.45);

        box-shadow:
            0 20px 45px rgba(0,0,0,0.25);
    }


    /* ==================================================
       APPROACH CARDS
    ================================================== */

    .approach-card {
        position: relative;

        background: rgba(255,255,255,0.65);
        border: 1px solid rgba(148,163,184,0.15);

        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);

        box-shadow:
            0 8px 30px rgba(15,23,42,0.035);

        transition: all 0.4s ease;
    }

    .approach-card:hover {
        background: #ffffff;
        border-color: rgba(233,146,16,0.25);

        transform: translateX(6px);

        box-shadow:
            0 16px 40px rgba(15,23,42,0.08);
    }


    /* ==================================================
       CMS INLINE EDITING
    ================================================== */

    .cms-inline-edit {
        transition: all 0.25s ease;
        border-radius: 8px;
    }

    .cms-editable-active {
        outline: 2px dashed rgba(1,157,222,0.55);
        outline-offset: 6px;

        cursor: text;
        background: rgba(1,157,222,0.08);
    }

    .cms-editable-active:focus {
        outline: 2px solid #019DDE;
        background: rgba(1,157,222,0.14);
    }

    .brand-gradient-text.cms-editable-active {
        -webkit-text-fill-color: #0f172a;
        background: rgba(1,157,222,0.08);
    }


    /* ==================================================
       RESPONSIVE
    ================================================== */

    @media (max-width: 640px) {
        h1 {
            font-size: 2.8rem !important;
            line-height: 1.1 !important;
        }

        h2 {
            font-size: 2.2rem !important;
            line-height: 1.15 !important;
        }

        .approach-card:hover {
            transform: translateY(-3px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            scroll-behavior: auto !important;
        }

        .animate-on-scroll {
            opacity: 1;
            transform: none;
            transition: none;
        }

        .animate-hero-zoom {
            animation: none;
        }

        .card-hover,
        .approach-card {
            transition: none;
        }
    }

</style>


<!-- ==================================================
     01 — HERO
================================================== -->

<section id="aboutHero"
    class="relative overflow-hidden">

    @if(canEditCms())

        <div class="absolute top-6 right-6 z-[9999] flex flex-wrap gap-3">

            <button
                type="button"
                id="enableAboutHeroEdit"
                class="px-5 py-2.5 rounded-xl bg-pink-brand text-white font-semibold shadow-lg hover:opacity-90 transition">

                Edit Hero

            </button>

            <button
                type="button"
                id="saveAboutHeroEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-cyan-brand text-white font-semibold shadow-xl hover:scale-105 transition">

                Save Changes

            </button>

            <button
                type="button"
                id="cancelAboutHeroEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg">

                Cancel

            </button>

            <label
                id="aboutHeroImageUploadLabel"
                for="aboutHeroImageUpload"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg cursor-pointer">

                Change Image

                <input
                    type="file"
                    id="aboutHeroImageUpload"
                    accept="image/*"
                    class="hidden">

            </label>

        </div>

    @endif


    <!-- Decorative background -->

    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute -top-40 -right-40 w-[650px] h-[650px] rounded-full blur-[120px]"
            style="background: rgba(1,157,222,0.07);">
        </div>

        <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] rounded-full blur-[120px]"
            style="background: rgba(243,22,113,0.05);">
        </div>

        <div class="absolute top-16 right-16 w-40 h-40 opacity-20"
            style="
                background-image: radial-gradient(#019DDE 1.5px, transparent 1.5px);
                background-size: 15px 15px;
            ">
        </div>

    </div>


    <div class="relative z-10 page-shell pt-24 pb-24 lg:pt-28 lg:pb-32">

        <div class="grid lg:grid-cols-12 gap-12 lg:gap-14 items-center">


            <!-- Hero content -->

            <div class="lg:col-span-7">

                <p class="inline-flex items-center gap-3 text-sm uppercase tracking-[0.28em] text-slate-500 mb-6 animate-on-scroll">

                    <span class="w-10 h-1 rounded-full bg-pink-brand"></span>

                    <span
                        contenteditable="false"
                        data-section="about_hero"
                        data-field="eyebrow"
                        class="cms-inline-edit">

                        {{ cms($cms, 'about_hero', 'eyebrow', 'About WePOWER') }}

                    </span>

                </p>


                <h1 class="text-5xl md:text-6xl xl:text-7xl font-extrabold text-slate-900 leading-[1.02] tracking-tight mb-7 animate-on-scroll">

                    <span
                        contenteditable="false"
                        data-section="about_hero"
                        data-field="title_line_1"
                        class="cms-inline-edit">

                        {{ cms($cms, 'about_hero', 'title_line_1', 'Powering Inclusion') }}

                    </span>

                    <span
                        contenteditable="false"
                        data-section="about_hero"
                        data-field="title_line_2"
                        class="cms-inline-edit block mt-2 text-cyan-brand">

                        {{ cms($cms, 'about_hero', 'title_line_2', 'Across South Asia') }}

                    </span>

                </h1>


                <p
                    contenteditable="false"
                    data-section="about_hero"
                    data-field="description"
                    class="cms-inline-edit text-lg sm:text-xl text-slate-600 leading-relaxed mb-8 animate-on-scroll"
                    style="transition-delay: 0.12s;">

                    {{ cms(
                        $cms,
                        'about_hero',
                        'description',
                        "WePOWER is a women's regional network connecting institutions, utilities, universities, and professional partners to create stronger pathways for women in the energy sector — from participation and progression to leadership and institutional change."
                    ) }}

                </p>


                <!-- Hero buttons -->

                <div class="flex flex-wrap gap-4 animate-on-scroll"
                    style="transition-delay: 0.2s;">

                    <a
                        href="{{ cms($cms, 'about_hero', 'primary_button_link', '#who-we-are') }}"
                        class="px-7 py-4 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl font-semibold shadow-lg transition">

                        <span
                            contenteditable="false"
                            data-section="about_hero"
                            data-field="primary_button_text"
                            class="cms-inline-edit">

                            {{ cms($cms, 'about_hero', 'primary_button_text', 'Learn About WePOWER') }}

                        </span>

                    </a>


                    <a
                        href="{{ cms($cms, 'about_hero', 'secondary_button_link', '#our-framework') }}"
                        class="px-7 py-4 bg-white/70 border border-slate-300 text-slate-800 rounded-2xl font-semibold hover:bg-white transition">

                        <span
                            contenteditable="false"
                            data-section="about_hero"
                            data-field="secondary_button_text"
                            class="cms-inline-edit">

                            {{ cms($cms, 'about_hero', 'secondary_button_text', 'View Our Frameworks') }}

                        </span>

                    </a>


                    <a
                        href="{{ asset('files/plan.pdf') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="environment-plan-btn">

                        Environment & Social Commitment Plan →

                    </a>

                </div>


                <!-- Statistics -->

                <div class="grid sm:grid-cols-3 gap-4 mt-10 animate-on-scroll"
                    style="transition-delay: 0.28s;">

                    @for($i = 1; $i <= 3; $i++)

                        <div class="relative overflow-hidden rounded-2xl bg-white/90 backdrop-blur-lg border border-white px-5 py-5 shadow-sm">

                            <div class="absolute top-0 left-0 right-0 h-1
                                {{ $i == 1 ? 'bg-pink-brand' : ($i == 2 ? 'bg-cyan-brand' : 'bg-orange-brand') }}">
                            </div>

                            <p
                                contenteditable="false"
                                data-section="about_hero"
                                data-field="stat_{{ $i }}_number"
                                class="cms-inline-edit text-3xl font-bold
                                {{ $i == 1 ? 'text-pink-brand' : ($i == 2 ? 'text-cyan-brand' : 'text-orange-brand') }}">

                                {{ cms($cms, 'about_hero', "stat_{$i}_number") }}

                            </p>

                            <p
                                contenteditable="false"
                                data-section="about_hero"
                                data-field="stat_{{ $i }}_label"
                                class="cms-inline-edit text-sm text-slate-500 mt-2">

                                {{ cms($cms, 'about_hero', "stat_{$i}_label") }}

                            </p>

                        </div>

                    @endfor

                </div>

            </div>


            <!-- Hero image -->

            <div class="lg:col-span-5 animate-on-scroll">

                <div class="relative max-w-xl mx-auto lg:ml-auto">

                    <div class="absolute top-5 -right-4 bottom-[-16px] left-5 rounded-[2.5rem] border-2 border-cyan-200"></div>

                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl">

                        <img
                            id="aboutHeroImage"
                            src="{{ asset(cms($cms, 'about_hero', 'image', 'images/bgg.jpeg')) }}"
                            alt="{{ cms($cms, 'about_hero', 'image_alt', 'Women in the South Asia power sector') }}"
                            class="w-full h-[480px] sm:h-[560px] object-cover">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-900/10 to-transparent pointer-events-none"></div>

                    </div>


                    <!-- Decorative vertical accent -->

                    <div class="hidden sm:block absolute -right-6 top-20 w-3 h-64 rounded-full"
                        style="background: linear-gradient(to bottom, #F31671, #E99210, #019DDE);">
                    </div>


                    <!-- Floating card one -->

                    <div class="absolute -top-6 -left-3 sm:left-auto sm:-right-8 bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl border border-white px-5 py-5 w-56">

                        <div class="w-8 h-1 rounded-full bg-cyan-brand mb-3"></div>

                        <p
                            contenteditable="false"
                            data-section="about_hero"
                            data-field="small_card_1_title"
                            class="cms-inline-edit text-xs uppercase tracking-[0.22em] text-slate-500 mb-2">

                            {{ cms($cms, 'about_hero', 'small_card_1_title', 'Regional Vision') }}

                        </p>

                        <p
                            contenteditable="false"
                            data-section="about_hero"
                            data-field="small_card_1_text"
                            class="cms-inline-edit text-sm text-slate-700 leading-relaxed">

                            {{ cms($cms, 'about_hero', 'small_card_1_text', 'Advancing women’s participation in technical and leadership roles.') }}

                        </p>

                    </div>


                    <!-- Floating card two -->

                    <div class="absolute bottom-6 -left-3 sm:-left-8 bg-slate-900 text-white rounded-2xl shadow-2xl px-6 py-5 w-64">

                        <div class="w-8 h-1 rounded-full bg-pink-brand mb-3"></div>

                        <p
                            contenteditable="false"
                            data-section="about_hero"
                            data-field="small_card_2_title"
                            class="cms-inline-edit text-xs uppercase tracking-[0.22em] text-white/60 mb-2">

                            {{ cms($cms, 'about_hero', 'small_card_2_title', 'Why It Matters') }}

                        </p>

                        <p
                            contenteditable="false"
                            data-section="about_hero"
                            data-field="small_card_2_text"
                            class="cms-inline-edit text-sm leading-relaxed text-white/85">

                            {{ cms($cms, 'about_hero', 'small_card_2_text', 'A stronger energy sector needs more inclusive institutions, opportunities, and career pathways.') }}

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ==================================================
     02 — WHO WE ARE
================================================== -->

<section id="who-we-are"
    class="relative py-20 lg:py-28 overflow-hidden">

    @if(canEditCms())

        <div class="absolute top-6 right-6 z-[9999] flex flex-wrap gap-3">

            <button
                type="button"
                id="enableWhoEdit"
                class="px-5 py-2.5 rounded-xl bg-pink-brand text-white font-semibold shadow-lg hover:opacity-90 transition">

                Edit Who We Are

            </button>

            <button
                type="button"
                id="saveWhoEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-cyan-brand text-white font-semibold shadow-xl">

                Save Changes

            </button>

            <button
                type="button"
                id="cancelWhoEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg">

                Cancel

            </button>

            <label
                id="whoImageUploadLabel"
                for="whoImageUpload"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg cursor-pointer">

                Change Image

                <input
                    type="file"
                    id="whoImageUpload"
                    accept="image/*"
                    class="hidden">

            </label>

        </div>

    @endif


    <!-- Decorative background -->

    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute -right-40 -bottom-40 w-[500px] h-[500px] rounded-full border border-cyan-200/60"></div>

        <div class="absolute -right-28 -bottom-28 w-[400px] h-[400px] rounded-full border border-cyan-200/60"></div>

        <div class="absolute -right-16 -bottom-16 w-[300px] h-[300px] rounded-full border border-cyan-200/60"></div>

    </div>


    <div class="relative z-10 page-shell">

        <div class="grid lg:grid-cols-2 gap-14 lg:gap-20 items-center">


            <!-- Image -->

            <div class="relative animate-on-scroll">

                <div class="relative pb-5 pr-5">

                    <div class="absolute top-5 left-5 right-0 bottom-0 rounded-[2.5rem] bg-cyan-brand opacity-15"></div>

                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-xl group">

                        <img
                            id="whoImage"
                            src="{{ asset(cms($cms, 'who_we_are', 'image', 'images/bg_group.jpeg')) }}"
                            alt="{{ cms($cms, 'who_we_are', 'image_alt', 'WePOWER network') }}"
                            class="w-full h-[420px] lg:h-[480px] object-cover transition-transform duration-700 group-hover:scale-105">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/25 to-transparent pointer-events-none"></div>

                    </div>

                    <div class="absolute -top-4 -left-3 flex gap-2">

                        <span class="w-3 h-3 rounded-full bg-pink-brand"></span>
                        <span class="w-3 h-3 rounded-full bg-orange-brand"></span>
                        <span class="w-3 h-3 rounded-full bg-cyan-brand"></span>

                    </div>

                </div>

            </div>


            <!-- Content -->

            <div class="animate-on-scroll">

                <div class="flex items-center gap-3 mb-5">

                    <span class="w-10 h-1 rounded-full bg-cyan-brand"></span>

                    <p
                        contenteditable="false"
                        data-section="who_we_are"
                        data-field="eyebrow"
                        class="cms-inline-edit text-sm uppercase tracking-[0.25em] font-semibold text-cyan-brand">

                        {{ cms($cms, 'who_we_are', 'eyebrow', 'Who We Are') }}

                    </p>

                </div>


                <h2
                    contenteditable="false"
                    data-section="who_we_are"
                    data-field="title"
                    class="cms-inline-edit text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 leading-tight mb-7">

                    {{ cms($cms, 'who_we_are', 'title', 'A Regional Network Advancing Women in the Power Sector') }}

                </h2>


                <p
                    contenteditable="false"
                    data-section="who_we_are"
                    data-field="paragraph_1"
                    class="cms-inline-edit text-lg text-slate-600 leading-relaxed mb-5">

                    {{ cms(
                        $cms,
                        'who_we_are',
                        'paragraph_1',
                        'WePOWER is the South Asia Women in Power Sector Professional Network, established in 2019 as a voluntary platform of utilities, universities, and professional associations. With 61 partners and growing, it works to increase women’s participation in energy-sector careers, especially in technical and leadership roles, through collaboration, research, and targeted initiatives supported by the World Bank’s South Asia Energy program.'
                    ) }}

                </p>


                <p
                    contenteditable="false"
                    data-section="who_we_are"
                    data-field="paragraph_2"
                    class="cms-inline-edit text-lg text-slate-600 leading-relaxed">

                    {{ cms(
                        $cms,
                        'who_we_are',
                        'paragraph_2',
                        'The network operates through a data-driven approach, drawing on partner insights and regional assessments to address barriers to entry, retention, and advancement. Guided by a five-pillar framework spanning education, recruitment, professional development, retention, and policy reform, WePOWER supports coordinated action across countries, strengthening both regional collaboration and national-level impact.'
                    ) }}

                </p>


                <div class="flex gap-2 mt-8">

                    <span class="w-12 h-1 rounded-full bg-pink-brand"></span>
                    <span class="w-8 h-1 rounded-full bg-orange-brand"></span>
                    <span class="w-5 h-1 rounded-full bg-cyan-brand"></span>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ==================================================
     03 — OUR FRAMEWORK
================================================== -->

<section id="our-framework"
    class="relative py-20 lg:py-28 overflow-hidden">

    <div class="brand-divider absolute top-0 left-0 right-0 z-10"></div>


    @if(canEditCms())

        <div class="absolute top-6 right-6 z-[9999] flex flex-wrap gap-3">

            <button
                type="button"
                id="enableFrameworkEdit"
                class="px-5 py-2.5 rounded-xl bg-pink-brand text-white font-semibold shadow-lg hover:opacity-90 transition">

                Edit Framework

            </button>

            <button
                type="button"
                id="saveFrameworkEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-cyan-brand text-white font-semibold shadow-xl">

                Save Changes

            </button>

            <button
                type="button"
                id="cancelFrameworkEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg">

                Cancel

            </button>

        </div>

    @endif


    <!-- Decorative background -->

    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute top-0 right-0 w-80 h-80 opacity-10"
            style="
                background-image: radial-gradient(#ffffff 1px, transparent 1px);
                background-size: 18px 18px;
            ">
        </div>

        <div class="absolute -bottom-64 -left-64 w-[650px] h-[650px] rounded-full border border-white/10"></div>

        <div class="absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full border border-white/10"></div>

    </div>


    <div class="relative z-10 page-shell">


        <!-- Framework heading -->

        <div class="text-center max-w-4xl mx-auto mb-16">

            <div class="flex justify-center items-center gap-3 mb-5 animate-on-scroll">

                <span class="w-8 h-px bg-cyan-300/60"></span>

                <p
                    contenteditable="false"
                    data-section="framework"
                    data-field="eyebrow"
                    class="cms-inline-edit text-sm uppercase tracking-[0.25em] font-semibold text-cyan-300">

                    {{ cms($cms, 'framework', 'eyebrow', 'Our Framework') }}

                </p>

                <span class="w-8 h-px bg-cyan-300/60"></span>

            </div>


            <h2
                contenteditable="false"
                data-section="framework"
                data-field="title"
                class="cms-inline-edit text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white mb-6 animate-on-scroll">

                {{ cms($cms, 'framework', 'title', 'The Five Pillars of WePOWER') }}

            </h2>


            <p
                contenteditable="false"
                data-section="framework"
                data-field="description"
                class="cms-inline-edit text-lg sm:text-xl text-white/70 leading-relaxed animate-on-scroll">

                {{ cms(
                    $cms,
                    'framework',
                    'description',
                    'WePOWER’s work is organized around five connected pillars that move from entry and access to retention, leadership, and institutional change.'
                ) }}

            </p>

        </div>


        <!-- Framework cards -->

        @php

            $pillarColors = [
                '#F31671',
                '#E99210',
                '#019DDE',
                '#F31671',
                '#E99210',
            ];

        @endphp


        <div class="grid md:grid-cols-2 xl:grid-cols-5 gap-8">

            @for($i = 1; $i <= 5; $i++)

                <div class="relative glass-card rounded-3xl p-7 pt-12 card-hover animate-on-scroll text-white"
                    style="transition-delay: {{ ($i - 1) * 0.08 }}s;">


                    <!-- Top accent -->

                    <div class="absolute top-0 left-8 right-8 h-[2px] rounded-full"
                        style="background: {{ $pillarColors[$i - 1] }};">
                    </div>


                    <!-- Pillar letter -->

                    <div
                        contenteditable="false"
                        data-section="framework"
                        data-field="pillar_{{ $i }}_letter"
                        class="cms-inline-edit absolute -top-5 left-6 w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg"
                        style="
                            background: {{ $pillarColors[$i - 1] }};
                            color: #0f172a;
                        ">

                        {{ cms($cms, 'framework', "pillar_{$i}_letter") }}

                    </div>


                    <!-- Pillar number -->

                    <span class="absolute top-5 right-5 text-xs font-semibold tracking-widest text-white/40">

                        0{{ $i }}

                    </span>


                    <h3
                        contenteditable="false"
                        data-section="framework"
                        data-field="pillar_{{ $i }}_title"
                        class="cms-inline-edit text-xl font-bold mb-4">

                        {{ cms($cms, 'framework', "pillar_{$i}_title") }}

                    </h3>


                    <p
                        contenteditable="false"
                        data-section="framework"
                        data-field="pillar_{{ $i }}_text"
                        class="cms-inline-edit text-white/75 text-sm leading-relaxed">

                        {{ cms($cms, 'framework', "pillar_{$i}_text") }}

                    </p>


                    <div class="mt-7 h-1 w-10 rounded-full"
                        style="background: {{ $pillarColors[$i - 1] }};">
                    </div>

                </div>

            @endfor

        </div>

    </div>

</section>



<!-- ==================================================
     04 — OUR APPROACH
     Consolidated:
     Why It Exists
     How It Works
     What Makes the Approach Different
================================================== -->

<section id="why-exists"
    class="relative py-20 lg:py-28 overflow-hidden">


    <!-- Legacy navigation anchor -->

    <div id="how-it-works"
        class="absolute top-0">
    </div>


    @if(canEditCms())

        <div class="absolute top-6 right-6 z-[9999] flex flex-wrap gap-3">

            <button
                type="button"
                id="enableWhyExistsEdit"
                class="px-5 py-2.5 rounded-xl bg-pink-brand text-white font-semibold shadow-lg hover:opacity-90 transition">

                Edit Our Approach

            </button>

            <button
                type="button"
                id="saveWhyExistsEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-cyan-brand text-white font-semibold shadow-xl">

                Save Changes

            </button>

            <button
                type="button"
                id="cancelWhyExistsEdit"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg">

                Cancel

            </button>

            <label
                id="whyExistsImageUploadLabel"
                for="whyExistsImageUpload"
                class="hidden px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold shadow-lg cursor-pointer">

                Change Image

                <input
                    type="file"
                    id="whyExistsImageUpload"
                    accept="image/*"
                    class="hidden">

            </label>

        </div>

    @endif


    <!-- Decorative background -->

    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute -top-40 -right-40 w-[550px] h-[550px] rounded-full blur-[120px]"
            style="background: rgba(233,146,16,0.08);">
        </div>

        <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] rounded-full blur-[120px]"
            style="background: rgba(243,22,113,0.06);">
        </div>

        <div class="absolute top-16 right-12 w-40 h-40 opacity-20"
            style="
                background-image: radial-gradient(#E99210 1.5px, transparent 1.5px);
                background-size: 14px 14px;
            ">
        </div>

        <div class="absolute -bottom-48 -right-48 w-[500px] h-[500px] rounded-full border border-orange-200/60"></div>

        <div class="absolute -bottom-32 -right-32 w-[380px] h-[380px] rounded-full border border-orange-200/60"></div>

    </div>


    <div class="relative z-10 page-shell">


        <!-- Section header -->

        <div class="max-w-5xl mx-auto text-center mb-14 lg:mb-20 animate-on-scroll">

            <div class="flex justify-center items-center gap-4 mb-6">

                <div class="flex gap-1">

                    <span class="w-8 h-1.5 rounded-full bg-pink-brand"></span>
                    <span class="w-5 h-1.5 rounded-full bg-orange-brand"></span>
                    <span class="w-3 h-1.5 rounded-full bg-cyan-brand"></span>

                </div>

                <span
                    contenteditable="false"
                    data-section="why_exists"
                    data-field="approach_eyebrow"
                    class="cms-inline-edit text-xs sm:text-sm uppercase tracking-[0.28em] font-semibold text-slate-500">

                    {{ cms($cms, 'why_exists', 'approach_eyebrow', 'Our Approach') }}

                </span>

            </div>


            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1] text-slate-900 mb-6">

                <span
                    contenteditable="false"
                    data-section="why_exists"
                    data-field="approach_title_1"
                    class="cms-inline-edit">

                    {{ cms($cms, 'why_exists', 'approach_title_1', 'Advancing Women in Energy') }}

                </span>

                <span
                    contenteditable="false"
                    data-section="why_exists"
                    data-field="approach_title_2"
                    class="cms-inline-edit brand-gradient-text block mt-2">

                    {{ cms($cms, 'why_exists', 'approach_title_2', 'Through Collaborative Action') }}

                </span>

            </h2>


            <p
                contenteditable="false"
                data-section="why_exists"
                data-field="approach_description"
                class="cms-inline-edit max-w-3xl mx-auto text-lg sm:text-xl text-slate-600 leading-relaxed">

                {{ cms(
                    $cms,
                    'why_exists',
                    'approach_description',
                    'WePOWER brings together partners, research, and targeted initiatives to strengthen women’s participation, career progression, and leadership in the energy sector.'
                ) }}

            </p>

        </div>



        <!-- Main layout -->

        <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">


            <!-- Image column -->

            <div class="lg:col-span-6 relative animate-on-scroll">

                <div class="relative pb-10 pr-4 sm:pr-8">


                    <!-- Decorative outline -->

                    <div class="absolute top-5 left-5 right-0 bottom-5 rounded-[2.5rem] border-2 border-orange-200"></div>


                    <!-- Main image -->

                    <div class="relative group overflow-hidden rounded-[2.5rem] shadow-2xl">

                        <img
                            id="whyExistsImage"
                            src="{{ asset(cms($cms, 'why_exists', 'image', 'images/bg_group.jpeg')) }}"
                            alt="{{ cms($cms, 'why_exists', 'image_alt', 'WePOWER network collaboration') }}"
                            class="w-full h-[400px] sm:h-[460px] lg:h-[490px] object-cover transition-transform duration-700 group-hover:scale-105">


                        <!-- Image overlay -->

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/15 to-transparent pointer-events-none"></div>


                        <!-- Image caption -->

                        <div class="absolute bottom-10 left-7 right-7 sm:left-10 sm:right-10 text-white">

                            <div class="w-12 h-1 bg-pink-brand rounded-full mb-5"></div>

                            <p
                                contenteditable="false"
                                data-section="why_exists"
                                data-field="approach_image_caption"
                                class="cms-inline-edit text-2xl sm:text-3xl font-bold leading-tight">

                                {{ cms($cms, 'why_exists', 'approach_image_caption', 'From Opportunity to Leadership') }}

                            </p>

                        </div>

                    </div>


                    <!-- Floating glass panel -->

                    <div class="absolute -bottom-2 right-0 sm:-right-3 w-[240px] sm:w-[280px] rounded-3xl bg-white/95 backdrop-blur-xl border border-white shadow-2xl p-6">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 shrink-0 rounded-2xl flex items-center justify-center text-white"
                                style="background: linear-gradient(135deg, #F31671, #E99210);">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M13 7h8m0 0v8m0-8-8 8-4-4-6 6"/>

                                </svg>

                            </div>


                            <div>

                                <p
                                    contenteditable="false"
                                    data-section="why_exists"
                                    data-field="approach_float_title"
                                    class="cms-inline-edit text-sm font-bold text-slate-900">

                                    {{ cms($cms, 'why_exists', 'approach_float_title', 'Collective Action') }}

                                </p>

                                <p
                                    contenteditable="false"
                                    data-section="why_exists"
                                    data-field="approach_float_text"
                                    class="cms-inline-edit text-xs text-slate-500 mt-1 leading-relaxed">

                                    {{ cms($cms, 'why_exists', 'approach_float_text', 'Lasting institutional change') }}

                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- Decorative circles -->

                    <div class="absolute -top-4 -left-3 flex gap-2">

                        <span class="w-3.5 h-3.5 rounded-full bg-pink-brand"></span>
                        <span class="w-3.5 h-3.5 rounded-full bg-orange-brand"></span>
                        <span class="w-3.5 h-3.5 rounded-full bg-cyan-brand"></span>

                    </div>

                </div>

            </div>



            <!-- Approach content -->

            <div class="lg:col-span-6">

                @php

                    $approachItems = [

                        [
                            'number' => '01',
                            'color' => '#F31671',
                            'background' => '#FDF0F6',
                            'title' => 'Breaking Barriers',
                            'text' => 'Address barriers across education, employment, career development, and leadership.',
                            'icon' => 'target',
                        ],

                        [
                            'number' => '02',
                            'color' => '#019DDE',
                            'background' => '#EFF9FE',
                            'title' => 'Building Partnerships',
                            'text' => 'Connect institutions through research, peer learning, and coordinated initiatives.',
                            'icon' => 'network',
                        ],

                        [
                            'number' => '03',
                            'color' => '#E99210',
                            'background' => '#FFF7EB',
                            'title' => 'Driving Lasting Change',
                            'text' => 'Translate evidence and regional insights into measurable action and institutional reform.',
                            'icon' => 'growth',
                        ],

                    ];

                @endphp


                <div class="relative space-y-5">

                    @foreach($approachItems as $index => $item)

                        <div class="animate-on-scroll"
                            style="transition-delay: {{ $index * 0.12 }}s;">

                            <div class="approach-card group flex gap-5 sm:gap-6 items-start rounded-[1.75rem] p-5 sm:p-6">


                                <!-- Left color accent -->

                                <div class="absolute left-0 top-6 bottom-6 w-[3px] rounded-full"
                                    style="background: {{ $item['color'] }};">
                                </div>


                                <!-- Icon container -->

                                <div class="relative shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-[1.5rem] flex items-center justify-center group-hover:-translate-y-1 transition-transform duration-300"
                                    style="
                                        background: {{ $item['background'] }};
                                        color: {{ $item['color'] }};
                                    ">


                                    @if($item['icon'] === 'target')

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-8 h-8"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.6"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true">

                                            <circle cx="12" cy="12" r="9"/>
                                            <circle cx="12" cy="12" r="5"/>
                                            <circle cx="12" cy="12" r="1.5"/>

                                        </svg>

                                    @elseif($item['icon'] === 'network')

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-8 h-8"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.6"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true">

                                            <circle cx="12" cy="5" r="3"/>
                                            <circle cx="5" cy="19" r="3"/>
                                            <circle cx="19" cy="19" r="3"/>

                                            <path d="M10.5 7.5 6.5 16"/>
                                            <path d="m13.5 7.5 4 8.5"/>
                                            <path d="M8 19h8"/>

                                        </svg>

                                    @else

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-8 h-8"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.6"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true">

                                            <path d="M3 3v18h18"/>
                                            <path d="m7 14 5-5 4 4 5-7"/>
                                            <path d="M16 6h5v5"/>

                                        </svg>

                                    @endif


                                    <!-- Number -->

                                    <span class="absolute -top-2 -right-2 w-7 h-7 rounded-full text-[10px] font-bold flex items-center justify-center border-2 border-white shadow-sm"
                                        style="
                                            background: {{ $item['color'] }};
                                            color: #0f172a;
                                        ">

                                        {{ $item['number'] }}

                                    </span>

                                </div>


                                <!-- Text content -->

                                <div class="flex-1 pt-1">

                                    <h3
                                        contenteditable="false"
                                        data-section="why_exists"
                                        data-field="approach_item_{{ $index + 1 }}_title"
                                        class="cms-inline-edit text-xl sm:text-2xl font-bold text-slate-900 mb-2">

                                        {{ cms(
                                            $cms,
                                            'why_exists',
                                            'approach_item_' . ($index + 1) . '_title',
                                            $item['title']
                                        ) }}

                                    </h3>


                                    <p
                                        contenteditable="false"
                                        data-section="why_exists"
                                        data-field="approach_item_{{ $index + 1 }}_text"
                                        class="cms-inline-edit text-base text-slate-600 leading-relaxed">

                                        {{ cms(
                                            $cms,
                                            'why_exists',
                                            'approach_item_' . ($index + 1) . '_text',
                                            $item['text']
                                        ) }}

                                    </p>

                                </div>


                                <!-- Decorative hover arrow -->

                                <div class="hidden sm:flex items-center self-center opacity-0 -translate-x-3 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300"
                                    style="color: {{ $item['color'] }};">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true">

                                        <path d="M7 17 17 7"/>
                                        <path d="M7 7h10v10"/>

                                    </svg>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>



        <!-- Bottom brand accent -->

        <div class="mt-16 lg:mt-20 flex items-center gap-5">

            <div class="h-px flex-1 bg-orange-200/70"></div>

            <div class="flex gap-1.5">

                <span class="w-10 h-1 rounded-full bg-pink-brand"></span>
                <span class="w-10 h-1 rounded-full bg-orange-brand"></span>
                <span class="w-10 h-1 rounded-full bg-cyan-brand"></span>

            </div>

            <div class="h-px flex-1 bg-orange-200/70"></div>

        </div>

    </div>

</section>

<script>
/*
|--------------------------------------------------------------------------
| Inline CMS editor with Cancel + delayed media save
|--------------------------------------------------------------------------
| Text changes are saved only when Save Changes is clicked.
| Image changes are previewed first and uploaded only when Save Changes is clicked.
| Cancel restores original text and original image without saving anything.
*/

function setupInlineCmsSection(config) {
    const fields = document.querySelectorAll(config.selector);
    const enableBtn = document.getElementById(config.enableBtnId);
    const saveBtn = document.getElementById(config.saveBtnId);
    const cancelBtn = document.getElementById(config.cancelBtnId);

    const imageLabel = config.image ? document.getElementById(config.image.labelId) : null;
    const imageInput = config.image ? document.getElementById(config.image.inputId) : null;
    const imageEl = config.image ? document.getElementById(config.image.imageId) : null;

    if (!enableBtn || !saveBtn || !cancelBtn) return;

    let originalValues = {};
    let originalImageSrc = null;
    let selectedImageFile = null;
    let previewUrl = null;

    function setEditing(isEditing) {
        fields.forEach((el) => {
            el.setAttribute('contenteditable', isEditing ? 'true' : 'false');
            el.classList.toggle('cms-editable-active', isEditing);
        });

        if (imageLabel) {
            imageLabel.classList.toggle('hidden', !isEditing);
        }

        enableBtn.classList.toggle('hidden', isEditing);
        saveBtn.classList.toggle('hidden', !isEditing);
        cancelBtn.classList.toggle('hidden', !isEditing);
    }

    function clearPreviewUrl() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    }

    function resetSelectedImage() {
        selectedImageFile = null;
        clearPreviewUrl();

        if (imageInput) {
            imageInput.value = '';
        }
    }

    fields.forEach((el) => {
        el.setAttribute('contenteditable', 'false');
    });

    enableBtn.addEventListener('click', () => {
        originalValues = {};

        fields.forEach((el) => {
            const key = `${el.dataset.section}.${el.dataset.field}`;
            originalValues[key] = el.innerText;
        });

        originalImageSrc = imageEl ? imageEl.src : null;
        resetSelectedImage();
        setEditing(true);
    });

    cancelBtn.addEventListener('click', () => {
        fields.forEach((el) => {
            const key = `${el.dataset.section}.${el.dataset.field}`;
            if (Object.prototype.hasOwnProperty.call(originalValues, key)) {
                el.innerText = originalValues[key];
            }
        });

        if (imageEl && originalImageSrc) {
            imageEl.src = originalImageSrc;
        }

        resetSelectedImage();
        saveBtn.innerText = 'Save Changes';
        setEditing(false);
    });

    if (imageInput && imageEl) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (!file) return;

            selectedImageFile = file;
            clearPreviewUrl();

            previewUrl = URL.createObjectURL(file);
            imageEl.src = previewUrl;
        });
    }

    saveBtn.addEventListener('click', async () => {
        saveBtn.innerText = 'Saving...';

        for (const el of fields) {
            const response = await fetch("{{ route('cms.inline.update') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    page_id: "{{ $page->id }}",
                    section: el.dataset.section,
                    field: el.dataset.field,
                    value: el.innerText.trim()
                })
            });

            if (!response.ok) {
                let error = {};
                try {
                    error = await response.json();
                } catch (e) {}

                console.log(error);
                saveBtn.innerText = error.message ?? 'Save Failed';
                return;
            }
        }

        if (config.image && selectedImageFile) {
            const formData = new FormData();

            formData.append('page_id', "{{ $page->id }}");
            formData.append('section', config.image.section);
            formData.append('field', config.image.field);
            formData.append('image', selectedImageFile);

            const imageResponse = await fetch("{{ route('cms.inline.image.update') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: formData
            });

            const imageData = await imageResponse.json();

            if (imageResponse.ok && imageData.success) {
                clearPreviewUrl();
                imageEl.src = imageData.path;
                originalImageSrc = imageData.path;
                selectedImageFile = null;

                if (imageInput) {
                    imageInput.value = '';
                }
            } else {
                alert(imageData.message ?? 'Image upload failed');
                saveBtn.innerText = 'Save Failed';
                return;
            }
        }

        fields.forEach((el) => {
            el.setAttribute('contenteditable', 'false');
            el.classList.remove('cms-editable-active');
        });

        saveBtn.innerText = 'Saved ✓';

        setTimeout(() => {
            saveBtn.innerText = 'Save Changes';
            setEditing(false);
        }, 1200);
    });
}

setupInlineCmsSection({
    selector: '#aboutHero .cms-inline-edit',
    enableBtnId: 'enableAboutHeroEdit',
    saveBtnId: 'saveAboutHeroEdit',
    cancelBtnId: 'cancelAboutHeroEdit',
    image: {
        labelId: 'aboutHeroImageUploadLabel',
        inputId: 'aboutHeroImageUpload',
        imageId: 'aboutHeroImage',
        section: 'about_hero',
        field: 'image'
    }
});

setupInlineCmsSection({
    selector: '#who-we-are .cms-inline-edit',
    enableBtnId: 'enableWhoEdit',
    saveBtnId: 'saveWhoEdit',
    cancelBtnId: 'cancelWhoEdit',
    image: {
        labelId: 'whoImageUploadLabel',
        inputId: 'whoImageUpload',
        imageId: 'whoImage',
        section: 'who_we_are',
        field: 'image'
    }
});

setupInlineCmsSection({
    selector: '#why-exists .cms-inline-edit',
    enableBtnId: 'enableWhyExistsEdit',
    saveBtnId: 'saveWhyExistsEdit',
    cancelBtnId: 'cancelWhyExistsEdit',
    image: {
        labelId: 'whyExistsImageUploadLabel',
        inputId: 'whyExistsImageUpload',
        imageId: 'whyExistsImage',
        section: 'why_exists',
        field: 'image'
    }
});

setupInlineCmsSection({
    selector: '#our-framework .cms-inline-edit',
    enableBtnId: 'enableFrameworkEdit',
    saveBtnId: 'saveFrameworkEdit',
    cancelBtnId: 'cancelFrameworkEdit'
});

setupInlineCmsSection({
    selector: '#how-it-works .cms-inline-edit',
    enableBtnId: 'enableHowEdit',
    saveBtnId: 'saveHowEdit',
    cancelBtnId: 'cancelHowEdit',
    image: {
        labelId: 'howImageUploadLabel',
        inputId: 'howImageUpload',
        imageId: 'howImage',
        section: 'how_it_works',
        field: 'image'
    }
});


/*
|--------------------------------------------------------------------------
| Smooth scroll
|--------------------------------------------------------------------------
*/
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));

        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

/*
|--------------------------------------------------------------------------
| Scroll animation observer
|--------------------------------------------------------------------------
*/
document.addEventListener('DOMContentLoaded', function () {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.animate-on-scroll').forEach((el) => {
        observer.observe(el);
    });
});
</script>

@endsection