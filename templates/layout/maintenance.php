<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>メンテナンス中</title>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #ffffffff;
            color: #3a434fff;
            display: flex;
            justify-content: center;
            text-align: center;
        }

        .container {
            max-width: 620px;
            padding: 24px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            margin: 200px 0 auto;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 1.6rem;
            letter-spacing: 0.03em;
        }

        p {
            margin: 4px 0;
            color: #677890ff;
        }

        .time {
            margin-top: 12px;
            font-size: 1.1rem;
            color: #38bdf8;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>ただいまメンテナンス中です</h1>
        <p><?php echo nl2br(h($maintenanceMessage)) ?></p>
        <div class="time">終了予定：<?php echo h($maintenanceEndtime) ?></div>
    </div>
</body>

</html>