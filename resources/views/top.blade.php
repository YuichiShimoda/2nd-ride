@extends('layouts.viewer')
@section('title', 'セカンド・ライド｜2ND RiDE')
@section('description', '')
@section('meta_tags')
@stop

@section('css')
	<link href="{{ asset('/css/common.css') }}" rel='stylesheet' type='text/css' media='all'>
    <link href="{{ asset('/css/loading.css') }}" rel='stylesheet' type='text/css' media='all'>
	<link href="{{ asset('/css/mouse.css') }}" rel='stylesheet' type='text/css' media='all'>
	<link href="{{ asset('/css/style-sp.css') }}" rel='stylesheet' type='text/css' media='all and (max-width: 700px)'>
	<link href="{{ asset('/css/style.css') }}" rel='stylesheet' type='text/css' media='all and (min-width: 700px)'>

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@14/swiper-bundle.min.css">
@stop



@section('content_loader')
    <div id="loader-bg">
		<div class="logo-box">
			<svg class="logo" viewBox="0 0 460 127" xmlns="http://www.w3.org/2000/svg">
				<g class="swoosh-box">
					<path class="green-swoosh" d="M300.645 34.2593C287.02 -5.52333 222.491 -13.0923 183.475 34.7841C220.896 -11.1345 328.277 11.0275 286.132 84.8001C302.966 62.7591 304.843 46.511 300.645 34.2593Z" fill="#00A000"/>
					<path class="gray-top" d="M236.56 0.025747C211.774 -0.620141 177.481 10.8847 156.509 34.6817H172.112C186.664 13.9729 213.792 0.792739 236.56 0.025747Z" fill="#CCCCCC"/>
					<path class="gray-bottom" d="M268.976 103.976H251.375C239.426 110.072 230.323 114.956 213.61 117.923C189.894 122.142 155.964 116.167 145.468 102.523C170.557 135.1 236.782 132.779 268.996 103.956L268.976 103.976Z" fill="#CCCCCC"/>
				</g>
				<g class="letter-box">
					<path class="letter" d="M24.2615 79.5116H57.5858C62.0263 79.5116 65.3971 83.5282 64.6301 87.9082L62.5511 97.5158H0L1.53401 88.8366C3.71391 77.1299 6.62045 71.5995 10.6775 67.0379C14.7345 62.4965 21.5568 59.4285 31.1444 57.8542L47.9377 55.3918C51.2479 54.8064 52.358 53.7972 52.4993 49.8412C52.5801 47.964 51.5103 46.3695 48.5432 46.3695H39.7429C33.8289 46.3695 32.3352 47.298 30.2966 48.9934C28.8635 50.1843 27.2084 51.0118 25.3515 51.0118H8.82053C10.294 42.6556 13.8262 36.5197 19.3971 32.604C24.968 28.6883 32.6582 26.7305 42.4274 26.7305H47.756C57.4647 26.7305 64.2668 28.6479 68.1623 32.4627C72.0579 36.2775 73.2892 42.2116 71.8763 50.2246C70.645 57.2083 68.1018 62.436 64.2264 65.9278C61.3199 68.5517 58.3326 69.6417 53.67 70.6912C50.7231 71.3573 47.7358 71.8821 44.7284 72.2656L31.649 74.0014C27.713 75.0106 24.9478 77.5942 24.2413 79.4914L24.2615 79.5116Z" fill="#fff"/>
					<path class="letter" d="M136.385 97.516H119.914L96.1171 67.3208L91.8179 91.6828C91.2124 95.0536 88.2856 97.516 84.8543 97.516H71.5529L81.5441 40.8394H101.143L122.397 67.8052L126.111 46.7331C126.717 43.322 129.684 40.8394 133.135 40.8394H146.376L136.385 97.516Z" fill="#fff"/>
					<path class="letter" d="M212.843 67.9666L212.419 70.3887C210.683 80.2183 206.909 87.1818 201.076 91.3195C195.242 95.4573 186.583 97.516 175.139 97.516H142.44L151.402 46.6725C151.987 43.3018 154.934 40.8394 158.346 40.8394H185.11C196.575 40.8394 204.487 42.8981 208.867 47.0358C213.247 51.1736 214.559 58.137 212.843 67.9666ZM168.761 57.3499L164.582 80.9853H176.693C181.981 80.9853 185.877 80.1578 188.4 78.4825C190.923 76.8072 192.538 73.9815 193.244 69.985L193.527 68.3703C194.233 64.3739 193.607 61.5481 191.69 59.8729C189.752 58.1976 186.159 57.3701 180.871 57.3701H168.761V57.3499Z" fill="#fff"/>
					<path class="letter" d="M268.875 72.7479C278.059 69.1955 283.549 62.3128 285.345 52.1198C286.718 44.349 285.507 38.4553 281.753 34.4387C277.978 30.422 271.761 28.4238 263.062 28.4238H224.147L221.422 43.905H257.653C261.972 43.905 264.858 47.3968 264.091 51.7162C263.324 56.0355 259.207 59.5274 254.907 59.5274H218.677L211.975 97.5338H233.31L237.287 75.0287H246.369L254.746 97.5338H278.745L268.895 72.7479H268.875Z" fill="#fff"/>
					<path class="letter" d="M300.664 97.5162H319.9L326.601 59.5098H307.365L300.664 97.5162Z" fill="#fff"/>
					<path class="l-i-dot" d="M325.552 40.8394H313.704C311.948 40.8394 310.434 42.1109 310.131 43.8468L309.001 50.2855C308.618 52.5057 310.313 54.5443 312.574 54.5443H324.422C326.178 54.5443 327.692 53.2727 327.995 51.5369L329.125 45.0982C329.508 42.8779 327.813 40.8394 325.552 40.8394Z" fill="#00A000"/>
					<path class="letter" d="M396.802 67.9666L396.379 70.3887C394.643 80.2183 390.868 87.1818 385.035 91.3195C379.202 95.4573 370.543 97.516 359.098 97.516H326.4L335.361 46.6523C335.947 43.2816 338.874 40.8394 342.285 40.8394H369.069C380.534 40.8394 388.446 42.8981 392.826 47.0358C397.206 51.1736 398.518 58.137 396.802 67.9666ZM352.7 57.3499L348.522 80.9853H360.632C365.92 80.9853 369.816 80.1578 372.339 78.4825C374.862 76.8072 376.477 73.9815 377.183 69.985L377.466 68.3703C378.172 64.3739 377.547 61.5481 375.629 59.8729C373.691 58.1976 370.099 57.3701 364.81 57.3701H352.7V57.3499Z" fill="#fff"/>
					<path class="letter" d="M454.005 92.0257L453.016 97.5157H396.278L405.24 46.7328C405.846 43.3217 408.813 40.8188 412.284 40.8188H460L457.356 54.544H422.881L421.347 65.1204H452.33L450.15 76.8675H419.167L417.996 83.73H447.062C451.462 83.73 454.772 87.7063 454.005 92.0257Z" fill="#fff"/>
				</g>
			</svg>
		</div>
		<div class="light-effect"></div>
        <div class="overlay-top"></div>
        <div class="overlay-bottom"></div>
    </div>
@stop



@section('content_sidebar')
@stop




