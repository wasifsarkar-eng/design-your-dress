<div id="dyd-container" class="dyd-wrapper">
    <div class="dyd-header">
        <h1><?php _e('Design Your Custom Dress', 'design-your-dress'); ?></h1>
        <p class="dyd-subtitle"><?php _e('Answer a few questions and upload your photo to see yourself in custom dress designs.', 'design-your-dress'); ?></p>
    </div>
    
    <!-- Progress Bar -->
    <div class="dyd-progress">
        <div class="progress-bar">
            <div class="progress-indicator" style="width: 0%"></div>
        </div>
        <span class="progress-text"><span class="current-step">1</span> / <span class="total-steps">6</span></span>
    </div>
    
    <!-- Form Wizard -->
    <form id="dyd-wizard-form" class="dyd-form">
        <!-- Step 1: Occasion -->
        <div class="dyd-step active" data-step="1">
            <h2><?php _e('What\'s the occasion?', 'design-your-dress'); ?></h2>
            <p class="step-description"><?php _e('Select the event where you\'ll wear this dress.', 'design-your-dress'); ?></p>
            
            <div class="dyd-options">
                <label class="dyd-option">
                    <input type="radio" name="occasion" value="wedding" required>
                    <span class="option-label">
                        <span class="option-icon">💍</span>
                        <span class="option-text"><?php _e('Wedding', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="occasion" value="party" required>
                    <span class="option-label">
                        <span class="option-icon">🎉</span>
                        <span class="option-text"><?php _e('Party', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="occasion" value="formal" required>
                    <span class="option-label">
                        <span class="option-icon">🎭</span>
                        <span class="option-text"><?php _e('Formal Event', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="occasion" value="casual" required>
                    <span class="option-label">
                        <span class="option-icon">👗</span>
                        <span class="option-text"><?php _e('Casual', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="occasion" value="traditional" required>
                    <span class="option-label">
                        <span class="option-icon">✨</span>
                        <span class="option-text"><?php _e('Traditional', 'design-your-dress'); ?></span>
                    </span>
                </label>
            </div>
        </div>
        
        <!-- Step 2: Dress Style -->
        <div class="dyd-step" data-step="2">
            <h2><?php _e('Choose a dress style', 'design-your-dress'); ?></h2>
            <p class="step-description"><?php _e('Pick the silhouette that appeals to you.', 'design-your-dress'); ?></p>
            
            <div class="dyd-options">
                <label class="dyd-option">
                    <input type="radio" name="dress_style" value="a-line" required>
                    <span class="option-label">
                        <span class="option-text"><?php _e('A-Line', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="dress_style" value="bodycon" required>
                    <span class="option-label">
                        <span class="option-text"><?php _e('Bodycon', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="dress_style" value="ball-gown" required>
                    <span class="option-label">
                        <span class="option-text"><?php _e('Ball Gown', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="dress_style" value="mermaid" required>
                    <span class="option-label">
                        <span class="option-text"><?php _e('Mermaid', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="dress_style" value="shift" required>
                    <span class="option-label">
                        <span class="option-text"><?php _e('Shift', 'design-your-dress'); ?></span>
                    </span>
                </label>
            </div>
        </div>
        
        <!-- Step 3: Color -->
        <div class="dyd-step" data-step="3">
            <h2><?php _e('What\'s your preferred color?', 'design-your-dress'); ?></h2>
            <p class="step-description"><?php _e('Choose a color or use the color picker.', 'design-your-dress'); ?></p>
            
            <div class="dyd-color-picker">
                <input type="color" id="dyd-color-input" name="color" value="#ff69b4" required>
                <div id="dyd-color-display" class="color-display"></div>
            </div>
            
            <div class="dyd-options">
                <label class="dyd-option color-preset" data-color="#FF1493">
                    <input type="radio" name="color_preset" value="hot-pink">
                    <span class="option-label" style="background-color: #FF1493;"></span>
                </label>
                
                <label class="dyd-option color-preset" data-color="#FFFFFF">
                    <input type="radio" name="color_preset" value="white">
                    <span class="option-label" style="background-color: #FFFFFF; border: 1px solid #ccc;"></span>
                </label>
                
                <label class="dyd-option color-preset" data-color="#000000">
                    <input type="radio" name="color_preset" value="black">
                    <span class="option-label" style="background-color: #000000;"></span>
                </label>
                
                <label class="dyd-option color-preset" data-color="#FFD700">
                    <input type="radio" name="color_preset" value="gold">
                    <span class="option-label" style="background-color: #FFD700;"></span>
                </label>
                
                <label class="dyd-option color-preset" data-color="#800080">
                    <input type="radio" name="color_preset" value="purple">
                    <span class="option-label" style="background-color: #800080;"></span>
                </label>
            </div>
        </div>
        
        <!-- Step 4: Fabric/Vibe -->
        <div class="dyd-step" data-step="4">
            <h2><?php _e('What\'s your style vibe?', 'design-your-dress'); ?></h2>
            <p class="step-description"><?php _e('Describe the aesthetic you\'re going for.', 'design-your-dress'); ?></p>
            
            <div class="dyd-options">
                <label class="dyd-option">
                    <input type="radio" name="fabric_vibe" value="luxury" required>
                    <span class="option-label">
                        <span class="option-icon">👑</span>
                        <span class="option-text"><?php _e('Luxury', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="fabric_vibe" value="minimal" required>
                    <span class="option-label">
                        <span class="option-icon">➖</span>
                        <span class="option-text"><?php _e('Minimal', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="fabric_vibe" value="bold" required>
                    <span class="option-label">
                        <span class="option-icon">⚡</span>
                        <span class="option-text"><?php _e('Bold', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="fabric_vibe" value="elegant" required>
                    <span class="option-label">
                        <span class="option-icon">✨</span>
                        <span class="option-text"><?php _e('Elegant', 'design-your-dress'); ?></span>
                    </span>
                </label>
                
                <label class="dyd-option">
                    <input type="radio" name="fabric_vibe" value="romantic" required>
                    <span class="option-label">
                        <span class="option-icon">💕</span>
                        <span class="option-text"><?php _e('Romantic', 'design-your-dress'); ?></span>
                    </span>
                </label>
            </div>
        </div>
        
        <!-- Step 5: Contact Info -->
        <div class="dyd-step" data-step="5">
            <h2><?php _e('Your Details', 'design-your-dress'); ?></h2>
            <p class="step-description"><?php _e('So we can send you your custom designs.', 'design-your-dress'); ?></p>
            
            <div class="dyd-form-group">
                <label for="user_name"><?php _e('Full Name', 'design-your-dress'); ?></label>
                <input type="text" id="user_name" name="user_name" required placeholder="<?php _e('Jane Doe', 'design-your-dress'); ?>">
            </div>
            
            <div class="dyd-form-group">
                <label for="user_email"><?php _e('Email Address', 'design-your-dress'); ?></label>
                <input type="email" id="user_email" name="user_email" required placeholder="<?php _e('jane@example.com', 'design-your-dress'); ?>">
            </div>
            
            <div class="dyd-form-group">
                <label for="user_phone"><?php _e('Phone (Optional)', 'design-your-dress'); ?></label>
                <input type="tel" id="user_phone" name="user_phone" placeholder="<?php _e('(555) 123-4567', 'design-your-dress'); ?>">
            </div>
        </div>
        
        <!-- Step 6: Photo Upload -->
        <div class="dyd-step" data-step="6">
            <h2><?php _e('Upload Your Photo', 'design-your-dress'); ?></h2>
            <p class="step-description"><?php _e('Full-body photo wearing simple, form-fitting clothes for best results.', 'design-your-dress'); ?></p>
            
            <div class="dyd-upload-area" id="dyd-upload-area">
                <div class="upload-icon">📸</div>
                <p><?php _e('Drag and drop your photo here or click to browse', 'design-your-dress'); ?></p>
                <p class="upload-hint"><?php _e('JPG, PNG, WebP up to 10MB', 'design-your-dress'); ?></p>
                <input type="file" id="dyd-image-upload" name="image" accept="image/*" hidden required>
            </div>
            
            <div id="dyd-image-preview" class="image-preview" style="display: none;">
                <img id="preview-img" src="" alt="">
                <button type="button" class="remove-image" id="dyd-remove-image"><?php _e('Remove Image', 'design-your-dress'); ?></button>
            </div>
        </div>
        
        <!-- Navigation Buttons -->
        <div class="dyd-navigation">
            <button type="button" class="dyd-btn dyd-btn-secondary" id="dyd-prev-btn" style="display: none;">
                ← <?php _e('Previous', 'design-your-dress'); ?>
            </button>
            
            <button type="button" class="dyd-btn dyd-btn-primary" id="dyd-next-btn">
                <?php _e('Next', 'design-your-dress'); ?> →
            </button>
            
            <button type="submit" class="dyd-btn dyd-btn-success" id="dyd-submit-btn" style="display: none;">
                <?php _e('Create My Designs', 'design-your-dress'); ?>
            </button>
        </div>
        
        <input type="hidden" name="design_id" id="dyd-design-id">
    </form>
</div>

<!-- Loading State -->
<div id="dyd-loading" class="dyd-loading" style="display: none;">
    <div class="loading-spinner"></div>
    <h3><?php _e('Creating Your Custom Designs...', 'design-your-dress'); ?></h3>
    <p class="loading-message"><?php _e('This may take a few minutes. Please don\'t close this window.', 'design-your-dress'); ?></p>
    <div class="progress-bar loading-progress">
        <div class="progress-indicator" style="width: 0%"></div>
    </div>
</div>

<!-- Results Gallery -->
<div id="dyd-gallery" class="dyd-gallery" style="display: none;">
    <div class="gallery-header">
        <h2><?php _e('Your Custom Dress Designs', 'design-your-dress'); ?></h2>
        <p><?php _e('Select your favorite design to order a custom dress', 'design-your-dress'); ?></p>
    </div>
    
    <div class="gallery-grid" id="dyd-gallery-grid"></div>
    
    <div class="gallery-actions">
        <button type="button" class="dyd-btn dyd-btn-secondary" id="dyd-back-to-form">
            ← <?php _e('Start Over', 'design-your-dress'); ?>
        </button>
    </div>
</div>

<!-- Quote Submission Success -->
<div id="dyd-success" class="dyd-success" style="display: none;">
    <div class="success-message">
        <div class="success-icon">✓</div>
        <h2><?php _e('Thank You!', 'design-your-dress'); ?></h2>
        <p><?php _e('Your design has been submitted for quotation.', 'design-your-dress'); ?></p>
        <p class="success-details"><?php _e('We\'ll send you a quote via email within 24 hours.', 'design-your-dress'); ?></p>
        
        <button type="button" class="dyd-btn dyd-btn-primary" id="dyd-create-another">
            <?php _e('Design Another Dress', 'design-your-dress'); ?>
        </button>
    </div>
</div>
