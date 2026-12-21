<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>OneCare365 — {{ $patient->record_code }}</title>
<style>
@include('pdf._styles')
</style>
</head>
<body>
@include('pdf._body', ['forPdf' => true])
</body>
</html>
