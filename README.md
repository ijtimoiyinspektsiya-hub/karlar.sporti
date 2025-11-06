# O'zbekiston Karlar Sport Federatsiyasi veb-sayti

PHP, MySQL va sof HTML/CSS yordamida ishlab chiqilgan ko'p tilli veb-sayt.

## Xususiyatlar
- Uch tilda interfeys (uz, ru, en)
- Dinamik yangiliklar, musobaqalar, hujjatlar, galereya, video va sportchilar bo'limlari
- Adaptiv dizayn va mobil qurilmalar uchun qulay interfeys
- Admin paneli orqali yangiliklar, tadbirlar, hujjatlar, media va videolarni boshqarish
- YouTube integratsiyasi va lightbox galereyasi
- Xavfsiz sessiya asosidagi avtorizatsiya (parol `Admin@123`)

## Texnologiyalar
- PHP 8+
- MySQL (PDO)
- HTML5, CSS3 (custom grid), JavaScript
- Apache serveriga mos (XAMPP, Laragon va boshqalar)

## O'rnatish
1. Loyihani Apache HTTP serveri xizmat qiladigan katalogga joylashtiring.
2. `config/config.php` faylida saytingiz nomi va aloqa email manzilini moslang.
3. Ma'lumotlar bazasi konfiguratsiyasi uchun quyidagi muhit o'zgaruvchilaridan foydalaning yoki `config/db.php` faylida standart qiymatlarni sozlang:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
4. MySQL serverda quyidagi jadvallarni yarating:

```sql
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    summary TEXT NOT NULL,
    content MEDIUMTEXT NOT NULL,
    published_at DATE NOT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(120) NOT NULL,
    type ENUM('photo','video') NOT NULL DEFAULT 'photo',
    file_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE athletes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    sport VARCHAR(120) NOT NULL,
    achievements TEXT,
    photo VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    youtube_id VARCHAR(32) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

5. `uploads/` papkasiga yozish huquqlarini bering (masalan, `chmod -R 775 uploads`).
6. Brauzerda `http://localhost/index.php` manzilini oching.

## Admin paneli
- Kirish manzili: `/admin/login.php`
- Login: `admin`
- Parol: `Admin@123`

## Kontakt shakli
Kontakt shakli `config/config.php` faylidagi `contact_email` qiymatiga elektron xabar yuboradi. Lokal muhitda `mail()` funksiyasi ishlashi uchun qo'shimcha sozlamalar talab qilinishi mumkin.
