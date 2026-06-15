# Demo Site Setup Guide

## 🌐 Building a Complete Demo Site

### Overview

This guide will walk you through creating a complete demo site showcasing all features of Provice Page Builder.

### Demo Site Structure

```
- Home Page (Hero + Features)
- Services Page (Service Cards)
- Pricing Page (Pricing Table)
- Portfolio Page (Gallery)
- Team Page (Team Members)
- Blog Page (Blog Grid)
- Contact Page (Contact Form)
- FAQs Page (Accordion)
- Testimonials Page (Testimonials)
```

---

## Step 1: Home Page - Complete Walkthrough

### Section 1: Hero Section

**Elements:**
- Hero background image
- Main heading: "Welcome to Provice Page Builder"
- Subheading
- Two CTA buttons ("Get Started" and "Learn More")

**Steps:**
1. Create new page: "Home"
2. Open builder
3. Add Section widget
4. Set background color to #0f172a
5. Add padding: 100px top/bottom
6. Add Heading: "Welcome to Provice Page Builder"
   - Size: 56px
   - Color: #ffffff
   - Alignment: center
7. Add Paragraph: "Build beautiful websites without coding"
   - Size: 20px
   - Color: #cbd5e1
   - Alignment: center
8. Add two buttons in a row:
   - Button 1: "Get Started" (blue background)
   - Button 2: "Learn More" (transparent background)
9. Save

### Section 2: Features Section

**Elements:**
- Heading
- 3-column feature cards with icons

**Steps:**
1. Add new Section
2. Set background: #ffffff
3. Add Heading: "Why Choose Us?"
4. Add 3-column layout
5. In each column, add Icon Box:
   - Column 1: Drag & Drop icon, "Easy to Use"
   - Column 2: Responsive icon, "Responsive Design"
   - Column 3: Fast icon, "Lightning Fast"
6. Add descriptions
7. Style with consistent spacing

### Section 3: CTA Section

**Elements:**
- Call-to-Action widget
- Main message
- Button

**Steps:**
1. Add CTA widget
2. Heading: "Ready to Start Building?"
3. Description: "Join thousands of happy users"
4. Button: "Start Free Trial"
5. Set background gradient

---

## Step 2: Services Page

### Page Structure

```
- Header
- Service 1: Web Design
- Service 2: E-commerce
- Service 3: Consulting
- Service 4: Support
- Call to Action
```

### Implementation

**Header Section:**
```
- Heading: "Our Services"
- Subheading: "Comprehensive solutions for all your needs"
- Background: gradient
```

**Service Cards:**
```
For each service:
- Icon
- Title
- Description (3-4 lines)
- Link: "Learn More"
- Styling: Card style with hover effect
```

**Layout:**
- 2-column grid
- Responsive to 1-column on mobile
- Spacing: 30px between cards

---

## Step 3: Pricing Page

### Page Structure

```
- Header
- Pricing Table (3 plans)
- Feature Comparison
- FAQ
- CTA
```

### Pricing Plans

**Plan 1: Starter**
- Price: $29/month
- Features: 5 pages, basic support
- Button: "Get Started"

**Plan 2: Professional** (Highlighted)
- Price: $79/month
- Features: 50 pages, priority support
- Button: "Get Started"

**Plan 3: Enterprise**
- Price: Custom
- Features: Unlimited, dedicated support
- Button: "Contact Us"

### Implementation

1. Add Pricing Table widget
2. Configure 3 plans
3. Add features for each
4. Set recommended plan (Professional)
5. Add comparison table below
6. Add FAQ section

---

## Step 4: Portfolio Page

### Page Structure

```
- Header
- Gallery (6-9 images)
- Testimonials
- CTA
```

### Gallery Setup

1. Add Gallery widget
2. Upload 9 images (3x3 grid)
3. Enable lightbox
4. Add hover zoom effect
5. Add spacing: 15px

### Sample Portfolio Items

```
1. E-commerce Site
2. SaaS Landing Page
3. Corporate Website
4. Agency Portfolio
5. Blog Site
6. Restaurant Website
7. Fitness App
8. Consulting Firm
9. Creative Agency
```

---

## Step 5: Team Page

### Page Structure

```
- Header: "Meet Our Team"
- Team Members (4-6)
- Team Description
- CTA
```

### Team Members

**For each member:**
- Image (circular)
- Name
- Position
- Short bio
- Social links (optional)

### Layout

- 3-column grid on desktop
- 2-column grid on tablet
- 1-column on mobile
- Hover effect: Lift + shadow

### Sample Team

```
1. John Doe - CEO & Founder
2. Jane Smith - Head of Design
3. Mike Johnson - Lead Developer
4. Sarah Williams - Product Manager
5. Tom Brown - Support Lead
6. Emma Davis - Marketing Manager
```

---

## Step 6: Blog Page

### Page Structure

```
- Header: "Latest News"
- Blog Grid (9 posts)
- Pagination
```

### Blog Post Card

```
- Featured image
- Title
- Excerpt (2-3 lines)
- Author
- Date
- "Read More" link
- Category badge
```

### Layout

- 3-column grid
- Responsive to 2-column on tablet
- Responsive to 1-column on mobile

---

## Step 7: Contact Page

### Page Structure

```
- Header: "Get In Touch"
- Contact Form (left)
- Contact Info (right)
- Map (optional)
- FAQ Section
```

### Contact Form

**Fields:**
- Name (required)
- Email (required)
- Phone (optional)
- Subject (required)
- Message (required)

**Configuration:**
- Submit button: "Send Message"
- Success message
- Email notification

### Contact Info

```
Address: 123 Main Street, City
Email: info@example.com
Phone: (555) 123-4567
Hours: Mon-Fri 9AM-6PM
```

---

## Step 8: FAQs Page

