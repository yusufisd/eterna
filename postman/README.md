# Eterna Blog API - Postman Collection

Bu klasörde Eterna Blog API için Postman Collection ve Environment dosyaları bulunmaktadır.

## Kurulum

1. Postman uygulamasını açın
2. `Eterna-Blog-API.postman_collection.json` dosyasını import edin
3. `Eterna-Local.postman_environment.json` dosyasını import edin
4. Environment olarak "Eterna Local" seçin

## Test Kullanıcıları

### Admin
- Email: `admin@eterna.com`
- Telefon: `5551234567`
- Şifre: `password`

### Yazar 1
- Email: `yazar1@eterna.com`
- Telefon: `5551234568`
- Şifre: `password`

### Yazar 2
- Email: `yazar2@eterna.com`
- Telefon: `5551234569`
- Şifre: `password`

### Kullanıcılar
- Email: `user1@eterna.com` - `user10@eterna.com`
- Şifre: `password`

## API Endpoints

### Authentication
- `POST /api/register` - Yeni kullanıcı kaydı
- `POST /api/login` - Giriş (email veya telefon ile)
- `GET /api/user` - Mevcut kullanıcı bilgisi
- `POST /api/logout` - Çıkış

### Posts
- `GET /api/posts` - Tüm yazıları listele (filtreleme: status, category, search)
- `GET /api/posts/{slug}` - Tekil yazı görüntüle
- `POST /api/posts` - Yeni yazı oluştur (Auth: author, admin)
- `PUT /api/posts/{id}` - Yazı güncelle (Auth: owner, admin)
- `DELETE /api/posts/{id}` - Yazı sil (Auth: owner, admin)
- `PATCH /api/posts/{id}/publish` - Yazıyı yayınla (Auth: owner, admin)
- `POST /api/posts/{id}/media` - Kapak görseli yükle (Auth: owner, admin)

### Categories
- `GET /api/categories` - Tüm kategorileri listele
- `GET /api/categories/{id}` - Tekil kategori görüntüle
- `POST /api/categories` - Kategori oluştur (Auth: admin)
- `PUT /api/categories/{id}` - Kategori güncelle (Auth: admin)
- `DELETE /api/categories/{id}` - Kategori sil (Auth: admin)

### Comments
- `GET /api/posts/{post}/comments` - Post yorumlarını listele
- `POST /api/posts/{post}/comments` - Yorum yap (Auth: all)
- `PUT /api/comments/{id}` - Yorum güncelle (Auth: owner, admin)
- `DELETE /api/comments/{id}` - Yorum sil (Auth: owner, admin)
- `PATCH /api/comments/{id}/approve` - Yorum onayla (Auth: admin)
- `PATCH /api/comments/{id}/reject` - Yorum reddet (Auth: admin)
- `GET /api/comments/pending` - Bekleyen yorumlar (Auth: admin)

## Otomatik Token Yönetimi

Login request'lerinde otomatik olarak token environment variable'ına kaydedilir. Diğer protected endpoint'ler bu token'ı kullanır.

## Özellikler

- ✅ Email veya Telefon ile giriş
- ✅ Otomatik token yönetimi
- ✅ Role-based authorization (admin, author, user)
- ✅ Soft delete
- ✅ Media upload
- ✅ Real-time comments (Broadcasting)
- ✅ Notification system
- ✅ Activity logging

## Notlar

- Tüm endpoint'ler `Accept: application/json` header'ı bekler
- Protected endpoint'ler için Bearer Token authentication kullanılır
- Admin yorumları otomatik onaylanır
- Yazarlar sadece kendi yazılarını düzenleyebilir
- Admin tüm kaynaklara erişebilir

