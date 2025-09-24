# Changelog

All notable changes to the Category Grid Builder plugin will be documented in this file.

## [1.3.26] - 2025-01-21

### 🎯 **CENTERING & 5-COLUMN SUPPORT**
- **Perfect Centering**: Fixed all elements in cards to be properly centered
- **5 Posts Per Row**: Added support for 5 columns per row (was limited to 4)
- **Button Alignment**: Orange "Schedule Appointment" button now perfectly centered
- **Flexible Layout**: Increased max columns to 8 for desktop, 5 for tablet, 3 for mobile

### 🔧 **Layout Improvements**
- **Flexbox Centering**: Used `display: flex` with `align-items: center` for perfect alignment
- **Button Positioning**: All buttons now use `margin: 0 auto` for center alignment
- **Text Alignment**: All text elements properly centered with `text-align: center`
- **Gap Management**: Consistent 0.75rem spacing between elements

### ✅ **Fixed Issues**
- **Orange Button**: Now perfectly centered in each card
- **5 Columns**: Can now select 5 posts per row in admin settings
- **All Elements**: Title, position text, buttons, and social icons all centered
- **Responsive**: Works perfectly across all device sizes

### 🎨 **Enhanced Defaults**
- **Default Columns**: Changed from 4 to 5 columns for new installations
- **Max Limits**: Desktop (8), Tablet (5), Mobile (3) columns supported
- **Better UX**: More flexible layout options for different content needs

## [1.3.25] - 2025-01-21

### 🔧 **TARGETED CSS FIX**
- **Specific Targeting**: Changed from `.zl-position a` to `.fusion-social-networks-wrapper a`
- **No Side Effects**: Only affects social media icons, not other content
- **Preserved Layout**: All other buttons and links remain unchanged
- **Safe Styling**: Targeted CSS prevents breaking other elements

### 🎯 **Precise Scope**
- **Target**: `.fusion-social-networks-wrapper a` (only social icons)
- **Background**: #2c5282 dark blue with proper application
- **Size**: 28x28px containers with 16x16px SVGs
- **Gap**: 28px spacing between icons
- **Alignment**: Perfect centering without affecting other content

### ✅ **Fixed Issues**
- **Reverted**: Removed overly broad `.zl-position a` targeting
- **Preserved**: All other buttons and content styling intact
- **Focused**: Only social media icons are styled
- **Safe**: No unintended side effects on other elements

## [1.3.24] - 2025-01-21

### 🔧 **CSS TARGETING FIX**
- **Proper CSS Targeting**: Changed from `.social-icon` to `.zl-position a`
- **Important Declarations**: Added `!important` to override theme styles
- **Removed Inline Styles**: Cleaned up HTML to prevent conflicts
- **Better Alignment**: Fixed icon centering with absolute positioning

### 🎯 **Specific Fixes**
- **Target**: `.zl-position a` for proper CSS specificity
- **Background**: #2c5282 dark blue with `!important`
- **Size**: 28x28px with `!important` declarations
- **Gap**: 28px spacing using flexbox gap
- **Centering**: Absolute positioning for perfect SVG alignment

### 🎨 **Visual Improvements**
- **Dark Blue Background**: Now properly applied to all icons
- **Perfect Alignment**: SVGs centered using transform translate
- **Clean HTML**: Removed conflicting inline styles
- **Consistent Spacing**: 28px gap between all icons

## [1.3.23] - 2025-01-21

### 🎯 **EXACT DESIGN SPECIFICATIONS**
- **28px Icon Size**: Icons are now exactly 28x28px
- **Dark Blue Background**: Changed to #2c5282 (dark blue)
- **28px Gap**: Perfect spacing between icons using CSS gap
- **16px SVG**: SVG icons sized to 16x16px inside containers
- **6px Border Radius**: Slightly rounded corners

