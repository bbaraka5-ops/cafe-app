@extends('layout.app')

@section('title', 'المنتجات | مقهى الدار')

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

    /* تنسيقات صفحة المنتجات */
    .container {
        width: min(1000px, 88%);
        margin: 40px auto 70px;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 32px;
        color: #563725;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        background-color: #fffdf9;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(85, 68, 56, 0.08);
        text-align: right;
    }

    .products-table th,
    .products-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #eadfcf;
    }

    .products-table thead tr {
        background-color: #75472f;
        color: #ffffff;
    }

    .products-table tbody tr:hover {
        background-color: #f8f2ec;
    }

    /* تنسيق الشارات (Badges) */
    .badge-offer {
        display: inline-block;
        padding: 4px 12px;
        background-color: #e6f4ea;
        color: #1e7e34;
        font-weight: 700;
        font-size: 14px;
        border-radius: 20px;
        border: 1px solid #c3e6cb;
    }

    .badge-normal {
        display: inline-block;
        padding: 4px 12px;
        background-color: #f1ece6;
        color: #877565;
        font-size: 14px;
        border-radius: 20px;
    }

    .details-btn {
        display: inline-block;
        padding: 6px 14px;
        background-color: #f3e5d8;
        color: #75472f;
        text-decoration: none;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .details-btn:hover {
        background-color: #75472f;
        color: #ffffff;
    }

    .empty-msg {
        text-align: center;
        padding: 30px;
        color: #877565;
        font-size: 18px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <h1>المنتجات</h1>
    <table class="products-table" dir="rtl">
        <thead>
            <tr>
                <th>رقم المنتج</th>
                <th>الاسم</th>
                <th>العروض</th>
                <th>عرض التفاصيل</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($product as $id => $cafe)
                <tr>
                    <td>{{ $id }}</td>
                    <td>{{ $cafe['name'] }}</td>
                    <td>
                        @if($cafe['price'] < 50)
                            <span class="badge-offer">عرض خاص</span>
                        @else
                            <span class="badge-normal">لا يوجد عروض</span>
                        @endif
                    </td>
                    <td>
                        <a class="details-btn" href="{{ route('cafe.show', $id) }}">عرض التفاصيل</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-msg">لا يوجد عناصر حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
