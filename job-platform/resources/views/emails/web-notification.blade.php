<x-mail::message>
# {{ $notification->title }}

{{ $notification->message }}

<x-mail::button :url="$loginUrl">
Đăng nhập để xem thông báo
</x-mail::button>

Trân trọng,<br>
{{ config('app.name') }}
</x-mail::message>
