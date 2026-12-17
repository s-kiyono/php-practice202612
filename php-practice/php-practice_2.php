<?php
// Q1 tic-tac問題
for ($num=1;$num<=100 ;$num++) {
    if($num%4 === 0 && $num%5 === 0){
        echo 'tic-tac'."\n";
    }elseif($num%4 === 0){
        echo 'tic'."\n";
    }elseif($num%5 === 0){
        echo 'tac'."\n";
    }else{
        echo $num."\n";
    }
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

echo $personalInfos[1]['name'].'の電話番号は'.$personalInfos[1]['tel'].'です。'."\n";

foreach ($personalInfos as $key => $value){
    echo $key+1,'番目の'.$value['name'].'さんのメールアドレスは'.$value['mail'].'で、電話番号は'.$value['tel'].'です。'."\n";
}
// Q3 オブジェクト-1
$ageList = [25, 30, 18];

foreach ($personalInfos as $key => &$value){
    $value['age'] = $ageList[$key];
};
unset($value);
var_dump($personalInfos);

// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id,$name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($content)
    {
        echo $this->studentName.'は'.$content.'の授業に参加しました。学籍番号'.$this->studentId,PHP_EOL;
    }
};

$Student120 = new Student(120,'山田');
echo '学籍番号'.$Student120->studentId.'番の生徒は'.$Student120->studentName.'です。',PHP_EOL;

$yamada = new student(120, '山田');
$yamada->attend('PHP');

// Q5 定義済みクラス
$today = new DateTime();
echo $today->modify('-1 month')->format('Y-m-d'),PHP_EOL;

$date2 = new DateTime('1992-4-25');
echo 'あの日から'.$today->diff($date2)->days.'日経過しました。';
?>