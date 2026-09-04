<?php
if (session_status() === PHP_SESSION_ACTIVE) {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        Session::generateCsrf();
    }
    $globalCsrfToken = $_SESSION[CSRF_TOKEN_NAME] ?? '';
} else {
    $globalCsrfToken = '';
}
?>
<meta name="csrf-token" content="<?= e($globalCsrfToken) ?>"/>
<script>
(function() {
    var csrfToken = <?= json_encode($globalCsrfToken) ?>;
    var csrfName  = <?= json_encode(CSRF_TOKEN_NAME) ?>;

    if (!csrfToken) return;

    // 1. Tự động đính kèm CSRF token cho mọi form POST khi submit
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (form && form.tagName === 'FORM' && (form.method || '').toUpperCase() === 'POST') {
            if (!form.querySelector('input[name="' + csrfName + '"]')) {
                var hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = csrfName;
                hidden.value = csrfToken;
                form.appendChild(hidden);
            }
        }
    }, true);

    // 2. Tự động đính kèm X-CSRF-TOKEN & body params cho mọi fetch request (POST/PUT/DELETE/PATCH)
    var origFetch = window.fetch;
    if (origFetch) {
        window.fetch = function(input, init) {
            init = init || {};
            var method = (init.method || 'GET').toUpperCase();
            if (['POST', 'PUT', 'DELETE', 'PATCH'].indexOf(method) !== -1) {
                if (!init.headers) {
                    init.headers = {};
                }
                if (init.headers instanceof Headers) {
                    if (!init.headers.has('X-CSRF-TOKEN')) init.headers.set('X-CSRF-TOKEN', csrfToken);
                } else if (Array.isArray(init.headers)) {
                    init.headers.push(['X-CSRF-TOKEN', csrfToken]);
                } else {
                    if (!init.headers['X-CSRF-TOKEN']) init.headers['X-CSRF-TOKEN'] = csrfToken;
                }

                if (init.body instanceof URLSearchParams) {
                    if (!init.body.has(csrfName)) init.body.append(csrfName, csrfToken);
                } else if (init.body instanceof FormData) {
                    if (!init.body.has(csrfName)) init.body.append(csrfName, csrfToken);
                } else if (typeof init.body === 'string') {
                    var isUrlEncoded = false;
                    if (init.headers instanceof Headers) {
                        isUrlEncoded = (init.headers.get('Content-Type') || '').indexOf('application/x-www-form-urlencoded') !== -1;
                    } else if (Array.isArray(init.headers)) {
                        for (var i = 0; i < init.headers.length; i++) {
                            if (init.headers[i][0].toLowerCase() === 'content-type' && init.headers[i][1].indexOf('application/x-www-form-urlencoded') !== -1) {
                                isUrlEncoded = true; break;
                            }
                        }
                    } else {
                        var cType = init.headers['Content-Type'] || init.headers['content-type'] || '';
                        isUrlEncoded = cType.indexOf('application/x-www-form-urlencoded') !== -1;
                    }
                    if (isUrlEncoded && init.body.indexOf(csrfName + '=') === -1) {
                        init.body += (init.body ? '&' : '') + encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfToken);
                    }
                } else if (init.body === undefined || init.body === null) {
                    init.headers['Content-Type'] = 'application/x-www-form-urlencoded';
                    init.body = encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfToken);
                }
            }
            return origFetch.call(this, input, init);
        };
    }
})();
</script>