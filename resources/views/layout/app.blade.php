 <html lang="ar" dir="rtl">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title','الرئيسية')</title>
    @yield('style')
 </head>
 <body>
       <ul class="nav-links">
        <a href="{{ route('Home') }}" class="active">الرئيسية</a>
        <a href="{{ route('about') }}">من نحن</a>
        <a href="{{ route('Product') }}">المنتجات</a>
        <a href="{{ route('Contact') }}">تواصل معنا</a>
    </ul>
                <main>
                    @yield('content','home')
                </main>
                <footer class="footer">
    © {{ date('Y') }} مقهى الدار — جميع الحقوق محفوظة
</footer>
 </body>
 </html>    