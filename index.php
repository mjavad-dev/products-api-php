<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 Products API</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            line-height: 1.7;
            padding: 2rem 1rem;
        }

        .container { max-width: 860px; margin: 0 auto; }

        header {
            text-align: center;
            margin-bottom: 3rem;
        }

        header h1 { font-size: 2.4rem; color: #38bdf8; }
        header p  { color: #94a3b8; margin-top: .5rem; }

        h2 {
            font-size: 1.2rem;
            color: #7dd3fc;
            margin: 2.5rem 0 1rem;
            border-bottom: 1px solid #1e3a5f;
            padding-bottom: .4rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e293b;
            border-radius: 8px;
            overflow: hidden;
            font-size: .9rem;
        }

        thead { background: #0ea5e9; color: #fff; }
        th, td { padding: .75rem 1rem; text-align: right; }
        tbody tr:nth-child(even) { background: #162032; }
        tbody tr:hover { background: #1a3050; }

        .badge {
            display: inline-block;
            padding: .2rem .6rem;
            border-radius: 4px;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .04em;
        }
        .get    { background: #166534; color: #86efac; }
        .post   { background: #713f12; color: #fde68a; }
        .put    { background: #1e3a8a; color: #93c5fd; }
        .delete { background: #7f1d1d; color: #fca5a5; }

        pre {
            background: #0f172a;
            border: 1px solid #1e3a5f;
            border-radius: 6px;
            padding: 1rem 1.2rem;
            overflow-x: auto;
            font-size: .85rem;
            color: #a5f3fc;
            direction: ltr;
            text-align: left;
        }

        .note {
            background: #1e293b;
            border-right: 3px solid #38bdf8;
            border-radius: 0 6px 6px 0;
            padding: .8rem 1rem;
            color: #94a3b8;
            font-size: .9rem;
            margin-top: 1rem;
        }

        footer {
            text-align: center;
            margin-top: 4rem;
            color: #475569;
            font-size: .85rem;
        }
    </style>
</head>
<body>
<div class="container">

    <header>
        <h1>📦 Products API</h1>
        <p>RESTful API برای مدیریت محصولات — ساخته‌شده با PHP خالص</p>
    </header>

    <!-- Endpoints -->
    <h2>Endpoints</h2>
    <table>
        <thead>
            <tr>
                <th>متد</th>
                <th>آدرس</th>
                <th>توضیح</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge get">GET</span></td>
                <td><code>/api/products.php</code></td>
                <td>لیست همه محصولات (با فیلتر، جستجو، صفحه‌بندی)</td>
            </tr>
            <tr>
                <td><span class="badge get">GET</span></td>
                <td><code>/api/products.php?id={id}</code></td>
                <td>دریافت یک محصول</td>
            </tr>
            <tr>
                <td><span class="badge post">POST</span></td>
                <td><code>/api/products.php</code></td>
                <td>ایجاد محصول جدید</td>
            </tr>
            <tr>
                <td><span class="badge put">PUT</span></td>
                <td><code>/api/products.php?id={id}</code></td>
                <td>ویرایش محصول</td>
            </tr>
            <tr>
                <td><span class="badge delete">DELETE</span></td>
                <td><code>/api/products.php?id={id}</code></td>
                <td>حذف محصول</td>
            </tr>
        </tbody>
    </table>

    <!-- Query Params -->
    <h2>پارامترهای Query String (GET)</h2>
    <table>
        <thead>
            <tr><th>پارامتر</th><th>نوع</th><th>توضیح</th></tr>
        </thead>
        <tbody>
            <tr><td><code>id</code></td><td>integer</td><td>شناسه محصول</td></tr>
            <tr><td><code>category</code></td><td>string</td><td>فیلتر بر اساس دسته‌بندی</td></tr>
            <tr><td><code>search</code></td><td>string</td><td>جستجو در نام محصول</td></tr>
            <tr><td><code>sort</code></td><td>string</td><td>فیلد مرتب‌سازی (id, name, price, stock, created_at)</td></tr>
            <tr><td><code>order</code></td><td>asc / desc</td><td>جهت مرتب‌سازی (پیش‌فرض: asc)</td></tr>
            <tr><td><code>page</code></td><td>integer</td><td>شماره صفحه (پیش‌فرض: 1)</td></tr>
            <tr><td><code>limit</code></td><td>integer</td><td>تعداد نتایج هر صفحه (پیش‌فرض: 10، حداکثر: 100)</td></tr>
        </tbody>
    </table>

    <!-- POST Body -->
    <h2>بدنه درخواست POST</h2>
    <pre>{
    "name":     "نام محصول",      // الزامی
    "price":    18000000,          // الزامی (عدد)
    "category": "electronics",    // اختیاری (پیش‌فرض: general)
    "stock":    10                 // اختیاری (پیش‌فرض: 0)
}</pre>

    <!-- Response Format -->
    <h2>فرمت پاسخ</h2>
    <pre>// موفق
{ "success": true,  "data": { ... } }

// خطا
{ "success": false, "error": { "code": 404, "message": "محصول یافت نشد" } }</pre>

    <!-- cURL Examples -->
    <h2>نمونه cURL</h2>
    <pre># GET - همه محصولات
curl http://localhost/products-api/api/products.php

# GET - یک محصول
curl http://localhost/products-api/api/products.php?id=1

# GET - جستجو + صفحه‌بندی
curl "http://localhost/products-api/api/products.php?search=لپ&page=1&limit=5"

# POST - ایجاد محصول
curl -X POST http://localhost/products-api/api/products.php \
  -H "Content-Type: application/json" \
  -d '{"name":"تبلت Samsung","price":18000000,"category":"electronics","stock":3}'

# PUT - ویرایش
curl -X PUT "http://localhost/products-api/api/products.php?id=1" \
  -H "Content-Type: application/json" \
  -d '{"price":24000000}'

# DELETE - حذف
curl -X DELETE "http://localhost/products-api/api/products.php?id=3"</pre>

    <div class="note">
        درخواست‌ها در <code>logs/api.log</code> ثبت می‌شوند.
    </div>

    <footer>
        <p>Products API &mdash; ساخته‌شده با PHP خالص &mdash; مدرس: لقمان آوند</p>
    </footer>

</div>
</body>
</html>
