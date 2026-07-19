@php
    $name = $name ?? '?';
    $size = $size ?? 32;
    $initial = mb_strtoupper(mb_substr(trim($name), 0, 1));
@endphp
<span class="sb-avatar" title="{{ $name }}"
      style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ round($size * 0.42) }}px;">
    {{ $initial }}
</span>
