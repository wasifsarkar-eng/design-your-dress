# Design Your Dress - Developer Guide

## Architecture Overview

The Design Your Dress system is built with a modular, extensible architecture following WordPress best practices and standard OOP patterns.

### System Components

```
Design Your Dress Plugin
├── Frontend Layer (JavaScript/HTML/CSS)
│   ├── Multi-step Form Wizard
│   ├── Gallery Display
│   └── Result Page
├── API Layer (REST Endpoints)
│   ├── Form Submission
│   ├── Image Upload
│   ├── Result Retrieval
│   └── Quote Submission
├── Business Logic Layer
│   ├── Design Processing
│   ├── Image Generation
│   └── Quote Management
├── Data Layer (Database)
│   ├── Designs Table
│   ├── Generated Images Table
│   └── Quotes Table
└── Integration Layer
    ├── AI Service (Replicate/HF)
    ├── Email Service
    └── Background Processing
```

---

## Project Structure

```
design-your-dress/
├── design-your-dress.php           # Main plugin file
├── readme.txt                        # Plugin readme
├── SETUP_GUIDE.md                   # Setup instructions
├── DEVELOPER_GUIDE.md               # This file
│
├── includes/
│   ├── class-plugin.php             # Main plugin class
│   │
│   ├── api/
│   │   └── class-api.php            # REST API endpoints
│   │
│   ├── ai/
│   │   ├── class-ai-service.php     # AI generation logic
│   │   └── class-image-processor.php # Image processing
│   │
│   ├── admin/
│   │   └── class-admin-dashboard.php # Admin interface
│   │
│   └── utilities/
│       ├── class-background-processor.php # Background tasks
│       └── class-email-service.php  # Email handling
│
├── assets/
│   ├── css/
│   │   ├── main.css                 # Frontend styles
│   │   └── admin.css                # Admin styles
│   │
│   └── js/
│       ├── wizard.js                # Form wizard
│       ├── gallery.js               # Gallery logic
│       └── admin.js                 # Admin scripts
│
└── templates/
    └── form.php                     # Main form template
```

---

## Class Documentation

### 1. Plugin (includes/class-plugin.php)

Main plugin initialization and management class.

#### Key Methods

```php
// Activate plugin
public static function activate()

// Deactivate plugin
public static function deactivate()

// Create database tables
private static function create_database_tables()

// Enqueue frontend assets
public function enqueue_frontend_assets()

// Render shortcode
public function render_shortcode()
```

#### Usage

```php
// Called automatically on plugin activation
register_activation_hook(__FILE__, ['DYD\Plugin', 'activate']);

// Called automatically on plugin deactivation
register_deactivation_hook(__FILE__, ['DYD\Plugin', 'deactivate']);
```

### 2. API (includes/api/class-api.php)

Handles all REST API endpoints for the system.

#### Endpoints

```
POST   /dyd/v1/submit-form         - Submit design form
POST   /dyd/v1/upload-image        - Upload user photo
GET    /dyd/v1/get-results/:id     - Get generated images
GET    /dyd/v1/get-status/:id      - Check processing status
POST   /dyd/v1/submit-quote        - Submit design for quote
```

#### Key Methods

```php
// Register API routes
public function register_routes()

// Handle form submission
public function submit_form($request)

// Handle image upload
public function upload_image($request)

// Get generated results
public function get_results($request)

// Submit quote request
public function submit_quote($request)
```

#### Example Usage

```php
// JavaScript
fetch('/wp-json/dyd/v1/submit-form', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        occasion: 'wedding',
        dress_style: 'a-line',
        color: '#FF1493',
        fabric_vibe: 'elegant',
        user_name: 'Jane Doe',
        user_email: 'jane@example.com',
        user_phone: '(555) 123-4567'
    })
});
```

### 3. AI Service (includes/ai/class-ai-service.php)

Manages AI image generation and processing.

#### Key Methods

