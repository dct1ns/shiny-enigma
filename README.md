# Peak Performance CrossFit Website

A professional PHP website for a CrossFit training center, converted from an HTML template and optimized for performance, SEO, and user experience.

## 🏋️ Website Overview

**Domain**: peak-performance-crossfit.com  
**Business**: Elite CrossFit training facility specializing in strength training, group workouts, and conditioning programs.

## 📋 Page Structure

### Kept Pages:
- **Home** (`index.php`) - Main landing page with hero slider and program overview
- **About** (`about.php`) - Gym history, mission, and facility information  
- **Services** (`services.php`) - Membership plans and service offerings
- **Programs** (`programs.php`) - Training programs and schedules
- **Trainers** (`trainers.php`) - Staff profiles and certifications
- **News** (`blog.php`) - Fitness tips, updates, and announcements
- **Contact** (`contact.php`) - Location, hours, and contact information

### Legal Pages:
- **Terms of Use** (`terms-of-use.php`) - Membership terms and facility policies
- **Privacy Policy** (`privacy-policy.php`) - Data collection and privacy practices
- **Cookie Policy** (`cookie-policy.php`) - Cookie usage and consent management

### Removed/Merged Pages:
- `single-blog.html` → Merged into `blog.php`
- `home-fitness.html` → Alternative layout, removed
- `home-crossfit-lite.html` → Alternative layout, removed
- `index.html?storefront=envato-elements.html` → Demo file, removed

## 🚀 Local Development Setup

### Prerequisites
- PHP 7.4+ installed
- Web server (Apache/Nginx) or PHP's built-in server

### Quick Start
```bash
# Navigate to project directory
cd html-fitmax

# Start PHP development server
php -S 0.0.0.0:8080 -t .

# Open browser to http://localhost:8080
```

### Alternative Setup (XAMPP/WAMP)
1. Copy project folder to your web server directory (`htdocs`, `www`, etc.)
2. Access via `http://localhost/html-fitmax`

## 🎯 Customization Guide

### Contact Information
Replace placeholder contact details in:
- `includes/header.php` (lines 43, 90-91)
- `includes/footer.php` (lines 28-30)
- `contact.php`

**Current Placeholder Contact Info:**
- Phone: +1 (800) 555-1234
- Address: 1234 Fitness Ave, Houston, TX 77001
- Email: info@peak-performance-crossfit.com

### Domain Configuration
Update the domain name in:
- `includes/header.php` (Open Graph meta tags)
- `robots.txt`
- `sitemap.xml`
- All policy pages

### Social Media Links
Update social media URLs in:
- `includes/header.php` (lines 76-79)
- `includes/footer.php` (lines 18-21)

## 🔧 Features Implemented

### ✅ PHP Architecture
- Modular structure with includes for header/footer
- Dynamic page titles and meta tags
- Clean URL structure

### ✅ Cookie Consent & Tracking
- GDPR-compliant cookie consent banner
- Swetrix analytics integration (privacy-focused)
- Cookie preference management
- Only loads tracking after user consent

### ✅ SEO Optimization
- Unique titles and meta descriptions for each page
- Open Graph meta tags for social sharing
- Clean semantic HTML structure
- Robots.txt and sitemap.xml included
- Optimized for search engines

### ✅ Content Updates
- Replaced lorem ipsum with CrossFit-focused content
- Professional business information
- Real service descriptions and program details
- Authentic fitness industry language

### ✅ Legal Compliance
- Comprehensive Terms of Use
- Privacy Policy with data handling procedures
- Cookie Policy with technical details
- Contact information for privacy inquiries

## 📱 Technical Details

### File Structure
```
html-fitmax/
├── includes/
│   ├── header.php          # Site header with navigation
│   └── footer.php          # Footer with tracking scripts
├── assets/
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── img/               # Images and graphics
├── *.php                  # Main website pages
├── robots.txt             # Search engine directives
├── sitemap.xml            # Site structure for SEO
└── domain-analysis.log    # Development notes and scoring
```

### Responsive Design
- Mobile-first approach
- Bootstrap grid system
- Touch-friendly navigation
- Optimized for all devices

### Performance
- Lazy loading for images
- Minified CSS/JS assets
- Optimized image formats
- Fast loading times

## 🍪 Cookie & Privacy Compliance

The website includes comprehensive privacy protection:

1. **Cookie Consent Banner**: Users must explicitly accept cookies
2. **Analytics Only After Consent**: Swetrix tracking initializes only after user approval
3. **Privacy Controls**: Users can manage cookie preferences anytime
4. **Transparent Policies**: Clear explanation of data usage

### Swetrix Integration
```javascript
// Tracking only starts after user consent
if (localStorage.getItem('cookie_consent') === 'accepted') {
    swetrix.init('jLHhggQUaKiv');
    swetrix.trackViews();
}
```

## 🎨 Branding

**Colors**: Orange/red accent colors consistent with fitness theme  
**Typography**: Bold, athletic-focused fonts  
**Imagery**: High-energy workout photos, professional trainer portraits  
**Tone**: Motivational, professional, community-focused

## 📞 Support

For questions about this implementation:
- Review the `domain-analysis.log` file for development decisions
- Check individual PHP files for inline documentation
- All placeholder content is marked for easy replacement

## 🔄 Maintenance

### Regular Updates Needed:
1. Replace placeholder contact information
2. Add real trainer photos and bios
3. Update class schedules and pricing
4. Add actual blog content
5. Configure real social media accounts

### Optional Enhancements:
- Online class booking system
- Member portal/login area
- Payment processing integration
- Email newsletter signup
- Live chat support

---

**Generated with**: Claude Code  
**Last Updated**: <?php echo date('F j, Y'); ?>