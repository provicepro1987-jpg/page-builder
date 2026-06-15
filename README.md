# Provice Page Builder

## Overview

Provice Page Builder is a powerful, drag-and-drop WordPress page builder with a modern React-based interface. Develop by **Adnan Ullah**.

Build stunning websites without writing a single line of code.

## Features

### Core Features
- ✅ **Drag & Drop Interface** - Intuitive drag-and-drop builder
- ✅ **Pre-built Templates** - Hero, Features, Pricing, Contact forms and more
- ✅ **Responsive Design** - Mobile-first responsive design controls
- ✅ **Live Preview** - See changes in real-time
- ✅ **Custom Widgets** - Heading, Paragraph, Button, Image, Video, Form, Slider, Accordion and more
- ✅ **Custom CSS/JS** - Add custom styling and scripts
- ✅ **Undo/Redo** - Full undo/redo history
- ✅ **WooCommerce Support** - Integrate with WooCommerce
- ✅ **REST API** - Full WordPress REST API support

### Available Widgets

**Basic Elements:**
- Heading
- Paragraph
- Button

**Media Elements:**
- Image
- Video

**Layout Elements:**
- Section
- Column
- Row

**Advanced Elements:**
- Contact Form
- Slider/Carousel
- Accordion

### Pre-built Templates

1. **Blank** - Start from scratch
2. **Hero Section** - Full-width hero with CTA
3. **Features** - Showcase your features
4. **Pricing** - Display pricing plans
5. **Contact** - Contact form page

## Installation

### Requirements
- WordPress 5.0+
- PHP 7.2+
- jQuery
- React 18+

### Steps

1. Download or clone the repository
2. Upload to `/wp-content/plugins/page-builder/`
3. Activate the plugin from WordPress admin
4. Go to Pages → Add New
5. Click on "Provice Page Builder" to start building

## Usage

### Creating a Page

1. Go to **Pages → Add New**
2. Click the **"Provice Page Builder"** button
3. Start dragging widgets from the left sidebar
4. Click on any element to edit its properties
5. Click **"Publish"** to save your page

### Using Templates

1. In the builder, click **"Templates"**
2. Select a template to use
3. Customize as needed

### Keyboard Shortcuts

- `Ctrl/Cmd + Z` - Undo
- `Ctrl/Cmd + Y` - Redo
- `Delete` - Delete selected element
- `Ctrl/Cmd + S` - Save

## File Structure

```
provice-page-builder/
├── provice-page-builder.php          # Main plugin file
├── includes/
│   ├── class-provice-page-builder.php # Main class
│   ├── class-rest-api.php             # REST API endpoints
│   ├── class-widgets.php              # Widget definitions
│   └── class-templates.php            # Template definitions
├── assets/
│   ├── js/
│   │   ├── builder.js                 # Builder interface
│   │   └── frontend.js                # Frontend functionality
│   └── css/
│       ├── builder.css                # Builder styles
│       └── frontend.css               # Frontend styles
└── README.md                          # This file
```

## Development

### Building from Source

Requirements:
- Node.js 14+
- npm or yarn

```bash
# Install dependencies
npm install

# Build for development
npm run dev

# Build for production
npm run build

# Watch for changes
npm run watch
```

## API Reference

### REST Endpoints

#### Get Page Data
```
GET /wp-json/provice-pb/v1/pages/{post_id}
```

#### Save Page Data
```
POST /wp-json/provice-pb/v1/pages/{post_id}
Body: {
  "elements": [...]
}
```

#### Get Templates
```
GET /wp-json/provice-pb/v1/templates
```

#### Get Widgets
```
GET /wp-json/provice-pb/v1/widgets
```

## Hooks

### Filters

```php
// Filter available widgets
apply_filters('provice_pb_widgets', $widgets);

// Filter available templates
apply_filters('provice_pb_templates', $templates);

// Filter page data before save
apply_filters('provice_pb_save_data', $data, $post_id);
```

### Actions

```php
// After page is saved
do_action('provice_pb_page_saved', $post_id, $data);

// Before builder loads
do_action('provice_pb_builder_load', $post_id);
```

## Extending

### Adding Custom Widgets

```php
add_filter('provice_pb_widgets', function($widgets) {
    $widgets[] = array(
        'id' => 'my_widget',
        'name' => 'My Custom Widget',
        'icon' => 'dashicons-star-filled',
        'category' => 'advanced',
    );
    return $widgets;
});
```

### Adding Custom Templates

```php
add_filter('provice_pb_templates', function($templates) {
    $templates[] = array(
        'id' => 'my_template',
        'name' => 'My Template',
        'content' => [...]
    );
    return $templates;
});
```

## Changelog

### Version 1.0.0 (Initial Release)
- Initial release
- Core drag-and-drop builder
- Pre-built widgets and templates
- Responsive design controls
- Live preview
- Undo/Redo functionality

## Support

For issues, questions, or suggestions:
- GitHub: [provicepro1987-jpg/page-builder](https://github.com/provicepro1987-jpg/page-builder)
- Email: [your-email@example.com]

## License

GPL-2.0+

This plugin is free software; you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 2 of the License, or (at your option) any later version.

## Author

**Adnan Ullah**
- GitHub: [@provicepro1987-jpg](https://github.com/provicepro1987-jpg)

---

Built with ❤️ by Adnan Ullah