<section class="ig-feed story-shell" id="instagram" aria-labelledby="instagram-title">
    <div class="ig-feed__header">
        <div>
            <p class="story-eyebrow"><span>WEBZY / SOCIAL</span><i></i> FROM THE STUDIO</p>
            <h2 id="instagram-title">On Instagram.</h2>
        </div>
        <a class="story-text-link" href="{{ \App\Support\InstagramFeed::PROFILE }}">Follow @webzyllc <span aria-hidden="true">↗</span></a>
    </div>
    @if($instagramRows)
        @if(count(array_filter($instagramRows, fn ($row) => count($row) >= 8)))
            <label class="ig-feed__motion">
                <input class="ig-feed__pause" type="checkbox"> Pause automatic scrolling
            </label>
        @endif
        @foreach($instagramRows as $index => $row)
            @php($motion = count($row) >= 8)
            <div class="ig-feed__viewport{{ $motion ? ' ig-feed__viewport--motion' : '' }}" role="group"
                aria-label="{{ $index === 0 ? 'Latest Instagram posts' : 'Earlier Instagram posts' }}">
                <div class="ig-feed__track{{ $index === 0 ? ' ig-feed__track--right' : ' ig-feed__track--left' }}"
                    style="--ig-duration: {{ count($row) * 4 }}s">
                    <ul class="ig-feed__group">
                        @foreach($row as $post)
                            <li>
                                <a class="ig-feed__card" href="{{ $post['url'] }}"
                                    aria-label="{{ $post['caption'] ?: $post['label'].' by Webzy on Instagram' }}">
                                    @include('front.homepage.instagram-card')
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    @if($motion)
                        <ul class="ig-feed__group ig-feed__copy" aria-hidden="true">
                            @foreach($row as $post)
                                <li>
                                    <a class="ig-feed__card" href="{{ $post['url'] }}" tabindex="-1">
                                        @include('front.homepage.instagram-card')
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <p class="ig-feed__fallback">See our latest design, development and marketing posts on <a href="{{ \App\Support\InstagramFeed::PROFILE }}">@webzyllc</a>.</p>
    @endif
</section>
