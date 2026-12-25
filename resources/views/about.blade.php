 @extends('layout.app')

@section('title', 'من نحن | مقهى الدار')

@section('style')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #faf7f4;
        color: #554438;
        margin: 0;
        padding: 0;
        line-height: 1.8;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    /* تنسيقات النافبار الموحدة */
    .nav-links {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 25px;
        list-style: none;
        background-color: #ffffff;
        padding: 18px 20px;
        margin: 0;
        box-shadow: 0 2px 8px rgba(85, 68, 56, 0.08);
    }

    .nav-links a {
        color: #554438;
        text-decoration: none;
        font-size: 17px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #a35f3c;
        background-color: #f5ebe4;
    }

    /* تنسيقات محتوى صفحة من نحن */
    .hero {
        padding: 76px 8%;
        text-align: center;
        color: white;
        background:
            linear-gradient(rgba(43, 28, 19, 0.64), rgba(43, 28, 19, 0.64)),
            url("https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1600&q=85") center/cover;
    }

    .hero p {
        margin-bottom: 8px;
        color: #f0d2bd;
    }

    .hero h1 {
        margin-bottom: 12px;
        font-size: clamp(34px, 5vw, 52px);
        color: #ffffff;
    }

    .hero .subtitle {
        max-width: 650px;
        margin: auto;
        color: #f8eee7;
    }

    .container {
        width: min(1100px, 84%);
        margin: auto;
    }

    .story {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        align-items: center;
        gap: 48px;
        padding: 72px 0;
    }

    .section-label {
        margin-bottom: 8px;
        color: #a35f3c;
        font-weight: bold;
    }

    .story h2,
    .values h2 {
        margin-bottom: 18px;
        color: #563725;
        font-size: 32px;
    }

    .story p {
        margin-bottom: 14px;
        color: #6d5b4d;
    }

    .story-image {
        min-height: 320px;
        border-radius: 18px;
        background:
            url("https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1000&q=85") center/cover;
        box-shadow: 0 12px 30px rgba(65, 42, 27, 0.12);
    }

    .values {
        padding: 56px 7%;
        margin-bottom: 72px;
        text-align: center;
        background-color: #eee3d5;
        border-radius: 20px;
    }

    .values-intro {
        max-width: 620px;
        margin: 0 auto 30px;
        color: #6d5b4d;
    }

    .value-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        text-align: right;
    }

    .card {
        padding: 24px;
        background-color: #fffdf9;
        border-radius: 14px;
    }

    .card .icon {
        display: inline-grid;
        place-items: center;
        width: 46px;
        height: 46px;
        margin-bottom: 12px;
        color: #8b5234;
        background-color: #f3e5d8;
        border-radius: 50%;
        font-size: 22px;
    }

    .card h3 {
        margin-bottom: 8px;
        color: #563725;
    }

    .card p {
        color: #756456;
        font-size: 15px;
    }

    .footer {
        padding: 22px 8%;
        text-align: center;
        color: #f8eee7;
        background-color: #3e2a1e;
        font-size: 14px;
    }

    @media (max-width: 700px) {
        .nav-links {
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
        }

        .story {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 48px 0;
        }

        .story-image {
            min-height: 240px;
        }

        .value-cards {
            grid-template-columns: 1fr;
        }

        .values {
            padding: 36px 20px;
            margin-bottom: 48px;
        }
    }
</style>
@endsection

@section('content')
<main>
    <section class="hero">
        <p>حكايتنا تبدأ من فنجان</p>
        <h1>من نحن</h1>
        <div class="subtitle">
            مساحة دافئة للقهوة الطيبة، واللقاءات الجميلة، واللحظات التي تستحق أن نتوقف عندها.
        </div>
    </section>

    <section class="container story">
        <div>
            <div class="section-label">قصتنا</div>
            <h2>قهوة تجمعنا</h2>

            <p>
                بدأ مقهى الدار بفكرة بسيطة: أن نصنع مكانًا يشعر فيه كل زائر وكأنه بين أهله.
                نهتم بتقديم قهوة مختارة بعناية، ومشروبات وحلويات تناسب مختلف الأذواق.
            </p>

            <p>
                نؤمن أن المقهى ليس مجرد مكان لاحتساء القهوة، بل مساحة للحديث والعمل
                والاسترخاء وصناعة ذكريات جميلة.
            </p>
        </div>

        <div class="story-image" role="img" aria-label="جلسة دافئة داخل مقهى"></div>
    </section>

    <section class="container values">
        <div class="section-label">ما يميزنا</div>
        <h2>قيمنا في كل فنجان</h2>
        <p class="values-intro">
            نهتم بالتفاصيل الصغيرة لأنها تصنع فرقًا كبيرًا في تجربة ضيوفنا.
        </p>

        <div class="value-cards">
            <article class="card">
                <div class="icon">☕</div>
                <h3>جودة القهوة</h3>
                <p>نختار مكوناتنا بعناية ونحضّر كل مشروب باهتمام.</p>
            </article>

            <article class="card">
                <div class="icon">♡</div>
                <h3>حسن الضيافة</h3>
                <p>نرحّب بكل زائر ونسعى لجعل زيارته مريحة ومميزة.</p>
            </article>

            <article class="card">
                <div class="icon">⌂</div>
                <h3>أجواء مريحة</h3>
                <p>مكان مناسب للقاء الأصدقاء أو القراءة أو إنجاز العمل.</p>
            </article>
        </div>
    </section>
</main>

<footer class="footer">
    © 2026 مقهى الدار — جميع الحقوق محفوظة
</footer>
@endsection