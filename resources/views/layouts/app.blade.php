<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Program Magang - Kantor Kominfo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .hero {
            background: url('/images/bg-kantor.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        .hero h1, .hero p {
            text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
        }
    </style>
</head>
<body>
    @yield('content')

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>&copy; {{ date('Y') }} Kantor Kominfo - Program Magang</p>
    </footer>
    
    <script>
        // Setup CSRF token untuk AJAX requests
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };
        
        // Setup default headers untuk AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Refresh CSRF token setiap 30 menit
        setInterval(function() {
            $.get('/refresh-csrf').done(function(data) {
                $('meta[name="csrf-token"]').attr('content', data.token);
                $('input[name="_token"]').val(data.token);
                window.Laravel.csrfToken = data.token;
            });
        }, 30 * 60 * 1000); // 30 menit
        
        // Handle form submission dengan CSRF token refresh
        $(document).on('submit', 'form', function(e) {
            var form = $(this);
            var token = $('meta[name="csrf-token"]').attr('content');
            form.find('input[name="_token"]').val(token);
        });
    </script>
</body>
</html>
