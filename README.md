# Zoo Media AI Website

A modern, conversion-focused website for Zoo Media AI — an AI-powered marketing and media production agency.

## Features

- **Dark Theme Design** - Modern gradient aesthetic with animated orbs
- **Responsive Layout** - Works perfectly on desktop, tablet, and mobile
- **Conversion Optimized** - Clear CTAs, social proof, and pricing tiers
- **Performance Focused** - Minimal dependencies, optimized assets
- **WordPress Ready** - Full theme files included

## Tech Stack

- HTML5 / CSS3 / JavaScript (Vanilla)
- WordPress Theme (PHP)
- Google Fonts (Inter)
- No frameworks - pure performance

## Project Structure

```
zoo-media-website/
├── index.html              # Static HTML version
├── css/
│   └── styles.css          # Main stylesheet
├── js/
│   └── main.js             # Interactive functionality
├── wordpress/              # WordPress theme files
│   ├── style.css           # Theme stylesheet
│   ├── functions.php       # Theme functions
│   ├── header.php          # Header template
│   ├── footer.php          # Footer template
│   └── page-home.php       # Home page template
└── README.md
```

## Quick Start

### Static Version
1. Open `index.html` in your browser
2. Or deploy to any static host (Vercel, Netlify, etc.)

### WordPress Version
1. Copy `wordpress/` folder contents to `/wp-content/themes/zoomediai/`
2. Activate theme in WordPress admin
3. Create a new page and select "Home Page" template
4. Set as front page in Settings > Reading

## Deployment

### Vercel (Static)
```bash
npm i -g vercel
vercel --prod
```

### GitHub Pages
1. Push to GitHub repository
2. Enable GitHub Pages in repository settings
3. Select main branch as source

## Customization

### Colors
Edit CSS variables in `:root`:
```css
--primary: #6366f1;      /* Main brand color */
--secondary: #ec4899;    /* Accent color */
--accent: #06b6d4;       /* Highlight color */
```

### Content
- Update text in `index.html` or `wordpress/page-home.php`
- Modify pricing in the pricing section
- Add/remove services as needed

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## License

Proprietary - Zoo Media AI
