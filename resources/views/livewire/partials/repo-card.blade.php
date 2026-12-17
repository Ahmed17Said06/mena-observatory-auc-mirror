@php
    // Also renders Observatory blog posts (App\Models\Blogs) in the Blogposts tab.
    $isBlog    = $r instanceof \App\Models\Blogs;
    $detailUrl = $isBlog ? route('blogs.single', $r->id) : route('repo.single', $r->id);
@endphp

<li class="kh-card">
    <a href="{{ $detailUrl }}" class="kh-card-img-link">
        <div class="kh-card-img">
            @if ($r->image && Storage::exists($r->image))
                <img src="{{ Storage::url($r->image) }}" alt="{{ $r->title }}" loading="lazy">
            @else
                {{-- No cover could be fetched for it (many publishers refuse the server):
                     a cover set from the resource's own title instead. --}}
                <div class="kh-card-img-placeholder">
                    <span class="kh-ph-title">{{ $r->title }}</span>
                    <span class="kh-ph-bar"></span>
                    <span class="kh-ph-label">MENA Observatory</span>
                </div>
            @endif
        </div>
    </a>

    <div class="kh-card-body">
        <a href="{{ $detailUrl }}" class="kh-card-title">
            {{ $r->title }}@if ($r->publish_date)<span class="kh-card-date"> &mdash; {{ \Carbon\Carbon::parse($r->publish_date)->format('Y') }}</span>@endif
        </a>

        @if ($r->description)
            <p class="kh-card-desc">{{ $isBlog ? Str::limit($r->description, 220) : $r->description }}</p>
        @endif

        @if ($r->is_research || $r->is_talk_webinar || $r->is_educational)
            <div class="kh-card-formats">
                @if ($r->is_research)
                    <span class="kh-format-badge kh-format-badge--research">@lang('translation.research')</span>
                @endif
                @if ($r->is_talk_webinar)
                    <span class="kh-format-badge kh-format-badge--talk">@lang('translation.talks-webinars')</span>
                @endif
                @if ($r->is_educational)
                    <span class="kh-format-badge kh-format-badge--edu">@lang('translation.educational-resources')</span>
                @endif
            </div>
        @endif

        <div class="kh-card-actions">
            @if ($r->data_link)
                <a class="kh-card-cta" href="{{ $r->data_link }}" target="_blank" rel="noopener">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    Link
                </a>
            @endif
            @if ($r->en_pdf)
                <a class="kh-card-cta" href="{{ Storage::url($r->en_pdf) }}" target="_blank" rel="noopener">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    English
                </a>
            @endif
            @if ($r->ar_pdf)
                <a class="kh-card-cta" href="{{ Storage::url($r->ar_pdf) }}" target="_blank" rel="noopener">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Arabic
                </a>
            @endif
            @if ($isBlog)
                <a class="kh-card-cta" href="{{ $detailUrl }}">{{ tr('Read blog post','اقرأ المقال') }} &rarr;</a>
            @elseif (!$r->data_link && !$r->en_pdf && !$r->ar_pdf)
                <a class="kh-card-cta" href="{{ $detailUrl }}">View details &rarr;</a>
            @endif
        </div>
    </div>
</li>
