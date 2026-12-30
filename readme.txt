=== RY Tools for WooCommerce ===
Contributors: fantasyworld
Donate link: https://www.paypal.me/RicherYang
Tags: woocommerce, payment, gateway, shipping
Requires at least: 7.0
Requires PHP: 8.2
Tested up to: 7.1
Stable tag: 2026.12.30
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.txt

Accept your WooCommerce store payment with ECPay / NewebPay / SmilePay and shipping with ECPay / NewebPay / SmilePay.

== Description ==

Let your WooCommerce store support ECPay / NewebPay / SmilePay.

Let your WooCommerce store more with Taiwan's habits.

= Contributors =
You can contribute to this plugin to [GitHub repository](https://github.com/RicherYang/RY-WooCommerce-Tools)

== Installation ==

= Minimum Requirements =

* PHP 8.2+
* WordPress 7.0+
* WooCommerce 10.0+

== Frequently Asked Questions ==
Basically I didn't follow the support forum at wordpress.org.
Please visit the [plugin forum page](https://ry-plugin.com/ry-woocommerce-tools/forum " ") with any questions.

== Screenshots ==

1. Basic WooCommerce settings.
2. ECPay gateway global settings.
3. SmilePay gateway global settings.

== Changelog ==

= 2026.12.30 =
* 修正 - 綠界後台物流動作失效問題。

= 2026.12.29 =
* 修正 - 後台動作驗證碼可能洩漏風險。 ( 感謝 Ugur Celik / GitHub @ucsurf 回報 )

= 2026.12.2 =
* 修正 - 修正測試內容未移除。

= 2026.12.1 =
* 調整 - 調整紀錄檔案匯出權限限制。

= 2026.11.24 =
* 新增 - 第三方主動通知的異常偵測封鎖機制。

= 2026.11.16 =
* 調整 - 排程事件改基於 Action Scheduler 。

= 2026.11.4 =
* 調整 - 微調結帳表單 JavaScript 內容。

= 2026.10.24 =
* 調整 - 配合藍新 API 更新。

= 2026.10.9 =
* 調整 - 物流外包裝尺寸的計算方式。

= 2026.9.29 =
* 調整 - 綠界物流的第一張物流單支援使用相同訂單編號。

= 2026.9.28 =
* 調整 - 強化對於金流發送付款通知時的內容驗證。

= 2026.9.26 =
* 調整 - 強化對於金流發送付款通知時的內容驗證。

= 2026.9.22 =
* 新增 - 已付款訂單付款失敗通知信。

= 2026.9.16 =
* 修正 - 綠界物流宅配物流單無法順利產生。

= 2026.9.10 =
* 修正 - 物流費用計算公式特定情況下失效。

= 2026.8.30 =
* 調整 - 強化接收 SmilePay 物流狀態更新的安全性。 ( 感謝 EQSTLab 建議 )

= 2026.8.12.1 =
* 修正 - WooCommerce 後台項目選單可能重複讀取的問題。

= 2026.8.12 =
* 修正 - 特定情況下的 PHP 錯誤。

= 2026.8.7 =
* 調整 - 不支援內建測試 API 金鑰資訊。( 感謝 Shriyash Beohar 與 Artus KG 建議 )
* 調整 - 強化接收供應商回傳訊息的安全性。( 感謝 Shriyash Beohar 與 Artus KG 建議 )

= 2026.8.5 =
* 修正 - 紀錄檔名隨機性不夠問題。

= 2026.7.31 =
* 調整 - 配合 RY 共用程式調整。

= 2026.7.27 =
* 新增 - 支援使用情況追蹤。
* 調整 - RY 共用程式架構。

= 2026.7.19 =
* 修正 - 綠界 ATM 無法結帳。

= 2026.7.18 =
* 修正 - 區塊結帳的狀態辨識錯誤。
* 修正 - 速買配金流設定值檢查錯誤。

= 2026.7.16 =
* 調整 - RY 共用程式架構。

== Upgrade Notice ==

= 2026.8.30 =
* 更新前使用 SmilePay 的物流訂單狀態更新會失效。

= 2026.8.6 =
* 請確認服務商的 API 金鑰資訊正確填寫。
