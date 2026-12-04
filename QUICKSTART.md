# 🚀 Quick Start Guide - PROJECT MANAGEMENT SYSTEM MULTI-PT

## Memulai Aplikasi

### 1. Terminal 1 - Start Laravel Server
```bash
cd D:\Omke\laragon\www\manajemen-proyek
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

### 2. Terminal 2 (Optional) - Vite Dev Server
```bash
cd D:\Omke\laragon\www\manajemen-proyek
npm run dev
```

---

## 🔐 Login Credentials

### Super Admin (Full Access)
```
Email: admin@manajemenproyek.com
Username: superadmin
Password: password123
```

### Admin PT 1
```
Email: admin001@manajemenproyek.com
Username: admin_001
Password: password123
Company: PT Konstruksi Indonesia
```

### Staff PT 1
```
Email: staff001@manajemenproyek.com
Username: staff_001
Password: password123
Company: PT Konstruksi Indonesia
```

### Admin PT 2
```
Email: admin002@manajemenproyek.com
Username: admin_002
Password: password123
Company: PT Bangunan Maju
```

---

## 📌 Important Files

### Configuration
- `.env` - Environment variables
- `config/auth.php` - Authentication config
- `config/permission.php` - Spatie Permission config
- `config/database.php` - Database config

### Database
- `database/migrations/` - All migrations
- `database/seeders/` - Demo data seeders
- `database/database.sqlite` - SQLite (not used, using MySQL)

### Models
- `app/Models/User.php` - User model with Spatie
- `app/Models/Company.php` - Company model
- `app/Models/Project.php` - Project model
- `app/Models/ProjectDocument.php` - Document model
- `app/Models/ProjectProgress.php` - Progress model
- `app/Models/ProjectTimeline.php` - Timeline model
- `app/Models/ActivityLog.php` - Activity log model

### Views
- `resources/views/layouts/app.blade.php` - Main layout
- `resources/views/dashboard.blade.php` - Dashboard

---

## 🛠 Useful Commands

### Database Management
```bash
# Fresh database with seeders
php artisan migrate:fresh --seed

# Check migrations status
php artisan migrate:status

# Run specific migration
php artisan migrate --path=database/migrations/2026_12_02_152627_create_projects_table.php
```

### Artisan Commands
```bash
# List all routes
php artisan route:list

# Check configuration
php artisan config:show database.default

# Database info
php artisan db:show

# Tinker console
php artisan tinker
```

### Cache & Optimization
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Optimize autoloader
composer dump-autoload -o
```

---

## 🔧 Tinker Examples

```php
// In php artisan tinker

// Get users by role
User::with('roles')->get()

// Get companies
Company::with('users', 'projects')->get()

// Get projects with relations
Project::with('company', 'creator', 'documents', 'progress', 'timelines')->get()

// Assign role to user
User::first()->assignRole('super_admin')

// Check permission
auth()->user()->can('manage_companies')

// Create company
Company::create([
    'company_code' => 'PT003',
    'company_name' => 'PT Baru',
    'email' => 'info@ptbaru.com',
])
```

---

## 🐛 Troubleshooting

### "SQLSTATE[HY000]: General error: 1030"
Database connection issue. Pastikan:
- MySQL server running
- `.env` DB credentials correct
- Database exists

### "Class Not Found"
Run: `composer dump-autoload -o`

### Sidebar not collapsing
Check localStorage in browser console:
```javascript
localStorage.getItem('sidebarCollapsed')
```

### Charts not showing
Make sure Chart.js is loaded:
```javascript
console.log(Chart) // Should not be undefined
```

---

## 📊 Database Schema Quick Reference

### Companies Table
```sql
id, company_code, company_name, npwp, address, phone, email, 
director_name, status, timestamps
```

### Users Table
```sql
id, company_id, name, username, email, password, status, 
email_verified_at, remember_token, timestamps
```

