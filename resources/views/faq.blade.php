@extends('layouts.viewer')
@section('title', 'よくある質問｜セカンド・ライド｜2ND RiDE')
@section('description', '')
@section('meta_tags')
    <meta name="robots" content="noindex,nofollow">
@stop

@section('css')
    <link href="{{ asset('/css/mouse.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/common.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/faq.css') }}" rel='stylesheet' type='text/css' media='all'>
@stop



@section('content_loader')
@stop



@section('content_sidebar')
@stop




@section('content')
    <section id="title">
        <div class="content-box">
            <p class="en" data-splitting>FAQ</p>
            <h1 class="tit">よくある質問</h1>
        </div>
        <img class="left-shage lazyload" data-src="{{ asset('/image/faq/left-shape.svg') }}" alt="シェイプ">
        <img class="right-shage lazyload" data-src="{{ asset('/image/faq/right-shape.svg') }}" alt="シェイプ">
    </section>

    <section id="faq">
        <div class="desc-box">
            <p>下記は出張買取のご利用にあたって、お客様からよくいただくご質問となります。</p>
            <p>解決しない場合は、お電話やお問い合わせフォームよりお気軽にご相談ください。</p>
        </div>
        <div class="fax-box">
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">出張費や査定料などの費用はかかりますか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>出張費・査定料ともにすべて無料です。</p>
                        <p>また、ご予約後にご都合が悪くなりキャンセルされた場合においても、キャンセル料は一切いただきません。</p>
                        <p>安心してお気軽にご利用ください。</p>
                    </div>
                </div>
            </div>
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">品物が1点だけでも来てもらえますか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>1点からでもご対応させていただきます。</p>
                        <p>「 これ1つだけで呼ぶのは申し訳ない。 」と遠慮される必要はございませんので、ぜひお気軽にご相談ください。</p>
                    </div>
                </div>
            </div>
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">長年使っていない不用品でも買い取ってもらえますか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>品物の状態や素材、需要などによっては十分に買取が可能です。</p>
                        <p>お客様にとっては不要になったものでも「 使いたい 」「 探していた 」という方がたくさんいらっしゃいます。</p>
                        <p>当店は" 買取専門店 "であり不用品回収業者ではありません。再販が難しいゴミ・廃棄物の処分のみを引き受けることはできかねますので、あらかじめご了承ください。</p>
                    </div>
                </div>
            </div>
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">町から離れた地域に住んでいますが、来てもらえますか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>お住まいが東海3県（ 愛知県・三重県・岐阜県 ）のエリア内であれば、原則として対応可能です。</p>
                        <p>地域や日程によってはお時間を調整させていただく場合もございますので、まずは一度お問い合わせください。</p>
                    </div>
                </div>
            </div>
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">大型品を見てほしいのですが、エレベーターのない住まいでも大丈夫ですか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>大型品の搬出もお任せください。</p>
                        <p>品物の大きさや重さによっては、安全な搬出のために少しだけお手伝いをお願いする場合がございます。</p>
                        <p>また、階段からの搬出が難しい場合は専門業者の手配も承っておりますので、ご予約時にお知らせください。</p>
                    </div>
                </div>
            </div>
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">査定額を聞いたあと、必ず売らなければなりませんか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>必ずお売りいただく必要はございません。</p>
                        <p>提示させていただいた査定額にしっかりとご納得いただけた場合のみ、買取の手続きを進めさせていただきます。</p>
                    </div>
                </div>
            </div>




            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">契約後でもキャンセル（ クーリング・オフ ）はできますか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>キャンセル可能です。</p>
                        <p>出張買取は特定商取引法の対象となるため、契約書面をお受け取りになった日を含めて8日以内であれば、無条件で契約の解除（ クーリング・オフ ）ができます。</p>
                        <p>ご契約時にはクーリング・オフ制度についても書面を用いて分かりやすくご説明いたします。</p>
                        <p>万が一、売却後に気持ちが変わられた場合も遠慮なくご連絡ください。</p>
                    </div>
                </div>
            </div>
            <div class="faq-ele">
                <div class="each-q accordion-title">
                    <div class="question-box">
                        <span class="triangle">▼</span>
                        <p class="tit">予約当日までに何か準備しておくことはありますか？</p>
                    </div>
                </div>
                <div class="each-a accordion-content">
                    <div class="answer-box">
                        <p>特別なご準備は必要ありませんが、ご成約時に古物営業法に基づくご本人様確認が必要となります。</p>
                        <p>運転免許証やマイナンバーカードなどの現住所が確認できる本人確認書類を1点ご用意ください。</p>
                        <p>また、査定は玄関先やお部屋などお客様のご希望の場所でおこないます。</p>
                        <p>重たいお品物や大きな家具などを事前に玄関まで運んでおく必要はございませんので、そのままの状態でお待ちください。</p>
                    </div>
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
        'resources/js/faq.ts',
    ])
@stop