# Holisam's Food Haven - PHP Website

A modern, responsive restaurant website for Holisam's Food Haven, refactored from React to pure PHP while maintaining the same beautiful design and functionality.

## Features

- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Modern UI**: Beautiful gradients, animations, and smooth transitions
- **Mobile Menu**: Collapsible navigation for mobile devices
- **Smooth Scrolling**: Enhanced navigation experience
- **Dynamic Content**: PHP-powered sections with easy content management
- **Image Fallbacks**: Graceful handling of missing images
- **Accessibility**: Keyboard navigation and screen reader support

## File Structure

```
holisam/
├── index.php                 # Main entry point
├── includes/
│   ├── data.php             # Website data and constants
│   ├── header.php           # Header with navigation
│   ├── hero-section.php     # Hero section with CTA
│   ├── about-section.php    # About us section
│   └── menu-section.php     # Menu categories section
├── styles/
│   └── main.css             # Custom CSS styles
├── js/
│   └── main.js              # JavaScript functionality
└── README.md                # This file
```

## Sections

### Header
- Top bar with contact information
- Main navigation with logo
- Mobile-responsive menu
- Call-to-action buttons

### Hero Section
- Full-screen background image
- Compelling headline and description
- Info cards with key details
- Call-to-action buttons

### About Section
- Restaurant story and mission
- Statistics and achievements
- Core values with icons
- Kitchen image with overlay

### Menu Section
- Three main categories (Local Dishes, Bakery, Drinks)
- Sample menu items with prices
- Beautiful card layout with hover effects
- Category-specific images

## Technologies Used

- **PHP**: Server-side logic and content management
- **HTML5**: Semantic markup
- **Tailwind CSS**: Utility-first CSS framework
- **JavaScript**: Interactive functionality
- **Lucide Icons**: Beautiful icon library

## Setup Instructions

1. **Server Requirements**:
   - PHP 7.4 or higher
   - Web server (Apache, Nginx, or built-in PHP server)

2. **Local Development**:
   ```bash
   # Using PHP's built-in server
   php -S localhost:8000
   
   # Or using MAMP/XAMPP
   # Place files in htdocs directory and access via localhost
   ```

3. **Production Deployment**:
   - Upload all files to your web server
   - Ensure PHP is enabled
   - Configure your web server to serve `index.php` as the default file

## Customization

### Adding New Content
- Edit `includes/data.php` to modify contact info, menu items, etc.
- Update section files in `includes/` directory
- Modify styles in `styles/main.css`

### Styling
- CSS variables are defined in `styles/main.css`
- Color scheme can be customized by modifying CSS variables
- Tailwind classes are used throughout for responsive design

### Functionality
- JavaScript functionality is in `js/main.js`
- Mobile menu, smooth scrolling, and animations are handled here
- Add new interactive features by extending this file

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Features

- Optimized images with fallbacks
- Lazy loading for better performance
- Smooth animations and transitions
- Responsive images
- Efficient CSS with Tailwind

## Contact Information

**Holisam's Food Haven**
- Phone: +234 902 817 8372, +234 903 783 6194
- Email: holisamempire@gmail.com
- Address: Gumel Junction, Kachia, Kaduna State, Nigeria

## License

This project is for Holisam's Food Haven restaurant. All rights reserved.
