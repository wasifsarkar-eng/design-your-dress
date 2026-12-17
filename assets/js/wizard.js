jQuery(document).ready(function($) {
    'use strict';
    
    const DYD = {
        currentStep: 1,
        totalSteps: 6,
        designId: null,
        formData: {},
        
        init: function() {
            this.bindEvents();
            this.updateProgressBar();
        },
        
        bindEvents: function() {
            // Navigation buttons
            $(document).on('click', '#dyd-next-btn', this.nextStep.bind(this));
            $(document).on('click', '#dyd-prev-btn', this.prevStep.bind(this));
            $(document).on('click', '#dyd-submit-btn', this.submitForm.bind(this));
            
            // Form submission
            $(document).on('submit', '#dyd-wizard-form', (e) => {
                e.preventDefault();
                return false;
            });
            
            // Image upload
            this.setupImageUpload();
            
            // Color picker
            this.setupColorPicker();
            
            // Gallery actions
            $(document).on('click', '#dyd-back-to-form', this.resetForm.bind(this));
            $(document).on('click', '#dyd-create-another', this.resetForm.bind(this));
            $(document).on('click', '.design-select-btn', this.selectDesign.bind(this));
        },
        
        setupImageUpload: function() {
            const uploadArea = $('#dyd-upload-area');
            const fileInput = $('#dyd-image-upload');
            
            // Click to upload
            uploadArea.on('click', function() {
                fileInput.click();
            });
            
            // File selected
            fileInput.on('change', (e) => {
                this.handleImageUpload(e.target.files[0]);
            });
            
            // Drag and drop
            uploadArea.on('dragover', (e) => {
                e.preventDefault();
                uploadArea.addClass('dragover');
            });
            
            uploadArea.on('dragleave', () => {
                uploadArea.removeClass('dragover');
            });
            
            uploadArea.on('drop', (e) => {
                e.preventDefault();
                uploadArea.removeClass('dragover');
                this.handleImageUpload(e.originalEvent.dataTransfer.files[0]);
            });
            
            // Remove image
            $(document).on('click', '#dyd-remove-image', () => {
                fileInput.val('');
                $('#dyd-image-preview').hide();
                uploadArea.show();
            });
        },
        
        handleImageUpload: function(file) {
            if (!file || !file.type.startsWith('image/')) {
                alert('Please select a valid image file');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = (e) => {
                $('#preview-img').attr('src', e.target.result);
                $('#dyd-upload-area').hide();
                $('#dyd-image-preview').show();
            };
            reader.readAsDataURL(file);
        },
        
        setupColorPicker: function() {
            const colorInput = $('#dyd-color-input');
            const colorDisplay = $('#dyd-color-display');
            
            colorInput.on('change input', function() {
                const color = $(this).val();
                colorDisplay.css('background-color', color);
                $('#dyd-color-input').val(color);
            });
            
            // Color presets
            $(document).on('click', '.color-preset', (e) => {
                const color = $(e.currentTarget).data('color');
                colorInput.val(color).trigger('change');
            });
        },
        
        nextStep: function(e) {
            e.preventDefault();
            
            if (!this.validateCurrentStep()) {
                return;
            }
            
            if (this.currentStep === 1) {
                this.formData.occasion = $('input[name="occasion"]:checked').val();
            } else if (this.currentStep === 2) {
                this.formData.dress_style = $('input[name="dress_style"]:checked').val();
            } else if (this.currentStep === 3) {
                this.formData.color = $('#dyd-color-input').val();
            } else if (this.currentStep === 4) {
                this.formData.fabric_vibe = $('input[name="fabric_vibe"]:checked').val();
            } else if (this.currentStep === 5) {
                this.formData.user_name = $('#user_name').val();
                this.formData.user_email = $('#user_email').val();
                this.formData.user_phone = $('#user_phone').val();
            }
            
            if (this.currentStep < this.totalSteps) {
                this.currentStep++;
                this.updateSteps();
            }
        },
        
        prevStep: function(e) {
            e.preventDefault();
            
            if (this.currentStep > 1) {
                this.currentStep--;
                this.updateSteps();
            }
        },
        
        updateSteps: function() {
            // Hide all steps
            $('.dyd-step').removeClass('active');
            
            // Show current step
            $(`.dyd-step[data-step="${this.currentStep}"]`).addClass('active');
            
            // Update buttons
            if (this.currentStep === 1) {
                $('#dyd-prev-btn').hide();
                $('#dyd-submit-btn').hide();
                $('#dyd-next-btn').show();
            } else if (this.currentStep === this.totalSteps) {
                $('#dyd-prev-btn').show();
                $('#dyd-submit-btn').show();
                $('#dyd-next-btn').hide();
            } else {
                $('#dyd-prev-btn').show();
                $('#dyd-submit-btn').hide();
                $('#dyd-next-btn').show();
            }
            
            this.updateProgressBar();
        },
        
        updateProgressBar: function() {
            const percentage = (this.currentStep / this.totalSteps) * 100;
            $('.progress-indicator').css('width', percentage + '%');
            $('.current-step').text(this.currentStep);
        },
        
        validateCurrentStep: function() {
            const step = $(`.dyd-step[data-step="${this.currentStep}"]`);
            const inputs = step.find('input[required], select[required], textarea[required]');
            
            let isValid = true;
            inputs.each(function() {
                if (!$(this).val() && !$(this).is(':checked')) {
                    isValid = false;
                    $(this).closest('.dyd-option, .dyd-form-group').addClass('error');
                }
            });
            
            return isValid;
        },
        
        submitForm: function(e) {
            e.preventDefault();
            
            if (!this.validateCurrentStep()) {
                alert('Please upload a photo to continue');
                return;
            }
            
            this.formData.user_name = $('#user_name').val();
            this.formData.user_email = $('#user_email').val();
            this.formData.user_phone = $('#user_phone').val();
            
            // Submit form data
            this.submitFormData();
        },
        
        submitFormData: function() {
            $.ajax({
                url: DYD_Config.apiUrl + 'submit-form',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(this.formData),
                success: (response) => {
                    this.designId = response.design_id;
                    this.uploadImage();
                },
                error: (xhr) => {
                    alert('Error submitting form. Please try again.');
                    console.error(xhr);
                }
            });
        },
        
        uploadImage: function() {
            const fileInput = $('#dyd-image-upload')[0];
            
            if (!fileInput.files.length) {
                alert('Please select an image');
                return;
            }
            
            const formData = new FormData();
            formData.append('image', fileInput.files[0]);
            formData.append('design_id', this.designId);
            
            // Show loading state
            $('#dyd-container').hide();
            $('#dyd-loading').show();
            
            $.ajax({
                url: DYD_Config.apiUrl + 'upload-image',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    this.pollForResults();
                },
                error: (xhr) => {
                    $('#dyd-loading').hide();
                    $('#dyd-container').show();
                    alert('Error uploading image. Please try again.');
                    console.error(xhr);
                }
            });
        },
        
        pollForResults: function() {
            let attempts = 0;
            const maxAttempts = 120; // 4 minutes with 2-second intervals
            
            const poll = setInterval(() => {
                $.ajax({
                    url: DYD_Config.apiUrl + 'get-status/' + this.designId,
                    type: 'GET',
                    success: (response) => {
                        const progress = Math.min((attempts / 30) * 100, 90);
                        $('#dyd-loading .progress-indicator').css('width', progress + '%');
                        
                        if (response.status === 'completed') {
                            clearInterval(poll);
                            this.showGallery();
                        } else if (response.status === 'failed') {
                            clearInterval(poll);
                            alert('Sorry, something went wrong. Please try again.');
                            location.reload();
                        }
                    }
                });
                
                attempts++;
                
                if (attempts >= maxAttempts) {
                    clearInterval(poll);
                    alert('Request timed out. Please try again later.');
                    location.reload();
                }
            }, 2000);
        },
        
        showGallery: function() {
            $('#dyd-loading').hide();
            
            $.ajax({
                url: DYD_Config.apiUrl + 'get-results/' + this.designId,
                type: 'GET',
                success: (response) => {
                    this.renderGallery(response.images);
                    $('#dyd-gallery').show();
                },
                error: () => {
                    alert('Error loading results. Please try again.');
                }
            });
        },
        
        renderGallery: function(images) {
            const gallery = $('#dyd-gallery-grid');
            gallery.empty();
            
            if (!images || images.length === 0) {
                gallery.html('<p>No images generated. Please try again.</p>');
                return;
            }
            
            images.forEach((image, index) => {
                const item = $(`
                    <div class="gallery-item">
                        <div class="gallery-image">
                            <img src="${image.image_url}" alt="Design ${index + 1}">
                        </div>
                        <button type="button" class="dyd-btn design-select-btn" data-image-id="${image.id}">
                            Select This Design
                        </button>
                    </div>
                `);
                gallery.append(item);
            });
        },
        
        selectDesign: function(e) {
            e.preventDefault();
            const imageId = $(e.target).data('image-id');
            
            $.ajax({
                url: DYD_Config.apiUrl + 'submit-quote',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    design_id: this.designId,
                    image_id: imageId
                }),
                success: (response) => {
                    $('#dyd-gallery').hide();
                    $('#dyd-success').show();
                },
                error: (xhr) => {
                    alert('Error submitting quote. Please try again.');
                    console.error(xhr);
                }
            });
        },
        
        resetForm: function() {
            this.currentStep = 1;
            this.designId = null;
            this.formData = {};
            
            $('#dyd-wizard-form')[0].reset();
            $('#dyd-image-preview').hide();
            $('#dyd-upload-area').show();
            
            $('#dyd-container').show();
            $('#dyd-gallery').hide();
            $('#dyd-success').hide();
            
            this.updateSteps();
        }
    };
    
    DYD.init();
});
