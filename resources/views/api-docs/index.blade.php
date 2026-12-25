<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
</head>
<body>
    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}">
        function getCookie(name) {
            const match = document.cookie.match(new RegExp('(^|;\\s*)(' + name + ')=([^;]*)'));
            return match ? decodeURIComponent(match[3]) : null;
        }

        window.onload = function () {
            window.ui = SwaggerUIBundle({
                url: @json($specUrl),
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                requestInterceptor: function (req) {
                    req.credentials = 'include';
                    req.headers = req.headers || {};
                    req.headers['Accept'] = req.headers['Accept'] || 'application/json';

                    const xsrf = getCookie('XSRF-TOKEN');
                    if (xsrf && req.method && !['GET', 'HEAD'].includes(req.method.toUpperCase())) {
                        req.headers['X-XSRF-TOKEN'] = xsrf;
                    }

                    return req;
                },
            });
        };
    </script>
</body>
</html>
