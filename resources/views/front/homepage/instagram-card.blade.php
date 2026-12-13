<span class="ig-feed__mark" aria-hidden="true">W↗</span>
@if($post['image'])
    <img src="{{ $post['image'] }}" alt="" width="216" height="216" loading="lazy" decoding="async" referrerpolicy="no-referrer">
@endif
<span class="ig-feed__type">{{ $post['label'] }} <span aria-hidden="true">↗</span></span>
