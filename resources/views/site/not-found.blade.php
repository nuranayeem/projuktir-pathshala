{{-- 404: goes on to the page of the website at once. app/Site/ErrorPages.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <title>Page Not Found | Projuktir Pathshala Institute</title>
    <script>location.replace(@json($address));</script>
    <noscript><meta http-equiv="refresh" content="0;url={{ $address }}"></noscript>
</head>
<body></body>
</html>