### Projects Table
```sql
id, company_id, project_code, project_name, project_location, 
contract_number, contract_value, start_date, end_date, description, 
status, progress_percentage, created_by, timestamps
```

### Project Documents Table
```sql
id, project_id, document_name, document_type, document_file, 
description, uploaded_by, timestamps
```

### Project Progress Table
```sql
id, project_id, progress_percentage, report_date, description, 
evidence_file, created_by, timestamps
```

### Project Timelines Table
```sql
id, project_id, activity_name, start_date, end_date, status, 
description, timestamps
```

### Activity Logs Table
```sql
id, user_id, activity, description, ip_address, timestamps
```

---

## 🎨 Layout Structure

### Sidebar (260px fixed)
- Logo & branding
- Collapsible toggle
- Menu items (dynamic per role)
- Menu sections

### Topbar (70px fixed)
- Breadcrumb navigation
- Notification bell
- User profile dropdown
- Logout button

### Content Area
- Full width responsive
- Responsive padding
- Alert messages
- Yield content

### Mobile Responsive
- Sidebar collapses to 80px
- Topbar adjusts accordingly
- Touch-friendly interaction

---

## 📈 Chart.js Ready

Dashboard includes chart containers ready for data:

```javascript
// Project Status Chart
document.getElementById('projectStatusChart')

// Project per Company Chart
document.getElementById('projectPerCompanyChart')

// Company Progress Chart
document.getElementById('companyProgressChart')
```

All wrapped in CDN-ready setup.

---

## 🔄 Development Workflow

1. **Create Controller**
   ```bash
   php artisan make:controller CompanyController
   ```

2. **Create Form Request**
   ```bash
   php artisan make:request StoreCompanyRequest
   ```

3. **Create Policy**
   ```bash
   php artisan make:policy CompanyPolicy --model=Company
   ```

4. **Create Test**
   ```bash
   php artisan make:test CompanyTest
   ```

5. **Create Migration** (if needed)
   ```bash
   php artisan make:migration add_field_to_companies
   ```

---

## 🧪 Testing Ready

Semua test infrastructure sudah siap:
- PHPUnit configured
- Test database ready
- Factories ready
- Seeders ready

Jalankan tests dengan:
```bash
php artisan test
```

---

## 📚 Next Steps

Manajemen dokumen, laporan progres, timeline, reports, dan notifikasi sudah tersedia. Langkah berikutnya dalam roadmap:

1. Security hardening dan optimization
2. Deployment (tentukan hosting dan environment target terlebih dahulu)

---

## 💡 Tips

- Use PHP 8 syntax: null safe operator `?->`, match expressions, etc.
- Always use type hints dan return types
- Use eager loading untuk prevent N+1 queries
- Use API resources jika butuh JSON responses
- Use middleware untuk authentication check
- Use policies untuk authorization check

---

## 🆘 Getting Help

Errors akan ditampilkan di:
- Browser (dengan Whoops error page di development)
- `storage/logs/laravel.log`
- Browser console (JavaScript errors)

Untuk debugging:
```php
dd($variable); // Dump and die
dump($variable); // Dump without die
\Log::info('Message', ['context' => $data]);
```

---

## ✨ Feature Overview

### PHASE 1 ✅
- Authentication system
- Role & Permission management
- Database schema
- Models & Relations
- UI Layout foundation
- Dashboard template

### PHASE 2 (Coming Next)
- Companies CRUD
- Users CRUD  
- Projects CRUD
- Dashboard dengan real data
- Form validation
- Authorization policies

### PHASE 3-8 (In progress)
- [x] Document management (private uploads, downloads, and deletion)
- [x] Progress reporting with Super Admin approval
- [x] Timelines (project activity schedule)
- [x] Reports (approved progress filters and CSV export)
- [x] Notifications (database inbox and progress approval alerts)
- Security hardening
- Optimization
- Deployment

---

**Happy Coding! 🚀**
