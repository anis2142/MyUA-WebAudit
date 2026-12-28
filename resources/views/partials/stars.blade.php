@if($score !== null && $score >= 1)
    @php($stars = min(5, (int) round((float) $score)))
    <span class="ua-stars" aria-label="{{ $stars }} out of 5 stars"><span aria-hidden="true">{{ str_repeat('★', $stars) }}<span class="ua-star-empty">{{ str_repeat('☆', 5-$stars) }}</span></span></span>
@else
    <span class="text-secondary">Not audited</span>
@endif