### 🔧 **Precise Adjustments**
- **Container**: `gap: 28px` for exact spacing
- **Background**: Dark blue (#2c5282) instead of teal
- **Size**: 28x28px containers with 16x16px SVGs
- **Spacing**: Removed margins, using flexbox gap
- **Corners**: 6px border-radius for subtle rounding

### 🎨 **Visual Result**
- **Perfect Alignment**: Icons spaced exactly 28px apart
- **Professional Look**: Dark blue background with white icons
- **Consistent Sizing**: All icons exactly 28px square
- **Clean Layout**: Flexbox ensures perfect alignment

## [1.3.22] - 2025-01-21

### 🎨 **PROFESSIONAL SVG ICONS**
- **High-Quality SVGs**: Added professional SVG icons for all social platforms
- **Perfect Design Match**: Styled to match your teal rounded square design
- **Inline SVGs**: No external dependencies, always loads perfectly
- **Flexbox Layout**: Container uses `display: flex` for proper alignment

### 🔧 **Icon Assets Added**
- **Facebook**: Professional Facebook 'f' logo SVG
- **Instagram**: Camera/Instagram logo SVG
- **Twitter**: Bird logo SVG
- **LinkedIn**: 'in' logo SVG
- **YouTube**: Play button logo SVG
- **TikTok**: Musical note logo SVG

### 🎯 **Design Features**
- **Teal Color**: #4A90A4 background matching your design
- **32x32px Size**: Perfect size for readability
- **8px Border Radius**: Rounded corners like your design
- **Hover Effects**: Subtle lift and shadow on hover
- **White Icons**: Clean white SVG icons on teal background
- **Flex Layout**: Icons align properly in a row

### 📁 **File Structure**
- **SVG Assets**: Added `/assets/icons/` folder with all social SVGs
- **Inline Rendering**: SVGs embedded directly in HTML for reliability
- **No Dependencies**: Works without external icon fonts or libraries

## [1.3.21] - 2025-01-21

### 🎨 **VISUAL ICONS FIX**
- **Icon Display Fixed**: Replaced font-dependent icons with Unicode symbols
- **Platform Colors**: Each social platform has its authentic brand color
- **Reliable Display**: No longer depends on external icon fonts
- **Better Fallback**: Generic link icon for unknown platforms

### 🔧 **Icon Improvements**
- **Facebook**: Blue 'f' symbol (#1877F2)
- **Instagram**: Camera emoji (#E4405F)
- **Twitter**: Bird emoji (#1DA1F2)
- **LinkedIn**: 'in' text (#0A66C2)
- **YouTube**: Play button (#FF0000)
- **Universal**: Link emoji for other platforms

### 🎯 **Visual Enhancements**
- **Hover Effects**: Icons lift slightly on hover
- **Proper Sizing**: 24x24px icons with centered content
- **Brand Colors**: Authentic social media brand colors
- **Smooth Transitions**: CSS transitions for better UX

## [1.3.20] - 2025-01-21

### 🚀 **AUTOMATIC SOCIAL MEDIA INTEGRATION**
- **Fixed Core Issue**: Social media icons now process automatically with position field
- **No Configuration Needed**: Icons appear automatically when social data exists
- **Fusion Integration**: Uses theme's native social icon system
- **Enhanced Debug**: Comprehensive debug information for troubleshooting

### 🔧 **Technical Improvements**
- **Automatic Processing**: Social icons added to position content automatically
- **New Method**: Created `get_social_icons()` method for cleaner code
- **Removed Duplication**: Eliminated redundant social processing code
- **Better Integration**: Icons appear inline with position content

### 🎯 **How It Works Now**
- **Automatic**: Social icons appear automatically when position field is displayed
- **No Setup**: No need to add 'socials' to fields array
- **Format Support**: Handles both `platform=URL` and `platform=[URL]` formats
- **Debug Ready**: Comprehensive debug output for troubleshooting

## [1.3.19] - 2025-01-21

### 🔍 **ENHANCED DEBUG VERSION**
- **Visible Debug**: Added comprehensive debug comments to HTML source
- **Plugin Detection**: Easy to verify if plugin is running
- **Social Media Debug**: Detailed information about social field parsing
- **Troubleshooting**: Better error messages and field content display

### 🛠️ **Debug Features**
- **Plugin Version**: Shows current version in HTML comments
- **Post ID**: Displays which post is being processed
- **Field Content**: Shows raw content of social fields
- **Processing Status**: Indicates success/failure of icon generation

## [1.3.18] - 2025-01-21

### 🎯 **FUSION THEME INTEGRATION FIX**
- **Theme Compatibility**: Now uses Fusion theme's social network icon system
- **Bracket Support**: Added support for URLs with square brackets `[URL]` format
- **Perfect Styling**: Icons now match the header social icons exactly
- **Enhanced Debug**: Better debug information for troubleshooting

### 🔧 **Technical Improvements**
- **Fusion Classes**: Uses `fusion-social-network-icon` and `awb-icon-*` classes
- **Consistent Styling**: Matches header social icons (color, size, background)
- **URL Parsing**: Handles both `platform=URL` and `platform=[URL]` formats
- **Better Integration**: Uses `fusion-social-networks-wrapper` container

### 🎨 **Visual Improvements**
- **Consistent Design**: Social icons now match site header perfectly
- **Proper Spacing**: Added appropriate margins and styling
- **Tooltip Support**: Includes Fusion's tooltip functionality
- **Accessibility**: Proper aria-labels and screen reader support

## [1.3.17] - 2025-01-21

### 🎯 **SOCIAL MEDIA ICONS FIX**
- **Enhanced Social Logic**: Completely rebuilt social media detection and display
- **Format Support**: Perfect support for `facebook=[URL]` and `instagram=[URL]` format
- **Debug Information**: Added comprehensive debug comments for troubleshooting
- **More Platforms**: Added support for Twitter, LinkedIn, YouTube, and TikTok

### 🔧 **Technical Improvements**
- **Simplified Logic**: Streamlined social media parsing for better reliability
- **Better Detection**: Improved platform detection from both field names and URLs
- **Fallback Support**: Maintains compatibility with individual social fields
- **Enhanced SVG Icons**: Added professional icons for 6 social platforms

### 📱 **Supported Social Platforms**
- **Facebook**: `facebook=[URL]` or field containing "facebook"
- **Instagram**: `instagram=[URL]` or field containing "instagram"
- **Twitter/X**: `twitter=[URL]` or field containing "twitter"
- **LinkedIn**: `linkedin=[URL]` or field containing "linkedin"
- **YouTube**: `youtube=[URL]` or field containing "youtube"
- **TikTok**: `tiktok=[URL]` or field containing "tiktok"

### 🎨 **Usage Format**
```
facebook=https://facebook.com/yourpage
instagram=https://instagram.com/yourhandle
twitter=https://twitter.com/yourhandle
```

## [1.3.16] - 2025-01-21

### 🚨 **CRITICAL RESPONSIVE FIX**
- **Responsive Breakpoints**: Fixed responsive grid not working due to inline CSS override
- **Mobile Layout**: Grid now properly switches to 1 column on mobile (≤600px)
- **Tablet Layout**: Grid now properly switches to configured tablet columns (≤900px)
- **CSS Specificity**: Added `!important` rules to override inline styles
- **Double Specificity**: Added `.zl-grid.zl-grid` selectors for higher CSS specificity

### 🔧 **Technical Fixes**
- **Inline CSS Override**: Added responsive media queries to inline CSS
- **External CSS**: Strengthened responsive rules in main CSS file
- **Settings Integration**: Grid now properly respects admin panel responsive settings
- **Cross-Device Testing**: Responsive behavior now works consistently

### 📱 **Expected Responsive Behavior**
- **Desktop**: 5 columns (as configured)
- **Tablet (≤900px)**: 2 columns (as configured)
- **Mobile (≤600px)**: 1 column (as configured)

## [1.3.15] - 2025-01-21

### 🎨 **Button Color Customization**
- **Yellow Button**: `booking bk-large` now displays with yellow background (#F4D03F) and blue text (#1c6893)
- **Red/Coral Button**: `booking bk-large2` now displays with red background (#E74C3C) and white text
- **Design Match**: Colors now match the provided design mockup exactly
- **Hover Effects**: Enhanced hover states with subtle color changes and elevation

### 🔧 **Button Styling**
- **CSS Classes**: Added specific styling for `.booking.bk-large` and `.booking.bk-large2`
- **Inline CSS**: Updated inline styles to ensure buttons display correctly even if external CSS fails
- **Sample Data**: Updated sample posts to include both button types for testing
- **Box Shadows**: Added subtle shadows with button-specific colors for depth

### 🎯 **Visual Result**
- **Schedule Appointment**: Yellow button with blue text
- **New Patient**: Red/coral button with white text
- **Proper Contrast**: Text colors chosen for optimal readability
- **Professional Look**: Matches healthcare industry design standards

## [1.3.14] - 2025-01-21

### 🚨 **CRITICAL LAYOUT FIX**
- **Inline Text Issue**: Fixed position text appearing inline with buttons
- **Flexbox Layout**: Implemented flexbox with column direction for proper stacking
- **HTML Structure**: Added wrapper divs with specific classes for better control
- **Force Block Display**: All position elements now display as block with `!important` rules

### 🔧 **Technical Changes**
- **PHP**: Added `position-text-content` and `position-html-content` wrapper classes
- **CSS**: Implemented flexbox layout with `flex-direction: column`
- **CSS**: Added `!important` rules to override any conflicting styles
- **CSS**: Proper gap spacing between elements

### 🎯 **Expected Result**
```
Dr. Sherdane Harper
Chiropractor
[Button on separate line]
```

## [1.3.13] - 2025-01-21

### 🎨 Layout Fix
- **Position Text Layout**: Fixed title appearing inline with buttons
- **Block Display**: Added CSS to ensure position text and buttons display on separate lines
- **Button Styling**: Buttons now display as block elements with proper spacing
- **Text Separation**: Position text (like "Chiropractor") now appears on its own line above buttons

### 🔧 CSS Improvements
- Added `display: block` for position elements
- Improved button margins and centering
- Enhanced text flow with proper line breaks
- Better visual separation between text and interactive elements

## [1.3.12] - 2025-01-21

### 🔧 Critical Fix
- **Position Field**: Fixed HTML rendering issue where buttons and links were showing as escaped text
- **Smart Content Detection**: Now detects HTML content vs plain text
  - HTML content (buttons, links): Rendered as HTML
  - Plain text content: Wrapped in `<p>` tags
- **Buttons & Links**: Now display and function properly again

## [1.3.11] - 2025-01-21

### 🎨 Content & Social Media Updates
- **Content Panel**: Reduced padding from 20px to 12px for tighter layout
- **Position Text**: Added `<p>` tags around position text for better semantic HTML
- **Social Media Fix**: Fixed "socials" custom field parsing
  - Now properly converts `facebook=url` to Facebook icon
  - Now properly converts `instagram=url` to Instagram icon
  - Added dedicated `parse_social_field()` method for better handling

### 🔧 Technical Improvements
- Enhanced HTML sanitization to allow `<p>` and `<div>` tags
- Improved social media field detection and icon generation
- Better separation between text content and social icons

## [1.3.10] - 2025-01-21

### 🎨 Fine-tuned Styling
- **Title**: Updated to 32px font size with #1c6893 color and 500 font weight
- **Position Links**: Separated styling for links vs buttons
  - Links: Transparent background, no padding, blue text with underline on hover
  - Buttons: Keep blue background and styling
- **Better UX**: Links now look like text links, buttons remain as action buttons

## [1.3.9] - 2025-01-21

### 🎨 Design Changes
- **Media Aspect Ratio**: Changed from 3:2 to 1:1 (square images)
- **Card Styling**: Removed borders and padding from card containers
- **Content Panel**: Removed background and border from content body
- **Title Styling**: Fixed title font size to 38px with blue color (#1f4b64)

### 🔧 CSS Updates
- Forced title styling with !important declarations
- Removed card shadows and backgrounds for cleaner look
- Updated placeholder images to square aspect ratio

## [1.3.8] - 2025-01-21

### 🔧 Fixed
- **Button Styling**: Fixed double container issue causing nested button styling
- **Social Media Debug**: Added comprehensive debugging for social media field detection
- **Custom Field Case Sensitivity**: Improved handling of custom field name variations

### 🚀 Enhanced
- **Update Mechanism**: Added proper plugin update system to prevent need for manual reinstallation
- **Version Management**: Automatic version tracking and update notifications
- **CSS Improvements**: Better button hover effects and styling consistency

### 🛠️ Technical
- Added `check_for_updates()` method for seamless plugin updates
- Improved social media field debugging with detailed HTML comments
- Enhanced button CSS to prevent styling conflicts

## [1.3.7] - 2024-12-21

### Major UI/UX Improvements
- **REDESIGNED Field Selection Interface**: Completely rebuilt with clean checkbox-based interface
- **Eliminated confusing text input fields** that were prone to errors
- **Smart field categorization**: Automatically organizes detected meta fields into logical groups
  - Core Fields (title, excerpt, date, featured image)
  - Custom Fields (automatically detected and categorized)
  - Social Media Links (with type indicators)
- **Enhanced Layout Options**: Added visual layout previews with radio button selection
  - Grid layout (default)
  - Masonry layout (Pinterest-style)
  - List layout (horizontal cards)
  - Carousel layout (scrollable)

### Technical Improvements
- **Improved conflict prevention** for multiple plugin versions
- **Enhanced JavaScript** for better checkbox state management
- **Updated CSS** with modern, clean styling and visual feedback
- **Smart meta key detection** with automatic categorization
- **Backward compatibility** maintained with existing configurations

### Fixed
- **Duplicate plugin conflicts** that caused "nothing showing" issues
- **Field selection not working** due to interface complexity
- **Visual feedback** for selected fields and options

## [1.3.6] - 2024-12-20

### Fixed
- **CRITICAL**: Fixed Field Selection checkboxes not working in admin interface
- Added proper JavaScript event handling for field selection checkboxes
- Fixed visual feedback for selected fields with CSS styling
- Automatic meta key synchronization when checkboxes are selected

### Added
- Enhanced checkbox functionality with visual selected states
- Automatic meta key input updates when Position/Socials are checked
- Better admin interface responsiveness for field selection

### Changed
- Improved admin JavaScript for better checkbox handling
- Enhanced CSS styling for selected field states
- Cleaned up debug output for production use

## [1.3.5] - 2024-12-20

### Fixed
- **CRITICAL**: Fixed fatal error when updating plugin without removing old version
- Added proper function and class existence checks to prevent conflicts
- Added version checking to handle updates gracefully
- Prevents function redefinition errors during plugin updates

### Added
- Comprehensive conflict prevention system
- Automatic old version deactivation on update
- Safe update mechanism that doesn't require manual plugin removal

### Changed
- Enhanced plugin loading with conflict detection
- Improved update process for seamless upgrades

## [1.3.4] - 2024-12-20

### Fixed
- Fixed plugin update recognition - no need to remove old plugin
- Added comprehensive debugging output to troubleshoot field display issues
- Enhanced Team post type detection and sample post creation
- Fixed admin notices to show correct post type guidance

### Added
- Debug information in HTML comments to help troubleshoot field rendering
- Admin action to manually create sample Team posts
- Force create Team posts function for testing
- Success/error messages for Team post creation
- Enhanced admin interface with better guidance

### Changed
- Improved plugin header for better WordPress update recognition
- Enhanced debugging capabilities for field detection issues
- Better error handling for post type detection

## [1.3.3] - 2024-12-20

### Fixed
- Fixed support for custom post types (especially 'team' post type)
- Sample posts now created in 'team' post type if it exists
- Enhanced admin notices to guide users to select correct post type
- Fixed field detection to work with custom post types

### Added
- Automatic detection of 'team' post type for sample post creation
- Better admin guidance for post type selection
- Support for team category assignment in sample posts

### Changed
- Sample posts now prefer 'team' post type over regular posts
- Enhanced admin notices with specific post type guidance

## [1.3.2] - 2024-12-20

### Added
- Support for combined "socials" field format (instagram=url, facebook=url)
- Enhanced social media parsing to handle both individual fields and combined format
- Updated sample posts to match real field structure from user screenshots

### Fixed
- Social media icons now work with "socials" field containing multiple URLs
- Position field now supports exact HTML structure from user data
- Plugin can now be updated directly without removing old version

### Changed
- Version incremented to 1.3.2 for direct plugin updates
- Sample posts now use realistic booking links and social media structure
- Enhanced field detection to work with actual user data format

## [1.3.1-final] - 2024-12-20

### Fixed
- Fixed frontend display issues where position field and social media icons were not showing
- Improved HTML rendering in position field to properly display clickable buttons
- Fixed admin preview to be visible under all tabs, not just the first tab
- Enhanced CSS styling for buttons in position field with better hover effects
- Improved HTML sanitization to allow more button and link attributes

### Added
- Automatic creation of sample posts with meta fields for testing upon plugin activation
- Admin notices to inform users about sample posts
- Sample posts include position field with HTML buttons and social media URLs

### Changed
- Enhanced position field styling with better button appearance
- Improved admin interface with always-visible live preview
- Better user experience with ready-to-test sample data

## [1.3.1] - 2024-12-20

### Added
- Comprehensive security improvements with proper nonce verification
- Enhanced capability checks throughout the plugin
- Proper input sanitization for all form fields
- Plugin activation and deactivation hooks
- Uninstall cleanup functionality
- Improved error handling and user feedback
- Better accessibility features
- Responsive admin interface improvements
- Advanced settings tab with additional customization options
- Proper WordPress coding standards compliance
- Comprehensive documentation and code comments
- Translation support with text domain
- Performance optimizations for database queries

### Changed
- Completely refactored main plugin class with better organization
- Improved admin JavaScript with proper error handling
- Enhanced CSS with better responsive design and animations
- Better color picker integration
- Improved meta key detection algorithm
- Enhanced shortcode output with better error states
- Better social media icon detection
- Improved grid preview functionality

### Fixed
- Security vulnerabilities in form processing
- Proper escaping of all output
- Better validation of numeric inputs
- Fixed color field sanitization
- Improved query performance
- Better handling of empty states
- Fixed responsive breakpoints

### Security
- Added proper nonce verification for all forms
- Implemented capability checks for all admin functions
- Enhanced input sanitization and output escaping
- Added CSRF protection
- Improved data validation

## [1.3.0] - Previous Release

### Added
- Custom field detection functionality
- Improved admin interface with tabbed layout
- Enhanced styling options

### Changed
- Better user experience in admin area
- Improved grid rendering performance

### Fixed
- Various bug fixes and improvements

## [1.2.0] - Previous Release

### Added
- Social media icon support
- Responsive layout improvements

### Fixed
- Bug fixes and performance improvements

## [1.1.0] - Previous Release

### Added
- Live preview functionality
- Improved admin interface
- Additional styling options

## [1.0.0] - Initial Release

### Added
- Basic grid functionality
- Post type and taxonomy filtering
- Shortcode support
- Basic styling options
- Responsive design
- Custom field support
