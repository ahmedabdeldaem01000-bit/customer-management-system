{{--
    Shared hero band. Pass the page title (and optionally a sub title):
    @include('site.layout.landing', ['title' => 'Articles'])
--}}
<section class="LandingPage col-12">
    <section class="landing col-12">
        <div class="col-12 col-lg-6">
            <span class="title">
                <h1>{{ $title }}</h1>
            </span>
            @isset($subTitle)
            <span class="subTitle">
                <p>{{ $subTitle }}</p>
            </span>
            @endisset

            @isset($cta)
            <a class="landing-cta" href="{{ $cta['url'] }}">
                {{ $cta['label'] }} <i class="fas fa-arrow-right"></i>
            </a>
            @endisset
        </div>
    </section>

    @isset($stats)
    <ul class="landing-stats">
        @foreach ($stats as $stat)
        <li>
            <span class="landing-stats__value" data-count="{{ $stat['value'] }}">0</span>
            <span class="landing-stats__label">{{ $stat['label'] }}</span>
        </li>
        @endforeach
    </ul>
    @endisset
</section>
