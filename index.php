<?php
session_start();

// ==================== Sample Question Array ====================
$questions = [
    [
        "question" => "What is the capital of Bangladesh?",
        "options" => [
            "A" => "Dhaka",
            "B" => "Chittagong",
            "C" => "Khulna",
            "D" => "Sylhet"
        ],
        "answer" => "A"
    ],
    [
        "question" => "What is 2 + 2?",
        "options" => [
            "A" => "3",
            "B" => "4",
            "C" => "5",
            "D" => "6"
        ],
        "answer" => "B"
    ],
     [
        "question" => "European  koto sale potisthito hoyechilo ",
        "options" => [
            "A" => "2008",
            "B" => "2009",
            "C" => "2010",
            "D" => "2011"
        ],
        "answer" => "B"
    ]
];

// ==================== Initialize User Answer Array ====================
if (!isset($_SESSION['user_answers'])) {
    $_SESSION['user_answers'] = [];
}

// ==================== Current Question Index ====================
if (!isset($_SESSION['current_question'])) {
    $_SESSION['current_question'] = 0;
}

$current = $_SESSION['current_question'];

// ==================== Handle User Selection ====================
if (isset($_POST['option'])) {
    $selectedOption = $_POST['option'];
    
    // Save selected option in user_answers array
    $_SESSION['user_answers'][$current] = $selectedOption;

    // Move to next question
    $_SESSION['current_question']++;

    // Reload page for next question or show results
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ==================== Check if Quiz Finished ====================
$quiz_finished = $_SESSION['current_question'] >= count($questions);
print_r ($quiz_finished);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PHP Quiz</title>
<style>
    body {
        font-family: Arial, sans-serif;
        width: 500px;
        margin: 50px auto;
    }
    .question-box {
        background: #f2f2f2;
        padding: 20px;
        border-radius: 8px;
    }
    .options button {
        display: block;
        width: 100%;
        margin: 8px 0;
        padding: 10px;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        border: 1px solid #ccc;
        background: #fff;
        transition: 0.2s;
    }
    .options button:hover {
        background: #d9f2d9;
    }
    h2 {
        text-align: center;
    }
    .result-box {
        background: #f0f0f0;
        padding: 20px;
        border-radius: 8px;
    }
</style>
</head>
<body>

<h2>Simple PHP Quiz</h2>

<?php if ($quiz_finished): ?>
    <div class="result-box">
        <h3>Quiz Finished!</h3>
        <p>Your Answers:</p>
        <ul>
            <?php foreach ($_SESSION['user_answers'] as $qIndex => $answer): ?>
                <li>
                    Q<?= $qIndex + 1 ?>: Selected Option: <?= $answer ?> | 
                    Correct Answer: <?= $questions[$qIndex]['answer'] ?>
                    <?php if ($answer == $questions[$qIndex]['answer']) echo " ✅"; else echo " ❌"; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="post" action="">
            <button type="submit" name="reset">Restart Quiz</button>
        </form>
    </div>
<?php else: ?>
    <div class="question-box">
        <p><strong>Q<?= $current + 1 ?>. <?= $questions[$current]['question'] ?></strong></p>
        <div class="options">
            <form method="POST">
                <?php foreach ($questions[$current]['options'] as $key => $value): ?>
                    <?php echo $key , $value?>
                    <button type="submit" name="option" value="<?= $key ?>"><?= $key ?>. <?= $value ?></button>
                <?php endforeach; ?>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php
// Reset quiz
if (isset($_POST['reset'])) {
    $_SESSION['user_answers'] = [];
    $_SESSION['current_question'] = 0;
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

</body>
</html>
