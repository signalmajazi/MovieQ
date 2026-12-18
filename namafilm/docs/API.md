# مستندات REST API نمافیلم

فضای نام: `namafilm/v1`

آدرس پایه:

```
https://example.com/wp-json/namafilm/v1/
```

همهٔ پاسخ‌ها JSON و با کد وضعیت استاندارد HTTP هستند. خطاها به شکل استاندارد وردپرس (`code`، `message`، `data.status`) برگردانده می‌شوند.

## احراز هویت

- همهٔ مسیرهای خواندنی **عمومی** هستند.
- مسیر `watchlist` نیازمند کاربر واردشده است. برای اپ موبایل از **Application Password** وردپرس استفاده کنید:

```
Authorization: Basic base64(username:application_password)
```

رمز اپلیکیشن را از **کاربران ← پروفایل ← رمزهای اپلیکیشن** بسازید. ارسال این هدر فقط روی HTTPS امن است.

---

## ۱) `GET /health`

بررسی سلامت سرویس و اتصال اپ.

```json
{
  "ok": true,
  "site": "نام سایت",
  "version": "1.0.0",
  "time": "2026-12-18T12:00:00+03:30"
}
```

## ۲) `GET /movies`

فهرست منتشرشده‌های فیلم و سریال.

| پارامتر | نوع | پیش‌فرض | توضیح |
| --- | --- | --- | --- |
| `page` | عدد | 1 | شمارهٔ صفحه |
| `per_page` | عدد | 12 | تعداد در هر صفحه (۱ تا ۵۰) |
| `type` | متن | — | `movie` یا `series` (خالی = هر دو) |
| `search` | متن | — | جست‌وجو در عنوان و محتوا |
| `genre` | متن | — | نامک (slug) ژانر |
| `include` | متن | — | شناسه‌ها با کاما، مثلاً `12,45,90` (حداکثر ۲۰۰) |
| `orderby` | متن | `latest` | `latest`، `rating` یا `title` |

نمونهٔ پاسخ:

```json
{
  "items": [
    {
      "id": 12,
      "slug": "example-movie",
      "type": "movie",
      "type_label": "فیلم",
      "title": "نام فیلم",
      "original_title": "Original Title",
      "excerpt": "خلاصهٔ کوتاه…",
      "content": "<p>توضیح کامل</p>",
      "poster": "https://example.com/wp-content/uploads/poster.jpg",
      "backdrop": "https://example.com/wp-content/uploads/backdrop.jpg",
      "year": "2026",
      "runtime": "120 دقیقه",
      "imdb_rating": "8.1",
      "status": "منتشر شده",
      "featured": true,
      "genres": [{ "id": 3, "name": "اکشن", "slug": "action" }],
      "countries": [],
      "languages": [],
      "qualities": [{ "id": 5, "name": "1080p", "slug": "1080p" }],
      "cast": [{ "id": 8, "name": "نام بازیگر", "slug": "actor-name" }],
      "directors": [],
      "collections": [],
      "watch_url": "https://example.com/movie/example-movie/",
      "trailer_url": "",
      "download_links": [{ "label": "1080p", "size": "1.8GB", "url": "https://…" }],
      "episodes": [],
      "permalink": "https://example.com/movie/example-movie/",
      "date": "2026-12-01T10:00:00+03:30",
      "modified": "2026-12-01T10:00:00+03:30"
    }
  ],
  "total": 1,
  "pages": 1,
  "page": 1
}
```

هدرهای `X-WP-Total` و `X-WP-TotalPages` نیز برگردانده می‌شوند.

## ۳) `GET /movies/{id}`

جزئیات یک فیلم یا سریال با همان ساختار آیتم بالا. برای شناسهٔ نامعتبر یا منتشرنشده `404` برمی‌گردد.

## ۴) `GET /search`

جست‌وجو در فیلم‌ها و سریال‌ها. پارامترها: `q` (عبارت)، `page`، `per_page`، `type` و `genre`.

پاسخ همان ساختار `movies` است:

```json
{ "items": [], "total": 0, "pages": 0, "page": 1 }
```

## ۵) `GET /genres`

فهرست ژانرها با تعداد محتوا:

```json
{ "items": [{ "id": 3, "name": "اکشن", "slug": "action", "count": 14 }] }
```

## ۶) `GET /taxonomies/{taxonomy}`

فهرست اصطلاحات یک تاکسونومی. مقادیر مجاز: `genre`، `country`، `language`، `quality`، `actor`، `director`، `collection`. ساختار پاسخ مانند `genres` است. تاکسونومی نامعتبر `400` برمی‌گرداند.

## ۷) `/watchlist` (نیازمند ورود)

لیست علاقه‌مندی کاربر جاری؛ حداکثر ۲۰۰ شناسه و به‌صورت آرایه‌ای از شناسه‌های عددی.

| متد | پارامتر | توضیح |
| --- | --- | --- |
| `GET` | — | دریافت لیست |
| `POST` | `id` در بدنهٔ JSON | افزودن شناسه به ابتدای لیست |
| `DELETE` | `id` در query string | حذف شناسه از لیست |

پاسخ همهٔ متدها:

```json
{ "items": [12, 7, 33] }
```

بدون احراز هویت، پاسخ `401` با پیام «شما اجازهٔ دسترسی به این مسیر را ندارید» برمی‌گردد. افزودن محتوای ناموجود یا منتشرنشده `400` برمی‌گرداند.

---

## نمونهٔ درخواست‌ها

```bash
# فهرست تازه‌ترین فیلم‌ها
curl "https://example.com/wp-json/namafilm/v1/movies?type=movie&per_page=10"

# جست‌وجو
curl "https://example.com/wp-json/namafilm/v1/search?q=اکشن&page=1"

# افزودن به لیست علاقه‌مندی با Application Password
curl -X POST "https://example.com/wp-json/namafilm/v1/watchlist" \
  -u "username:xxxx xxxx xxxx xxxx" \
  -H "Content-Type: application/json" \
  -d '{"id":12}'
```

## نکات امنیتی برای کلاینت

- از HTTPS استفاده کنید و رمز اپلیکیشن را در حافظهٔ امن نگه دارید؛ در اپ نمافیلم رمز در `AsyncStorage` دستگاه ذخیره می‌شود و در صورت نیاز از «خروج از حساب» حذف می‌شود.
- محتوای `content` ممکن است HTML داشته باشد؛ در اپ قبل از نمایش، تگ‌ها حذف یا با رندرکنندهٔ امن نمایش داده می‌شوند.
- لینک‌های `watch_url`، `download_links` و `episodes` در سرور اعتبارسنجی می‌شوند و فقط نشانی‌های مجاز `http/https` برگردانده می‌شود.
