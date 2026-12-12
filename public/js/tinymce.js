const TinyMCEConfig = {
    default: {
        height: 500,
        menubar: false,
        statusbar: false,
        skin: 'oxide-dark',
        content_css: 'dark',
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount',
            'emoticons', 'codesample', 'pagebreak', 'nonbreaking',
            'directionality', 'visualchars'
        ],
        toolbar: 'undo redo blocks fontfamily fontsize bold italic underline strikethrough forecolor backcolor alignleft aligncenter alignright alignjustify bullist numlist outdent indent link image media table emoticons charmap code fullscreen preview searchreplace visualblocks insertdatetime anchor help',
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

    minimal: {
        height: 300,
        menubar: false,
        plugins: ['lists', 'link'],
        toolbar: 'undo redo bold italic bullist numlist link'
    },

    init: function(selector, configType = 'default', customConfig = {}) {
        const baseConfig = this[configType] || this.default;
        const config = {
            selector: selector,
            ...baseConfig,
            ...customConfig
        };
        // this file is called tinymce.js, which makes TinyMCE look for its plugins next to it: point it at the library itself
        const lib = [...document.scripts].map(el => el.src).find(src => /\/tinymce\.min\.js/.test(src));
        if (lib && !config.base_url) {
            config.base_url = lib.replace(/\/tinymce\.min\.js.*$/, '');
            config.suffix = '.min';
        }

        tinymce.init(config);
    },

    initMultiple: function(instances) {
        instances.forEach(instance => {
            this.init(instance.selector, instance.configType, instance.customConfig);
        });
    },

    getContent: function(selector) {
        const editor = tinymce.get(selector);
        return editor ? editor.getContent() : '';
    },

    setContent: function(selector, content) {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.setContent(content || '');
        }
    },

    save: function(selector) {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.save();
        }
    },

    remove: function(selector) {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.remove();
        }
    },

    reset: function(selector) {
        this.setContent(selector, '');
    },

    closePopups: function() {
        if (tinymce.activeEditor) {
            tinymce.activeEditor.windowManager.close();
        }
    },

    closeAllPopups: function() {
        tinymce.editors.forEach(editor => {
            if (editor.windowManager) {
                editor.windowManager.close();
            }
        });
    }
};

window.TinyMCEConfig = TinyMCEConfig;