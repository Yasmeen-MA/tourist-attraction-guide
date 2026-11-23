@extends('layouts.app')

@section('title', 'نصائح السفر في الأردن')

@section('content')

@php
    $tipImages = [
        // 1. الطقس (أجواء مشمسة ومناظر طبيعية دافئة)
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=85',
        // 2. العملة (أوراق نقدية وعملات)
        'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=900&q=85',
        // 3. اللباس (ملابس وأحذية سفر مريحة للمشي)
        'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=900&q=85',
        // 4. المواصلات (سيارة / طريق سفر)
        'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=900&q=85',
        // 5. الماء والترطيب (زجاجة مياه للترطيب أثناء الرحلة)
        'https://images.unsplash.com/photo-1523362628745-0c100150b504?auto=format&fit=crop&w=900&q=85',
        // 6. الإنترنت والخرائط (هاتف ذكي وخريطة رقمية)
        'https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=900&q=85',
        // 7. التذاكر والتخطيط (تخطيط رحلة وخرائط سفر)
        'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=900&q=85',
        // 8. السلامة وآداب الزيارة (تراث وثقافة واستكشاف محترم)
        'https://images.unsplash.com/photo-1539650116574-8efeb43e2750?auto=format&fit=crop&w=900&q=85',
    ];
@endphp

