@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
@else
<img src="{{url('/')}}/assets/images/{{get_setting('logo')}}" class="logo" alt="Website logo">
@endif
</a>
</td>
</tr>
