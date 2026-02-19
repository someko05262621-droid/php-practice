<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) 

{if ($i % 4 === 0 && $i % 5 === 0)
{echo "tic-tac\n";}
elseif ($i % 4 === 0)

{echo "tic\n";}
elseif ($i % 5 === 0) 

{echo "tac\n";} 
else {echo $i . "\n";}
}

// Q2 多次元連想配列
$personalInfos = [ 
[
 'name' => 'Aさん',
 'mail' => 'aaa@mail.com',
  'tel'  => '09011112222'
],
[
  'name' => 'Bさん',
  'mail' => 'bbb@mail.com',
  'tel'  => '08033334444'
],
[
  'name' => 'Cさん',
  'mail' => 'ccc@mail.com',
  'tel'  => '09055556666'
],
];

echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。' . "\n";

$count = 1;

foreach ($personalInfos as $person) {
    echo "{$count}番目の{$person['name']}さんのメールアドレスは{$person['email']}で、電話番号は{$person['tel']}です。";
    echo "\n";
    $count++;
}

$ageList = [25, 30, 18];

foreach ($personalInfos as $index => $person) {
    $personalInfos[$index]['age'] = $ageList[$index];
}

var_dump($personalInfos);


// Q3 オブジェクト-1
<?php

class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}

// オブジェクトを作成（正の整数・任意の名前）
$student = new Student(120, '山田');

// 表示
echo '学籍番号' . $student->studentId . '番の生徒は' . $student->studentName . 'です。';


// Q4 オブジェクト-2
class Student
{
    private $studentNumber;
    private $name;

    public function __construct($studentNumber, $name)
    {
        $this->studentNumber = $studentNumber;
        $this->name = $name;
    }

    // ★ このメソッドのみ書き換え
    public function attend($subject)
    {
        echo $this->name . 'は'
           . $subject
           . 'の授業に参加しました。学籍番号：'
           . $this->studentNumber;
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');


// Q5 定義済みクラス
date_default_timezone_set('Asia/Tokyo');

/**
 * 問題1
 * 1ヶ月前の日付を出力（例：2021-03-02 → 2021-02-02）
 */
$oneMonthAgo = new DateTime();        // 今日
$oneMonthAgo->modify('-1 month');     // 1ヶ月前へ移動
echo $oneMonthAgo->format('Y-m-d') . "\n";


/**
 * 問題2
 * 今日と1992年4月25日の差を計算して、総日数を出力
 */
$today = new DateTime();                 // 今日
$past  = new DateTime('1992-04-25');     // 指定日

$diff = $past->diff($today);             // 差分
$days = $diff->days;                     // 総日数（年・月をまたいでも合計日数）

echo "あの日から{$days}日経過しました。" . "\n";

?>