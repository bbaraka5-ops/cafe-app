 
 @extends('layout.app')

@section('title', 'الرئيسيه')

@section('style')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #faf7f4;
        color: #554438;
        margin: 0;
        padding: 0;
    }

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

    h1 {
        text-align: center;
        margin-top: 60px;
        font-size: 32px;
        color: #554438;
    }
</style>
@endsection

@section('content')

    <h1>
        الرئيسية
    </h1>
@endsection