<style>
    :root {
        --jordan-dark: #242720;
        --jordan-olive: #777b50;
        --jordan-gold: #c4a56a;
        --jordan-sand: #e9dfca;
        --jordan-cream: #f8f6f0;
        --jordan-text: #37382f;
    }

    .tips-page {
        background: var(--jordan-cream);
        color: var(--jordan-text);
        font-family: 'Aref Ruqaa', serif;
        overflow: hidden;
        position: relative;
    }

    /* Jordanian heritage background */

    .tips-page::before {
        content: "PETRA   WADI RUM   JERASH   DEAD SEA";
        position: absolute;
        top: 700px;
        right: -30px;
        font-family: Arial, sans-serif;
        font-size: clamp(35px, 7vw, 90px);
        font-weight: 900;
        letter-spacing: 8px;
        color: rgba(119, 123, 80, 0.045);
        white-space: nowrap;
        transform: rotate(-8deg);
        pointer-events: none;
        z-index: 0;
    }

    .tips-page::after {
        content: "";
        position: absolute;
        top: 1150px;
        left: -100px;
        width: 330px;
        height: 330px;
        border: 35px double rgba(196, 165, 106, 0.07);
        border-radius: 50%;
        pointer-events: none;
    }

    .tips-page .container {
        position: relative;
        z-index: 1;
    }

    /* Cinematic Hero */

    .tips-hero {
        min-height: 570px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        text-align: center;
        color: white;
        background: #292a25;
    }

    .tips-hero-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 48%;
        animation: petraZoom 24s ease-in-out infinite alternate;
        will-change: transform;
    }

    @keyframes petraZoom {
        from {
            transform: scale(1);
        }
        to {
            transform: scale(1.16);
        }
    }

    .tips-hero-overlay {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                90deg,
                rgba(20, 22, 19, 0.25),
                rgba(20, 22, 19, 0.70)
            ),
            linear-gradient(
                0deg,
                rgba(20, 22, 19, 0.55),
                transparent 75%
            );
    }

    .tips-hero-content {
        position: relative;
        z-index: 2;
        width: min(850px, 90%);
        padding: 75px 15px;
    }

    .hero-label {
        display: inline-block;
        border: 1px solid rgba(255,255,255,0.55);
        background: rgba(255,255,255,0.10);
        backdrop-filter: blur(8px);
        color: #f4e7ca;
        padding: 9px 24px;
        border-radius: 50px;
        letter-spacing: 2px;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .tips-hero h1 {
        font-size: clamp(38px, 6vw, 68px);
        line-height: 1.5;
        font-weight: bold;
        color: white;
        text-shadow: 0 5px 25px rgba(0,0,0,0.45);
        margin-bottom: 18px;
    }

    .hero-line {
        width: 85px;
        height: 3px;
        background: var(--jordan-gold);
        margin: 20px auto;
    }

    .tips-hero p {
        font-size: clamp(16px, 2vw, 21px);
        line-height: 2;
        color: #f0eee8;
        max-width: 680px;
        margin: auto;
    }

    .hero-bottom {
        position: absolute;
        bottom: 22px;
        right: 0;
        left: 0;
        color: rgba(255,255,255,0.7);
        font-size: 13px;
        letter-spacing: 2px;
        z-index: 2;
    }

    /* Introduction */

    .tips-intro {
        text-align: center;
        padding: 80px 15px 35px;
    }

    .section-label {
        color: var(--jordan-olive);
        letter-spacing: 2px;
        font-size: 14px;
        font-weight: bold;
    }

    .tips-intro h2,
    .checklist-heading h2 {
        font-size: clamp(27px, 4vw, 38px);
        font-weight: bold;
        color: var(--jordan-dark);
        margin: 13px 0;
    }

    .tips-intro p {
        color: #77766e;
        font-size: 17px;
        line-height: 2;
    }

    /* Tip Cards */

    .tip-card {
        height: 100%;
        background: #fff;
        border-radius: 17px;
        overflow: hidden;
        border: 1px solid rgba(119,123,80,0.13);
        box-shadow: 0 8px 25px rgba(50,45,35,0.045);
        transition: transform .45s ease, box-shadow .45s ease;
    }

    .tip-card:hover {
        transform: translateY(-9px);
        box-shadow: 0 18px 40px rgba(50,45,35,0.13);
    }

    .tip-image-wrapper {
        height: 225px;
        position: relative;
        overflow: hidden;
        background: #e5dfd2;
    }

    .tip-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .7s ease;
    }

    .tip-card:hover .tip-image {
        transform: scale(1.09);
    }

    .tip-image-wrapper::after {
        content: "";
        position: absolute;
        inset: 45% 0 0;
        background: linear-gradient(transparent, rgba(25,25,20,0.30));
        pointer-events: none;
    }

    .tip-content {
        padding: 25px 23px 28px;
    }

    .tip-badge {
        display: inline-block;
        background: #eeeee5;
        color: var(--jordan-olive);
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        margin-bottom: 13px;
    }

    .tip-content h3 {
        font-size: 22px;
        color: var(--jordan-dark);
        font-weight: bold;
        margin-bottom: 12px;
    }

    .tip-content p {
        color: #77766e;
        font-size: 15px;
        line-height: 2;
        margin: 0;
    }

    /* Checklist */

    .checklist-section {
        margin-top: 90px;
        margin-bottom: 75px;
        padding: 55px 40px;
        border-radius: 22px;
        background:
            linear-gradient(120deg, rgba(36,39,32,.97), rgba(75,75,53,.96));
        color: white;
        position: relative;
        overflow: hidden;
    }

    .checklist-section::before {
        content: "JORDAN";
        position: absolute;
        left: -20px;
        bottom: -55px;
        font-family: Arial, sans-serif;
        font-size: 110px;
        font-weight: 900;
        color: rgba(255,255,255,0.035);
        pointer-events: none;
    }

    .checklist-heading {
        text-align: center;
        position: relative;
        z-index: 1;
        margin-bottom: 30px;
    }

    .checklist-heading h2 {
        color: white;
    }

    .checklist-heading p {
        color: #d3d0c5;
        line-height: 2;
    }

    .checklist-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px 20px;
        margin-bottom: 13px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.12);
        background: rgba(255,255,255,0.07);
        transition: background .3s ease;
        position: relative;
        z-index: 1;
    }

    .checklist-item:hover {
        background: rgba(255,255,255,0.13);
    }

    .checklist-item input {
        width: 19px;
        height: 19px;
        accent-color: #c4a56a;
        cursor: pointer;
        flex-shrink: 0;
    }

    .checklist-item label {
        color: #f5f1e8;
        cursor: pointer;
        font-size: 16px;
        line-height: 1.7;
        margin: 0;
    }

    .checklist-item input:checked + label {
        text-decoration: line-through;
        opacity: .55;
    }

    .petra-credit {
        text-align: center;
        color: rgba(255,255,255,.65);
        font-size: 11px;
        padding: 0 12px 12px;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 2;
    }

    .petra-credit a {
        color: #f0dfbd;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .tips-hero {
            min-height: 480px;
        }

        .tips-hero h1 {
            font-size: 38px;
        }

        .tips-intro {
            padding-top: 55px;
        }

        .tip-image-wrapper {
            height: 210px;
        }

        .checklist-section {
            padding: 35px 20px;
            margin-top: 55px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .tips-hero-image {
            animation: none;
        }

        .tip-card,
        .tip-image {
            transition: none;
        }
    }
