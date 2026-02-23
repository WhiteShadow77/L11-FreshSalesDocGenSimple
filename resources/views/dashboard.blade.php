<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <title> Template settings
    </title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container-global {
            width: 100%;
            max-width: 1200px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            width: 100%;
            max-width: 1300px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 320px;
        }

        .section, .template-section {
            background-color: #ffffff;
            border: none;
            border-radius: 12px;
            margin-bottom: 10px;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }

        .section:hover, .template-section:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="file"]:focus,
        textarea:focus {
            outline: none;
            border-color: #4a90e2; /* Blue focus ring */
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        textarea {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace; /* Monospace for code */
            line-height: 1.5;
            resize: vertical;
            min-height: 200px;
        }

        button, .button, .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 18px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s, transform 0.1s;
        }

        button:active, .button:active, .btn:active {
            transform: translateY(1px);
        }

        #upload-template-file-button,
        .btn-success,
        .btn-primary {
            background-color: #4a90e2;
            color: white;
            margin-top: 10px;
            font-size: 12px;
        }

        #upload-template-file-button:hover,
        .btn-success:hover,
        .btn-primary:hover {
            background-color: #357abd;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
            font-size: 12px;
            margin-top: 4px;
        }

        #template-delete-button {
            background-color: #e74c3c;
            color: white;
        }

        #template-delete-button:hover {
            background-color: #c0392b;
        }

        .button {
            background-color: #6c757d;
            color: white;
        }

        .button:hover {
            background-color: #5a6268;
        }

        .template-buttons {
            margin-top: 20px;
            display: flex;
            gap: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            padding: 10px 14px;
            background-color: #f8f9fa;
            color: #666;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            color: #444;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #fcfcfc;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 700;
            background-color: #e3f2fd;
            color: #1976d2;
            border-radius: 4px;
        }
        #notification {
            display: flex;
            flex-direction: column;
        }

        .notification-success {
            padding: 1rem;
            margin-top: -5px;
            border-radius: 0.375rem;
            background-color: #e8f5e9;
            color: #2e7d32;
            margin-bottom: 12px;
            border: 1px solid #43B549;
            justify-content: center;
            text-align: center;
            height: 100%;
            width: 100%;
        }

        .notification-error {
            padding: 1rem;
            margin-bottom: 12px;
            border-radius: 0.375rem;
            background-color: #fce8e6;
            color: #c62828;
            border: 1px solid #f5c6cb;
            justify-content: center;
            text-align: center;
            height: 100%;
            width: 100%;
        }
        .pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            gap: 5px;
            list-style: none;
            padding: 0;
            margin-bottom: 0;
        }
        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background-color: #fff;
            color: #555;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 14px;
            font-weight: 500;
        }
        .page-link:hover:not(.active):not(.disabled) {
            background-color: #f0f0f0;
            border-color: #ccc;
            color: #333;
        }
        .page-link.active {
            background-color: #4a90e2;
            color: white;
            border-color: #4a90e2;
        }

        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
            background-color: #f9f9f9;
        }
        .text-danger {
            font-size: 14px;
            color: #c62828;
            padding-top: 5px;
            padding-left: 3px;
        }
        .input-with-action {
            display: flex;
            gap: 8px;
        }

        .input-with-action input {
            flex-grow: 1;
        }

        .input-with-action button {
            margin-top: 0;
            white-space: nowrap;
        }
        .header {
            font-size: 21px;
            margin: 0 auto 15px 0;
            font-weight: 600;
            color: #555;
        }

        .container .input-group:last-child {
            flex: 0 0 calc(50% + 50px);
        }

    </style>