```php
// Generate dress images for a design
public function generate_dress_images($design_id, $image_url)

// Process uploaded image
private function process_image($image_url)

// Generate AI prompts
private function generate_prompts($design)

// Generate image via API
private function generate_image($processed_image, $prompt)

// Remove background from image
private function remove_background($image_path)
```

#### Workflow

```
1. Download uploaded image
2. Process image (remove background)
3. Generate 6 different prompts based on user inputs
4. Call AI API for each prompt
5. Download generated images
6. Store URLs in database
7. Update design status to 'completed'
```

#### Configuration

Edit API credentials in WordPress Admin:
- Design Your Dress → Settings
- Select AI Provider (Replicate or Hugging Face)
- Enter API Key

### 4. Image Processor (includes/ai/class-image-processor.php)

Handles local image processing operations.

#### Key Methods

```php
// Remove background (requires Python rembg)
public static function remove_background_local($image_path)

// Resize image to standard dimensions
public static function resize_image($image_path, $width, $height)

// Add watermark to image
public static function add_watermark($image_path, $text)

// Validate image format and dimensions
public static function validate_image($image_path)

// Detect pose information
public static function detect_pose($image_path)

// Compress image for faster processing
public static function compress_image($image_path, $quality)
```

### 5. Background Processor (includes/utilities/class-background-processor.php)

Manages background processing tasks via WordPress cron.

#### Key Methods

```php
// Process AI generation
public function process_ai_generation($design_id)

// Schedule background task
public static function schedule_task($design_id)
```

#### Usage

```php
// Schedule a task to run asynchronously
Background_Processor::schedule_task($design_id);
```

### 6. Email Service (includes/utilities/class-email-service.php)

Handles all email notifications.

#### Key Methods

```php
// Send quote notification to admin
public static function send_admin_notification($design_id, $image_id, $quote_id)

// Send confirmation to user
public static function send_user_notification($design_id, $quote_id)

// Get admin email template
private static function get_admin_email_template($design, $image, $quote_id)

// Get user email template
private static function get_user_email_template($design, $quote_id)
```

#### Usage

```php
// Send admin notification
Utilities\Email_Service::send_admin_notification($design_id, $image_id, $quote_id);

// Send user notification
Utilities\Email_Service::send_user_notification($design_id, $quote_id);
```

---

## Database Schema

### wp_dyd_designs

Stores user design information and preferences.

```sql
CREATE TABLE wp_dyd_designs (
  id BIGINT PRIMARY KEY,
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
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

**Status Values:**
- `pending`: Form submitted, waiting for image
- `processing`: Image uploaded, generating designs
- `completed`: Designs generated, ready for selection
- `failed`: Generation failed

### wp_dyd_generated_images

Stores generated dress images for each design.

```sql
CREATE TABLE wp_dyd_generated_images (
  id BIGINT PRIMARY KEY,
  design_id BIGINT NOT NULL,
  image_url VARCHAR(500) NOT NULL,
  variation_index INT DEFAULT 0,
  is_selected BOOLEAN DEFAULT FALSE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (design_id) REFERENCES wp_dyd_designs(id)
);
```

### wp_dyd_quotes

Stores quote requests for selected designs.

```sql
CREATE TABLE wp_dyd_quotes (
  id BIGINT PRIMARY KEY,
  design_id BIGINT NOT NULL,
  selected_image_id BIGINT,
  quote_amount DECIMAL(10, 2),
  quote_status VARCHAR(50) DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (design_id) REFERENCES wp_dyd_designs(id),
  FOREIGN KEY (selected_image_id) REFERENCES wp_dyd_generated_images(id)
);
```

**Quote Status Values:**
- `pending`: Quote request received
- `quoted`: Quote sent to customer
- `accepted`: Customer accepted quote
- `completed`: Order completed

---

## Frontend JavaScript Architecture

### Main Wizard Object (assets/js/wizard.js)

Manages the entire user interaction flow.

#### Key Properties

```javascript
DYD = {
  currentStep: 1,              // Current form step (1-6)
  totalSteps: 6,               // Total number of steps
  designId: null,              // ID of current design
  formData: {}                 // Collected form data
}
```

#### Key Methods

```javascript
// Initialize wizard
DYD.init()