### Page Structure

```
- Header: "Frequently Asked Questions"
- FAQ Accordion (10-15 items)
- CTA
```

### Sample FAQs

```
1. What is Provice Page Builder?
   Answer: A WordPress page builder for creating websites without coding.

2. Do I need coding knowledge?
   Answer: No, it's designed for everyone.

3. Can I use custom CSS?
   Answer: Yes, custom CSS is supported.

4. Is it responsive?
   Answer: Yes, fully responsive on all devices.

5. What about SEO?
   Answer: Built with SEO best practices.

6. Can I export my site?
   Answer: Yes, export as JSON or backup.

7. Is there support?
   Answer: Yes, comprehensive documentation and support.

8. Can I create custom widgets?
   Answer: Yes, with developer guide.

9. What about performance?
   Answer: Optimized for speed and performance.

10. Is there a free version?
    Answer: Yes, start free.
```

---

## Step 9: Testimonials Page

### Page Structure

```
- Header: "What Users Say"
- Testimonials Grid (6-9)
- Stats Section
- CTA
```

### Testimonial Card

```
- Quote
- Author name
- Author role/company
- Author photo (circular)
- Star rating (5 stars)
```

### Stats Section

```
- 10,000+ Users
- 50,000+ Pages Built
- 99% Satisfaction
- 24/7 Support
```

---

## Demo Site Content Management

### Database Setup

```sql
-- Create demo pages
INSERT INTO wp_posts (post_type, post_title, post_status)
VALUES 
    ('page', 'Home', 'publish'),
    ('page', 'Services', 'publish'),
    ('page', 'Pricing', 'publish'),
    ('page', 'Portfolio', 'publish'),
    ('page', 'Team', 'publish'),
    ('page', 'Blog', 'publish'),
    ('page', 'Contact', 'publish'),
    ('page', 'FAQs', 'publish'),
    ('page', 'Testimonials', 'publish');
```

### Content Structure

```
/demo-site/
├── pages/
│   ├── home.json
│   ├── services.json
│   ├── pricing.json
│   ├── portfolio.json
│   ├── team.json
│   ├── blog.json
│   ├── contact.json
│   ├── faqs.json
│   └── testimonials.json
├── assets/
│   ├── images/
│   ├── portfolio/
│   └── team/
└── data.sql
```

---

## Demo Site Navigation

### Menu Structure

```
Main Menu:
├── Home
├── Services
├── Pricing
├── Portfolio
├── Team
├── Blog
├── Testimonials
├── Contact
└── FAQs
```

### Footer Links

```
Footer:
├── About
├── Contact
├── Privacy Policy
├── Terms of Service
├── Sitemap
└── Social Links
```

---

## Installation Instructions

### For Users

1. **Create WordPress Site**
   ```bash
   wp core download
   wp config create --dbname=demo --dbuser=root
   wp db create
   wp core install --url=http://demo.local --title="Provice Demo" \
     --admin_user=admin --admin_password=password \
     --admin_email=admin@example.com
   ```

2. **Install Plugin**
   ```bash
   wp plugin install provice-page-builder
   wp plugin activate provice-page-builder
   ```

3. **Load Demo Content**
   ```bash
   wp db import demo-site/data.sql
   ```

4. **Access Site**
   - Frontend: http://demo.local
   - Admin: http://demo.local/wp-admin

---

## Demo Site Features Showcase

### Features Highlighted on Each Page

**Home:**
- Hero section
- Feature cards
- CTA buttons
- Responsive layout

**Services:**
- Icon boxes
- Service cards
- Hover effects
- Grid layout

**Pricing:**
- Pricing table
- Plan comparison
- Feature highlighting
- CTA buttons

**Portfolio:**
- Gallery
- Lightbox
- Hover effects
- Image optimization

**Team:**
- Team member cards
- Avatar images
- Social links
- Hover animations

**Blog:**
- Blog grid
- Post excerpts
- Categories
- Pagination

**Contact:**
- Contact form
- Form validation
- Submission handling
- Map integration

**FAQs:**
- Accordion
- Expandable items
- Search functionality
- Category filtering

**Testimonials:**
- Testimonial cards
- Star ratings
- Author info
- Slider

---

## Performance Optimization

### Image Optimization

```bash
# Compress images
for img in *.jpg; do
  convert "$img" -quality 80 "optimized_$img"
done

# Convert to WebP
for img in *.jpg; do
  cwebp "$img" -o "${img%.jpg}.webp"
done
```

### Caching Setup

```php
// Enable caching
define('WP_CACHE', true);

// Use transients
set_transient('demo_pages', $pages, 3600);
```

### CDN Integration

```
1. Upload images to Cloudflare
2. Update URLs
3. Enable image optimization
4. Enable caching
```

---

## Demo Site Analytics

### Tracking Setup

1. **Google Analytics**
   - Create account
   - Add tracking code
   - Set up goals
   - Monitor traffic

2. **Heatmaps**
   - Install Hotjar
   - Track user behavior
   - Identify issues
   - Optimize UX

### Success Metrics

- Page load time: < 3 seconds
- Mobile score: > 90
- Desktop score: > 95
- Bounce rate: < 50%
- Conversion rate: > 2%

---

## Demo Site Maintenance

### Regular Updates

```bash
# Weekly
- Backup database
- Check for errors
- Monitor performance

# Monthly
- Update WordPress
- Update plugins
- Review analytics
- Refresh content
```

### Content Management

1. **Update regularly**
   - Fresh blog posts
   - New portfolio items
   - Updated testimonials

2. **Monitor performance**
   - Page load times
   - Error logs
   - User feedback

3. **Security**
   - Keep plugins updated
   - Regular backups
   - Security scanning

---

**Demo site is ready! Start building amazing pages! 🚀**
