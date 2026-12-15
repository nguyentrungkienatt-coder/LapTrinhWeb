
<?php
$name = "Nguyễn Trung Kiên";
$major = "Công nghệ thông tin";
$school = "Sinh viên";
$github = "https://github.com/nguyentrungkieantt-coder";

$projects = [
    [
        "name" => "Website thiệp sinh nhật",
        "type" => "Lập trình Web",
        "description" => "Website thiệp sinh nhật tương tác với hiệu ứng, hình ảnh, âm nhạc và lời chúc.",
        "tech" => "HTML, CSS, JavaScript"
    ],
    [
        "name" => "SmartStock",
        "type" => "Ứng dụng Desktop",
        "description" => "Ứng dụng quản lý kho hàng với các chức năng quản lý sản phẩm, nhập kho, xuất kho và báo cáo.",
        "tech" => "Java, Swing, SQLite"
    ]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu bản thân - <?= htmlspecialchars($name) ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            line-height: 1.7;
        }

        header {
            background: #172554;
            color: white;
            padding: 55px 20px;
            text-align: center;
        }

        header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        header p {
            color: #bfdbfe;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        section {
            background: white;
            padding: 25px;
            margin-bottom: 22px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h2 {
            color: #1d4ed8;
            margin-bottom: 15px;
        }

        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .skills span {
            background: #dbeafe;
            color: #1e40af;
            padding: 8px 15px;
            border-radius: 20px;
        }

        .project {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            margin-top: 15px;
        }

        .project h3 {
            color: #1e40af;
        }

        .project p {
            margin-top: 7px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        footer {
            background: #172554;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            header h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Xin chào! Tôi là <?= htmlspecialchars($name) ?></h1>
    <p>Chào mừng bạn đến với trang giới thiệu cá nhân của tôi</p>
</header>

<div class="container">

    <section>
        <h2>Giới thiệu bản thân</h2>
        <p>
            Tôi là <?= htmlspecialchars($name) ?>,
            hiện đang là <?= htmlspecialchars($school) ?>.
            Tôi đang học tập và tìm hiểu về lĩnh vực
            <?= htmlspecialchars($major) ?>.
        </p>
        <p>
            Tôi yêu thích lập trình, tư duy logic và xây dựng
            các ứng dụng phục vụ học tập cũng như thực tế.
            Tôi luôn mong muốn học hỏi thêm kiến thức và
            phát triển kỹ năng lập trình của bản thân.
        </p>
    </section>

    <section>
        <h2>Kỹ năng lập trình</h2>
        <div class="skills">
            <span>C++</span>
            <span>Java</span>
            <span>HTML</span>
            <span>CSS</span>
            <span>JavaScript</span>
            <span>PHP (đang học)</span>
            <span>MySQL (đang học)</span>
        </div>
    </section>

    <section>
        <h2>Các dự án đã thực hiện</h2>

        <?php foreach ($projects as $project): ?>
            <div class="project">
                <h3><?= htmlspecialchars($project["name"]) ?></h3>
                <p><strong>Loại dự án:</strong>
                    <?= htmlspecialchars($project["type"]) ?>
                </p>
                <p><?= htmlspecialchars($project["description"]) ?></p>
                <p><strong>Công nghệ:</strong>
                    <?= htmlspecialchars($project["tech"]) ?>
                </p>
            </div>
        <?php endforeach; ?>

    </section>

    <section>
        <h2>Thông tin liên hệ</h2>
        <p>GitHub:
            <a href="<?= htmlspecialchars($github) ?>" target="_blank">
                <?= htmlspecialchars($github) ?>
            </a>
        </p>
    </section>

</div>

<footer>
    <p>© 2026 - <?= htmlspecialchars($name) ?> | Personal Website</p>
</footer>

</body>
</html>
