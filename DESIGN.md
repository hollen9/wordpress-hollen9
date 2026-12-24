# Hollen9 Blog 視覺設計指導

2026-12-23 定：為節慶主題切換做準備，視覺規則統一管理。

## 原則

- **視覺規則只放主題 `hollen9-2026/style.css`**，顏色一律用 CSS 變數（`--bg`、`--paper`、`--ink`、`--ink-soft`、`--line`、`--green`、`--green-ink`、`--mist-2` 等），亮暗色以 `html[data-theme=dark]` 覆寫變數。節慶主題同理：以 `data-festival` 覆寫變數，不另寫一套版面。
- **PHP 不寫 inline style、不輸出 `<style>` 規則**。PHP 只輸出語意 class；動態資料（寬度百分比、字級、背景圖 URL）以 CSS 自訂屬性傳入，例如 `style="--tl-w:42%"`、`style="--chip-size:14px"`，規則本體在 style.css。Steam 背景是唯一 `<style>` 例外，只定義 `--h9-steam-bg` 一個變數，其餘規則在 style.css 的 `body.h9-steam-bg`。
- **設定可以留在 DB**：H9 Core／Toybox 點擊特效／名言／分享／Bangumi 等外掛的開關與選項、小工具內容、選單、LOGO（theme_mod）都是設定與內容，保留在資料庫，不必遷移。界線是：DB 存「開不開、用哪個」，CSS 存「長什麼樣」。
- **Customizer 額外 CSS 保持空白**（2026-12-23 查證為空），不要往裡面加規則。
- style.css 內少數寫死 hex（如 #98CE92）逐步收斂成變數；新增規則禁止寫死顏色，引用變數或 `color-mix`。
- 改 CSS/JS 必 bump style.css 的 Version（cache bust），部署後驗證線上版本號與實際頁面（桌面＋Pixel 10 412px＋亮暗色）。

## 已遷移（2026-12-23，v2.4.71）

PHP inline style 全數改為 class：`.h9-va-1/2/3/4`、`.h9-center`、`.h9-404-badge`、`.h9-radius12`、`.h9-steam-banner`、`.h9-emoji-round`、`.h9-yt-wrap/.h9-yt-frame`、`.h9-carousel-box/-img/-controls/-info-pos`、`.h9-visitors-note/-footer`、`.h9-fullwidth`、`.h9-write-comment`、`.h9-footer-contact`；分類 chip 與時間軸改 CSS 變數 `--chip-size/--chip-weight`、`--tl-w`；Steam 半透明背景規則移入 style.css。
