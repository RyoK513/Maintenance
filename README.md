# Maintenance plugin for baserCMS

任意のページをメンテナンス表示に切り替えるbaserCMS5用プラグインです。

## 使い方
1. メンテナンス表示したいページ（URL）のコンテンツを作成
2. 設定画面よりメンテナンスメッセージ、終了予定時刻を指定してください

メンテナンス中のレイアウトは`/plugins/Maintenance/templates/layout/maintenance.php`に変更されます。
デザインを変更したい場合は{テーマ}/layout/maintenance.phpを作成してください。