</style>

<div class="tips-page">

    {{-- Cinematic Petra Hero --}}

    <section class="tips-hero">

        <img
            class="tips-hero-image"
            src="https://commons.wikimedia.org/wiki/Special:FilePath/Treasury%20at%20Petra%2C%20Jordan.jpg?width=1920"
            alt="الخزنة في مدينة البتراء الأردنية"
        >

        <div class="tips-hero-overlay"></div>

        <div class="tips-hero-content">

            <span class="hero-label">
                اكتشف الأردن • تجربة تستحق أن تعاش
            </span>

            <h1>
                رحلتك إلى الأردن<br>
                تبدأ من هنا
            </h1>

            <div class="hero-line"></div>

            <p>
                من سحر البتراء إلى هدوء البحر الميت،
                اكتشف نصائح تساعدك على التخطيط لرحلة
                مليئة بالجمال والمغامرات والذكريات.
            </p>

        </div>

        <div class="hero-bottom">
            EXPLORE JORDAN · DISCOVER ITS BEAUTY
        </div>

        <div class="petra-credit">
            <a href="https://commons.wikimedia.org/wiki/File:Treasury_at_Petra,_Jordan.jpg"
               target="_blank" rel="noopener">

            </a>

        </div>

    </section>

    <div class="container">

        {{-- Introduction --}}

        <section class="tips-intro">

            <span class="section-label">
                YOUR TRAVEL GUIDE
            </span>

            <h2>اكتشف أسرار الرحلة المثالية</h2>

            <p>
                نصائح مختارة لتجعل تجربتك في الأردن أكثر سهولة وراحة.
                استعد لاكتشاف أجمل الوجهات السياحية.
            </p>

            <div class="hero-line"></div>

        </section>

        {{-- Tips Cards --}}

        <section class="tips-cards-section">

            <div class="row g-4">

                @foreach ($tips as $index => $tip)

                    <div class="col-12 col-md-6 col-lg-3">

                        <article class="tip-card">

                            <div class="tip-image-wrapper">

                                <img
                                    class="tip-image"
                                    src="{{ $tipImages[$index] ?? $tipImages[0] }}"
                                    alt="{{ $tip['title'] }}"
                                    loading="lazy"
                                >

                            </div>

                            <div class="tip-content">

                                <span class="tip-badge">
                                    {{ $tip['badge'] }}
                                </span>

                                <h3>{{ $tip['title'] }}</h3>

                                <p>{{ $tip['description'] }}</p>

                            </div>

                        </article>

                    </div>

                @endforeach

            </div>

        </section>

        {{-- Checklist --}}

        <section class="checklist-section">

            <div class="checklist-heading">

                <span class="section-label" style="color:#d4bd8f;">
                    BEFORE YOU GO
                </span>

                <h2>استعد لرحلتك!</h2>

                <p>
                    قائمة صغيرة تساعدك على التأكد من تجهيز أهم احتياجاتك.
                </p>

            </div>

            <div class="row">

                @foreach ($checklist as $index => $item)

                    <div class="col-12 col-md-6">

                        <div class="checklist-item">

                            <input
                                type="checkbox"
                                id="travel-check-{{ $index }}"
                            >

                            <label for="travel-check-{{ $index }}">
                                {{ $item }}
                            </label>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

    </div>

</div>

@endsection