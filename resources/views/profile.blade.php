@extends('layouts.viewer')
@section('title', 'プロフィール｜セカンド・ライド｜2ND RiDE')
@section('description', '')
@section('meta_tags')
    <meta name="robots" content="noindex,nofollow">
@stop

@section('css')
    <link href="{{ asset('/css/mouse.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/common.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/profile.css') }}" rel='stylesheet' type='text/css' media='all'>
@stop



@section('content_loader')
@stop



@section('content_sidebar')
@stop




@section('content')
    <section id="fv">
        <div class="content-box">
            <div class="tit-box">
                <h1 class="tit">プロフィール</h1>
                <p class="en" data-splitting>PROFILE</p>
            </div>
        </div>
    </section>



    <section id="intro">
        <div class="head-box">
            <h2 class="head" data-splitting>人と未来の<span class="yellow">可能性</span>を信じ</h2>
            <h2 class="head" data-splitting>新たな価値を創造する</h2>
            <h2 class="head" data-splitting>挑戦の先に次の時代を<span class="yellow">切り拓く</span></h2>
        </div>
        <div class="content-box">
            <div class="desc-box">
                <p>変化し続ける時代の中で、常に<span class="emphasis">新たな可能性</span>を追求し、<span class="emphasis">挑戦</span>を続ける経営者。独自の視点と柔軟な発想を大切にしながら、既存の価値観にとらわれない事業づくりに取り組んでいる。</p>
                <p>経営において最も重視するのは、人と人とのつながり、そして<span class="emphasis">一人ひとりが持つ可能性</span>。</p>
                <p>多様な個性や才能が交わることで生まれる<span class="emphasis">新たな価値</span>を信じ、社員とともに成長できる組織づくりを目指す。</p>
                <p>目先の成果だけでなく、その先にある未来を見据え、誠実な姿勢と確かな決断力で事業を牽引。</p>
                <p>社会に新しい価値を届けることを使命に、<span class="emphasis">次なるステージ</span>への挑戦を続けている。</p>
            </div>
        </div>
    </section>




    <section id="career">
        <div class="container">
            <div class="sticky-box">
                <div class="content-box">
                    <img class="scene1 pc lazyload" data-src="{{ asset('/image/profile/scene1.webp') }}" alt="シーン1">
                    <img class="scene2 pc lazyload" data-src="{{ asset('/image/profile/scene2.webp') }}" alt="シーン2">
                    <img class="scene3 pc lazyload" data-src="{{ asset('/image/profile/scene3.webp') }}" alt="シーン3">
                    <img class="scene4 pc lazyload" data-src="{{ asset('/image/profile/scene4.webp') }}" alt="シーン4">
                    <img class="scene1 sp lazyload" data-src="{{ asset('/image/profile/scene1-sp.webp') }}" alt="シーン1">
                    <img class="scene2 sp lazyload" data-src="{{ asset('/image/profile/scene2-sp.webp') }}" alt="シーン2">
                    <img class="scene3 sp lazyload" data-src="{{ asset('/image/profile/scene3-sp.webp') }}" alt="シーン3">
                    <img class="scene4 sp lazyload" data-src="{{ asset('/image/profile/scene4-sp.webp') }}" alt="シーン4">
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
        'resources/js/profile.ts',
    ])
@stop