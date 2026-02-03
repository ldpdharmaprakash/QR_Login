# 🚀 CollegeQRAuth - Laravel 10 QR Login System

A **GitHub-ready Laravel 10 project scaffold** with **Authentication + QR Login support** built in — ready for you to clone, customize, and extend for your Gatepass System.

## 📌 Features Included

✔ Laravel 10 base project  
✔ User Authentication (Login/Register)  
✔ Individual roles support  
✔ Unique QR login token for every user  
✔ QR generation using external API  
✔ QR login route + controller  
✔ Role-based redirect after login  
✔ Ready for multi-campus support  

## 🧱 Tech Stack

* PHP 8.4+
* Laravel 10
* MySQL
* Blade UI
* Basic Tailwind CSS
* External QR Code API

## 📁 Project Structure

```
CollegeQRAuth/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── QRLoginController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       └── User.php
├── database/
│   └── migrations/
│       └── 0001_01_01_000000_create_users_table.php
├── resources/
│   └── views/
│       └── dashboard.blade.php
├── routes/
│   └── web.php
└── bootstrap/
    └── app.php
```

## 📋 Setup Instructions

### 1. Environment Setup

Update `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=college_qr_auth
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Database Migration

Run the migrations:

```bash
php artisan migrate
```

### 3. Install Authentication (Optional)

If you want full authentication scaffolding:

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run dev
```

### 4. Create Test Users

Create a seeder or manually add users with different roles:

```bash
php artisan tinker
```

```php
User::create([
    'name' => 'Student User',
    'email' => 'student@example.com',
    'password' => Hash::make('password'),
    'role' => 'student'
]);

User::create([
    'name' => 'Staff User',
    'email' => 'staff@example.com',
    'password' => Hash::make('password'),
    'role' => 'staff'
]);
```

## 🔧 How It Works

### QR Login Process

1. **User Registration**: Each user gets a unique `qr_token` automatically generated
2. **QR Code Display**: Users can view their QR code in the dashboard
3. **QR Scanning**: When scanned, it redirects to `/qr-login/{token}`
4. **Authentication**: The system finds the user by token and logs them in
5. **Role Redirect**: Users are redirected to their role-specific dashboard

### Role-Based Access

The system supports these roles:
- `student` → `/student/dashboard`
- `staff` → `/staff/dashboard`
- `hod` → `/hod/dashboard`
- `warden` → `/warden/dashboard`
- `security` → `/security/dashboard`

## 🎯 Key Features

### QR Token Generation

Each user automatically gets a UUID-based QR token when created:

```php
protected static function booted()
{
    static::creating(function ($user) {
        $user->qr_token = Str::uuid();
    });
}
```

### Role Middleware

Custom middleware for role-based protection:

```php
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::view('/student/dashboard', 'student.dashboard');
});
```

### QR Code Display

Dashboard shows user's QR code using external API:

```html
<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ url('/qr-login/' . Auth::user()->qr_token) }}" alt="QR Code">
```

## 🔥 Next Steps & Extensions

### Recommended Additions

✅ **Multi-institution login themes**  
✅ **QR login timeout validation**  
✅ **QR scanner UI (mobile camera)**  
✅ **Gatepass + approval flow integrated**  
✅ **Dashboard with charts + reports**  

### Security Enhancements

- Add QR token expiration
- Implement rate limiting for QR login attempts
- Add two-factor authentication
- Log QR login activities

### Integration Possibilities

- **Student Management Systems**
- **Library Access Control**
- **Campus Entry/Exit Systems**
- **Event Attendance Tracking**

## 🚀 Quick Start

1. **Clone the repository**
2. **Configure `.env`**
3. **Run `php artisan migrate`**
4. **Create test users**
5. **Visit `/login` and test QR functionality**

## 📱 Mobile Usage

Users can:
- View their QR code on mobile devices
- Take screenshots for offline access
- Use any QR scanner app to login

## 🔍 Testing QR Login

1. Register a user
2. Login normally to view dashboard
3. Copy the QR code URL or scan the QR code
4. It should log you in automatically and redirect based on role

## 🛠️ Customization

### Adding New Roles

1. Add role to migration
2. Add route in `web.php`
3. Create corresponding view
4. Update `redirectRole()` method in `QRLoginController`

### Custom QR Styling

Replace the QR code generation with your preferred library:

```bash
composer require simplesoftwareio/simple-qrcode
```

Then update the dashboard view:

```php
{!! QrCode::size(200)->generate(url("/qr-login/{$user->qr_token}")) !!}
```

## 📞 Support

This scaffold provides the foundation for a comprehensive QR-based authentication system. Extend it according to your specific college or university requirements.

---

**Built with ❤️ for educational institutions** 🎓
