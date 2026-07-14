# 山忠建設 採用サイト — WordPress 移設用テンプレート

Studio で制作した採用サイト（[プレビュー](https://black926795.studio.site/)）を、
WordPress の**カスタムページテンプレート**として再コーディングしたものです。
フォームは **Contact Form 7** で作り直しています。

デザインは Figma カンプおよび Studio 版のレンダリングを基に、絶対配置の
自動生成コードではなく、**セマンティックでレスポンシブなHTML/CSS**として
新規に実装しています。

---

## 📁 ファイル構成

```
page-recruit.php                 … カスタムページテンプレート本体（Template Name: 採用サイト（山忠建設））
inc/recruit-enqueue.php          … CSS/JS/Webフォントの読み込み（functions.phpから require）
assets/recruit/css/recruit.css   … スタイル一式（.ymc- で名前空間化）
assets/recruit/js/recruit.js     … ドロワー / タブ / スムーススクロール / スクロール表示
assets/recruit/img/              … 画像・動画を配置（README参照）
contact-form-7/form.html         … CF7 フォームタグの雛形
contact-form-7/mail.txt          … CF7 メール設定の雛形
```

---

## 🚀 導入手順

### 1. ファイルを配置
`page-recruit.php` / `inc/` / `assets/` を、**使用中のテーマ（推奨は子テーマ）**の
直下にコピーします。

```
wp-content/themes/＜お使いのテーマ＞/
  ├─ page-recruit.php
  ├─ inc/recruit-enqueue.php
  └─ assets/recruit/...
```

### 2. アセットを読み込む
テーマの `functions.php` に次の1行を追記します。

```php
require get_theme_file_path( 'inc/recruit-enqueue.php' );
```

これで**採用ページ表示時のみ** CSS/JS/Webフォントが読み込まれます。

### 3. 固定ページを作成
1. 管理画面 →「固定ページ」→「新規追加」
2. 右側「ページ属性」→「テンプレート」で **採用サイト（山忠建設）** を選択
3. パーマリンク（例: `/recruit/`）を設定して公開

### 4. Contact Form 7 を設定
1. プラグイン **Contact Form 7** をインストール・有効化
2. 「お問い合わせ」→「新規追加」でフォームを作成
3. `contact-form-7/form.html` の内容を「フォーム」タブに貼り付け
4. `contact-form-7/mail.txt` を参考に「メール」タブを設定（送信先を自社アドレスへ）
5. 保存後に発行される**フォームID（数値）**を控える

### 5. フォームIDを紐付け
`inc/recruit-enqueue.php` の定数を編集します。

```php
define( 'YMC_RECRUIT_CF7_ID', 123 ); // ← 作成したフォームIDに変更
```

（テンプレートを直接使う場合は `page-recruit.php` 冒頭の `$cf7_id` でも可）

### 6. 画像・動画を差し替え
`assets/recruit/img/README.md` の対応表に従って素材を配置してください。

---

## 🎨 デザイン仕様（実装済みトークン）

| 項目 | 値 |
| --- | --- |
| 英語見出し（グラデ） | `#415bff → #6960fc(54%) → #98d0ff` / Barlow Semi Condensed |
| エントリーボタン | `#4a1aff → #81daff` グラデーション |
| 本文フォント | Noto Sans JP |
| コンテンツ幅 | 最大 1080px |
| 固定ヘッダー高さ | 80px（右下 20px 角丸・ブラー） |
| ブレークポイント | 960px / 720px |

## 実装済みの挙動
- 固定ヘッダー＋ハンバーガー→**フルスクリーンドロワーナビ**
- 全アンカーの**スムーススクロール**（ヘッダー分オフセット補正）
- 募集要項の**タブ切り替え**（キーボード操作対応・WAI-ARIA準拠）
- スクロールに応じた**フェードイン表示**（`prefers-reduced-motion` 尊重）
- スマホでは追従の**フローティング エントリーボタン**

---

## ⚠️ 補足・要対応事項

1. **ヒーロー動画**
   Studio版のヒーローは全画面動画です。エクスポートに動画が含まれていなかった
   ため、キャッチコピーは MESSAGE を基にした仮テキストを入れています。
   実際のキャッチと動画素材に差し替えてください（`page-recruit.php` のヒーロー節）。

2. **募集要項タブ2（現場監督・監督補助）**
   Studio側で非公開タブだったため内容を取得できませんでした。該当タブの
   実データに差し替えてください（プレースホルダとコメントを記載済み）。

3. **画像・動画**
   ネットワーク制限により Studio/Figma の素材を取得できなかったため、素材は
   同梱していません。`assets/recruit/img/` に配置してください。

4. **各職種・インタビューの「View More」リンク**
   現状はエントリーフォームへのアンカーです。詳細ページを用意する場合は
   リンク先を差し替えてください。
