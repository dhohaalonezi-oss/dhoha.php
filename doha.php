<?php
session_start();

/* ----------------- بيانات الدروس ----------------- */
$lessons = [
    1 => [
        "title"=>"Lesson 1: Introduction",
        "questions"=>[
            ["q"=>"What color is the sky?","options"=>["Blue","Green"],"answer"=>0],
            ["q"=>"How many days are in a week?","options"=>["5","7"],"answer"=>1]
        ]
    ],
    2 => [
        "title"=>"Lesson 2: Basics",
        "questions"=>[
            ["q"=>"What is 2 + 2?","options"=>["3","4"],"answer"=>1],
            ["q"=>"First letter of alphabet?","options"=>["A","B"],"answer"=>0]
        ]
    ],
    3 => [
        "title"=>"Lesson 3: Practical",
        "questions"=>[
            ["q"=>"Which is a fruit?","options"=>["Apple","Car"],"answer"=>0],
            ["q"=>"Which animal barks?","options"=>["Cat","Dog"],"answer"=>1]
        ]
    ]
];

/* ----------------- تسجيل الدخول ----------------- */
if(isset($_POST['login'])){
    if(!empty($_POST['username']) && !empty($_POST['password'])){
        $_SESSION['user'] = $_POST['username'];
    } else {
        $error = "الرجاء إدخال اسم المستخدم وكلمة المرور ❌";
    }
}

/* ----------------- تسجيل الخروج ----------------- */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>برنامج تعليمي تفاعلي</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Cairo;}
body{
    direction:rtl;
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.container{
    background:white;
    padding:30px;
    border-radius:20px;
    width:90%;
    max-width:600px;
}
h1,h2{margin-bottom:15px;text-align:center;}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    padding:10px;
    margin-top:10px;
    background:#667eea;
    color:white;
    border:none;
    cursor:pointer;
    width:100%;
}
.lesson{
    background:#f0f0f0;
    padding:10px;
    margin:10px 0;
    border-radius:10px;
}
a{text-decoration:none;color:black;}
.logout{
    background:red;
    display:block;
    text-align:center;
    padding:10px;
    color:white;
    margin-top:15px;
}
.question{
    margin-bottom:15px;
}
</style>
</head>
<body>

<div class="container">

<?php if(!isset($_SESSION['user'])): ?>

    <!-- صفحة تسجيل الدخول -->
    <h2>تسجيل الدخول</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم">
        <input type="password" name="password" placeholder="كلمة المرور">
        <button name="login">دخول</button>
    </form>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<?php else: ?>

    <?php
    /* ----------------- عرض درس ----------------- */
    if(isset($_GET['lesson'])){
        $id = $_GET['lesson'];
        $lesson = $lessons[$id];
        $score = 0;
    ?>

        <h2><?php echo $lesson['title']; ?></h2>

        <form method="POST">
        <?php foreach($lesson['questions'] as $index=>$q): ?>
            <div class="question">
                <p><strong><?php echo $q['q']; ?></strong></p>
                <?php foreach($q['options'] as $i=>$opt): ?>
                    <input type="radio" name="q<?php echo $index; ?>" value="<?php echo $i; ?>">
                    <?php echo $opt; ?><br>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <button name="submit">إنهاء الدرس</button>
        </form>

        <?php
        if(isset($_POST['submit'])){
            foreach($lesson['questions'] as $index=>$q){
                if(isset($_POST['q'.$index]) && $_POST['q'.$index] == $q['answer']){
                    $score++;
                }
            }
            echo "<h3>درجتك: $score / ".count($lesson['questions'])."</h3>";
        }
        ?>

        <br>
        <a href="index.php">⬅ الرجوع للدروس</a>

    <?php
    } else {
    ?>
        <!-- قائمة الدروس -->
        <h1>مرحبًا، <?php echo $_SESSION['user']; ?> 👋</h1>
        <h2>قائمة الدروس</h2>

        <?php foreach($lessons as $id=>$lesson): ?>
            <div class="lesson">
                <a href="?lesson=<?php echo $id; ?>">
                    <?php echo $lesson['title']; ?>
                </a>
            </div>
        <?php endforeach; ?>

        <a class="logout" href="?logout=true">تسجيل خروج</a>

    <?php } ?>

<?php endif; ?>

</div>
</body>
</html>
