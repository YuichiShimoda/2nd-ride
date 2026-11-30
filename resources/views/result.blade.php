@extends('layouts.viewer')
@section('title', '買取実績｜セカンド・ライド｜2ND RiDE')
@section('description', '')
@section('meta_tags')
    <meta name="robots" content="noindex,nofollow">
@stop

@section('css')
    <link href="{{ asset('/css/mouse.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/common.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/result.css') }}" rel='stylesheet' type='text/css' media='all'>
@stop



@section('content_loader')
@stop



@section('content_sidebar')
@stop




@section('content')
    <section id="fv">
        <div class="content-box">
            <div class="tit-box">
                <p class="en" data-splitting>PURCHASED</p>
                <p class="en pc" data-splitting>ITEMS GALLERY</p>
                <p class="en sp" data-splitting>ITEMS</p>
                <p class="en sp" data-splitting>GALLERY</p>
                <h1 class="tit">買取実績</h1>
            </div>
            <div class="desc-box">
                <p>セカンド・ライドでは生活用品からブランド品まで、幅広く買取をおこなっています。</p>
                <p>多岐にわたる買取実績の中から特に珍しい品を厳選し、ご紹介します。</p>
            </div>
            <div class="gallery-box">
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/pump.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">Salvatore Ferragamo パンプス</h2>
                        <div class="bottom-box">
                            <h3 class="cat">ファッション</h3>
                            <time class="time">2026.10.28</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/antique.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">三代目 徳田八十吉 九谷焼</h2>
                        <div class="bottom-box">
                            <h3 class="cat">陶磁器</h3>
                            <time class="time">2026.10.06</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/tea-utensil.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">茶道具・煎茶道具一式</h2>
                        <div class="bottom-box">
                            <h3 class="cat">骨董品</h3>
                            <time class="time">2026.09.11</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/guitar.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">Fender ストラトキャスター</h2>
                        <div class="bottom-box">
                            <h3 class="cat">楽器</h3>
                            <time class="time">2026.06.10</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/lighter.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">S.T. Dupont ライター</h2>
                        <div class="bottom-box">
                            <h3 class="cat">ホビー</h3>
                            <time class="time">2026.06.02</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/gold-cup.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">純金盃</h2>
                        <div class="bottom-box">
                            <h3 class="cat">貴金属</h3>
                            <time class="time">2026.05.28</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/drawer.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">松本民芸家具 和箪笥</h2>
                        <div class="bottom-box">
                            <h3 class="cat">家具</h3>
                            <time class="time">2026.05.06</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/dress-shoe.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">メンズ レザーシューズ</h2>
                        <div class="bottom-box">
                            <h3 class="cat">ファッション</h3>
                            <time class="time">2026.04.29</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
                <div class="gallery-ele">
                    <div class="fig-box">
                        <img class="img lazyload" data-src="{{ asset('image/result/sewing-machine.webp') }}" alt="町">
                    </div>
                    <div class="info-box">
                        <h2 class="product">JANOME 電動ミシン 672</h2>
                        <div class="bottom-box">
                            <h3 class="cat">家電</h3>
                            <time class="time">2026.04.07</time>
                        </div>
                    </div>
                    <div class="door door-left"></div>
                    <div class="door door-right"></div>
                </div>
            </div>
        </div>
    </section>
@stop





@section('js')
    @vite([
        'resources/js/defense.ts',
        'resources/js/hamburger-menu.ts',
        'resources/js/smooth-scroll.ts',
        'resources/js/mouse.ts',
        'resources/js/result.ts',
    ])
@stop