# Installation Guide

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher (or MariaDB equivalent)

## Installation Methods

### Method 1: WordPress Admin Dashboard (Recommended)

1. Download the plugin zip file
2. Log in to your WordPress admin dashboard
3. Navigate to **Plugins > Add New**
4. Click **Upload Plugin**
5. Choose the downloaded zip file
6. Click **Install Now**
7. After installation, click **Activate Plugin**

### Method 2: FTP Upload

1. Download and extract the plugin zip file
2. Upload the `category-grid-builder` folder to `/wp-content/plugins/`
3. Log in to your WordPress admin dashboard
4. Navigate to **Plugins > Installed Plugins**
5. Find "Category Grid Builder" and click **Activate**

### Method 3: WP-CLI

```bash
wp plugin install category-grid-builder.zip --activate
```

## Getting Started

### Step 1: Create Your First Grid

1. In your WordPress admin, go to **Category Grids**
2. Click **Add New**
3. Give your grid a descriptive title
4. Configure your settings using the tabbed interface:
   - **Query Build**: Select post type, taxonomy, and terms
   - **Layout Settings**: Set columns for different screen sizes
   - **Settings**: Configure advanced options
   - **Field Selection**: Choose which fields to display
   - **Style**: Customize colors and appearance

### Step 2: Configure Query Settings

- **Post Type**: Choose which type of content to display (posts, pages, custom post types)
- **Taxonomy**: Select the taxonomy to filter by (categories, tags, custom taxonomies)
- **Terms**: Choose specific terms to include (leave empty to show all)
- **Posts per page**: Set how many items to display
- **Order**: Configure sorting options

### Step 3: Select Fields to Display

Choose which elements to show in your grid:
- **Featured Image**: Post thumbnails
- **Title**: Post titles with links
- **Position**: Custom meta fields (HTML allowed)
- **Socials**: Social media icons
- **Excerpt**: Post excerpts
- **Date**: Publication dates

### Step 4: Customize Layout

- Set different column numbers for desktop, tablet, and mobile
- Choose image size and aspect ratio
- Configure link targets (same tab or new tab)

### Step 5: Style Your Grid

Customize the appearance:
- Panel background color
- Title color
- Meta text color
- Accent color
- Gap between cards
- Border radius
- Shadow effects

### Step 6: Use the Shortcode

1. Save your grid configuration
2. Copy the generated shortcode from the sidebar
3. Paste it into any page, post, or widget where you want the grid to appear

Example shortcode: `[category_grid id="123"]`

## Custom Fields Integration

The plugin automatically detects custom fields from your content. Popular plugins supported:

- Advanced Custom Fields (ACF)
- Custom Fields Suite
- Meta Box
- Pods
- Toolset Types

### Adding Custom Fields

1. In the **Field Selection** tab, you'll see detected meta keys
2. Click on any detected key to add it to your custom keys list
3. Or manually enter comma-separated field names
4. For social media fields, add them to the social keys list

## Troubleshooting

### Grid Not Displaying

1. Check that the grid post is published
2. Verify the shortcode ID matches your grid
3. Ensure your query settings return results
4. Check for theme conflicts by switching to a default theme

### Custom Fields Not Showing

1. Verify the meta key names are correct
2. Check that the posts have data in those fields
3. Ensure the fields are not private (don't start with underscore)

### Styling Issues

1. Check for theme CSS conflicts
2. Use browser developer tools to inspect elements
3. Try adjusting the CSS custom properties
4. Clear any caching plugins

## Performance Tips

1. Limit the number of posts per page for better performance
2. Use specific taxonomy terms rather than showing all posts
3. Choose appropriate image sizes
4. Enable caching plugins for better frontend performance

## Support

For support and feature requests, please contact the plugin developer or check the plugin documentation.

## Uninstallation

The plugin includes a clean uninstall process:

1. Deactivate the plugin from **Plugins > Installed Plugins**
2. Delete the plugin files
3. All plugin data will be automatically removed from the database