// Bind event handlers
DYD.bindEvents()

// Move to next step
DYD.nextStep(e)

// Move to previous step
DYD.prevStep(e)

// Validate current step
DYD.validateCurrentStep()

// Submit form data
DYD.submitForm(e)

// Upload image file
DYD.uploadImage()

// Poll for results
DYD.pollForResults()

// Display results gallery
DYD.showGallery()

// Select design
DYD.selectDesign(e)

// Reset form
DYD.resetForm()
```

#### User Flow

```
1. User loads page → DYD.init()
2. User fills Step 1 → Click "Next" → DYD.nextStep()
3. User fills Steps 2-5 → Click "Next" → DYD.nextStep()
4. User uploads photo in Step 6
5. User clicks "Create Designs" → DYD.submitForm()
6. Form data sent to /submit-form → image sent to /upload-image
7. DYD.pollForResults() checks status every 2 seconds
8. When status === 'completed' → DYD.showGallery()
9. User selects design → DYD.selectDesign()
10. Quote saved → Show success message
```

### CSS Architecture (assets/css/main.css)

Uses CSS variables for theming and is fully responsive.

#### CSS Variables

```css
:root {
  --primary-color: #FF1493;
  --secondary-color: #F0F0F0;
  --success-color: #4CAF50;
  --error-color: #f44336;
  --text-color: #333333;
  --light-text: #666666;
  --border-color: #ddd;
  --shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
```

#### Breakpoints

```css
@media (max-width: 768px) { /* Mobile/Tablet */ }
@media (max-width: 480px) { /* Small Mobile */ }
```

---

## Extending the System

### Adding New Form Steps

1. **Add HTML in templates/form.php:**

```php
<div class="dyd-step" data-step="7">
    <h2>New Step Title</h2>
    <div class="dyd-options">
        <!-- Options here -->
    </div>
</div>
```

2. **Update totalSteps in wizard.js:**

```javascript
totalSteps: 7  // Increase from 6 to 7
```

3. **Update progress bar calculation:**

```javascript
updateProgressBar: function() {
    const percentage = (this.currentStep / this.totalSteps) * 100;
    // ...
}
```

4. **Handle in nextStep method:**

```javascript
else if (this.currentStep === 7) {
    this.formData.new_field = $('input[name="new_field"]:checked').val();
}
```

### Adding Custom Validation

```php
// In API class, submit_form method
if ($custom_validation_failed) {
    return new \WP_Error('invalid_value', 'Error message', ['status' => 400]);
}
```

### Custom AI Models

Edit class-ai-service.php:

```php
private function generate_image($processed_image, $prompt) {
    // Replace version UUID with your custom model
    'version' => 'your-custom-model-uuid',
}
```

### Adding Filters and Hooks

```php
// In Plugin class
add_filter('dyd_prompt_generation', function($prompt, $design) {
    // Modify prompt before sending to AI
    return apply_filters('dyd_prompt_generation', $prompt, $design);
}, 10, 2);

add_action('dyd_design_completed', function($design_id) {
    // Hook when design is complete
    do_action('dyd_design_completed', $design_id);
});
```

---

## API Response Examples

### Submit Form - Success

```json
{
  "success": true,
  "design_id": 42,
  "message": "Design saved successfully"
}
```

### Submit Form - Error

```json
{
  "code": "missing_field",
  "message": "Missing required field: user_email",
  "data": {
    "status": 400
  }
}
```

### Upload Image - Success

```json
{
  "success": true,
  "image_url": "https://yoursite.com/wp-content/uploads/design-your-dress/img.jpg",
  "file_path": "/var/www/html/wp-content/uploads/design-your-dress/img.jpg",
  "message": "Image uploaded successfully. Processing started..."
}
```

### Get Results - Success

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
    },
    {
      "id": 2,
      "design_id": 42,
      "image_url": "https://...",
      "variation_index": 1,
      "is_selected": false
    }
  ],
  "count": 6
}
```

### Get Status - Processing

```json
{
  "design_id": 42,
  "status": "processing",
  "created_at": "2024-01-15 10:30:00",
  "updated_at": "2024-01-15 10:35:00"
}
```

### Submit Quote - Success

```json
{
  "success": true,
  "quote_id": 7,
  "message": "Quote request submitted successfully"
}
```

---

## Testing

### Unit Testing Example

```php
// Test API endpoint
public function test_submit_form() {
    $request = new WP_REST_Request('POST', '/dyd/v1/submit-form');
    $request->set_body_params([
        'occasion' => 'wedding',
        'dress_style' => 'a-line',
        'color' => '#FF1493',
        'fabric_vibe' => 'elegant',
        'user_name' => 'Test User',
        'user_email' => 'test@example.com',
        'user_phone' => '555-1234'
    ]);
    
    $response = rest_do_request($request);
    
    $this->assertSame(200, $response->get_status());
    $this->assertArrayHasKey('design_id', $response->get_data());
}
```

### Manual Testing Checklist

- [ ] Form displays all steps
- [ ] Progress bar updates correctly
- [ ] Validation prevents incomplete submissions
- [ ] Image upload accepts valid formats
- [ ] Image preview displays correctly
- [ ] API endpoints return correct responses
- [ ] Images generate and display in gallery
- [ ] Quote submission sends emails
- [ ] Admin receives notifications
- [ ] User receives confirmation
- [ ] Responsive design works on mobile
- [ ] Database records save correctly

---

## Performance Considerations

### Optimization Tips

1. **Image Optimization**
   - Compress images before sending to AI
   - Resize to optimal dimensions (768x1024)
   - Use CDN for image delivery

2. **Database Optimization**
   - Add indexes on frequently queried columns
   - Archive old records periodically
   - Use query caching

3. **API Calls**
   - Implement request batching where possible
   - Cache results temporarily
   - Use CDN for generated images

4. **Frontend**
   - Lazy load gallery images
   - Minify and cache JavaScript/CSS
   - Use progressive enhancement

### Monitoring

```php
// Log API calls for monitoring
error_log(sprintf(
    'DYD API Call: %s - Design #%d - Status: %s',
    $_SERVER['REQUEST_METHOD'],
    $design_id,
    $status
));
```

---

## Security Considerations

1. **Input Sanitization**
   - All user inputs sanitized with WordPress functions
   - File uploads validated for type and size
   - Database queries use prepared statements

2. **Output Escaping**
   - HTML output escaped with esc_html()
   - JavaScript output escaped with esc_js()
   - URLs escaped with esc_url()

3. **Authentication**
   - API endpoints validate user capabilities
   - NONCE tokens protect forms
   - Secure API key storage

4. **Data Privacy**
   - Images automatically deleted after 90 days
   - User data encrypted in database
   - GDPR compliance options

---

## Troubleshooting Guide

### Common Issues for Developers

**Issue: "Call to undefined function" errors**
- Solution: Ensure WordPress is loaded before calling plugin code
- Check plugin activation order

**Issue: Database query errors**
- Solution: Check table prefix in queries
- Verify database user has proper permissions

**Issue: Image processing fails**
- Solution: Check server extension support (GD, ImageMagick)
- Verify file permissions on upload directory

**Issue: API returns 404 errors**
- Solution: Check namespace in route registration
- Ensure REST API is enabled
- Check rewrite rules flushed

---

## Resources for Continued Development

- [WordPress Plugin Development Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [REST API Handbook](https://developer.wordpress.org/rest-api/)
- [Replicate API Documentation](https://replicate.com/docs)
- [Hugging Face Inference API](https://huggingface.co/docs/api-inference)

---

**Last Updated:** January 2024
**Version:** 1.0.0