@section('content')
<!-- 	<section id="test">
		<div class="content-box">
			<h1 data-splitting class="slash-animation">SAMURAI</h1>
		</div>
	</section>
	<section id="test2">
		<div class="content-box">
			<div class="glitch-wrapper">
				<img class="glitch-img base lazyload" data-src="{{ asset('/image/top/service/service1.webp') }}" alt="予約">
				<img class="glitch-img red-layer lazyload" data-src="{{ asset('/image/top/service/service1.webp') }}" alt="予約">
				<img class="glitch-img cyan-layer lazyload" data-src="{{ asset('/image/top/service/service1.webp') }}" alt="予約">
			</div>
		</div>
	</section> -->

















	<section id="mv">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<img class="logo lazyload" data-src="{{ asset('/image/logo.svg') }}" alt="2ND RiDE">
					<div class="en-box">
						<p><span class="green" data-splitting>CHALLENGE</span></p>
						<p data-splitting>OPENS</p>
						<p data-splitting>NEW <span class="green" data-splitting>WAY</span></p>
					</div>
					<div class="right-bottom-box">
						<p class="desc">新たな一歩を共に創る、信頼と専門性を<br class="sp">兼ね備えた出張買取パートナー<br class="all">セカンド・ライドは、迅速かつ丁寧な査定で<br class="sp">お客様の新たな挑戦を後押しし<br class="pc">顧客満足を<br class="sp2">高めながら共に成長し続ける未来を切り開きます</p>
						<svg class="hatching" viewBox="0 0 24 130" xmlns="http://www.w3.org/2000/svg">
							<path d="M0 123.379L24 90V96.6243L0 130V123.379Z" fill="#00A000"/>
							<path d="M0 108.376L24 75V81.6209L0 115V108.376Z" fill="#00A000"/>
							<path d="M0 93.3791L24 60V66.6209L0 100V93.3791Z" fill="#00A000"/>
							<path d="M0 78.3791L24 45V51.6209L0 85V78.3791Z" fill="#00A000"/>
							<path d="M0 63.3791L24 30V36.6209L0 70V63.3791Z" fill="#00A000"/>
							<path d="M0 48.3791L24 15V21.6243L0 55V48.3791Z" fill="#00A000"/>
							<path d="M0 33.3757L24 0V6.62086L0 40V33.3757Z" fill="#00A000"/>
						</svg>
					</div>
					<div class="top-rect"></div>
					<img class="top-shape pc lazyload" data-src="{{ asset('/image/top/mv/top-shape.svg') }}" alt="シェイプ">
					<img class="top-shape sp lazyload" data-src="{{ asset('/image/top/mv/top-shape-sp.svg') }}" alt="シェイプ">
					<div class="bottom-shape-box">
						<div class="inner-box">
							<div class="scroll-box">
								<p class="txt">Scroll</p>
								<div class="line"></div>
							</div>
						</div>
						<img class="bottom-shape pc lazyload" data-src="{{ asset('/image/top/mv/bottom-shape.svg') }}" alt="シェイプ">
						<img class="bottom-shape sp lazyload" data-src="{{ asset('/image/top/mv/bottom-shape-sp.svg') }}" alt="シェイプ">
					</div>
				</div>
			</div>
		</div>
	</section>
	<div id="mv-scroll-space"></div>








	<section id="belief">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<div class="txt-box">
						<div class="sentence-box">
							<p class="txt" data-splitting>現場で培った対人力と機動力で</p>
							<p class="txt" data-splitting>次の一歩を力強く支えます</p>
							<h2 class="note">営業・経営の最前線で数々の経験を重ねて生まれた「 セカンド・ライド 」<br>これまで築いてきたご縁を大切にし、新たな価値と可能性を創造します。</h2>
							<p class="top-char">信</p>
							<p class="bottom-char">念</p>
							<div class="logo-box">
								<img class="logo lazyload" data-src="{{ asset('/image/logo.svg') }}" alt="2ND RiDE">
								<div class="streak-box">
									<div class="base"></div>
									<div class="highlight"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="scroll-box">
						<div class="inner-box">
							<div class="base"></div>
							<div class="progress"></div>
						</div>
					</div>
					<div class="ticker slider-box1">
						<div class="ticker-track">
							<div class="ticker-group">
								<p>CONCEPT</p>
								<p>BELIEF</p>
								<p>PHILOSOPHY</p>
								<p>PRIDE</p>
							</div>
							<div class="ticker-group" aria-hidden="true">
								<p>CONCEPT</p>
								<p>BELIEF</p>
								<p>PHILOSOPHY</p>
								<p>PRIDE</p>
							</div>
						</div>
					</div>
					<div class="ticker slider-box2">
						<div class="ticker-track">
							<div class="ticker-group">
								<p>CONCEPT</p>
								<p>BELIEF</p>
								<p>PHILOSOPHY</p>
								<p>PRIDE</p>
							</div>
							<div class="ticker-group" aria-hidden="true">
								<p>CONCEPT</p>
								<p>BELIEF</p>
								<p>PHILOSOPHY</p>
								<p>PRIDE</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div id="belief-scroll-space"></div>









	<section id="service">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<div class="rect"></div>
					<div class="circle-box">
						<div class="inner-box">
							<div class="circle1"></div>
							<div class="circle2"></div>
							<div class="small-circle"></div>
						</div>
					</div>
					<img class="pixel lazyload" data-src="{{ asset('/image/top/service/pixel.svg') }}" alt="pixel">
					<div class="black-bg"></div>
				</div>
			</div>
			<div class="scroll-content-box">
				<div class="tit-box">
					<p class="en" data-splitting>Service</p>
					<div class="desc-box">
						<p>ご予約の受付から現地での査定・搬出作業まで、経験豊富な査定士がワンストップで対応いたします。</p>
						<p>生活雑貨や大型家具からブランド品・専門的な品物まで幅広く査定・買取。<br>お客様のご要望や状況に合わせて、最適なプランをご提案いたします。</p>
						<p>買取だけでなく、お片づけや暮らしのお困りごとのご相談にも<br>親身に寄り添い、安心・誠実なサービスをお届けします。</p>
					</div>
				</div>
				<div class="step-box">
					<div class="circle-trace-box">
						<div class="circle-ele"></div>
						<div class="circle-ele"></div>
						<div class="circle-ele"></div>
						<div class="circle-ele"></div>
					</div>
					<div class="road-box">
						<div class="inner-box">
							<div class="car-box">
								<div class="inside-box">
									<img class="car lazyload" data-src="{{ asset('/image/top/service/van.webp') }}" alt="ハイエース">
									<img class="l-light lazyload" data-src="{{ asset('/image/top/service/l-light.svg') }}" alt="左ライト">
									<img class="r-light lazyload" data-src="{{ asset('/image/top/service/r-light.svg') }}" alt="右ライト">
								</div>
							</div>
						</div>
					</div>
					<div class="top-diagonal-box">
						<div class="inner-box">
							<div class="label-box">
								<h2>出張買取</h2>
							</div>
						</div>
					</div>
					<div class="bottom-diagonal-box">
						<div class="inner-box"></div>
					</div>
					<div class="left-box">
						<div class="step-ele step1">
							<div class="img-box">
								<img class="img base lazyload" data-src="{{ asset('/image/top/service/service1.webp') }}" alt="予約">
								<img class="img red-layer lazyload" data-src="{{ asset('/image/top/service/service1.webp') }}" alt="グリッチ背景1">
								<img class="img cyan-layer lazyload" data-src="{{ asset('/image/top/service/service1.webp') }}" alt="グリッチ背景1">
							</div>
							<div class="head-box">
								<span class="num">01</span>
								<h2>事前にご<span class="green">予約</span></h2>
							</div>
							<div class="desc-box">
								<p>東海3県（ 愛知・三重・岐阜 ）にお住まいの方なら、お電話またはWebから簡単にご予約いただけます。<br>売りたい品物の種類や量をお伺いし、ご都合に合わせて訪問日時を調整いたします。</p>
								<p>箱詰めや事前の整理は一切不要ですので、そのままの状態でお待ちください。出張費や査定費は完全無料です。</p>
								<p>「 まずは相談だけしてみたい 」という方も、お気軽にお問い合わせください。</p>
							</div>
						</div>
						<div class="step-ele step3">
							<div class="img-box">
								<img class="img base lazyload" data-src="{{ asset('/image/top/service/service3.webp') }}" alt="受取">
								<img class="img red-layer lazyload" data-src="{{ asset('/image/top/service/service3.webp') }}" alt="グリッチ背景1">
								<img class="img cyan-layer lazyload" data-src="{{ asset('/image/top/service/service3.webp') }}" alt="グリッチ背景1">
							</div>
							<div class="head-box">
								<span class="num">03</span>
								<h2>現金の<span class="green">受取</span></h2>
							</div>
							<div class="desc-box">
								<p>提示させていただいた査定金額にご納得いただけましたら、本人確認書類をご提示いただき、買取成立となります。<br>買取代金は、原則その場で現金にてお支払いいたします。</p>
								<p>なお、金額にご満足いただけない場合は、お断りいただいてもキャンセル料などの費用は一切発生いたしませんのでご安心ください。</p>
								<p class="note">※ 銀行振込の対応も可能です。防犯上の都合により、高額のお取引となる場合、後日お振込みとさせていただく場合がございます。</p>
							</div>
						</div>
					</div>
					<div class="right-box">
						<div class="step-ele step2">
							<div class="img-box">
								<img class="img base lazyload" data-src="{{ asset('/image/top/service/service2.webp') }}" alt="査定">
								<img class="img red-layer lazyload" data-src="{{ asset('/image/top/service/service2.webp') }}" alt="グリッチ背景1">
								<img class="img cyan-layer lazyload" data-src="{{ asset('/image/top/service/service2.webp') }}" alt="グリッチ背景1">
							</div>
							<div class="head-box">
								<span class="num">02</span>
								<h2>ご自宅で<span class="green">査定</span></h2>
							</div>
							<div class="desc-box">
								<p>ご予約いただいた日時に、知識と経験を備えた査定士がご自宅まで訪問いたします。</p>
								<p>基本的には玄関先などのスペースで査定をおこないますが、重たい物や大きな物は無理に運ぶ必要はございません。<br>品物が置いてあるお部屋までスタッフがお伺いし、その場で1点ずつ丁寧に査定いたします。</p>
								<p>査定額の理由もわかりやすくご説明いたしますので、ご不明な点があれば何でもお気軽にお尋ねください。</p>
							</div>
						</div>
						<div class="step-ele step4">
							<div class="img-box">
								<img class="img base lazyload" data-src="{{ asset('/image/top/service/service4.webp') }}" alt="搬出">
								<img class="img red-layer lazyload" data-src="{{ asset('/image/top/service/service4.webp') }}" alt="グリッチ背景1">
								<img class="img cyan-layer lazyload" data-src="{{ asset('/image/top/service/service4.webp') }}" alt="グリッチ背景1">
							</div>
							<div class="head-box">
								<span class="num">04</span>
								<h2><span class="green">搬出</span>・清掃</h2>
							</div>
							<div class="desc-box">
								<p>お支払いが完了しましたら、お買い取りした品物の搬出作業をおこないます。</p>
								<p>壁や床を傷つけないよう細心の注意を払い、大型家具・家電の運び出しも丁寧に対応いたします。<br>搬出後は簡易清掃をおこない、作業完了となります。</p>
								<p class="note">※ 特殊な搬出作業が必要な場合、事前にご相談のうえ専門業者を手配いたします。</p>
								<p class="note second">※ 品物の大きさや重さによっては、無理のない範囲で搬出のお手伝いをお願いすることがございます。</p>
							</div>
						</div>
					</div>
				</div>
				<a class="link-box" href="{{ route('faq') }}">
					<p>よくある質問</p>
					<div class="arrow-box">
						<div class="v-line"></div>
						<svg class="arrow" viewBox="0 0 17 14" xmlns="http://www.w3.org/2000/svg">
							<path d="M0.278291 0.307588C0.660694 -0.0907492 1.29393 -0.103965 1.69235 0.278291L7.94235 6.27829C8.13878 6.46686 8.24997 6.72768 8.24997 6.99997C8.24997 7.27227 8.13878 7.53308 7.94235 7.72165L1.69235 13.7217C1.29393 14.1039 0.660694 14.0907 0.278291 13.6924C-0.103964 13.2939 -0.0907491 12.6607 0.307587 12.2783L5.80563 6.99997L0.307587 1.72165C-0.0907493 1.33925 -0.103965 0.706012 0.278291 0.307588ZM9.02829 0.307588C9.41069 -0.0907493 10.0439 -0.103965 10.4424 0.278291L16.6924 6.27829C16.8888 6.46686 17 6.72768 17 6.99997C17 7.27227 16.8888 7.53308 16.6924 7.72165L10.4424 13.7217C10.0439 14.1039 9.41069 14.0907 9.02829 13.6924C8.64604 13.2939 8.65925 12.6607 9.05759 12.2783L14.5556 6.99997L9.05759 1.72165C8.65925 1.33925 8.64604 0.706012 9.02829 0.307588Z"/>
						</svg>
					</div>
				</a>
			</div>
		</div>
	</section>















	<section id="landscape">
		<img class="img lazyload" data-src="{{ asset('/image/top/landscape/town.webp') }}" alt="町">
		<div class="dots"></div>
	</section>














	<section id="expert">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<div class="txt-box">
						<div class="sentence-box">
							<p class="en-line top6">EXPERTS</p>
							<p class="en-line top5">EXPERTS</p>
							<p class="en-line top4">EXPERTS</p>
							<p class="en-line top3">EXPERTS</p>
							<p class="en-line top2">EXPERTS</p>
							<p class="en-line top1">EXPERTS</p>
							<p class="en center">EXPERTS</p>
							<p class="en-line bottom1">EXPERTS</p>
							<p class="en-line bottom2">EXPERTS</p>
							<p class="en-line bottom3">EXPERTS</p>
							<p class="en-line bottom4">EXPERTS</p>
							<p class="en-line bottom5">EXPERTS</p>
							<p class="en-line bottom6">EXPERTS</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>



















	<section id="category">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<img class="pixel lazyload" data-src="{{ asset('/image/top/category/pixel-bg.webp') }}" alt="pixel">
					<img class="top-brush-stroke lazyload" data-src="{{ asset('/image/top/category/top-brush-stroke.svg') }}" alt="ブラシストローク">
					<img class="bottom-brush-stroke lazyload" data-src="{{ asset('/image/top/category/bottom-brush-stroke.svg') }}" alt="ブラシストローク">
					<img class="top-grunge-paint lazyload" data-src="{{ asset('/image/top/category/top-grunge-paint.svg') }}" alt="グランジペイント">
					<img class="bottom-grunge-paint lazyload" data-src="{{ asset('/image/top/category/bottom-grunge-paint.svg') }}" alt="グランジペイント">
				</div>
			</div>
			<div class="scroll-content-box">
				<div class="video-box">
					<div class="video-ele">
						<div class="inner-box">
							<div class="base-box">
								<video class="video" preload="none" autoplay loop muted playsinline disablepictureinpicture data-src="{{ asset('/movie/top/category/appliance.mp4') }}"></video>
							</div>
							<h2 class="cat-tit">家電</h2>
							<ul class="desc-box">
								<li>エアコン</li>
								<li>洗濯機</li>
								<li>テレビ</li>
								<li>冷蔵庫</li>
								<li>電子レンジ</li>
								<li>炊飯器</li>
								<li>掃除機</li>
								<li>空気清浄機</li>
								<li>扇風機</li>
								<li>ガスストーブ</li>
								<li>ミシン</li>
								<li>ドライヤー</li>
								<li>パソコン</li>
								<li>スマートフォン</li>
								<li>タブレット</li>
								<li>ガラケー</li>
							</ul>
							<svg class="arrow" viewBox="0 0 62 62" xmlns="http://www.w3.org/2000/svg">
								<path d="M61.1913 0V61H59.1913V2H0.23822V0H61.1913Z" fill="white"/>
								<path d="M60.9453 1.81348L1.41406 61.3906L0 59.9775L59.5303 0.399414L60.9453 1.81348Z" fill="white"/>
							</svg>
							<div class="img-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/category/appliance.webp') }}" alt="家電">
							</div>
							<div class="bg"></div>
						</div>
					</div>
					<div class="video-ele">
						<div class="inner-box">
							<div class="base-box">
								<video class="video" preload="none" autoplay loop muted playsinline disablepictureinpicture data-src="{{ asset('/movie/top/category/camera.mp4') }}"></video>
							</div>
							<h2 class="cat-tit">カメラ</h2>
							<ul class="desc-box">
								<li>デジタルカメラ</li>
								<li>ミラーレスカメラ</li>
								<li>フィルムカメラ</li>
								<li>コンパクトデジタルカメラ</li>
								<li>交換レンズ</li>
								<li>双眼鏡</li>
								<li>望遠鏡</li>
								<li>三脚</li>
								<li>ジンバル</li>
								<li>マイク</li>
								<li>ファインダー</li>
							</ul>
							<svg class="arrow" viewBox="0 0 62 62" xmlns="http://www.w3.org/2000/svg">
								<path d="M61.1913 0V61H59.1913V2H0.23822V0H61.1913Z" fill="white"/>
								<path d="M60.9453 1.81348L1.41406 61.3906L0 59.9775L59.5303 0.399414L60.9453 1.81348Z" fill="white"/>
							</svg>
							<div class="img-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/category/camera.webp') }}" alt="カメラ">
							</div>
							<div class="bg"></div>
						</div>
					</div>
					<div class="video-ele">
						<div class="inner-box">
							<div class="base-box">
								<video class="video" preload="none" autoplay loop muted playsinline disablepictureinpicture data-src="{{ asset('/movie/top/category/watch.mp4') }}"></video>
							</div>
							<h2 class="cat-tit">時計</h2>
							<ul class="desc-box">
								<li>ブランド腕時計</li>
								<li>機械式腕時計</li>
								<li>スマートウォッチ</li>
								<li>ダイバーズウォッチ</li>
								<li>クロノグラフ</li>
								<li>ロレックス</li>
								<li>カルティエ</li>
								<li>オメガ</li>
								<li>パネライ</li>
								<li>セイコ</li>
								<li>シチズン</li>
							</ul>
							<svg class="arrow" viewBox="0 0 62 62" xmlns="http://www.w3.org/2000/svg">
								<path d="M61.1913 0V61H59.1913V2H0.23822V0H61.1913Z" fill="white"/>
								<path d="M60.9453 1.81348L1.41406 61.3906L0 59.9775L59.5303 0.399414L60.9453 1.81348Z" fill="white"/>
							</svg>
							<div class="img-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/category/watch.webp') }}" alt="時計">
							</div>
							<div class="bg"></div>
						</div>
					</div>
					<div class="video-ele">
						<div class="inner-box">
							<div class="base-box">
								<video class="video" preload="none" autoplay loop muted playsinline disablepictureinpicture data-src="{{ asset('/movie/top/category/antique.mp4') }}"></video>
							</div>
							<h2 class="cat-tit">骨董品</h2>
							<ul class="desc-box">
								<li>茶道具</li>
								<li>掛軸</li>
								<li>日本画</li>
								<li>洋画</li>
								<li>陶磁器</li>
								<li>古美術品</li>
								<li>仏像</li>
								<li>彫刻</li>
								<li>古銭・古紙幣</li>
								<li>アンティーク家具</li>
							</ul>
							<svg class="arrow" viewBox="0 0 62 62" xmlns="http://www.w3.org/2000/svg">
								<path d="M61.1913 0V61H59.1913V2H0.23822V0H61.1913Z" fill="white"/>
								<path d="M60.9453 1.81348L1.41406 61.3906L0 59.9775L59.5303 0.399414L60.9453 1.81348Z" fill="white"/>
							</svg>
							<div class="img-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/category/antique.webp') }}" alt="骨董品">
							</div>
							<div class="bg"></div>
						</div>
					</div>
					<div class="video-ele">
						<div class="inner-box">
							<div class="base-box">
								<video class="video" preload="none" autoplay loop muted playsinline disablepictureinpicture data-pc-src="{{ asset('/movie/top/category/hobby-pc.mp4') }}" data-sp-src="{{ asset('/movie/top/category/hobby-sp.mp4') }}"></video>
							</div>
							<h2 class="cat-tit">ホビー</h2>
							<ul class="desc-box">
								<li>ゲーム機・ゲームソフト</li>
								<li>フィギュア</li>
								<li>プラモデル</li>
								<li>トレーディングカード</li>
								<li>レトロ玩具・おもちゃ</li>
								<li>人形・ぬいぐるみ</li>
								<li>模型・ラジコン</li>
								<li>アニメ・キャラクターグッズ</li>
								<li>アイドル・芸能人グッズ</li>
								<li>映画・海外ドラマグッズ</li>
								<li>音楽関連コレクション</li>
								<li>スポーツ用品</li>
								<li>キャンプ用品</li>
								<li>DIY用品</li>
							</ul>
							<svg class="arrow" viewBox="0 0 62 62" xmlns="http://www.w3.org/2000/svg">
								<path d="M61.1913 0V61H59.1913V2H0.23822V0H61.1913Z" fill="white"/>
								<path d="M60.9453 1.81348L1.41406 61.3906L0 59.9775L59.5303 0.399414L60.9453 1.81348Z" fill="white"/>
							</svg>
							<div class="img-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/category/hobby.webp') }}" alt="おもちゃ">
							</div>
							<div class="bg"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="category-modal">
			<div class="category-modal__overlay"></div>
			<div class="category-modal__content">
				<div class="category-modal__close">
					<p class="close">×</p>
				</div>
				<div class="category-modal__body"></div>
			</div>
		</div>
	</section>














	<section id="marugoto">
		<div class="content-box">
			<div class="tit-box">
				<div class="left-box">
					<div class="label-box">
						<div class="dots"></div>
						<p class="solution">こんなお悩みも解決</p>
					</div>
					<div class="head-box">
						<h2 class="head-content">お家を<span class="start-bracket">『</span><span class="inside">まるごと</span><span class="end-bracket">』</span>お片づけ</h2>
						<h2 class="head-content reveal">お家を<span class="start-bracket">『</span><span class="inside">まるごと</span><span class="end-bracket">』</span>お片づけ</h2>
					</div>
					<div class="desc-box">
						<p>「 物が多くて片づけが進まない 」や「 遠方で通えない 」とお悩みではありませんか？</p>
						<p>査定士が買い取れる品と処分する品を丁寧に仕分け、価値あるお品物を買い取ることで整理費用を大きく抑えます。また、信頼できる優良専門業者とも連携しているため、大規模な整理でも連携してスムーズにサポートいたします。</p>
						<p>状況に合わせて柔軟に対応いたしますので、まずはお気軽にご相談ください。</p>
					</div>
				</div>
				<div class="right-box">
					<img class="img lazyload" data-src="{{ asset('/image/top/marugoto/frame.webp') }}" alt="before after">
				</div>
			</div>
			<div class="project-box">
				<div class="project-ele">
					<div class="inner-box hover-slider-container">
						<div class="image-after">
							<img class="img lazyload" data-src="{{ asset('/image/top/marugoto/ihin-after.webp') }}" alt="遺品整理">
						</div>
						<div class="image-before">
							<img class="img lazyload" data-src="{{ asset('/image/top/marugoto/ihin-before.webp') }}" alt="遺品整理">
						</div>
						<img class="circle-text lazyload" data-src="{{ asset('/image/top/marugoto/circle-text.svg') }}" alt="円">
						<div class="slider-line-box">
							<div class="inner-box">
								<div class="circle"></div>
							</div>
						</div>
						<div class="cat-tit-box">
							<div class="inner-tit-box">
								<h2 class="head-content">遺品整理</h2>
								<h2 class="head-content reveal">遺品整理</h2>
							</div>
						</div>
						<div class="desc-box">
							<p>ご遺族様に寄り添い、遺品の仕分けから丁寧にお手伝いいたします。</p>
							<p>骨董品や着物など判断が難しい物も1点ずつ適正に査定し、査定内容についてもわかりやすくご説明いたします。</p>
							<p>無理な買取は一切せず、プライバシーにも配慮し礼節を持って対応することをお約束します。</p>
						</div>
						<div class="bg"></div>
					</div>
				</div>
				<div class="project-ele">
					<div class="inner-box hover-slider-container">
						<div class="image-after">
							<img class="img lazyload" data-src="{{ asset('/image/top/marugoto/akiya-after.webp') }}" alt="空き家整理">
						</div>
						<div class="image-before">
							<img class="img lazyload" data-src="{{ asset('/image/top/marugoto/akiya-before.webp') }}" alt="空き家整理">
						</div>
						<img class="circle-text lazyload" data-src="{{ asset('/image/top/marugoto/circle-text.svg') }}" alt="円">
						<div class="slider-line-box">
							<div class="inner-box">
								<div class="circle"></div>
							</div>
						</div>
						<div class="cat-tit-box">
							<div class="inner-tit-box">
								<h2 class="head-content">空き家整理</h2>
								<h2 class="head-content reveal">空き家整理</h2>
							</div>
						</div>
						<div class="desc-box">
							<p>空き家に残された家具・家電などの査定と搬出を一括でサポートいたします。</p>
							<p>室内はもちろん、納屋や倉庫に保管されたままの機器類や古道具なども幅広く買取対象となります。</p>
							<p>解体工事や不動産引き渡しのスケジュールに合わせた柔軟な日程調整が可能で、スムーズな物件整理に貢献します。</p>
						</div>
						<div class="bg"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="project-modal">
			<div class="project-modal__overlay"></div>
			<div class="project-modal__content">
				<div class="project-modal__close">
					<p class="close">×</p>
				</div>
				<div class="project-modal__body"></div>
			</div>
		</div>
	</section>









	<section id="result">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<div class="left-box">
						<div class="info-box">
							<h2 class="head">買取実績</h2>
							<div class="desc-box">
								<p>買取歴5年以上・訪問件数1,000件以上の豊富な実績がございます。</p>
								<p>身近な日用品からハイブランド品、貴金属、希少性の高い品物まで、幅広いジャンルで確かな査定経験を持つ査定士が丁寧に拝見いたします。</p>
								<p>個人のお客様から法人のお客様まで、適正価格をご提示し、誠実な対応を徹底してまいりました。</p>
								<p>これからも顧客満足度を高められるよう、さらなるサービス向上に努めてまいります。</p>
							</div>
						</div>
						<a class="link-box" href="{{ route('result') }}">
							<p>買取実績をみる</p>
							<div class="arrow-box">
								<div class="v-line"></div>
								<svg class="arrow" viewBox="0 0 17 14" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.278291 0.307588C0.660694 -0.0907492 1.29393 -0.103965 1.69235 0.278291L7.94235 6.27829C8.13878 6.46686 8.24997 6.72768 8.24997 6.99997C8.24997 7.27227 8.13878 7.53308 7.94235 7.72165L1.69235 13.7217C1.29393 14.1039 0.660694 14.0907 0.278291 13.6924C-0.103964 13.2939 -0.0907491 12.6607 0.307587 12.2783L5.80563 6.99997L0.307587 1.72165C-0.0907493 1.33925 -0.103965 0.706012 0.278291 0.307588ZM9.02829 0.307588C9.41069 -0.0907493 10.0439 -0.103965 10.4424 0.278291L16.6924 6.27829C16.8888 6.46686 17 6.72768 17 6.99997C17 7.27227 16.8888 7.53308 16.6924 7.72165L10.4424 13.7217C10.0439 14.1039 9.41069 14.0907 9.02829 13.6924C8.64604 13.2939 8.65925 12.6607 9.05759 12.2783L14.5556 6.99997L9.05759 1.72165C8.65925 1.33925 8.64604 0.706012 9.02829 0.307588Z"/>
								</svg>
							</div>
						</a>
					</div>
					<div class="fig-box">
						<div class="inner-box">
							<img class="img lazyload" data-src="{{ asset('/image/top/result/sofa.webp') }}" alt="ソファ">
							<div class="guitar-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/result/guitar.webp') }}" alt="ギター">
							</div>
							<div class="dresser-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/result/dresser.webp') }}" alt="タンス">
							</div>
							<div class="gift-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/result/gift.webp') }}" alt="贈答品">
							</div>
							<div class="leather-shoes-box">
								<img class="img lazyload" data-src="{{ asset('/image/top/result/leather-shoes.webp') }}" alt="革靴">
							</div>
						</div>
					</div>
					<div class="text-pattern-box">
						<div class="ticker slider-box1">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>UNIQLO</h3>
									<h3>ZARA</h3>
									<h3>NIKE</h3>
									<h3>THE NORTH FACE</h3>
									<h3>LOUIS VUITTON</h3>
									<h3>H&M</h3>
									<h3>UNITED ARROWS</h3>
									<h3>GUCCI</h3>
									<h3>GAP</h3>
									<h3>Maison Margiela</h3>
									<h3>Supreme</h3>
								</div>
								<div class="ticker-group">
									<h3>UNIQLO</h3>
									<h3>ZARA</h3>
									<h3>NIKE</h3>
									<h3>THE NORTH FACE</h3>
									<h3>LOUIS VUITTON</h3>
									<h3>H&M</h3>
									<h3>UNITED ARROWS</h3>
									<h3>GUCCI</h3>
									<h3>GAP</h3>
									<h3>Maison Margiela</h3>
									<h3>Supreme</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box2">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>洗濯機</h3>
									<h3>電子レンジ</h3>
									<h3>エアコン</h3>
									<h3>マッサージチェア</h3>
									<h3>冷蔵庫</h3>
									<h3>ガスコンロ</h3>
									<h3>ランニングマシン</h3>
									<h3>テレビ</h3>
									<h3>食洗機</h3>
								</div>
								<div class="ticker-group">
									<h3>洗濯機</h3>
									<h3>電子レンジ</h3>
									<h3>エアコン</h3>
									<h3>マッサージチェア</h3>
									<h3>冷蔵庫</h3>
									<h3>ガスコンロ</h3>
									<h3>ランニングマシン</h3>
									<h3>テレビ</h3>
									<h3>食洗機</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box3">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>学習机</h3>
									<h3>ソファ</h3>
									<h3>ダイニングテーブル</h3>
									<h3>タンス</h3>
									<h3>テレビ台</h3>
									<h3>ベッド</h3>
									<h3>椅子</h3>
									<h3>ハンガーラック</h3>
									<h3>本棚</h3>
									<h3>スタンドライト</h3>
									<h3>間仕切り</h3>
									<h3>ローテーブル</h3>
									<h3>ドレッサー</h3>
								</div>
								<div class="ticker-group">
									<h3>学習机</h3>
									<h3>ソファ</h3>
									<h3>ダイニングテーブル</h3>
									<h3>タンス</h3>
									<h3>テレビ台</h3>
									<h3>ベッド</h3>
									<h3>椅子</h3>
									<h3>ハンガーラック</h3>
									<h3>本棚</h3>
									<h3>スタンドライト</h3>
									<h3>間仕切り</h3>
									<h3>ローテーブル</h3>
									<h3>ドレッサー</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box4">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>Patek Philippe</h3>
									<h3>Audemars Piguet</h3>
									<h3>Vacheron Constantin</h3>
									<h3>A.Lange&Söhne</h3>
									<h3>Breguet</h3>
									<h3>Rolex</h3>
									<h3>Citizen</h3>
									<h3>Omega</h3>
									<h3>Grand Seiko</h3>
									<h3>Tudor</h3>
									<h3>Hamilton</h3>
									<h3>IWC</h3>
									<h3>Cartier</h3>
									<h3>TAG Heuer</h3>
									<h3>Breitling</h3>
									<h3>Panerai</h3>
									<h3>CASIO</h3>
								</div>
								<div class="ticker-group">
									<h3>Patek Philippe</h3>
									<h3>Audemars Piguet</h3>
									<h3>Vacheron Constantin</h3>
									<h3>A.Lange&Söhne</h3>
									<h3>Breguet</h3>
									<h3>Rolex</h3>
									<h3>Citizen</h3>
									<h3>Omega</h3>
									<h3>Grand Seiko</h3>
									<h3>Tudor</h3>
									<h3>Hamilton</h3>
									<h3>IWC</h3>
									<h3>Cartier</h3>
									<h3>TAG Heuer</h3>
									<h3>Breitling</h3>
									<h3>Panerai</h3>
									<h3>CASIO</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box5">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>スマートフォン</h3>
									<h3>パソコン</h3>
									<h3>デジタルカメラ</h3>
									<h3>ゲーム機</h3>
									<h3>ドライヤー</h3>
									<h3>美顔器</h3>
									<h3>エスプレッソマシン</h3>
									<h3>ミキサー</h3>
									<h3>サーキュレーター</h3>
									<h3>ラジオ</h3>
								</div>
								<div class="ticker-group">
									<h3>スマートフォン</h3>
									<h3>パソコン</h3>
									<h3>デジタルカメラ</h3>
									<h3>ゲーム機</h3>
									<h3>ドライヤー</h3>
									<h3>美顔器</h3>
									<h3>エスプレッソマシン</h3>
									<h3>ミキサー</h3>
									<h3>サーキュレーター</h3>
									<h3>ラジオ</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box6">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>Tiffany&Co.</h3>
									<h3>Cartier</h3>
									<h3>Van Cleef&Arpels</h3>
									<h3>BVLGARI</h3>
									<h3>Harry Winston</h3>
									<h3>MIKIMOTO</h3>
									<h3>Chaumet</h3>
									<h3>Boucheron</h3>
									<h3>4℃</h3>
									<h3>CHANEL</h3>
									<h3>HERMÈS</h3>
									<h3>Star Jewelry</h3>
									<h3>DIOR</h3>
									<h3>Chopard</h3>
								</div>
								<div class="ticker-group">
									<h3>Tiffany&Co.</h3>
									<h3>Cartier</h3>
									<h3>Van Cleef&Arpels</h3>
									<h3>BVLGARI</h3>
									<h3>Harry Winston</h3>
									<h3>MIKIMOTO</h3>
									<h3>Chaumet</h3>
									<h3>Boucheron</h3>
									<h3>4℃</h3>
									<h3>CHANEL</h3>
									<h3>HERMÈS</h3>
									<h3>Star Jewelry</h3>
									<h3>DIOR</h3>
									<h3>Chopard</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box7">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>太鼓</h3>
									<h3>バイオリン</h3>
									<h3>木琴</h3>
									<h3>コンポ</h3>
									<h3>DJ機器</h3>
									<h3>ギター</h3>
									<h3>アンプ</h3>
									<h3>ピアノ</h3>
									<h3>トランペット</h3>
									<h3>三味線</h3>
									<h3>アコーディオン</h3>
									<h3>フルート</h3>
									<h3>シンバル</h3>
									<h3>MIDIキーワード</h3>
									<h3>ベース</h3>
									<h3>サックス</h3>
									<h3>エフェクター</h3>
									<h3>スピーカー</h3>
								</div>
								<div class="ticker-group">
									<h3>太鼓</h3>
									<h3>バイオリン</h3>
									<h3>木琴</h3>
									<h3>コンポ</h3>
									<h3>DJ機器</h3>
									<h3>ギター</h3>
									<h3>アンプ</h3>
									<h3>ピアノ</h3>
									<h3>トランペット</h3>
									<h3>三味線</h3>
									<h3>アコーディオン</h3>
									<h3>フルート</h3>
									<h3>シンバル</h3>
									<h3>MIDIキーワード</h3>
									<h3>ベース</h3>
									<h3>サックス</h3>
									<h3>エフェクター</h3>
									<h3>スピーカー</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box8">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>バック</h3>
									<h3>財布</h3>
									<h3>ベルト</h3>
									<h3>ネクタイ</h3>
									<h3>腕時計</h3>
									<h3>スーツ</h3>
									<h3>着物</h3>
									<h3>帽子</h3>
									<h3>万年筆</h3>
									<h3>スカーフ</h3>
								</div>
								<div class="ticker-group">
									<h3>バック</h3>
									<h3>財布</h3>
									<h3>ベルト</h3>
									<h3>ネクタイ</h3>
									<h3>腕時計</h3>
									<h3>スーツ</h3>
									<h3>着物</h3>
									<h3>帽子</h3>
									<h3>万年筆</h3>
									<h3>スカーフ</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box9">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>フライパン</h3>
									<h3>食器</h3>
									<h3>スプーン</h3>
									<h3>鍋</h3>
									<h3>フォーク</h3>
									<h3>キッチンばさみ</h3>
									<h3>包丁</h3>
									<h3>グラス</h3>
									<h3>魔法ビン</h3>
									<h3>デジタルスケール</h3>
									<h3>茶道具</h3>
									<h3>タオル</h3>
									<h3>炊飯器</h3>
									<h3>キッチンカウンター</h3>
									<h3>圧力鍋</h3>
									<h3>タンブラー</h3>
								</div>
								<div class="ticker-group">
									<h3>フライパン</h3>
									<h3>食器</h3>
									<h3>スプーン</h3>
									<h3>鍋</h3>
									<h3>フォーク</h3>
									<h3>キッチンばさみ</h3>
									<h3>包丁</h3>
									<h3>グラス</h3>
									<h3>魔法ビン</h3>
									<h3>デジタルスケール</h3>
									<h3>茶道具</h3>
									<h3>タオル</h3>
									<h3>炊飯器</h3>
									<h3>キッチンカウンター</h3>
									<h3>圧力鍋</h3>
									<h3>タンブラー</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box10">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>ザック</h3>
									<h3>ヘルメット</h3>
									<h3>自転車</h3>
									<h3>ゴルフクラブ</h3>
									<h3>ユニフォーム</h3>
									<h3>スノーボード</h3>
									<h3>寝袋</h3>
									<h3>ダンベル</h3>
									<h3>テニスラケット</h3>
									<h3>ロードバイク</h3>
									<h3>シュノーケル</h3>
									<h3>スパイク</h3>
									<h3>テント</h3>
								</div>
								<div class="ticker-group">
									<h3>ザック</h3>
									<h3>ヘルメット</h3>
									<h3>自転車</h3>
									<h3>ゴルフクラブ</h3>
									<h3>ユニフォーム</h3>
									<h3>スノーボード</h3>
									<h3>寝袋</h3>
									<h3>ダンベル</h3>
									<h3>テニスラケット</h3>
									<h3>ロードバイク</h3>
									<h3>シュノーケル</h3>
									<h3>スパイク</h3>
									<h3>テント</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box11">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>Vitra</h3>
									<h3>Artek</h3>
									<h3>IKEA</h3>
									<h3>ニトリ</h3>
									<h3>ACTUS</h3>
									<h3>Francfranc</h3>
									<h3>IDÉE</h3>
									<h3>Fritz Hansen</h3>
									<h3>unico</h3>
									<h3>Minotti</h3>
									<h3>無印良品</h3>
									<h3>B&B Italia</h3>
									<h3>カリモク家具</h3>
									<h3>マルニ木工</h3>
									<h3>Cassina</h3>
								</div>
								<div class="ticker-group">
									<h3>Vitra</h3>
									<h3>Artek</h3>
									<h3>IKEA</h3>
									<h3>ニトリ</h3>
									<h3>ACTUS</h3>
									<h3>Francfranc</h3>
									<h3>IDÉE</h3>
									<h3>Fritz Hansen</h3>
									<h3>unico</h3>
									<h3>Minotti</h3>
									<h3>無印良品</h3>
									<h3>B&B Italia</h3>
									<h3>カリモク家具</h3>
									<h3>マルニ木工</h3>
									<h3>Cassina</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box12">
							<div class="ticker-track">
								<div class="ticker-group">
									<h3>指輪</h3>
									<h3>イヤリング</h3>
									<h3>ピアス</h3>
									<h3>基板</h3>
									<h3>ネックレス</h3>
									<h3>ギフト券</h3>
									<h3>古銭</h3>
									<h3>インゴット</h3>
									<h3>記念コイン</h3>
									<h3>ブローチ</h3>
									<h3>切手</h3>
									<h3>金杯</h3>
								</div>
								<div class="ticker-group">
									<h3>指輪</h3>
									<h3>イヤリング</h3>
									<h3>ピアス</h3>
									<h3>基板</h3>
									<h3>ネックレス</h3>
									<h3>ギフト券</h3>
									<h3>古銭</h3>
									<h3>インゴット</h3>
									<h3>記念コイン</h3>
									<h3>ブローチ</h3>
									<h3>切手</h3>
									<h3>金杯</h3>
								</div>
							</div>
						</div>
						<div class="ticker slider-box13">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>UNIQLO</p>
									<p>ZARA</p>
									<p>NIKE</p>
									<p>THE NORTH FACE</p>
									<p>LOUIS VUITTON</p>
									<p>H&M</p>
									<p>UNITED ARROWS</p>
									<p>GUCCI</p>
									<p>GAP</p>
									<p>Maison Margiela</p>
									<p>Supreme</p>
								</div>
								<div class="ticker-group">
									<p>UNIQLO</p>
									<p>ZARA</p>
									<p>NIKE</p>
									<p>THE NORTH FACE</p>
									<p>LOUIS VUITTON</p>
									<p>H&M</p>
									<p>UNITED ARROWS</p>
									<p>GUCCI</p>
									<p>GAP</p>
									<p>Maison Margiela</p>
									<p>Supreme</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box14">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>洗濯機</p>
									<p>電子レンジ</p>
									<p>エアコン</p>
									<p>マッサージチェア</p>
									<p>冷蔵庫</p>
									<p>ガスコンロ</p>
									<p>ランニングマシン</p>
									<p>テレビ</p>
									<p>食洗機</p>
								</div>
								<div class="ticker-group">
									<p>洗濯機</p>
									<p>電子レンジ</p>
									<p>エアコン</p>
									<p>マッサージチェア</p>
									<p>冷蔵庫</p>
									<p>ガスコンロ</p>
									<p>ランニングマシン</p>
									<p>テレビ</p>
									<p>食洗機</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box15">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>学習机</p>
									<p>ソファ</p>
									<p>ダイニングテーブル</p>
									<p>タンス</p>
									<p>テレビ台</p>
									<p>ベッド</p>
									<p>椅子</p>
									<p>ハンガーラック</p>
									<p>本棚</p>
									<p>スタンドライト</p>
									<p>間仕切り</p>
									<p>ローテーブル</p>
									<p>ドレッサー</p>
								</div>
								<div class="ticker-group">
									<p>学習机</p>
									<p>ソファ</p>
									<p>ダイニングテーブル</p>
									<p>タンス</p>
									<p>テレビ台</p>
									<p>ベッド</p>
									<p>椅子</p>
									<p>ハンガーラック</p>
									<p>本棚</p>
									<p>スタンドライト</p>
									<p>間仕切り</p>
									<p>ローテーブル</p>
									<p>ドレッサー</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box16">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>Patek Philippe</p>
									<p>Audemars Piguet</p>
									<p>Vacheron Constantin</p>
									<p>A.Lange&Söhne</p>
									<p>Breguet</p>
									<p>Rolex</p>
									<p>Citizen</p>
									<p>Omega</p>
									<p>Grand Seiko</p>
									<p>Tudor</p>
									<p>Hamilton</p>
									<p>IWC</p>
									<p>Cartier</p>
									<p>TAG Heuer</p>
									<p>Breitling</p>
									<p>Panerai</p>
									<p>CASIO</p>
								</div>
								<div class="ticker-group">
									<p>Patek Philippe</p>
									<p>Audemars Piguet</p>
									<p>Vacheron Constantin</p>
									<p>A.Lange&Söhne</p>
									<p>Breguet</p>
									<p>Rolex</p>
									<p>Citizen</p>
									<p>Omega</p>
									<p>Grand Seiko</p>
									<p>Tudor</p>
									<p>Hamilton</p>
									<p>IWC</p>
									<p>Cartier</p>
									<p>TAG Heuer</p>
									<p>Breitling</p>
									<p>Panerai</p>
									<p>CASIO</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box17">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>スマートフォン</p>
									<p>パソコン</p>
									<p>デジタルカメラ</p>
									<p>ゲーム機</p>
									<p>ドライヤー</p>
									<p>美顔器</p>
									<p>エスプレッソマシン</p>
									<p>ミキサー</p>
									<p>サーキュレーター</p>
									<p>ラジオ</p>
								</div>
								<div class="ticker-group">
									<p>スマートフォン</p>
									<p>パソコン</p>
									<p>デジタルカメラ</p>
									<p>ゲーム機</p>
									<p>ドライヤー</p>
									<p>美顔器</p>
									<p>エスプレッソマシン</p>
									<p>ミキサー</p>
									<p>サーキュレーター</p>
									<p>ラジオ</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box18">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>Tiffany&Co.</p>
									<p>Cartier</p>
									<p>Van Cleef&Arpels</p>
									<p>BVLGARI</p>
									<p>Harry Winston</p>
									<p>MIKIMOTO</p>
									<p>Chaumet</p>
									<p>Boucheron</p>
									<p>4℃</p>
									<p>CHANEL</p>
									<p>HERMÈS</p>
									<p>Star Jewelry</p>
									<p>DIOR</p>
									<p>Chopard</p>
								</div>
								<div class="ticker-group">
									<p>Tiffany&Co.</p>
									<p>Cartier</p>
									<p>Van Cleef&Arpels</p>
									<p>BVLGARI</p>
									<p>Harry Winston</p>
									<p>MIKIMOTO</p>
									<p>Chaumet</p>
									<p>Boucheron</p>
									<p>4℃</p>
									<p>CHANEL</p>
									<p>HERMÈS</p>
									<p>Star Jewelry</p>
									<p>DIOR</p>
									<p>Chopard</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box19">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>太鼓</p>
									<p>バイオリン</p>
									<p>木琴</p>
									<p>コンポ</p>
									<p>DJ機器</p>
									<p>ギター</p>
									<p>アンプ</p>
									<p>ピアノ</p>
									<p>トランペット</p>
									<p>三味線</p>
									<p>アコーディオン</p>
									<p>フルート</p>
									<p>シンバル</p>
									<p>MIDIキーワード</p>
									<p>ベース</p>
									<p>サックス</p>
									<p>エフェクター</p>
									<p>スピーカー</p>
								</div>
								<div class="ticker-group">
									<p>太鼓</p>
									<p>バイオリン</p>
									<p>木琴</p>
									<p>コンポ</p>
									<p>DJ機器</p>
									<p>ギター</p>
									<p>アンプ</p>
									<p>ピアノ</p>
									<p>トランペット</p>
									<p>三味線</p>
									<p>アコーディオン</p>
									<p>フルート</p>
									<p>シンバル</p>
									<p>MIDIキーワード</p>
									<p>ベース</p>
									<p>サックス</p>
									<p>エフェクター</p>
									<p>スピーカー</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box20">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>バック</p>
									<p>財布</p>
									<p>ベルト</p>
									<p>ネクタイ</p>
									<p>腕時計</p>
									<p>スーツ</p>
									<p>着物</p>
									<p>帽子</p>
									<p>万年筆</p>
									<p>スカーフ</p>
								</div>
								<div class="ticker-group">
									<p>バック</p>
									<p>財布</p>
									<p>ベルト</p>
									<p>ネクタイ</p>
									<p>腕時計</p>
									<p>スーツ</p>
									<p>着物</p>
									<p>帽子</p>
									<p>万年筆</p>
									<p>スカーフ</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box21">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>フライパン</p>
									<p>食器</p>
									<p>スプーン</p>
									<p>鍋</p>
									<p>フォーク</p>
									<p>キッチンばさみ</p>
									<p>包丁</p>
									<p>グラス</p>
									<p>魔法ビン</p>
									<p>デジタルスケール</p>
									<p>茶道具</p>
									<p>タオル</p>
									<p>炊飯器</p>
									<p>キッチンカウンター</p>
									<p>圧力鍋</p>
									<p>タンブラー</p>
								</div>
								<div class="ticker-group">
									<p>フライパン</p>
									<p>食器</p>
									<p>スプーン</p>
									<p>鍋</p>
									<p>フォーク</p>
									<p>キッチンばさみ</p>
									<p>包丁</p>
									<p>グラス</p>
									<p>魔法ビン</p>
									<p>デジタルスケール</p>
									<p>茶道具</p>
									<p>タオル</p>
									<p>炊飯器</p>
									<p>キッチンカウンター</p>
									<p>圧力鍋</p>
									<p>タンブラー</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box22">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>ザック</p>
									<p>ヘルメット</p>
									<p>自転車</p>
									<p>ゴルフクラブ</p>
									<p>ユニフォーム</p>
									<p>スノーボード</p>
									<p>寝袋</p>
									<p>ダンベル</p>
									<p>テニスラケット</p>
									<p>ロードバイク</p>
									<p>シュノーケル</p>
									<p>スパイク</p>
									<p>テント</p>
								</div>
								<div class="ticker-group">
									<p>ザック</p>
									<p>ヘルメット</p>
									<p>自転車</p>
									<p>ゴルフクラブ</p>
									<p>ユニフォーム</p>
									<p>スノーボード</p>
									<p>寝袋</p>
									<p>ダンベル</p>
									<p>テニスラケット</p>
									<p>ロードバイク</p>
									<p>シュノーケル</p>
									<p>スパイク</p>
									<p>テント</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box23">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>Vitra</p>
									<p>Artek</p>
									<p>IKEA</p>
									<p>ニトリ</p>
									<p>ACTUS</p>
									<p>Francfranc</p>
									<p>IDÉE</p>
									<p>Fritz Hansen</p>
									<p>unico</p>
									<p>Minotti</p>
									<p>無印良品</p>
									<p>B&B Italia</p>
									<p>カリモク家具</p>
									<p>マルニ木工</p>
									<p>Cassina</p>
								</div>
								<div class="ticker-group">
									<p>Vitra</p>
									<p>Artek</p>
									<p>IKEA</p>
									<p>ニトリ</p>
									<p>ACTUS</p>
									<p>Francfranc</p>
									<p>IDÉE</p>
									<p>Fritz Hansen</p>
									<p>unico</p>
									<p>Minotti</p>
									<p>無印良品</p>
									<p>B&B Italia</p>
									<p>カリモク家具</p>
									<p>マルニ木工</p>
									<p>Cassina</p>
								</div>
							</div>
						</div>
						<div class="ticker slider-box24">
							<div class="ticker-track">
								<div class="ticker-group">
									<p>指輪</p>
									<p>イヤリング</p>
									<p>ピアス</p>
									<p>基板</p>
									<p>ネックレス</p>
									<p>ギフト券</p>
									<p>古銭</p>
									<p>インゴット</p>
									<p>記念コイン</p>
									<p>ブローチ</p>
									<p>切手</p>
									<p>金杯</p>
								</div>
								<div class="ticker-group">
									<p>指輪</p>
									<p>イヤリング</p>
									<p>ピアス</p>
									<p>基板</p>
									<p>ネックレス</p>
									<p>ギフト券</p>
									<p>古銭</p>
									<p>インゴット</p>
									<p>記念コイン</p>
									<p>ブローチ</p>
									<p>切手</p>
									<p>金杯</p>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="cross-box">
					<div class="inner-box">
						<div class="ticker cross-slider-box1">
							<div class="ticker-track">
								<div class="ticker-group">
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
								</div>
								<div class="ticker-group">
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
								</div>
							</div>
						</div>
						<div class="ticker cross-slider-box2">
							<div class="ticker-track">
								<div class="ticker-group">
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
								</div>
								<div class="ticker-group">
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
									<p data-splitting>LOCATION</p>
									<p data-splitting>COMPANY</p>
									<p data-splitting>TEL</p>
									<p data-splitting>REPRESENTATIVE</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div id="result-scroll-space"></div>

















	<section id="info">
		<div class="content-box">
			<div class="tit-box">
				<p class="en" data-splitting>Info</p>
				<h2 class="jp" data-splitting>運営者情報</h2>
			</div>
			<div class="detail-box">
				<div class="left-box">
					<div class="info-ele">
						<h3>事業者</h3>
						<p>セカンド・ライド</p>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
					<div class="info-ele">
						<h3>代表者</h3>
						<p>柴原 輝</p>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
					<div class="info-ele">
						<h3>所在地</h3>
						<div class="address-box">
							<p class="post-code-box"><span class="mark">〒</span>492-8092</p>
							<p class="address">愛知県 稲沢市 下津穂所 一丁目 5-9</p>
						</div>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
					<div class="info-ele">
						<h3>電話番号</h3>
						<a class="tel" href="tel:07011464820">070-1146-4820</a>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
					<div class="info-ele">
						<h3>メールアドレス</h3>
						<a class="mail" href="mailto:info@2nd-ride.jp">info@2nd-ride.jp</a>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
					<div class="info-ele">
						<h3>公式URL</h3>
						<p>https://2nd-ride.jp</p>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
					<div class="info-ele">
						<h3>古物商許可</h3>
						<p>愛知県公安委員会　第<span class="num">542642600300</span>号</p>
						<div class="streak-box">
							<div class="inner-box">
								<div class="base"></div>
								<div class="highlight"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="right-box">
					<img class="img lazyload" data-src="{{ asset('/image/top/info/office.webp') }}" alt="事務所">
				</div>
			</div>
		</div>
	</section>






















	<section id="promise">
		<div class="container">
			<div class="sticky-box">
				<div class="content-box">
					<div class="txt-box">
						<div class="sentence-box">
							<p class="txt">テキストテキストテキストテキスト</p>
							<p class="txt">テキストテキストテキスト</p>
							<div class="top-tit-box">
								<h2 data-splitting>3つの約束</h2>
								<div class="streak-box">
									<div class="base"></div>
									<div class="highlight"></div>
								</div>
							</div>
							<div class="logo-box">
								<img class="logo lazyload" data-src="{{ asset('/image/logo.svg') }}" alt="2ND RiDE">
							</div>
						</div>
					</div>
					<div class="fig1-box">
						<img class="img lazyload" data-src="{{ asset('/image/top/promise/promise1.webp') }}" alt="おばあちゃん">
					</div>
					<div class="fig2-box">
						<img class="img lazyload" data-src="{{ asset('/image/top/promise/promise2.webp') }}" alt="高齢者夫婦">
					</div>
					<div class="fig3-box">
						<img class="img lazyload" data-src="{{ asset('/image/top/promise/promise3.webp') }}" alt="30代男性">
					</div>
					<div class="fig4-box">
						<img class="img lazyload" data-src="{{ asset('/image/top/promise/promise4.webp') }}" alt="戸建て住宅">
					</div>
					<div class="fig5-box">
						<img class="img lazyload" data-src="{{ asset('/image/top/promise/promise5.webp') }}" alt="握手">
					</div>
					<div class="fig6-box">
						<img class="img lazyload" data-src="{{ asset('/image/top/promise/promise6.webp') }}" alt="玄関前あいさつ">
					</div>
				</div>
			</div>
		</div>
	</section>
@stop





@section('js')
	<script src="https://cdn.jsdelivr.net/npm/swiper@14/swiper-bundle.min.js"></script><!-- swiper -->
    @vite([
        'resources/js/defense.ts',
        'resources/js/hamburger-menu.ts',
		'resources/js/smooth-scroll.ts',
		'resources/js/mouse.ts',
        'resources/js/top.ts',
    ])
@stop