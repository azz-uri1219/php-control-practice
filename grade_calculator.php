<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成績判定システム</title>
</head>

<body>
    <h1>成績判定システム</h1>
    <h2>【個別成績】</h2>
    <?php
    $students = [
        ["name" => "田中太郎", "score" => 85],
        ["name" => "佐藤花子", "score" => 92],
        ["name" => "鈴木一郎", "score" => 78],
        ["name" => "高橋美咲", "score" => 65],
        ["name" => "伊藤健太", "score" => 58],
    ];
    $count_pass = 0;
    $count_fail = 0;
    $score_sum = 0;
    $score_ave = 0;
    function grade(int $a)
    {
        if ($a >= 90) {
            return "A";
        } elseif ($a >= 80) {
            return "B";
        } elseif ($a >= 70) {
            return "C";
        } elseif ($a >= 60) {
            return "D";
        } else {
            return "F";
        }
    }
    function judge(string $b)
    {
        if ($b == "A") {
            return "優秀";
        } elseif ($b == "B") {
            return "良好";
        } elseif ($b == "C") {
            return "普通";
        } elseif ($b == "D") {
            return "要努力";
        } else {
            return "不合格";
        }
    }
    foreach ($students as $student) {
        echo $student["name"] . ': ' . $student["score"] . '点 - 評価' . grade($student["score"]) . '<br>';
        //echo judge(grade($student["score"]));
        if ($student["score"] >= 60) {
            $count_pass++;
        } else {
            $count_fail++;
        }
        $score_sum = $score_sum + $student["score"];
    }
    $score_ave = $score_sum / count($students);
    ?>
    <h2>【統計情報】</h2>
    <?php
    echo '合格者数: ' . $count_pass . '人<br>';
    echo '不合格者数: ' . $count_fail . '人<br>';
    echo '平均点: ' . $score_ave . '点';
    ?>
</body>

</html>