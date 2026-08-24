<?php

// include 'db_connect.php';

// $name = $_POST['name'];
// $company = $_POST['company'];
// $rating = $_POST['rating'];
// $feedback = $_POST['feedback'];

// $sql = "INSERT INTO feedback(name, company, rating, feedback)
// VALUES('$name','$company','$rating','$feedback')";

// if($conn->query($sql) === TRUE){
//     echo "<script>
//     alert('Feedback Submitted Successfully');
//     window.location='feedback.html';
//     </script>";
// }
// else{
//     echo "Error";
// }


error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only allow POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: feedback.html');
    exit;
}

// Database connection
require __DIR__ . '/db_connect.php';

// PHPMailer
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// =========================
// GET FORM DATA
// =========================

$name     = trim($_POST['name'] ?? '');
$company  = trim($_POST['company'] ?? '');
$rating   = trim($_POST['rating'] ?? '');
$feedback = trim($_POST['feedback'] ?? '');


// =========================
// VALIDATION
// =========================

if ($name === '' || $company === '' || $rating === '' || $feedback === '') {
    header('Location: feedback.html?status=invalid');
    exit;
}


// =========================
// INSERT INTO DATABASE
// =========================

try {

    $statement = $conn->prepare(
        'INSERT INTO feedback (name, company, rating, feedback)
         VALUES (?, ?, ?, ?)'
    );

    $statement->bind_param(
        'ssss',
        $name,
        $company,
        $rating,
        $feedback
    );

    $statement->execute();
    $statement->close();


    // =========================
    // SEND EMAIL
    // =========================

    $mail = new PHPMailer(true);

    try {

        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'mail.masterera.in';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@masterera.in';
        $mail->Password   = '!nf0#@dmin0607';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;


        // Sender
        $mail->setFrom(
            'info@masterera.in',
            'Master Era Website'
        );


        // Receiver
        $mail->addAddress('info@masterera.in');


        // Email content
        $mail->isHTML(true);

        $mail->Subject = 'New Feedback Submitted - Master Era';

        $mail->Body = "
            <h2>New Feedback Submission</h2>

            <p><strong>Name:</strong> {$name}</p>

            <p><strong>Company:</strong> {$company}</p>

            <p><strong>Rating:</strong> {$rating}</p>

            <p><strong>Feedback:</strong><br>
            {$feedback}</p>
        ";


        // Send email
        $mail->send();


        // Success
        echo "<script>
            alert('Feedback Submitted Successfully');
            window.location='feedback.html';
        </script>";

        exit;


    } catch (Exception $e) {

        error_log('Feedback PHPMailer Error: ' . $mail->ErrorInfo);

        echo "<script>
            alert('Feedback saved, but email could not be sent.');
            window.location='feedback.html';
        </script>";

        exit;
    }


} catch (mysqli_sql_exception $exception) {

    error_log(
        'Feedback insert failed: ' . $exception->getMessage()
    );

    echo "<script>
        alert('Unable to submit feedback. Please try again.');
        window.location='feedback.html';
    </script>";

    exit;
}

?>