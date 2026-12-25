 @extends('layout.app')

@section('title', 'تفاصيل الصنف | مقهى الدار')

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

    /* تنسيقات بطاقة تفاصيل الصنف */
    .details-container {
        max-width: 650px;
        margin: 50px auto;
        padding: 30px;
        background-color: #fffdf9;
        border: 1px solid #eadfcf;
        border-radius: 16px;
        box-shadow: 0 6px 20px rgba(85, 68, 56, 0.07);
    }

    .details-container h2 {
        text-align: center;
        color: #563725;
        margin-top: 0;
        margin-bottom: 24px;
        font-size: 28px;
    }

    .detail-item {
        background-color: #faf7f4;
        padding: 15px 20px;
        margin-bottom: 14px;
        border-radius: 10px;
        font-size: 18px;
        color: #554438;
        border-right: 4px solid #a35f3c;
    }

    .detail-item strong {
        color: #75472f;
        margin-left: 6px;
    }

    .back-btn {
        display: inline-block;
        margin-top: 16px;
        padding: 10px 22px;
        background-color: #75472f;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        border-radius: 8px;
        transition: background-color 0.2s ease;
    }

    .back-btn:hover {
        background-color: #5d3827;
    }
</style>
@endsection

@section('content')
<div class="details-container">
    <h2>تفاصيل الصنف</h2>

    <div class="detail-item">
        <strong>اسم الصنف:</strong> {{ $products['name'] }}
    </div>

    <div class="detail-item">
        <strong>وصف الصنف:</strong> {{ $products['description'] }}
    </div>

    <div class="detail-item">
        <strong>السعر:</strong> {{ $products['price'] }} شيكل
    </div>

    <div class="detail-item">
        <strong>القسم:</strong> {{ $products['category'] }}
    </div>

    <a class="back-btn" href="{{ route('Product') }}">رجوع لباقي المنتجات</a>
</div>
@endsection