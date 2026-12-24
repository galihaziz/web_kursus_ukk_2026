@props(['course'])

<article class="course-card" data-course-card data-category="{{ $course['category'] }}" data-level="{{ strtolower($course['level']) }}" data-format="{{ strtolower($course['format']) }}">
    <div class="course-card-content">
        <div class="tag-row">
            <span class="tag tag-primary">{{ $course['format'] }}</span>
            <span class="tag">{{ $course['level'] }}</span>
        </div>
        <h2>{{ $course['title'] }}</h2>
        <p class="course-duration">{{ $course['duration'] }}</p>
        <div class="schedule-box">
            <strong>Jadwal: {{ $course['schedule'] }}</strong>
            <span>Jam: {{ $course['hours'] }}</span>
        </div>
        <div class="quota-line">
            @if ($course['quota'] > 0)
                <strong>Sisa Kuota: {{ $course['quota'] }} / {{ $course['capacity'] }} Kursi</strong>
                <span class="progress-track"><span style="width: {{ (($course['capacity'] - $course['quota']) / $course['capacity']) * 100 }}%"></span></span>
            @else
                <strong class="text-muted">Kuota Penuh ({{ $course['capacity'] }} / {{ $course['capacity'] }})</strong>
                <span class="progress-track is-full"><span></span></span>
            @endif
        </div>
        <div class="course-card-footer">
            <strong class="course-price">Rp {{ number_format($course['price'], 0, ',', '.') }}</strong>
            <a class="button button-primary button-block" href="{{ route('courses.show', $course['id']) }}">
                {{ $course['quota'] > 0 ? 'Lihat Detail & Jadwal' : 'Lihat Detail Batch' }}
            </a>
        </div>
    </div>
</article>
