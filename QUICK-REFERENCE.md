# 🚀 Amir Travel Europe - Quick Reference Card

## معلومات سريعة | Quick Info

```
Theme Name: Amir Travel Europe
Version: 1.0.0
Text Domain: amir-travel-europe
WhatsApp: +971 56 559 8682
Colors: Blue #1E88E5 | Gold #FFC107 | Green #25D366
```

---

## الملفات الجديدة | New Files

| File | Purpose |
|------|---------|
| `inc/custom-post-types.php` | Tours & Reviews CPT |
| `inc/amir-customizer.php` | Theme settings |
| `css/amir-custom.css` | Custom styles |
| `js/amir-whatsapp.js` | WhatsApp button |
| `template-amir-home.php` | Home page |
| `template-arabic-driver.php` | Driver service page |
| `single-tour.php` | Tour details |
| `archive-tour.php` | Tours archive |

---

## الإعدادات | Settings Locations

```
Customizer Settings:
├── Contact Settings
│   ├── WhatsApp: +971565598682
│   ├── Phone: +971565598682
│   └── Email: info@amirtraveleurope.com
│
├── Social Media
│   ├── Facebook URL
│   ├── Instagram URL
│   └── TikTok URL
│
└── Brand Colors
    ├── Primary: #1E88E5
    ├── Secondary: #FFC107
    └── WhatsApp: #25D366
```

---

## أنواع المحتوى | Content Types

### Tours (الجولات)
```
Fields:
- Title (العنوان)
- Description (الوصف)
- Featured Image (الصورة)
- Price (السعر)
- Currency (EUR/USD/GBP)
- Duration (المدة بالأيام)
- Max People (العدد الأقصى)
- Is Featured (جولة مميزة)

Taxonomies:
- Country (الدولة)
- Tour Type (نوع الجولة)
- Duration (المدة)
```

### Reviews (التقييمات)
```
Fields:
- Customer Name (العنوان)
- Review Text (المحتوى)
- Customer Photo (الصورة)
- Rating (التقييم 1-5)
```

---

## الصفحات المطلوبة | Required Pages

```
✅ Must Create:
1. Home Page
   - Template: Amir Home Page
   - Set as: Homepage in Settings > Reading

2. Tours Archive
   - URL: /tours/
   - Created automatically

3. Arabic Driver Service
   - Template: Arabic Driver Service

4. About Us
   - Standard page

5. Contact Us
   - Standard page + Contact Form 7
```

---

## القائمة الرئيسية | Main Menu

```
Primary Menu Structure:
├── 🏠 الرئيسية (Home)
├── 🌍 الجولات (Tours) → /tours/
├── 🚗 السائق العربي (Arabic Driver)
├── ℹ️ من نحن (About)
├── 📝 المدونة (Blog)
└── 📞 تواصل معنا (Contact)
```

---

## التصنيفات | Taxonomies Setup

### Countries (الدول)
```
Tours > Countries > Add New
- فرنسا (France)
- ألمانيا (Germany)
- سويسرا (Switzerland)
- إيطاليا (Italy)
- إسبانيا (Spain)
- النمسا (Austria)
- بلجيكا (Belgium)
- هولندا (Netherlands)
```

### Tour Types (أنواع الجولات)
```
Tours > Tour Types > Add New
- عائلي (Family)
- مغامرة (Adventure)
- شهر عسل (Honeymoon)
- ثقافي (Cultural)
- تسوق (Shopping)
- طبيعة (Nature)
```

### Duration (المدة)
```
Tours > Duration > Add New
- 3 أيام (3 Days)
- 5 أيام (5 Days)
- 7 أيام (7 Days)
- 10 أيام (10 Days)
- 14 يوم (14 Days)
```

---

## إضافة جولة | Add Tour (Quick Steps)

```
1. Tours > Add New
2. Enter Title: "جولة باريس 5 أيام"
3. Add Description
4. Set Featured Image
5. In Tour Details:
   ✅ Price: 1500
   ✅ Currency: EUR
   ✅ Duration: 5
   ✅ Max People: 4
   ✅ Check "Is Featured"
6. Select Taxonomies:
   ✅ Country: فرنسا
   ✅ Tour Type: عائلي
   ✅ Duration: 5 أيام
7. Publish
```

---

## CSS Classes | فئات CSS

