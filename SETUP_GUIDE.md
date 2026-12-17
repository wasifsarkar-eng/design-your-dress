# Design Your Dress - Complete Setup & Integration Guide

## Table of Contents
1. [Installation](#installation)
2. [Configuration](#configuration)
3. [AI Provider Setup](#ai-provider-setup)
4. [Database Setup](#database-setup)
5. [Frontend Integration](#frontend-integration)
6. [API Usage](#api-usage)
7. [Troubleshooting](#troubleshooting)
8. [Advanced Customization](#advanced-customization)
9. [Performance Optimization](#performance-optimization)
10. [Security Best Practices](#security-best-practices)

---

## Installation

### Prerequisites
- WordPress 5.9 or higher
- PHP 7.4 or higher
- MySQL or MariaDB database
- At least 2GB of server storage for image uploads
- cURL extension enabled for API calls

### Step-by-Step Installation

1. **Download the Plugin**
   - Download the design-your-dress plugin files
   - Extract to `/wp-content/plugins/design-your-dress/`

2. **Activate the Plugin**
   ```
   WordPress Admin → Plugins → Find "Design Your Dress" → Activate
   ```

3. **Check Installation**
   - Go to WordPress Admin → Design Your Dress
   - Plugin should create necessary database tables automatically
   - You should see the dashboard menu item

---

## Configuration

### Initial Setup

1. **Access Settings**
   - WordPress Admin → Design Your Dress → Settings

2. **Configure AI Provider**
   - Select your AI provider (Replicate or Hugging Face)
   - Enter your API key (see AI Provider Setup below)
   - Save settings

3. **Email Configuration**
   - Admin Email: Where quote notifications are sent
   - WordPress should use your site's email settings

4. **Optional Features**
   - Enable/disable watermarks on generated images
   - Adjust image quality settings if needed

### WordPress Settings Required

In `wp-config.php`, ensure these are set:

```php
// Email configuration
define('SMTP_HOST', 'your-smtp-server.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@example.com');
define('SMTP_PASS', 'your-password');

// WordPress Memory
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

---

## AI Provider Setup

### Option 1: Using Replicate

#### Sign Up & Get API Key

1. **Create Account**
   - Go to https://replicate.com
   - Sign up with email or GitHub
   - Verify your email

2. **Get API Token**
   - Navigate to https://replicate.com/account
   - Click "API tokens" or "Create token"
   - Copy the token

3. **Add to Plugin**
   - WordPress Admin → Design Your Dress → Settings
   - Select "Replicate" as AI Provider
   - Paste your API token
   - Save settings

4. **Verify Connection**
   - Test with a sample upload
   - Check admin email for quote notification

#### Replicate Pricing
- Per image generation: $0.025 - $0.10
- Free tier: 1 free prediction daily
- Estimated cost: $0.05 - $0.30 per user (3-6 images)

#### Required Replicate Models
The plugin uses:
- `stability-ai/stable-diffusion`: For image generation
- `cjwbw/rembg`: For background removal

### Option 2: Using Hugging Face

#### Sign Up & Get API Key

1. **Create Account**
   - Go to https://huggingface.co
   - Sign up with email
   - Verify your email

2. **Get API Token**
   - Navigate to Settings → API Tokens
   - Create new token with "read" access
   - Copy the token

3. **Add to Plugin**
   - WordPress Admin → Design Your Dress → Settings
   - Select "Hugging Face" as AI Provider
   - Paste your API token
   - Save settings

#### Hugging Face Pricing
- Free tier: Limited daily requests
- Pro: $9/month - Unlimited requests
- Estimated cost: Included in subscription

---

## Database Setup

### Automatic Setup
The plugin automatically creates required tables on activation:

1. **wp_dyd_designs** - User design information
2. **wp_dyd_generated_images** - Generated dress images
3. **wp_dyd_quotes** - Quote requests

### Manual Database Check

If tables don't exist, run this SQL (replace `wp_` with your table prefix):

```sql
CREATE TABLE IF NOT EXISTS wp_dyd_designs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT NOT NULL,
  user_email VARCHAR(255) NOT NULL,
  user_name VARCHAR(255) NOT NULL,
  user_phone VARCHAR(20),
  occasion VARCHAR(50) NOT NULL,
  dress_style VARCHAR(100) NOT NULL,
  color VARCHAR(50) NOT NULL,
  fabric_vibe VARCHAR(100) NOT NULL,
  upload_image VARCHAR(500),
  processed_image VARCHAR(500),
  ai_prompt LONGTEXT,
  status VARCHAR(50) DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY user_session (user_id, created_at)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_dyd_generated_images (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  design_id BIGINT NOT NULL,
  image_url VARCHAR(500) NOT NULL,
  variation_index INT DEFAULT 0,
  is_selected BOOLEAN DEFAULT FALSE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (design_id) REFERENCES wp_dyd_designs(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_dyd_quotes (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  design_id BIGINT NOT NULL,
  selected_image_id BIGINT,
  quote_amount DECIMAL(10, 2),
  quote_status VARCHAR(50) DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (design_id) REFERENCES wp_dyd_designs(id) ON DELETE CASCADE,
  FOREIGN KEY (selected_image_id) REFERENCES wp_dyd_generated_images(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Frontend Integration

### Step 1: Create a Page

1. **Create New Page**
   - WordPress Admin → Pages → Add New
   - Title: "Design Your Dress"
   - Any other page details you want

2. **Add Shortcode**
   - In the page content, add:
   ```
   [design_your_dress]
   ```

3. **Publish**
   - Click "Publish"
   - View the page to see the form

### Step 2: Customize the Form (Optional)

Edit `/wp-content/plugins/design-your-dress/templates/form.php` to:
- Change questions
- Add/remove options
- Modify styling
- Adjust form steps

### Step 3: Add Navigation Links

Create WordPress menu links to your design page:

```php
// In your theme's functions.php
add_action('wp_nav_menu_item_custom_fields_update', function() {
    // Add custom menu items as needed
});
```

Or manually:
- WordPress Admin → Appearance → Menus
- Add "Design Your Dress" page to your main menu

---

## API Usage

### REST API Endpoints

Base URL: `yoursite.com/wp-json/dyd/v1/`

#### 1. Submit Form

**Endpoint:** `POST /submit-form`

**Request:**
```json
{
  "occasion": "wedding",
  "dress_style": "a-line",
  "color": "#FF1493",
  "fabric_vibe": "elegant",
  "user_name": "Jane Doe",
  "user_email": "jane@example.com",
  "user_phone": "(555) 123-4567"
}
```

**Response:**
```json
{
  "success": true,
  "design_id": 42,
  "message": "Design saved successfully"
}
```

#### 2. Upload Image

**Endpoint:** `POST /upload-image`

**Request:** (multipart/form-data)
```
design_id=42
image=<binary file data>
```

**Response:**
```json
{
  "success": true,
  "image_url": "https://yoursite.com/wp-content/uploads/design-your-dress/image.jpg",
  "file_path": "/path/to/file",
  "message": "Image uploaded successfully. Processing started..."
}
```

#### 3. Get Results

**Endpoint:** `GET /get-results/{design_id}`

**Response:**
```json
{
  "design_id": 42,
  "images": [
    {
      "id": 1,
      "design_id": 42,
      "image_url": "https://...",
      "variation_index": 0,
      "is_selected": false
    }
  ],
  "count": 6
}
```

#### 4. Submit Quote

**Endpoint:** `POST /submit-quote`

**Request:**
```json
{
  "design_id": 42,
  "image_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "quote_id": 7,
  "message": "Quote request submitted successfully"
}
```

#### 5. Get Status

**Endpoint:** `GET /get-status/{design_id}`

**Response:**
```json
{
  "design_id": 42,
  "status": "completed",
  "created_at": "2024-01-15 10:30:00",
  "updated_at": "2024-01-15 10:45:00"
}
```

### Status Values
- `pending`: Form submitted, waiting for image upload
- `processing`: Image uploaded, AI generation in progress
- `completed`: AI generation finished, images ready
- `failed`: AI generation failed

---

## Troubleshooting

### Common Issues

#### 1. "API Key Invalid" Error

**Solution:**
- Verify API key in Settings is correct
- Check API key hasn't expired
- Log in to Replicate/Hugging Face to confirm key is still active
- Try regenerating a new API key

#### 2. Image Upload Fails

**Solutions:**
- Check file size (max 10MB by default)
- Verify file is JPG/PNG/WebP format
- Check server file upload limits in php.ini:
  ```ini
  upload_max_filesize = 20M
  post_max_size = 20M
  ```
- Ensure `/wp-content/uploads/design-your-dress/` directory exists and is writable

#### 3. Processing Times Out

**Solutions:**
- Increase WordPress memory limit:
  ```php
  define('WP_MEMORY_LIMIT', '512M');
  ```
- Check if WordPress cron is working:
  ```
  Disable site cron:
  define('DISABLE_WP_CRON', true);
  
  Then set up real cron:
  0 * * * * wget -q -O - https://yoursite.com/wp-cron.php?doing_wp_cron > /dev/null 2>&1
  ```

#### 4. Emails Not Sending

**Solutions:**
- Test WordPress email:
  ```php
  wp_mail('test@example.com', 'Test', 'Test message');
  ```
- Check server mail logs
- Configure proper SMTP if needed
- Verify admin email in Settings

#### 5. Database Tables Not Created

**Solution:**
- Run activation hook manually:
  ```php
  do_action('admin_init');
  include(WP_PLUGIN_DIR . '/design-your-dress/design-your-dress.php');
  ```
- Or manually run the SQL provided above

#### 6. "Permission Denied" on Image Upload

**Solutions:**
- Check folder permissions:
  ```bash
  chmod 755 /wp-content/uploads/design-your-dress/
  ```
- Verify WordPress process user ownership
- Check SELinux permissions if on CentOS/RHEL

---

## Advanced Customization

### 1. Customize Questions & Options

Edit `/templates/form.php`:

```php
// Change occasion options
<label class="dyd-option">
    <input type="radio" name="occasion" value="anniversary" required>
    <span class="option-label">
        <span class="option-icon">💕</span>
        <span class="option-text">Anniversary</span>
    </span>
</label>
```

### 2. Add Custom Fields

Add to the form in `/templates/form.php`:

```php
<div class="dyd-form-group">
    <label for="custom_field">Custom Field</label>
    <input type="text" id="custom_field" name="custom_field" placeholder="Enter value">
</div>
```

Update `/includes/api/class-api.php` to save the field:

```php
$wpdb->query("ALTER TABLE {$wpdb->prefix}dyd_designs ADD COLUMN custom_field VARCHAR(255)");

// In submit_form method:
$design_data['custom_field'] = sanitize_text_field($params['custom_field'] ?? '');
```

### 3. Customize Email Templates

Edit `/includes/utilities/class-email-service.php`:

```php
private static function get_admin_email_template($design, $image, $quote_id) {
    // Customize HTML email template
    return sprintf(
        '<html><body>' .
        '<h2>New Quote Request #%d</h2>' .
        '<p>From: %s (%s)</p>' .
        '</body></html>',
        $quote_id,
        $design->user_name,
        $design->user_email
    );
}
```

### 4. Custom AI Models

Modify `/includes/ai/class-ai-service.php` to use different models:

```php
'version' => 'your-custom-model-uuid', // Replace with your model
```

### 5. Change Color Presets

Edit the color presets in `/templates/form.php`:

```php
<label class="dyd-option color-preset" data-color="#YOUR_COLOR">
    <input type="radio" name="color_preset" value="custom-color">
    <span class="option-label" style="background-color: #YOUR_COLOR;"></span>
</label>
```

---

## Performance Optimization

### 1. Image Optimization

```php
// In AI_Service class, optimize generated images:
function optimize_image($image_path) {
    // Use ImageMagick or similar
    exec("convert " . escapeshellarg($image_path) . 
         " -quality 85 -strip " . escapeshellarg($image_path));
}
```

### 2. Database Optimization

Run regular maintenance queries:

```sql
-- Optimize tables
OPTIMIZE TABLE wp_dyd_designs;
OPTIMIZE TABLE wp_dyd_generated_images;
OPTIMIZE TABLE wp_dyd_quotes;

-- Add indexes for faster queries
ALTER TABLE wp_dyd_designs ADD INDEX idx_status (status);
ALTER TABLE wp_dyd_designs ADD INDEX idx_created_at (created_at);
ALTER TABLE wp_dyd_generated_images ADD INDEX idx_design_id (design_id);
```

### 3. Caching Strategy

```php
// Add to class-plugin.php
if (!get_option('dyd_cache_version')) {
    update_option('dyd_cache_version', time());
}

// Cache API responses
delete_option('dyd_' . $design_id);
update_option('dyd_' . $design_id, $response, 3600); // 1 hour TTL
```

### 4. Lazy Loading

Images in gallery already use lazy loading. To optimize further:

```html
<!-- In form.php gallery -->
<img src="<?php echo $image->image_url; ?>" loading="lazy" alt="">
```

### 5. CDN Integration

Upload images directly to CDN in AI_Service:

```php
// Upload to AWS S3 after generation
function upload_to_s3($local_path) {
    // Use AWS SDK or similar
}
```

---

## Security Best Practices

### 1. API Key Protection

**Never commit API keys to version control:**

```
// Add to .gitignore
wp-content/plugins/design-your-dress/config/keys.php
```

Store in WordPress options (encrypted if possible):

```php
$key = get_option('dyd_ai_api_key');
// WordPress stores in database, not files
```

### 2. Input Validation

All endpoints validate input:

```php
// In API class
$email = sanitize_email($params['user_email']);
$name = sanitize_text_field($params['user_name']);
$phone = sanitize_text_field($params['user_phone']);
```

### 3. File Upload Security

```php
// Validate file type (in upload_image method)
$allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
if (!in_array($file['type'], $allowed_types)) {
    return error;
}

// Store uploads outside web root if possible
define('DYD_UPLOADS_DIR', '/var/private/uploads/');
```

### 4. NONCE Protection

All forms include NONCE tokens:

```javascript
// In wizard.js
data: {
    '_nonce': DYD_Config.nonce,
    ...
}
```

### 5. Rate Limiting

Implement to prevent abuse:

```php
// Track submissions per IP
function check_rate_limit($ip) {
    $key = 'dyd_rate_' . $ip;
    $attempts = get_transient($key);
    
    if ($attempts > 10) {
        return false; // Too many requests
    }
    
    set_transient($key, $attempts + 1, 3600); // 1 hour window
    return true;
}
```

### 6. Image Privacy

```php
// Delete old images periodically
function cleanup_old_images() {
    $days_old = 90;
    $images_table = $wpdb->prefix . 'dyd_generated_images';
    
    $wpdb->query(
        "DELETE FROM $images_table 
         WHERE created_at < DATE_SUB(NOW(), INTERVAL $days_old DAY)"
    );
}

// Schedule with cron
add_event('daily', 'dyd_cleanup_images');
```

### 7. Access Control

```php
// Only admins can see dashboard
if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
}
```

---

## Support & Resources

### Official Documentation
- Plugin README: `readme.txt`
- API Documentation: In `includes/api/class-api.php`
- AI Integration: In `includes/ai/class-ai-service.php`

### External Resources
- [Replicate API Docs](https://replicate.com/docs)
- [Hugging Face API Docs](https://huggingface.co/docs/api)
- [WordPress Plugin Development](https://developer.wordpress.org/plugins/)
- [WordPress REST API](https://developer.wordpress.org/rest-api/)

### Get Help
- Email: support@example.com
- Documentation: https://example.com/design-your-dress-docs
- GitHub Issues: https://github.com/your-org/design-your-dress

---

## Version History

### v1.0.0 (Initial Release)
- Multi-step wizard form
- AI image generation integration
- Admin dashboard
- Email notifications
- Quote submission system
- Responsive UI design

---

**Last Updated:** January 2024
**Maintained By:** Development Team