</head>
<body>
<div class="container-global">
    <div class="header"> Template settings</div>
    <div id="notification"></div>
    <div  @if(is_null(session('error'))) hidden @endif class="notification-error">
        @if(!is_null(session('error')))
            {{session('error')}}
        @endif
    </div>
    <div class="container">
        <div class="input-group">
            <div class="section">
                <label for="callback-url">Webhook url:</label>
                <div class="input-with-action">
                    <input id="callback-url" type="text" value="{{route('api.documents.generate')}}" readonly>
                    <button id="copy-url-btn" class="btn btn-secondary">Copy</button>
                </div>
            </div>
            <div class="section">
                <label for="auth-token">Authentication token:</label>
                <div class="input-with-action">
                    <input id="auth-token" type="text" placeholder="Generate token..." readonly>
                    <button id="generate-token-btn" class="btn btn-primary">Generate</button>
                    <button id="copy-auth-token-btn" class="btn btn-secondary">Copy</button>
                </div>
            </div>
            @if(isset($downloadedTemplate))
                <div class="template-section">
                    <div>
                        <label for="current-template">Current template: </label>
                        <input type="text" value="{{$downloadedTemplate}}" readonly>
                    </div>
                    <div class="template-buttons">
                        <a href="{{$downloadedTemplateUrl}}" class="button"> Download</a>
                        <button id="template-delete-button" class="button"> Delete</button>
                    </div>
                </div>
            @endif
            <div class="section">
                <form action="{{ route('upload.template') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="template-file">Upload template:</label>
                    <input id="template-file" type="file" name="template_file">
                    @error('template_file')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <button type="submit" id="upload-template-file-button">Upload</button>
                </form>
            </div>
            <div class="section">
                <form action="{{ route('generate.doc') }}" method="POST">
                    @csrf
                    <label>Simulate Webhook Payload (JSON):</label>
                    <textarea name="json_payload" class="form-control" rows="12"
                              style="font-family: monospace; font-size: 14px;">{
  "client_name": "Acme Corporation",
  "client_address": "1234 Somewhere Rd. Nashville, TN 00000 United States",
  "proposal_number": "DEAL-2023-889",
  "current_date": "October 25, 2023",
  "estimated_days": 8,
  "grand_total": "$15,000.00",
  "services": [
    {
      "service_name": "UI/UX Design",
      "service_qty": "20",
      "service_rate": "$85",
      "service_total": "$1,700"
    },
    {
      "service_name": "Backend Development",
      "service_qty": "40",
      "service_rate": "$95",
      "service_total": "$3,800"
    }
  ]
}</textarea>
                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-paper-plane"></i> Send Payload & Generate
                    </button>
                </form>
            </div>
        </div>
        <div class="input-group">


            <div class="section">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Deal ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Download</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($docs as $doc)
                        <tr>
                            <td><span class="badge badge-info">{{ $doc->deal_id }}</span></td>
                            <td>{{ $doc->client_name }}</td>
                            <td>{{ $doc->created_at->format('M d, H:i') }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $doc->file_path) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-download"></i> .docx
                                </a>
                            </td>
                            <td>
                                <a href="{{route('generated-document.delete', ['id' => $doc->id])}}" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No documents yet.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                <!-- Pagination Block Added Here -->
                <div class="pagination">
                    @if($currentPage - 1 > 0)
                        <a href="{{$prevButtonUrl}}" class="page-link">&laquo;</a>
                    @else
                        <a href="#" class="page-link disabled">&laquo;</a>
                    @endif
                    @foreach($elements as $element)
                        @if(isset($element[$currentPage -1]))

                        @endif
                        @if(is_array($element))
                            @foreach($element as $key => $pageData)
                                @if($key == $currentPage)
                                    <a href="{{$pageData}}" class="page-link active">{{$key}}</a>
                                @else
                                    <a href="{{$pageData}}" class="page-link">{{$key}}</a>
                                @endif
                            @endforeach
                        @else
                            <li><span>&hellip;</span></li>
                        @endif
                    @endforeach
                    @if($currentPage < $lastPage)
                        <a href="{{$nextButtonUrl}}" class="page-link">&raquo;</a>
                    @else
                        <a href="#" class="page-link disabled">&raquo;</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
<script>
    $(document).ready(function () {
        let getCookie = function getCookie(name) {
            let matches = document.cookie.match(new RegExp(
                "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
            ));
            let result = matches ? decodeURIComponent(matches[1]) : undefined;
            return result;
        };

        $('#template-delete-button').on('click', function () {
            $.ajax({
                headers: {
                    'X-XSRF-TOKEN': getCookie('XSRF-TOKEN'),
                    'Accept': 'application/json'
                },
                type: "POST",
                url: 'http://localhost/templates',
                data: {
                    _method: 'DELETE'
                },
                success: function (response) {
                    console.log("", response);
                    $('.template-section').hide();
                    $(`#notification`)
                        .addClass('notification-success')
                        .text(response.message)
                        .show()
                        .fadeOut(4000);
                },
                error: function (response) {
                    console.error("Error deleting work image:", response);
                    $('#notification')
                        .removeAttr('hidden')
                        .addClass('notification-error')
                        .text('Error occurred. See logs.')
                        .fadeOut(4000);
                }
            });
        });

        $('#copy-auth-token-btn').on('click', function() {
            var copyText = document.getElementById("auth-token");

            // Select the text field
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices

            // Copy the text inside the text field
            navigator.clipboard.writeText(copyText.value).then(function() {
                var $btn = $('#copy-auth-token-btn');
                var originalText = $btn.text();

                // Visual Feedback
                $btn.text('Copied!');
                $btn.css('background-color', '#28a745'); // Change to green temporarily

                setTimeout(function() {
                    $btn.text(originalText);
                    $btn.css('background-color', ''); // Revert to CSS style
                }, 2000);
            }, function(err) {
                console.error('Async: Could not copy text: ', err);
            });
        });

        $('#copy-url-btn').on('click', function() {
            var copyText = document.getElementById("callback-url");

            // Select the text field
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices

            // Copy the text inside the text field
            navigator.clipboard.writeText(copyText.value).then(function() {
                var $btn = $('#copy-url-btn');
                var originalText = $btn.text();

                // Visual Feedback
                $btn.text('Copied!');
                $btn.css('background-color', '#28a745'); // Change to green temporarily

                setTimeout(function() {
                    $btn.text(originalText);
                    $btn.css('background-color', ''); // Revert to CSS style
                }, 2000);
            }, function(err) {
                console.error('Async: Could not copy text: ', err);
            });
        });

        $('#generate-token-btn').on('click', function(){
            $.ajax({
                headers: {
                    'X-XSRF-TOKEN': getCookie('XSRF-TOKEN'),
                    'Accept': 'application/json'
                },
                type: "POST",
                url: '{{route('auth-token-generate')}}',
                success: function (response) {
                    console.log("Token generated", response);
                    $('#auth-token').val(response.data.token);
                    $(`#notification`)
                        .addClass('notification-success')
                        .text(response.message)
                        .show()
                        .fadeOut(4000);
                },
                error: function (response) {
                    console.error("Error generate token:", response);
                    $('#notification')
                        .removeAttr('hidden')
                        .addClass('notification-error')
                        .text('Error occurred. See logs.')
                        .fadeOut(4000);
                }
            });
        });
    });
</script>
</html>