### Buttons
```css
.btn-amir-primary     /* Primary blue button */
.btn-amir-whatsapp    /* WhatsApp green button */
.btn-amir-secondary   /* Gold secondary button */
```

### Cards
```css
.tour-card           /* Tour card container */
.review-card         /* Review card container */
.feature-box         /* Feature box */
```

### Colors
```css
.primary-bg          /* Primary background */
.secondary-bg        /* Secondary background */
.text-primary        /* Primary text color */
```

---

## الإضافات الضرورية | Essential Plugins

```
Must Install:
✅ Contact Form 7
✅ Yoast SEO
✅ WP Super Cache
✅ Wordfence Security
✅ UpdraftPlus

Optional:
⭕ WP Travel Engine
⭕ Elementor
⭕ WPML
⭕ WooCommerce
```

---

## الأكواد السريعة | Quick Code Snippets

### Get WhatsApp Number
```php
$whatsapp = get_theme_mod('amir_whatsapp_number', '+971565598682');
```

### Get Brand Colors
```php
$primary = get_theme_mod('amir_primary_color', '#1E88E5');
$secondary = get_theme_mod('amir_secondary_color', '#FFC107');
```

### Display Featured Tours
```php
$args = array(
    'post_type' => 'tour',
    'posts_per_page' => 6,
    'meta_key' => '_tour_is_featured',
    'meta_value' => '1'
);
$tours = new WP_Query($args);
```

### Display Reviews
```php
$args = array(
    'post_type' => 'review',
    'posts_per_page' => 5
);
$reviews = new WP_Query($args);
```

---

## الاختصارات | Shortcuts

| Action | Location |
|--------|----------|
| Add Tour | Dashboard > Tours > Add New |
| Add Review | Dashboard > Reviews > Add New |
| Theme Settings | Appearance > Customize |
| Menu Settings | Appearance > Menus |
| WhatsApp Number | Customize > Contact Settings |
| Brand Colors | Customize > Brand Colors |

---

## روابط مهمة | Important URLs

```
Frontend:
├── Home: /
├── Tours: /tours/
├── Single Tour: /tours/tour-name/
├── Arabic Driver: /arabic-driver/
└── Reviews: /reviews/

Backend:
├── Tours: /wp-admin/edit.php?post_type=tour
├── Reviews: /wp-admin/edit.php?post_type=review
├── Customizer: /wp-admin/customize.php
└── Menus: /wp-admin/nav-menus.php
```

---

## استكشاف الأخطاء | Troubleshooting

### WhatsApp Button Not Showing?
```
1. Clear cache (Ctrl+F5)
2. Check Customizer > Contact Settings
3. Verify JavaScript is enabled
4. Check browser console for errors
```

### Tours Not Displaying?
```
1. Check if tours are published
2. Verify "Is Featured" is checked
3. Refresh permalinks: Settings > Permalinks > Save
```

### RTL Issues?
```
1. Settings > General > Site Language > العربية
2. Clear cache
3. Check RTL.css is loaded
```

---

## اختبارات سريعة | Quick Tests

```
☐ WhatsApp button appears and works
☐ Home page shows featured tours
☐ Tour details page displays correctly
☐ Reviews display on home page
☐ Mobile responsive design works
☐ Arabic text displays correctly (RTL)
☐ Colors are correct (blue/gold/green)
☐ Forms work properly
☐ Menu navigation works
☐ Taxonomies filter correctly
```

---

## أرقام الاتصال | Contact Numbers

```
📱 WhatsApp: +971 56 559 8682
☎️ Phone: +971 56 559 8682
📧 Email: info@amirtraveleurope.com
🌐 Website: https://amirtraveleurope.com
```

---

## الوثائق | Documentation

```
📖 Full Guide: README-AMIR.md
📋 Installation: INSTALLATION-GUIDE.md
📝 Summary: MODIFICATIONS-SUMMARY.md
⚡ This Card: QUICK-REFERENCE.md
```

---

**Created: October 2025**  
**Version: 1.0.0**  
**License: GPL v2+**

---

## 💡 نصيحة اليوم | Tip of the Day

```
لأفضل أداء للموقع:
1. استخدم صور WebP بدلاً من PNG/JPG
2. فعّل التخزين المؤقت (Caching)
3. ضغط CSS و JavaScript
4. استخدم CDN للملفات الثقيلة
5. نسخ احتياطي أسبوعي
```

---

**🎉 مبروك! كل شيء جاهز**
**Congratulations! Everything is ready!**
