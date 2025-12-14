# InspireU - Learning Management System 🎓

A comprehensive Learning Management System built with Laravel and Livewire.

## Features

### 🎓 Multi-Role System
- **Admin**: Manage users, courses, and platform settings
- **Teachers**: Create and manage courses, modules, lessons, quizzes, and students
- **Students**: Enroll in courses, track progress, take quizzes, and earn certificates

### 📚 Course Management
- Course categories and filtering
- Multiple course levels (Beginner, Intermediate, Advanced)
- Free and paid courses
- External content support (YouTube, Google Drive)
- Downloadable materials
- Course reviews and ratings

### 📖 Learning Features
- Structured modules and lessons
- Video lessons (YouTube embedded)
- Document sharing (Google Drive, PDFs)
- Progress tracking
- Quiz and examination system

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL/PostgreSQL
- Node.js & NPM

### Setup Steps

1. **Install PHP dependencies**
```bash
composer install
```

2. **Install NPM dependencies**
```bash
npm install
```

3. **Create environment file**
```bash
copy .env.example .env
```

4. **Generate application key**
```bash
php artisan key:generate
```

5. **Configure database in `.env` file**
```env
DB_DATABASE=inspireu
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. **Run migrations and seed database**
```bash
php artisan migrate:fresh --seed
```

7. **Build assets**
```bash
npm run build
```

8. **Start the development server**
```bash
php artisan serve
```

Visit `http://localhost:8000`

## Default Login Credentials

### Admin
- Email: admin@inspireu.com
- Password: password

### Teachers
- Email: teacher1@inspireu.com
- Password: password

### Students
- Email: student1@inspireu.com to student5@inspireu.com
- Password: password

## Technologies

- Laravel 11
- Livewire 3
- Tailwind CSS
- Alpine.js


Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
