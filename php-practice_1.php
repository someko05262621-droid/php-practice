<?php
// Q1 名前
$name="安藤";
echo "私の名前は{$name}です。";

// Q2 四則演算
$num = 5 * 4;
echo $num . "\n";
echo $num / 2;

// Q3 日付操作
$now = date('Y年m月d日 H時i分s秒');
echo '現在時刻は、' . $now . 'です。';


// Q4 条件分岐-1 if文
$device = 'mac';

if ($device === 'windows') {
    echo '使用OSは、windowsです。';
} else {
    if ($device === 'mac') {
        echo '使用OSは、macです。';
    } else {
        echo 'どちらでもありません。';
    }
}

// Q5 条件分岐-2 三項演算子
$age = 20;
echo ($age < 18) ? '未成年です。' : '成人です。';


// Q6 配列
$kanto = ['東京都', '神奈川県', '栃木県', '千葉県', '埼玉県', '茨城県', '群馬県'];
echo $kanto[2] . 'と' . $kanto[3] . 'は関東地方の都道府県です。';


// Q7 連想配列-1
$kanto = [
    '東京都'   => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県'   => '千葉市',
    '埼玉県'   => 'さいたま市',
    '栃木県'   => '宇都宮市',
    '群馬県'   => '前橋市',
    '茨城県'   => '水戸市'
];

foreach ($kanto as $capital) 
{echo $capital ."\n";}

// Q8 連想配列-2
$kanto = [
    '東京都'   => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県'   => '千葉市',
    '埼玉県'   => 'さいたま市',
    '栃木県'   => '宇都宮市',
    '群馬県'   => '前橋市',
    '茨城県'   => '水戸市'
];

foreach ($kanto as $prefecture => $capital) 
{ if ($prefecture === '埼玉県') 
{ echo $prefecture . 'の県庁所在地は、' . $capital . 'です。'; }
}

// Q9 連想配列-3
$prefectures = [
    '東京都'   => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県'   => '千葉市',
    '埼玉県'   => 'さいたま市',
    '栃木県'   => '宇都宮市',
    '群馬県'   => '前橋市',
    '茨城県'   => '水戸市',
    // 関東以外
    '愛知県'   => '名古屋市',
    '大阪府'   => '大阪市'
];

$kanto = ['東京都', '神奈川県', '千葉県', '埼玉県', '栃木県', '群馬県', '茨城県'];

foreach ($prefectures as $name => $capital) 
{ if (in_array($name, $kanto))
{ echo $name . 'の県庁所在地は、' . $capital . 'です。' . "\n"; } 
else
{echo $name . 'は関東地方ではありません。' . "\n"; }
}


$prefectures = [
    '東京都'   => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県'   => '千葉市',
    '埼玉県'   => 'さいたま市',
    '栃木県'   => '宇都宮市',
    '群馬県'   => '前橋市',
    '茨城県'   => '水戸市',
    // 関東以外
    '愛知県'   => '名古屋市',
    '大阪府'   => '大阪市'
];

foreach ($prefectures as $name => $capital) {

    if (
        $name === '東京都' ||
        $name === '神奈川県' ||
        $name === '千葉県' ||
        $name === '埼玉県' ||
        $name === '栃木県' ||
        $name === '群馬県' ||
        $name === '茨城県'
    ) {
        echo $name . 'の県庁所在地は、' . $capital . 'です。' . "\n";
    } else {
        echo $name . 'は関東地方ではありません。' . "\n";
    }

}




// Q10 関数-1
function hello($name) 
{ return $name . 'さん、こんにちは。';}

echo hello('金谷') . "\n";
echo hello('安藤');

// Q11 関数-2
function calcTaxinPrice($price)
{return $price * 1.1;}

$Sprice = 1000;

$taxinPrice = calcTaxinPrice($Sprice);

echo $Sprice . '円を商品の税込価格は' . $taxinPrice . '円です。';

// Q12 関数とif文
function distinguishNum($num) 
{ if ($num % 2 === 1) 
{ return $num . 'は奇数です。'; } 
else { return $num . 'は偶数です。';}
}

echo distinguishNum(11) . "\n";
echo distinguishNum(24);


// Q13 関数とswitch文
function evaluateGrade($grade)
{switch ($grade)
{case 'A':
 case 'B':
          return '合格です。';
 case 'C':
          return '合格ですが、追加課題があります。';
case 'D':
         return '不合格です。講師に問い合わせてください。';

 default:
          return '判定不明です。講師に問い合わせてください。'; }
}

echo evaluateGrade('A') . "\n";
echo evaluateGrade('E');

?>
