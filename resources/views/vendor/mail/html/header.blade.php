@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="{{ $url }}/images/logo-m.svg" class="logo" alt="ГППЦ">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
