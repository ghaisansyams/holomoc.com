/**
 * TinyMCE Configuration
 * File: public/js/tinymce-config.js
 */

const TinyMCEConfig = {
    // Default configuration
    default: {
        height: 500,
        menubar: false,
        statusbar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount', 'paste',
            'emoticons', 'codesample', 'hr', 'pagebreak', 'nonbreaking',
            'directionality', 'visualchars'
        ],
        toolbar: 'undo redo blocks fontfamily fontsize bold italic underline strikethrough forecolor backcolor alignleft aligncenter alignright alignjustify bullist numlist outdent indent link image media table emoticons charmap hr code fullscreen preview searchreplace visualblocks insertdatetime anchor help',
        toolbar_mode: 'wrap',
        font_size_formats: '8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt',
        font_family_formats: 'Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Georgia=georgia,palatino,serif; Tahoma=tahoma,arial,helvetica,sans-serif; Times New Roman=times new roman,times,serif; Verdana=verdana,geneva,sans-serif',
        block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6; Preformatted=pre',
        image_advtab: true,
        paste_data_images: true,
        automatic_uploads: true,
        branding: false,
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px }'
    },

    // Simple configuration (less features)
    simple: {
        height: 400,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
            'searchreplace', 'code', 'fullscreen', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo blocks ' +
            'bold italic forecolor backcolor alignleft aligncenter alignright alignjustify ' +
            'bullist numlist outdent indent link image media table ' +
            'removeformat code fullscreen help'
    },

    // Minimal configuration (basic features only)
    minimal: {
        height: 300,
        menubar: false,
        plugins: ['lists', 'link'],
        toolbar: 'undo redo bold italic bullist numlist link'
    },

    /**
     * Initialize TinyMCE with custom configuration
     * @param {string} selector - CSS selector for textarea
     * @param {string} configType - Configuration type: 'default', 'simple', or 'minimal'
     * @param {object} customConfig - Optional custom configuration to override
     */
    init: function(selector, configType = 'default', customConfig = {}) {
        const baseConfig = this[configType] || this.default;
        const config = {
            selector: selector,
            ...baseConfig,
            ...customConfig
        };
        
        tinymce.init(config);
    },

    /**
     * Initialize multiple TinyMCE instances
     * @param {array} instances - Array of {selector, configType, customConfig}
     */
    initMultiple: function(instances) {
        instances.forEach(instance => {
            this.init(instance.selector, instance.configType, instance.customConfig);
        });
    },

    /**
     * Get content from TinyMCE editor
     * @param {string} selector - Editor ID (without #)
     */
    getContent: function(selector) {
        const editor = tinymce.get(selector);
        return editor ? editor.getContent() : '';
    },

    /**
     * Set content to TinyMCE editor
     * @param {string} selector - Editor ID (without #)
     * @param {string} content - Content to set
     */
    setContent: function(selector, content) {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.setContent(content || '');
        }
    },

    /**
     * Save TinyMCE content to textarea
     * @param {string} selector - Editor ID (without #)
     */
    save: function(selector) {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.save();
        }
    },

    /**
     * Remove TinyMCE instance
     * @param {string} selector - Editor ID (without #)
     */
    remove: function(selector) {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.remove();
        }
    },

    /**
     * Reset TinyMCE editor content
     * @param {string} selector - Editor ID (without #)
     */
    reset: function(selector) {
        this.setContent(selector, '');
    },

    /**
     * Close all TinyMCE popups/dialogs
     */
    closePopups: function() {
        if (tinymce.activeEditor) {
            tinymce.activeEditor.windowManager.close();
        }
    },

    /**
     * Close all TinyMCE popups for all editors
     */
    closeAllPopups: function() {
        tinymce.editors.forEach(editor => {
            if (editor.windowManager) {
                editor.windowManager.close();
            }
        });
    }
};

// Make it available globally
window.TinyMCEConfig = TinyMCEConfig;