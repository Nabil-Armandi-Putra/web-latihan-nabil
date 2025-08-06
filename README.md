# Master Gym - Fitness Website

A modern fitness website built with Laravel 12, featuring a comprehensive gym management system with member registration, package selection, activity booking, and trainer management.

## 🏋️ Features

### For Members
- **User Registration & Authentication**: Secure member registration and login system
- **Package Selection**: Choose from Basic, Premium, and Elite membership packages
- **Activity Booking**: Book various fitness activities including:
  - Yoga & Pilates
  - Zumba & Dance Fitness
  - Muay Thai & Boxing
  - CrossFit & HIIT
  - Strength Training
  - Spinning & Cardio
- **Personal Training**: Book sessions with certified trainers
- **Dashboard**: Track progress, view schedule, and manage membership
- **Class Schedule**: View weekly class timetables

### For Gym Management
- **Trainer Profiles**: Showcase expert trainers with specializations
- **Package Management**: Manage different membership tiers
- **Activity Management**: Organize various fitness activities
- **Contact System**: Handle member inquiries and support

## 🛠️ Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: 
  - Tailwind CSS (via CDN)
  - Alpine.js (via CDN)
  - Boxicons (via CDN)
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Server**: Laravel's built-in development server

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM (for asset compilation)
- Web server (Apache/Nginx) or Laravel's built-in server

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd master-gym
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   php artisan migrate
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Compile assets (optional)**
   ```bash
   npm run dev
   ```

## 📁 Project Structure

```
master-gym/
├── app/                    # Laravel application logic
├── config/                 # Configuration files
├── database/               # Database migrations and seeders
├── public/                 # Public assets
├── resources/
│   ├── views/             # Blade templates
│   │   ├── layouts/       # Layout templates
│   │   ├── auth/          # Authentication views
│   │   └── *.blade.php    # Page views
│   ├── css/               # CSS files
│   └── js/                # JavaScript files
├── routes/
│   └── web.php            # Web routes
├── storage/                # File storage
└── vendor/                 # Composer dependencies
```

## 🎨 Design Features

### Color Scheme
- **Primary**: Blue (#1e40af) - Trust and professionalism
- **Secondary**: Red (#dc2626) - Energy and motivation
- **Accent**: Yellow (#f59e0b) - Call-to-action elements

### UI Components
- **Responsive Design**: Mobile-first approach
- **Modern Cards**: Clean, shadow-based card layouts
- **Gradient Backgrounds**: Eye-catching hero sections
- **Interactive Elements**: Hover effects and transitions
- **Icon Integration**: Boxicons for consistent iconography

## 📱 Pages Overview

### 1. Home Page (`/`)
- Hero section with call-to-action
- Feature highlights
- Activity preview
- Testimonials section

### 2. Packages Page (`/packages`)
- Three membership tiers (Basic, Premium, Elite)
- Feature comparison
- Additional services
- FAQ section

### 3. Activities Page (`/activities`)
- Activity grid with details
- Weekly class schedule
- Booking functionality
- Activity descriptions

### 4. Trainers Page (`/trainers`)
- Trainer profiles with specializations
- Certification information
- Booking rates
- Training categories

### 5. Contact Page (`/contact`)
- Contact form with Alpine.js validation
- Contact information
- FAQ section
- Social media links

### 6. Authentication Pages
- **Login** (`/login`): Member sign-in
- **Register** (`/register`): New member registration

### 7. Dashboard (`/dashboard`)
- Member overview
- Progress tracking
- Schedule management
- Quick actions

## 🔧 Customization

### Adding New Activities
1. Update the activities grid in `resources/views/activities.blade.php`
2. Add new activity to the schedule table
3. Update routes if needed

### Modifying Packages
1. Edit package details in `resources/views/packages.blade.php`
2. Update pricing and features
3. Modify dashboard benefits display

### Adding Trainers
1. Add trainer profile in `resources/views/trainers.blade.php`
2. Include specializations and certifications
3. Update training categories

## 🚀 Deployment

### Production Setup
1. Set environment to production
2. Configure database connection
3. Run migrations
4. Set up web server (Apache/Nginx)
5. Configure SSL certificate
6. Set up backup system

### Environment Variables
```env
APP_NAME="Master Gym"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=master_gym
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## 🔒 Security Features

- CSRF protection on all forms
- Input validation and sanitization
- Secure password requirements
- Session management
- XSS protection

## 📊 Performance Optimization

- CDN usage for external libraries
- Optimized images and assets
- Efficient database queries
- Caching strategies
- Minified CSS/JS in production

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:
- Email: support@mastergym.com
- Phone: +1 (234) 567-8900
- Website: https://mastergym.com

## 🔄 Future Enhancements

- [ ] Real-time class booking system
- [ ] Mobile app development
- [ ] Payment gateway integration
- [ ] Advanced analytics dashboard
- [ ] Social media integration
- [ ] Video streaming for online classes
- [ ] Nutrition tracking features
- [ ] Community features and forums

---

**Built with ❤️ using Laravel 12, Tailwind CSS, Alpine.js, and Boxicons**
# web-latihan-nabil
