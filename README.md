# Port City Pixel Base Theme

A modern, minimal WordPress block theme foundation designed for Port City Pixel client projects. Built to work seamlessly with Tailwind CSS and Draft Layout's converter tool.

## Overview

This theme serves as a blank canvas for creating custom WordPress sites using the Draft Layout workflow. It includes pre-configured Tailwind design tokens via theme.json and provides a clean foundation for full-site editing.

## Features

- **Full Site Editing (FSE)**: Modern block-based theme with complete FSE support
- **Tailwind Integration**: Pre-configured with Tailwind design tokens in theme.json
- **Draft Layout Ready**: Optimized workflow for converting Tailwind HTML to WordPress patterns
- **Minimal & Clean**: Completely unstyled to serve as a blank canvas
- **Modern WordPress**: Built for WordPress 6.4+ with PHP 8.0+ support

## Requirements

- WordPress 6.4 or higher
- PHP 8.0 or higher
- Draft Layout account (for converting Tailwind HTML)

## Installation

1. Download or clone this theme into your WordPress themes directory:
   ```
   wp-content/themes/portcitypixel/
   ```

2. Activate the theme in WordPress Admin:
   - Go to Appearance > Themes
   - Find "Port City Pixel Base"
   - Click "Activate"

## Using with Draft Layout

Draft Layout is a tool that converts Tailwind HTML into WordPress block patterns. This theme is specifically designed to work with that workflow.

### Workflow

1. **Design in Tailwind**
   - Create your HTML templates using Tailwind CSS classes
   - Save your Tailwind source files in `src/patterns/`
   - Example: `src/patterns/hero-section.html`

2. **Convert with Draft Layout**
   - Visit [Draft Layout](https://draftlayout.com)
   - Use the dl-block converter tool to convert your Tailwind HTML
   - The converter will transform Tailwind classes into WordPress block markup

3. **Save Patterns**
   - Save the converted block patterns to the `patterns/` directory
   - Name them descriptively (e.g., `hero-section.php`)
   - Patterns are automatically registered by WordPress

4. **Use in Site Editor**
   - Go to Appearance > Editor in WordPress
   - Your custom patterns will appear in the pattern inserter
   - Drag and drop them into your templates

### Pattern File Structure

Create pattern files in the `patterns/` directory with this format:

```php
<?php
/**
 * Title: Hero Section
 * Slug: portcitypixel/hero-section
 * Categories: portcitypixel
 * Description: A hero section with heading and CTA
 */
?>
<!-- wp:group {...} -->
<!-- Your converted block markup here -->
<!-- /wp:group -->
```

### Theme.json

The included `theme.json` file contains all default Tailwind design tokens:

- **Colors**: Complete Tailwind color palette (red, blue, green, etc.) with all shades
- **Spacing**: Tailwind spacing scale (0, 1, 2, 3, 4, 5, 6, 8, 10, 12... 96)
- **Typography**: Font sizes and families
- **Layout**: Content width (645px) and wide width (1340px)

These tokens are automatically available in the WordPress block editor.

## Directory Structure

```
portcitypixel/
├── theme.json              # Tailwind design tokens
├── style.css               # Theme header and minimal styles
├── functions.php           # Theme setup and registration
├── README.md              # This file
├── .gitignore             # Git ignore rules
├── templates/             # Block templates
│   ├── index.html         # Default template
│   ├── single.html        # Single post template
│   ├── page.html          # Page template
│   └── home.html          # Blog home template
├── parts/                 # Template parts
│   ├── header.html        # Site header
│   └── footer.html        # Site footer
├── src/
│   └── patterns/          # Source Tailwind HTML (before conversion)
└── patterns/              # Converted WordPress patterns (after conversion)
```

## Customization

### Adding New Templates

Create new template files in the `templates/` directory. Use WordPress block markup:

```html
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
    <!-- Your content here -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
```

### Modifying Template Parts

Edit the files in `parts/` to customize your header and footer:

- `parts/header.html` - Site header with navigation
- `parts/footer.html` - Site footer with copyright

### Adding Custom Functions

Add WordPress hooks and filters to `functions.php` as needed for your project.

## Best Practices

1. **Keep Source Files**: Always save your original Tailwind HTML in `src/patterns/` before converting
2. **Version Control**: Commit both source and converted files to track changes
3. **Descriptive Names**: Use clear, descriptive names for patterns and templates
4. **Test Responsively**: Ensure your Tailwind designs work across all screen sizes
5. **Pattern Categories**: Organize patterns using the 'portcitypixel' category for easy discovery

## Development Workflow

1. Design your component in HTML with Tailwind classes
2. Save to `src/patterns/your-component.html`
3. Convert using Draft Layout's dl-block tool
4. Save converted pattern to `patterns/your-component.php`
5. Use pattern in WordPress Site Editor
6. Iterate and refine as needed

## Support

For issues or questions about:

- **This theme**: Contact Port City Pixel
- **Draft Layout**: Visit [draftlayout.com](https://draftlayout.com)
- **WordPress**: See [WordPress documentation](https://wordpress.org/support/)

## License

This theme is licensed under the GNU General Public License v2 or later.

## Credits

- **Developer**: Port City Pixel
- **Tailwind Tokens**: Draft Layout
- **WordPress**: Automattic and the WordPress community

---

**Version**: 1.0.0
**Last Updated**: 2025
