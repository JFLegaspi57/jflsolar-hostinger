<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"></head>
<body style="margin:0;padding:16px 8px;background:#ffffff">
{!! is_file($poster) ? str_replace('cid:poster', $message->embed($poster), $html) : $html !!}
</body></html>
