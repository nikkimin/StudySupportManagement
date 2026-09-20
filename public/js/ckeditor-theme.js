/**
 * CKEditor Theme Controller - Tự động đồng bộ giao diện CKEditor theo Light/Dark Mode của hệ thống
 */
window.CKEditorTheme = {
    apply: function(editorInstance) {
        if (!editorInstance) return;
        var theme = document.documentElement.getAttribute('data-theme') || 'light';
        var uiColor = (theme === 'dark') ? '#1e2433' : '#f8f9fa';
        var bgColor = (theme === 'dark') ? '#161b27' : '#ffffff';
        var textColor = (theme === 'dark') ? '#e2e8f0' : '#212529';

        try {
            editorInstance.setUiColor(uiColor);
            var iframeDoc = editorInstance.document;
            if (iframeDoc) {
                var body = iframeDoc.getBody();
                if (body) {
                    body.setStyle('background-color', bgColor);
                    body.setStyle('color', textColor);
                }
            }
        } catch (e) {}
    },
    attach: function(editorInstance) {
        if (!editorInstance) return;
        
        editorInstance.on('instanceReady', function() {
            window.CKEditorTheme.apply(editorInstance);
        });

        if (window.MutationObserver) {
            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'data-theme') {
                        window.CKEditorTheme.apply(editorInstance);
                    }
                });
            });
            observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
        }
    }
};
