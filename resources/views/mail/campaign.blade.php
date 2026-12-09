<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"></head>
<body style="margin:0;padding:16px 8px;background:#ffffff">
{{-- "cid:name" = the picture name.jpg in the newsletter's folder, embedded in the email. --}}
{!! preg_replace_callback('/cid:([a-z0-9-]+)/', fn ($m) => is_file($dir.'/'.$m[1].'.jpg') ? $message->embed($dir.'/'.$m[1].'.jpg') : $m[0], $html) !!}
</body></html>
