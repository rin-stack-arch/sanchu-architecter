<?php
/**
 * Template Name: 採用サイト（山忠建設）
 * Template Post Type: page
 *
 * Studio で制作した山忠建設 採用サイトを WordPress のカスタムページ
 * テンプレートとして再構築したものです。
 *
 * 使い方:
 *   1. このファイルをテーマ（または子テーマ）直下に置く
 *   2. 固定ページを新規作成し、ページ属性の「テンプレート」で
 *      「採用サイト（山忠建設）」を選択して公開
 *   3. inc/recruit-enqueue.php を functions.php から読み込む
 *   4. エントリーフォームは Contact Form 7 で作成し、下記 $cf7_id に
 *      フォームIDを設定する（contact-form-7/ 配下に雛形あり）
 *
 * 画像・動画は Studio 側の素材を assets/recruit/img/ に配置し、
 * 各 <img> / <video> の src を差し替えてください（下記コメント参照）。
 *
 * @package Yamachu_Recruit
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* Contact Form 7 のフォームID。CF7でフォームを作成後、その数値IDに変更。 */
$cf7_id = defined( 'YMC_RECRUIT_CF7_ID' ) ? YMC_RECRUIT_CF7_ID : 0;

/* 画像ディレクトリのベースURL */
$img = get_theme_file_uri( 'assets/recruit/img' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ymc-recruit-page' ); ?>>
<?php wp_body_open(); ?>

<div class="ymc-recruit" id="ymc-top">

	<!-- ============================== Header ============================== -->
	<header class="ymc-header">
		<a class="ymc-logo" href="#ymc-top" aria-label="山忠建設 採用サイト">
			<!-- 差し替え: ロゴ画像 (山忠 マーク) -->
			<img class="ymc-logo__mark" src="<?php echo esc_url( $img . '/logo.png' ); ?>" alt="山忠建設" width="44" height="40">
			<span class="ymc-logo__text">採用サイト</span>
		</a>

		<nav class="ymc-header__nav" aria-label="ヘッダーナビゲーション">
			<a class="ymc-btn-entry" href="#ymc-entry">エントリー</a>
			<button class="ymc-hamburger" type="button" aria-label="メニューを開く" aria-controls="ymc-drawer" aria-expanded="false">
				<span></span>
			</button>
		</nav>
	</header>

	<!-- Slide-in drawer navigation -->
	<nav class="ymc-drawer" id="ymc-drawer" aria-label="グローバルナビゲーション">
		<a href="#ymc-feature">特徴<small>FEATURE</small></a>
		<a href="#ymc-job">職種紹介<small>JOB</small></a>
		<a href="#ymc-interview">社員インタビュー<small>INTERVIEW</small></a>
		<a href="#ymc-environment">働く環境<small>ENVIRONMENT</small></a>
		<a href="#ymc-recruitment">募集要項<small>RECRUITMENT</small></a>
		<a href="#ymc-faq">よくあるご質問<small>FAQ</small></a>
		<a href="#ymc-entry">エントリー<small>ENTRY</small></a>
	</nav>

	<!-- ============================== Hero =============================== -->
	<!--
		Studio 版のヒーローは全画面動画です。動画素材が用意でき次第、
		下記 <video> のコメントを外して src を差し替えてください。
		動画が無い場合は <img> のプレースホルダを使用します。
	-->
	<section class="ymc-hero">
		<div class="ymc-hero__media">
			<!--
			<video class="ymc-hero__media" src="<?php echo esc_url( $img . '/hero.mp4' ); ?>" autoplay muted loop playsinline poster="<?php echo esc_url( $img . '/hero-poster.jpg' ); ?>"></video>
			-->
			<img src="<?php echo esc_url( $img . '/hero.jpg' ); ?>" alt="">
		</div>
		<div class="ymc-hero__inner ymc-inner">
			<p class="ymc-hero__eyebrow">RECRUIT</p>
			<!-- 差し替え: 実際のヒーローキャッチコピー -->
			<h1 class="ymc-hero__title">誰かにとって大切な場所を、<br>未来へつなぐ仕事。</h1>
			<p class="ymc-hero__lead">和歌山から、暮らしを支えるインフラをつくる。山忠建設で、あなたの技術者としての未来を。</p>
		</div>
		<span class="ymc-hero__scroll">SCROLL</span>
	</section>

	<!-- ============================= Pick Up ============================= -->
	<section class="ymc-section ymc-pickup">
		<div class="ymc-inner">
			<div class="ymc-heading ymc-heading--center">
				<p class="ymc-eyebrow">Pick Up</p>
				<p class="ymc-subhead">ピックアップ</p>
			</div>

			<div class="ymc-pickup__card ymc-reveal">
				<div class="ymc-pickup__body">
					<span class="ymc-pickup__tag">経験と頑張り次第で</span>
					<p class="ymc-pickup__headline"><span class="ymc-pickup__mark">年収アップ</span>が目指せる仕事！</p>
					<p class="ymc-pickup__note">年収イメージ</p>
					<ul class="ymc-pickup__list">
						<li><span class="ymc-pickup__icon">👷</span>現場作業員：年収<span class="ymc-pickup__num">500</span>万円〜可能！</li>
						<li><span class="ymc-pickup__icon">📋</span>現場監督：年収<span class="ymc-pickup__num">1,000</span>万円〜可能！</li>
					</ul>
					<a class="ymc-pickup__cta" href="#ymc-recruitment">詳細は募集要項をご確認ください！ ↓</a>
				</div>
				<div class="ymc-pickup__figure">
					<!-- 差し替え: ピックアップ画像 -->
					<img src="<?php echo esc_url( $img . '/pickup.jpg' ); ?>" alt="現場で働く社員">
				</div>
			</div>
		</div>
	</section>

	<!-- ============================= Message ============================= -->
	<section class="ymc-section ymc-message">
		<div class="ymc-inner">
			<div class="ymc-message__grid ymc-reveal">
				<div>
					<p class="ymc-message__eyebrow">MESSAGE</p>
					<p class="ymc-message__lead">誰かにとって大切な場所を、<br>未来へつなぐ仕事。</p>
				</div>
				<div class="ymc-message__body">
					<p>誰かにとって大切な場所を、未来へつなぐ仕事。私たち山忠建設が担っているのは、町や建物、そしてそこにある人の暮らしが、当たり前に続いていくよう支える仕事です。</p>
					<p>そんな仕事だからこそ、最初から特別な経験や高いスキルは求めていません。私たちが大切にしているのは、やる気、あいさつ、そして向上心。人として当たり前のことを、当たり前に続けられる姿勢です。</p>
					<p>その姿勢を持って仕事に向き合う人は、技術や知識が、あとから自然と身についていきます。そして気づけば、誰かにとって大切な場所を任される存在になっていきます。</p>
					<p>私たちは、そんなふうに仕事と人に真摯に向き合い続けられる人を待っています。誰かの大切な場所を未来へつないでいく役割を、あなたの手で担ってみませんか。</p>
				</div>
			</div>

			<div class="ymc-photo-row ymc-reveal">
				<img src="<?php echo esc_url( $img . '/message-01.jpg' ); ?>" alt="">
				<img src="<?php echo esc_url( $img . '/message-02.jpg' ); ?>" alt="">
				<img src="<?php echo esc_url( $img . '/message-03.jpg' ); ?>" alt="">
			</div>
		</div>
	</section>

	<!-- ============================= Feature ============================= -->
	<section class="ymc-section ymc-feature" id="ymc-feature">
		<div class="ymc-inner">
			<div class="ymc-feature__layout">
				<aside class="ymc-feature__aside">
					<p class="ymc-eyebrow">FEATURE</p>
					<p class="ymc-subhead">山忠建設の特徴</p>
					<ul class="ymc-feature__nav">
						<li><a href="#ymc-feature-01"><span class="num">01.</span><br><span class="txt">信頼に裏打ちされた技術力が、誇りになる</span></a></li>
						<li><a href="#ymc-feature-02"><span class="num">02.</span><br><span class="txt">全国から求められる技術</span></a></li>
						<li><a href="#ymc-feature-03"><span class="num">03.</span><br><span class="txt">成長できる“仕事の幅”がある</span></a></li>
					</ul>
				</aside>

				<div class="ymc-feature__list">
					<article class="ymc-feature__item ymc-reveal" id="ymc-feature-01">
						<span class="ymc-feature__badge">01</span>
						<h3 class="ymc-feature__title">信頼に裏打ちされた技術力が、仕事の誇りになる</h3>
						<img class="ymc-feature__img" src="<?php echo esc_url( $img . '/feature-01.jpg' ); ?>" alt="">
						<p class="ymc-feature__text">山忠建設は、NTT関連をはじめとする通信土木工事において、<span class="ymc-hl">和歌山県内で約90%の受注シェア</span>を誇る確かな実績を持っています。長年培ってきた技術力と信頼があるからこそ、安定した受注が続き、社員一人ひとりが自信を持って現場に向き合える環境があります。<span class="ymc-hl">任される仕事を通じて、技術者としての誇りを実感できます。</span></p>
					</article>

					<article class="ymc-feature__item ymc-reveal" id="ymc-feature-02">
						<span class="ymc-feature__badge">02</span>
						<h3 class="ymc-feature__title">全国から求められる技術</h3>
						<img class="ymc-feature__img" src="<?php echo esc_url( $img . '/feature-02.jpg' ); ?>" alt="">
						<p class="ymc-feature__text">公共下水工事で採用される推進工法「エースモール工法」において、山忠建設は高い技術力を評価され、毎年のように全国表彰を受けています。近畿圏にとどまらず、東は東海地方から西は九州まで、年間を通して安定した工事を受注。<span class="ymc-hl">1つの会社にいながら、スケールの大きな仕事に挑戦できる環境</span>です。</p>
					</article>

					<article class="ymc-feature__item ymc-reveal" id="ymc-feature-03">
						<span class="ymc-feature__badge">03</span>
						<h3 class="ymc-feature__title">設計から施工・保守まで。成長できる“仕事の幅”がある</h3>
						<img class="ymc-feature__img" src="<?php echo esc_url( $img . '/feature-03.jpg' ); ?>" alt="">
						<p class="ymc-feature__text">山忠建設は「通信回線のインフラ工事」と「住宅リフォーム工事」を軸に、設計・提案から施工、管理、保守までを一貫して担うワンストップ体制を整えています。工程全体に関われるからこそ、知識と経験が自然と身につき、現場で活躍するスタッフ一人ひとりが、自分の強みを見つけながら成長しています。<span class="ymc-hl">職種の枠にとらわれず、長期的なキャリアを描ける会社です。</span></p>
					</article>
				</div>
			</div>
		</div>
	</section>

	<!-- =============================== Job =============================== -->
	<section class="ymc-section ymc-section--gray ymc-job" id="ymc-job">
		<div class="ymc-inner">
			<div class="ymc-heading">
				<p class="ymc-eyebrow">JOB</p>
				<p class="ymc-subhead">職種紹介</p>
			</div>

			<div class="ymc-job__list">
				<article class="ymc-job__card ymc-reveal">
					<div class="ymc-job__thumb"><img src="<?php echo esc_url( $img . '/job-01.jpg' ); ?>" alt=""></div>
					<div class="ymc-job__body">
						<h3 class="ymc-job__title">土木現場作業員</h3>
						<p class="ymc-job__desc">電柱の地中化や光ケーブルの地下への敷設工事で景観や災害時に通信の障害を少なくし、安心を与えられる職種</p>
						<a class="ymc-job__more" href="#ymc-entry">View More</a>
					</div>
					<div class="ymc-job__en">Civil engineering workers</div>
				</article>

				<article class="ymc-job__card ymc-reveal">
					<div class="ymc-job__thumb"><img src="<?php echo esc_url( $img . '/job-02.jpg' ); ?>" alt=""></div>
					<div class="ymc-job__body">
						<h3 class="ymc-job__title">通信線路作業員</h3>
						<p class="ymc-job__desc">電柱から電柱への通信ケーブルの設置や、携帯基地局の設置・改修工事を行い通信の障害や快適な社会を作れる職種</p>
						<a class="ymc-job__more" href="#ymc-entry">View More</a>
					</div>
					<div class="ymc-job__en">Telecommunications Installer</div>
				</article>

				<article class="ymc-job__card ymc-reveal">
					<div class="ymc-job__thumb"><img src="<?php echo esc_url( $img . '/job-03.jpg' ); ?>" alt=""></div>
					<div class="ymc-job__body">
						<h3 class="ymc-job__title">現場監督</h3>
						<p class="ymc-job__desc">土木、建築、通信、電気の現場監督として管理をしていただく職種</p>
						<a class="ymc-job__more" href="#ymc-entry">View More</a>
					</div>
					<div class="ymc-job__en">Construction Supervisor</div>
				</article>
			</div>
		</div>
	</section>

	<!-- ============================ Interview ============================ -->
	<section class="ymc-section ymc-interview" id="ymc-interview">
		<div class="ymc-inner">
			<div class="ymc-heading ymc-heading--center">
				<p class="ymc-eyebrow">INTERVIEW</p>
				<p class="ymc-subhead">社員インタビュー</p>
			</div>

			<div class="ymc-interview__list">
				<article class="ymc-interview__card ymc-reveal">
					<img class="ymc-interview__photo" src="<?php echo esc_url( $img . '/interview-01.jpg' ); ?>" alt="福田 真也">
					<h3 class="ymc-interview__title">これからの時代に欠かせないインフラを、自分の手で支える誇り</h3>
					<p class="ymc-interview__name">福田 真也</p>
					<div class="ymc-interview__foot">
						<div>
							<p class="ymc-interview__meta">土木部</p>
							<p class="ymc-interview__meta">2017年入社　中途入社</p>
						</div>
						<a class="ymc-interview__more" href="#ymc-entry">View More ›</a>
					</div>
				</article>

				<article class="ymc-interview__card ymc-reveal">
					<img class="ymc-interview__photo" src="<?php echo esc_url( $img . '/interview-02.jpg' ); ?>" alt="西本 高大">
					<h3 class="ymc-interview__title">「またあなたに任せたい」という言葉が、一番のやりがいであり原動力</h3>
					<p class="ymc-interview__name">西本 高大</p>
					<div class="ymc-interview__foot">
						<div>
							<p class="ymc-interview__meta">建築部</p>
							<p class="ymc-interview__meta">2015年入社　中途入社</p>
						</div>
						<a class="ymc-interview__more" href="#ymc-entry">View More ›</a>
					</div>
				</article>

				<article class="ymc-interview__card ymc-reveal">
					<img class="ymc-interview__photo" src="<?php echo esc_url( $img . '/interview-03.jpg' ); ?>" alt="坂上 真吾">
					<h3 class="ymc-interview__title">0から1を作る、完成の喜び。分譲地に新たなインフラを築く手応え</h3>
					<p class="ymc-interview__name">坂上 真吾</p>
					<div class="ymc-interview__foot">
						<div>
							<p class="ymc-interview__meta">総合通信部</p>
							<p class="ymc-interview__meta">2007年入社　中途入社</p>
						</div>
						<a class="ymc-interview__more" href="#ymc-entry">View More ›</a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- =========================== Environment =========================== -->
	<section class="ymc-section ymc-section--gray ymc-env" id="ymc-environment">
		<div class="ymc-inner">
			<div class="ymc-env__intro ymc-reveal">
				<div class="ymc-heading">
					<p class="ymc-eyebrow">ENVIRONMENT</p>
					<p class="ymc-subhead">働く環境</p>
				</div>
				<p class="ymc-env__lead">山忠建設では、現場で働く一人ひとりが、無理なく、自分らしく働ける環境づくりを大切にしています。</p>
			</div>

			<div class="ymc-env__grid">
				<div class="ymc-env__item ymc-reveal">
					<img src="<?php echo esc_url( $img . '/env-01.jpg' ); ?>" alt="カフェスペース">
					<div>
						<h3 class="ymc-env__title">カフェスペース</h3>
						<p class="ymc-env__text">和歌山県内で唯一、スターバックスのコーヒーマシンを導入しています。仕事終わりに、ゆっくりとひと息つけます。</p>
					</div>
				</div>
				<div class="ymc-env__item ymc-reveal">
					<img src="<?php echo esc_url( $img . '/env-02.jpg' ); ?>" alt="社員寮完備">
					<div>
						<h3 class="ymc-env__title">社員寮完備</h3>
						<p class="ymc-env__text">遠方からの入社でも安心できるよう、社員寮を完備しています。仕事に集中できる環境づくりを大切にしています。</p>
					</div>
				</div>
				<div class="ymc-env__item ymc-reveal">
					<img src="<?php echo esc_url( $img . '/env-03.jpg' ); ?>" alt="公平で正当な評価">
					<div>
						<h3 class="ymc-env__title">公平で正当な評価</h3>
						<p class="ymc-env__text">経験や年数だけでなく、仕事への向き合い方や日々の姿勢を大切にしています。当たり前を続けられる人を、正当に評価します。</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ========================== Recruitment =========================== -->
	<section class="ymc-section ymc-section--dark ymc-rec" id="ymc-recruitment">
		<div class="ymc-inner">
			<div class="ymc-heading ymc-heading--center">
				<p class="ymc-eyebrow">Recruitment</p>
				<p class="ymc-subhead">募集要項</p>
			</div>

			<div class="ymc-rec__tabs" role="tablist" aria-label="募集職種">
				<button class="ymc-rec__tab" id="ymc-rec-tab-1" role="tab" aria-controls="ymc-rec-panel-1" aria-selected="true">土木現場作業員 / 電気通信設備作業員</button>
				<button class="ymc-rec__tab" id="ymc-rec-tab-2" role="tab" aria-controls="ymc-rec-panel-2" aria-selected="false">現場監督・監督補助</button>
			</div>

			<!-- Panel 1 -->
			<dl class="ymc-rec__panel" id="ymc-rec-panel-1" role="tabpanel" aria-labelledby="ymc-rec-tab-1">
				<div class="ymc-rec__row"><dt>募集職種</dt><dd>土木現場作業員 / 電気通信設備作業員</dd></div>
				<div class="ymc-rec__row"><dt>雇用区分</dt><dd>正社員 （フルタイム）</dd></div>
				<div class="ymc-rec__row"><dt>応募資格</dt><dd>普通自動車免許（ＡＴ限定不可）　普通自動車免許一種</dd></div>
				<div class="ymc-rec__row"><dt>給料</dt><dd>
					<p>月給 300,000円 〜 550,000円</p>
					<p>&lt;年収例&gt;<br>500万円〜／経験者</p>
					<p>※経験・資格などに応じて年収はアップします！</p>
				</dd></div>
				<div class="ymc-rec__row"><dt>待遇・福利厚生</dt><dd>
					<ul>
						<li>昇給： 評価制度あり</li>
						<li>賞与： 年2回 (8月・12月)</li>
						<li>社会保険完備（健康保険、厚生年金保険、雇用保険、労災保険）</li>
						<li>特別労災保険</li>
						<li>交通費規定支給（月5万円まで）</li>
						<li>バイク・車通勤OK（駐車場完備）</li>
						<li>退職金制度有（勤続2年以上）</li>
						<li>再雇用制度有</li>
						<li>単身用、世帯用住宅有</li>
						<li>各種資格取得応援制度有（講習費用・交通費・給料も支給）</li>
						<li>安全衛生教育等有</li>
					</ul>
				</dd></div>
				<div class="ymc-rec__row"><dt>勤務地</dt><dd>
					<p>本社、又は和歌山支店・大阪支店</p>
					<p>▼本社<br>〒640-0401　和歌山県紀の川市貴志川町丸栖1273</p>
					<p>▼和歌山支店<br>〒640-8342　和歌山県和歌山市友田町2丁目21番地</p>
					<p>▼大阪支店<br>〒530-0047　大阪府大阪市北区西天満5丁目6番10号 富田町パークビル　5階　507号</p>
				</dd></div>
				<div class="ymc-rec__row"><dt>勤務時間</dt><dd>
					<p>8時00分〜17時30分<br>※休憩時間90分<br>※実働時間：1日あたり8時間</p>
					<p>時間外勤務： 月平均10時間（ 手当支給 ）</p>
				</dd></div>
				<div class="ymc-rec__row"><dt>休日休暇</dt><dd>
					<ul>
						<li>週休2日制</li>
						<li>GW休暇</li>
						<li>夏季休暇</li>
						<li>年末年始休暇</li>
						<li>有給休暇有</li>
					</ul>
					<p>※年間休日（社内カレンダーに準ずる）</p>
				</dd></div>
				<div class="ymc-rec__row"><dt>求める人物像</dt><dd>
					<ul>
						<li>体を動かすのが大好きな人</li>
						<li>たくさん給料を貰いたい人</li>
						<li>将来現場監督になってみたい人等目的を持って日々の仕事に打ち込める人</li>
						<li>未経験から安定した仕事に就きたい方</li>
						<li>資格を取って収入アップを目指したい方</li>
						<li>運転・重機など“動きのある仕事”がしたい方</li>
						<li>地域インフラを支える仕事に興味がある方</li>
						<li>正社員として長く働ける職場を探している方</li>
					</ul>
					<p>※まずはお気軽にご応募ください！<br>未経験でも、意欲があればしっかり育てます◎</p>
				</dd></div>
			</dl>

			<!-- Panel 2  ※Studioの非公開タブのため内容を取得できませんでした。実データに差し替えてください。 -->
			<dl class="ymc-rec__panel" id="ymc-rec-panel-2" role="tabpanel" aria-labelledby="ymc-rec-tab-2" hidden>
				<div class="ymc-rec__row"><dt>募集職種</dt><dd>現場監督・監督補助</dd></div>
				<div class="ymc-rec__row"><dt>雇用区分</dt><dd>正社員 （フルタイム）</dd></div>
				<div class="ymc-rec__row"><dt>給料</dt><dd>
					<p class="ymc-rec__note">※「現場監督・監督補助」の募集要項内容は、実サイトの該当タブ内容に差し替えてください。（現場監督：年収1,000万円〜可能）</p>
				</dd></div>
			</dl>
		</div>
	</section>

	<!-- =============================== FAQ ============================== -->
	<section class="ymc-section ymc-faq" id="ymc-faq">
		<div class="ymc-inner">
			<div class="ymc-heading ymc-heading--center">
				<p class="ymc-eyebrow">FAQ</p>
				<p class="ymc-subhead">よくあるご質問</p>
			</div>

			<div class="ymc-faq__list">
				<div class="ymc-faq__item ymc-reveal">
					<p class="ymc-faq__q"><span class="ymc-faq__badge">Q</span>未経験でも応募できますか？</p>
					<p class="ymc-faq__a">はい、未経験の方も歓迎しています。入社後は先輩職人が現場で丁寧に指導しますので、道具の名前から作業の流れまで一から学べます。また資格取得支援も積極的に行っていますので入社後の成長も見込めます。</p>
				</div>
				<div class="ymc-faq__item ymc-reveal">
					<p class="ymc-faq__q"><span class="ymc-faq__badge">Q</span>どんな現場が多いですか？</p>
					<p class="ymc-faq__a">NTT関連の電気通信工事や土木工事、リフォーム工事、国交省や紀の川市からの公共工事と様々です。</p>
				</div>
				<div class="ymc-faq__item ymc-reveal">
					<p class="ymc-faq__q"><span class="ymc-faq__badge">Q</span>現場はどの地域が多いですか？</p>
					<p class="ymc-faq__a">和歌山県を中心に近畿圏内が主な現場となっています。</p>
				</div>
				<div class="ymc-faq__item ymc-reveal">
					<p class="ymc-faq__q"><span class="ymc-faq__badge">Q</span>1日の仕事の流れはどんな感じですか？</p>
					<p class="ymc-faq__a">朝に現場へ集合し、朝礼・安全確認を行った後、作業スタート。昼休憩を挟んで午後の作業を行い、17時頃に片付け・解散する流れが一般的です。</p>
				</div>
				<div class="ymc-faq__item ymc-reveal">
					<p class="ymc-faq__q"><span class="ymc-faq__badge">Q</span>チームでの作業は多いですか？</p>
					<p class="ymc-faq__a">基本的にはチーム単位で現場を進めることが多く、社員や現場スタッフ同士で協力しながらチームワークを発揮して作業を行います。</p>
				</div>
				<div class="ymc-faq__item ymc-reveal">
					<p class="ymc-faq__q"><span class="ymc-faq__badge">Q</span>社員同士の雰囲気はどんな感じですか？</p>
					<p class="ymc-faq__a">20代〜60代と幅広い年齢層の社員が活躍していますが、皆、和気あいあいとした雰囲気で、休憩時間等には談笑している姿があちこちで見られます。</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================== Entry ============================= -->
	<section class="ymc-section ymc-section--gray ymc-entry" id="ymc-entry">
		<div class="ymc-inner">
			<div class="ymc-entry__card">
				<div class="ymc-heading ymc-heading--center">
					<p class="ymc-eyebrow">ENTRY</p>
					<p class="ymc-subhead">エントリーフォーム</p>
				</div>

				<div class="ymc-entry-form">
				<?php
				if ( $cf7_id && shortcode_exists( 'contact-form-7' ) ) {
					echo do_shortcode( '[contact-form-7 id="' . intval( $cf7_id ) . '" title="エントリーフォーム"]' );
				} else {
					echo '<p class="ymc-rec__note" style="color:#c00">Contact Form 7 でフォームを作成し、テンプレート冒頭の <code>$cf7_id</code>（または functions で <code>YMC_RECRUIT_CF7_ID</code>）にフォームIDを設定してください。フォームの雛形は contact-form-7/ フォルダを参照。</p>';
				}
				?>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================= Footer ============================= -->
	<footer class="ymc-footer">
		<p>本社住所 : 〒640-0401　和歌山県紀の川市貴志川町丸栖1273　<a href="https://www.google.com/maps/search/?api=1&query=%E5%92%8C%E6%AD%8C%E5%B1%B1%E7%9C%8C%E7%B4%80%E3%81%AE%E5%B7%9D%E5%B8%82%E8%B2%B4%E5%BF%97%E5%B7%9D%E7%94%BA%E4%B8%B8%E6%A0%961273" target="_blank" rel="noopener">[MAP]</a></p>
		<p>TEL : <a href="tel:0736-64-8127">0736-64-8127</a>　FAX <a href="tel:0736-64-1625">0736-64-1625</a></p>
		<p class="ymc-footer__copy">© YAMACHU KENSETSU Co., Ltd. All Rights Reserved.</p>
	</footer>

	<!-- Floating entry button (SP) -->
	<a class="ymc-fab" href="#ymc-entry">エントリー</a>

</div><!-- /.ymc-recruit -->

<?php wp_footer(); ?>
</body>
</html>
