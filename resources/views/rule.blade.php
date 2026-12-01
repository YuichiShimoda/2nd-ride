@extends('layouts.viewer')
@section('title', '特定商取引法に基づく表記｜セカンド・ライド｜2ND RiDE')
@section('description', '')
@section('meta_tags')
    <meta name="robots" content="noindex,nofollow">
@stop

@section('css')
    <link href="{{ asset('/css/mouse.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/common.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/rule.css') }}" rel='stylesheet' type='text/css' media='all'>
@stop



@section('content_loader')
@stop



@section('content_sidebar')
@stop




@section('content')
    <section id="title">
        <div class="content-box">
            <p class="en" data-splitting>LEGAL</p>
            <p class="en" data-splitting>NOTICE</p>
            <h1 class="tit">特定商取引法に基づく表記</h1>
        </div>
        <img class="left-shage lazyload" data-src="{{ asset('/image/rule/left-shape.svg') }}" alt="シェイプ">
        <img class="right-shage lazyload" data-src="{{ asset('/image/rule/right-shape.svg') }}" alt="シェイプ">
    </section>
    </section>


    <section id="info">
        <p class="desc">特定商取引に基づく表記は下記のとおりです。</p>
        <div class="info-box">
            <div class="left-box">
                <div class="outline-ele">
                    <P class="item">事業者<span class="bracket">（ 屋号 ）</span></P>
                    <p class="detail">セカンド・ライド</p>
                </div>
                <div class="outline-ele">
                    <P class="item">代表者</P>
                    <p class="detail">柴原 輝</p>
                </div>
                <div class="outline-ele">
                    <P class="item">住所</P>
                    <p class="detail">〒492-8092<br>愛知県 稲沢市 下津穂所 一丁目 5-9<br>サン アーク 202</p>
                </div>
                <div class="outline-ele">
                    <P class="item">電話番号</P>
                    <a class="detail" class="tel" href="tel:07011464820">070-1146-4820</a>
                </div>
                <div class="outline-ele">
                    <P class="item">メールアドレス</P>
                    <a class="detail" class="mail" href="mailto:info@2nd-ride.jp">info@2nd-ride.jp</a>
                </div>
                <div class="outline-ele">
                    <P class="item">クーリングオフについて</P>
                    <p class="detail">契約書を受領した日から8日間は、契約解除の意思を書面で発送することにより契約解除可能</p>
                </div>
                <div class="outline-ele">
                    <P class="item">古物商許可</P>
                    <p class="detail">愛知県公安委員会：第<span class="num">542642600300</span>号</p>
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
        'resources/js/rule.ts',
    ])
@stop