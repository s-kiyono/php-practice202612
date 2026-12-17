<?php
// Q1 変数と文字列
$name = '末満';
echo '私の名前は「'.$name.'」です。'."\n";

// Q2 四則演算
$num =5*4;
echo $num."\n";
echo $num/2,"\n";

// Q3 日付操作

echo '現在時刻は、'.date('Y年m月d日 H時i分s秒').'です。'."\n";

// Q4 条件分岐-1 if文
$device = 'windows';
if($device == 'windows' || $device == 'mac'){
    echo '使用OSは、'.$device.'です。'."\n";
}else{
    echo 'どちらでもありません。'."\n";
}

// Q5 条件分岐-2 三項演算子
$age =26;
echo $age<18 ? '未成年です。'."\n" : '成人です。'."\n";

// Q6 配列
$prefectures=['茨城県','群馬県','栃木県','千葉県','埼玉県','東京都','神奈川県'];
echo $prefectures[2].'と'.$prefectures[3].'は関東地方の都道府県です。'."\n";

// Q7 連想配列-1
$capital=[
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市'
];

foreach ($capital as $key => $value){
    echo $value."\n";
};

// Q8 連想配列-2
foreach ($capital as $key => $value){
    if($key == '埼玉県'){
        echo $key.'の県庁所在地は'.$value.'です。'."\n";
        break;
    }
};

// Q9 連想配列-3
$capital=[
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市',
    '山口県' => '山口市',
    '岩手県' => '盛岡市',
];

foreach ($capital as $key => $value){
    if($key == '山口県' || $key == '岩手県'){
        echo $key.'は関東地方ではありません'."\n";
    }else{
        echo $key.'の県庁所在地は'.$value.'です。'."\n";
    }
};


// Q10 関数-1
function hello($name){
    echo $name.'さん、こんにちは。'."\n";
};

hello('森山');
hello('小鳥遊');


// Q11 関数-2

function calcTaxInPrice($price){
    return $price*1.1;
};
$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price.'円の商品の税込価格は'.$taxInPrice.'円です。'."\n";

// Q12 関数とif文
function distinguishNum ($num){
    if($num%2 === 0){
        echo $num.'は偶数です。'."\n";
    }else{
        echo $num.'は奇数です。'."\n";
    }
}

distinguishNum(53);
distinguishNum(32);

// Q13 関数とswitch文
function evaluateGrade($score){
    switch ($score) {
    case 'A':
        echo '合格です。'."\n";
    break;
    case 'B':
        echo '合格です。'."\n";
    break;
    case 'C':
        echo '合格ですが追加課題があります。'."\n";
    break;
    case 'D':
        echo '不合格です。'."\n";
    break;
    default:
        echo '判定不明です。講師に問い合わせてください。'."\n";
    break;
    };
}

evaluateGrade('B');
evaluateGrade('G');

?>