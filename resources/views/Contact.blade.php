@extends('layout.app')

@section('title', 'تواصل معنا | مقهى الدار')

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

    /* تنسيقات محتوى صفحة تواصل معنا */
    .page-heading {
        padding: 45px 20px;
        text-align: center;
        color: white;
        background-color: #75472f;
    }

    .page-heading h1 {
        margin: 0 0 8px 0;
        font-size: 38px;
        color: #ffffff;
    }

    .page-heading p {
        margin: 0;
        color: #f3dfcf;
    }

    .container {
        width: min(1000px, 88%);
        margin: 45px auto;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 25px;
    }

    .info-card,
    .form-card {
        padding: 28px;
        background-color: #fffdf9;
        border: 1px solid #eadfcf;
        border-radius: 14px;
    }

    h2 {
        margin-top: 0;
        margin-bottom: 18px;
        color: #563725;
        font-size: 24px;
    }

    .info-item {
        margin-bottom: 18px;
        color: #6d5b4d;
    }

    .info-item strong {
        display: block;
        margin-bottom: 3px;
        color: #75472f;
    }

    label {
        display: block;
        margin: 12px 0 5px;
        color: #563725;
        font-weight: bold;
    }

    input,
    textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d9c9b8;
        border-radius: 8px;
        background-color: #fff;
        font-family: inherit;
        font-size: 15px;
    }

    textarea {
        min-height: 120px;
        resize: vertical;
    }

    input:focus,
    textarea:focus {
        outline: 2px solid #c58b69;
        border-color: transparent;
    }

    button {
        margin-top: 16px;
        padding: 11px 24px;
        border: none;
        border-radius: 8px;
        color: white;
        background-color: #75472f;
        font-family: inherit;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    button:hover {
        background-color: #5d3827;
    }

    .note {
        margin-top: 12px;
        color: #877565;
        font-size: 13px;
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

        .contact-grid {
            grid-template-columns: 1fr;
        }

        .page-heading h1 {
            font-size: 32px;
        }
    }
</style>
@endsection

@section('content')
<main>
    <section class="page-heading">
        <h1>تواصل معنا</h1>
        <p>يسعدنا استقبال أسئلتكم وملاحظاتكم</p>
    </section>

    <section class="container contact-grid">
        <div class="info-card">
            <h2>معلومات التواصل</h2>

            <div class="info-item">
                <strong>العنوان</strong>
                شارع القدس، وسط المدينة
            </div>

            <div class="info-item">
                <strong>الهاتف</strong>
                059-123-4567
            </div>

            <div class="info-item">
                <strong>البريد الإلكتروني</strong>
                hello@aldar-cafe.example
            </div>

            <div class="info-item">
                <strong>ساعات العمل</strong>
                يوميًا من 8:00 صباحًا حتى 10:00 مساءً
            </div>
        </div>

        <div class="form-card">
            <h2>أرسل لنا رسالة</h2>

            <form>
                <label for="name">الاسم</label>
                <input type="text" id="name" name="name" placeholder="اكتب اسمك">

                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" placeholder="name@example.com">

                <label for="message">الرسالة</label>
                <textarea id="message" name="message" placeholder="اكتب رسالتك هنا"></textarea>

                <button type="button">إرسال</button>
                <p class="note">هذا نموذج شكلي للواجهة فقط، ولا يرسل الرسائل لأنه بدون Backend.</p>
            </form>
        </div>
    </section>
</main>

<footer class="footer">
    © 2026 مقهى الدار — جميع الحقوق محفوظة
</footer>
@endsection