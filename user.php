<?php
echo "<h1>ユーザー管理プログラム</h1><br>";

class User
{
    public string $name;
    public int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce()
    {
        echo "こんにちは、私は{$this->name}です。{$this->age}歳です。<br>";
    }
    public function isAdult()
    {
        return $this->age >= 18;
    }
}
$user1 = new User("田中太郎", 25);
$user2 = new User("佐藤花子", 17);
$user3 = new User("鈴木一郎", 30);

echo "<h2>自己紹介</h2><br>";

echo $user1->introduce();
echo $user2->introduce();
echo $user3->introduce();
$users = [$user1, $user2, $user3];

echo "<h2>成人判定</h2><br>";
foreach ($users as $user) {
    if ($user->age >= 18) {
        echo "{$user->name}は成人です。<br>";
    } else {
        echo "{$user->name}は未成年です。<br>";
    }
}
?>