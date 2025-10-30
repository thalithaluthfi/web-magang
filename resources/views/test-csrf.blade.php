<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test CSRF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Test CSRF Token</h3>
                    </div>
                    <div class="card-body">
                        <p>CSRF Token: <code>{{ csrf_token() }}</code></p>
                        
                        <form id="testForm">
                            @csrf
                            <div class="mb-3">
                                <label for="testInput" class="form-label">Test Input</label>
                                <input type="text" class="form-control" id="testInput" name="test_input" value="Test Data">
                            </div>
                            <button type="submit" class="btn btn-primary">Test Submit</button>
                        </form>
                        
                        <div id="result" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#testForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                
                $.post('/test-csrf', $(this).serialize())
                    .done(function(data) {
                        $('#result').html('<div class="alert alert-success">' + data.message + '</div>');
                    })
                    .fail(function(xhr) {
                        $('#result').html('<div class="alert alert-danger">Error: ' + xhr.responseText + '</div>');
                    });
            });
        });
    </script>
</body>
</html>
