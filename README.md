# HappyPulse - Ruh Hali Takip Uygulaması

HappyPulse, kadın sağlığı odaklı bir ruh hali takip sistemidir. Kullanıcılar günlük ruh hallerini kaydedebilir, duygusal değişimlerini grafik ile takip edebilir ve kendilerini daha iyi tanıyabilirler.

## 🌟 Özellikler

- ✅ **Kullanıcı Yönetimi**: Güvenli kayıt ve giriş sistemi
- ✅ **Ruh Hali Takibi**: Günlük ruh hali kaydetme (Mutlu, Üzgün, Sinirli, Nötr)
- ✅ **Dijital Günlük**: Günlük notlar yazma ve kaydetme
- ✅ **İstatistikler**: Ruh hali dağılımını gösteren interaktif grafikler
- ✅ **Geçmiş Kayıtlar**: Önceki günlük kayıtlarını görüntüleme
- ✅ **İletişim Formu**: Geri bildirim ve destek talebi
- ✅ **Responsive Tasarım**: Mobil ve masaüstü uyumlu
- ✅ **Güvenlik**: CSRF koruması, güvenli session yönetimi

## 🛠️ Teknolojiler

- **Backend**: PHP 7.4+
- **Veritabanı**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Grafikler**: Chart.js
- **Fontlar**: Playfair Display, Font Awesome
- **Güvenlik**: Password hashing, CSRF tokens, SQL injection koruması

## 📦 Kurulum

### Gereksinimler

- XAMPP/WAMP/LAMP (PHP 7.4+ ve MySQL içeren)
- Web browser (Chrome, Firefox, Safari)

### Kurulum Adımları

1. **Projeyi İndirin**
   ```bash
   git clone https://github.com/yourusername/HappyPulseWeb.git
   cd HappyPulseWeb
   ```

2. **XAMPP'ı Başlatın**
   - Apache ve MySQL servislerini başlatın

3. **Veritabanını Oluşturun**
   - phpMyAdmin'e girin (http://localhost/phpmyadmin)
   - `database/schema.sql` dosyasını import edin
   - Veya manuel olarak SQL komutlarını çalıştırın

4. **Dosyaları Web Dizinine Kopyalayın**
   ```bash
   # XAMPP için
   cp -r * /Applications/XAMPP/xamppfiles/htdocs/HappyPulseWeb/
   ```

5. **İzinleri Ayarlayın**
   ```bash
   chmod 755 logs/
   chmod 755 uploads/
   ```

6. **Uygulamayı Açın**
   - http://localhost/HappyPulseWeb/ adresine gidin

## 🗃️ Veritabanı Yapısı

### Ana Tablolar

- **users**: Kullanıcı bilgileri ve hesap yönetimi
- **mood_entries**: Ruh hali kayıtları ve günlük notları
- **contact_messages**: İletişim formu mesajları
- **user_sessions**: Gelişmiş session yönetimi
- **security_logs**: Güvenlik olayları ve loglar

### Örnek Kullanım

```sql
-- Kullanıcı oluşturma
INSERT INTO users (username, email, password) VALUES 
('demo_user', 'demo@example.com', '$2y$10$hashed_password');

-- Ruh hali kaydı ekleme
INSERT INTO mood_entries (user_id, mood, entry_text) VALUES 
(1, 'happy', 'Bugün harika bir gün geçirdim!');
```

## 📁 Proje Yapısı

```
HappyPulseWeb/
├── config/
│   └── config.php              # Uygulama ayarları
├── database/
│   └── schema.sql              # Veritabanı şeması
├── includes/
│   ├── header.php              # Ortak header
│   ├── footer.php              # Ortak footer
│   └── security.php            # Güvenlik fonksiyonları
├── css/
│   ├── styles.css              # Ana stiller
│   └── style.css               # Giriş/kayıt sayfası stilleri
├── images/
│   └── ...                     # Görsel dosyalar
├── logs/
│   └── security.log            # Güvenlik logları
├── *.php                       # Ana uygulama dosyaları
└── README.md
```

## 🔒 Güvenlik Özellikleri

- **CSRF Koruması**: Tüm formlarda CSRF token kontrolü
- **SQL Injection Koruması**: Prepared statements kullanımı
- **XSS Koruması**: Girdi sanitizasyonu ve output encoding
- **Session Güvenliği**: Güvenli session konfigürasyonu
- **Password Security**: Bcrypt ile şifre hashleme
- **Security Headers**: Clickjacking, MIME sniffing koruması
- **Input Validation**: Kapsamlı girdi doğrulama
- **Security Logging**: Güvenlik olaylarının loglanması

## 🎨 Tasarım ve UX

- **Renk Paleti**: Mavi tonlar (#B0D0E6, #D9E7F1, #8CBBDA)
- **Tipografi**: Playfair Display serif font
- **Responsive**: Mobile-first approach
- **Accessibility**: WCAG uyumlu tasarım
- **User Experience**: Sezgisel kullanıcı arayüzü

## 📊 Kullanım

1. **Kayıt Olun**: Ana sayfadan "Kayıt Ol" ile hesap oluşturun
2. **Giriş Yapın**: Email ve şifrenizle giriş yapın
3. **Günlük Yazın**: Ruh halinizi seçin ve günlük notunuzu yazın
4. **İstatistikleri İnceleyin**: Ruh hali dağılımınızı grafik olarak görün
5. **Geçmişe Bakın**: Önceki günlük kayıtlarınızı inceleyin

## 🔧 İyileştirmeler (v1.0.0)

### Yapılan Güncellemeler

- ✅ Kod kalitesi sorunları düzeltildi
- ✅ Ortak header/footer include sistemi
- ✅ CSRF token güvenlik sistemi
- ✅ Gelişmiş session yönetimi  
- ✅ Input validation ve sanitization
- ✅ Error handling ve logging sistemi
- ✅ Database schema ve migration
- ✅ Security headers implementasyonu
- ✅ Karakter sayacı ve form iyileştirmeleri
- ✅ Contact form veritabanı entegrasyonu

### Planlanan Geliştirmeler

- 🔜 Email bildirim sistemi
- 🔜 Kullanıcı profil yönetimi
- 🔜 Gelişmiş istatistik raporları
- 🔜 Dark mode desteği
- 🔜 Export/import fonksiyonları
- 🔜 Admin panel sistemi

## 🐛 Sorun Giderme

### Yaygın Sorunlar

1. **Veritabanı Bağlantı Hatası**
   - `config/config.php` dosyasındaki DB ayarlarını kontrol edin
   - MySQL servisinin çalıştığından emin olun

2. **CSRF Token Hatası**
   - Sayfayı yenileyin
   - Session ayarlarını kontrol edin

3. **Dosya İzin Hataları**
   - `logs/` klasörü yazılabilir olmalı (755)
   - Web server'ın dosyalara erişim izni olmalı

## 📝 Katkıda Bulunma

1. Fork yapın
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Değişikliklerinizi commit edin (`git commit -m 'Add amazing feature'`)
4. Branch'i push edin (`git push origin feature/amazing-feature`)
5. Pull Request oluşturun

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır. Detaylar için `LICENSE` dosyasına bakın.

## 👥 Destek

- 📧 Email: support@happypulse.com
- 🌐 Website: https://happypulse.com
- 📚 Dokümantasyon: https://docs.happypulse.com

## 🙏 Teşekkürler

- Chart.js library için
- Font Awesome icon seti için
- Google Fonts için
- Tüm katkıda bulunanlar için

---

**HappyPulse** - Ruh halinizi takip edin, kendinizi keşfedin! 💙 
