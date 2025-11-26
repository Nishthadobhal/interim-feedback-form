<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

$host="localhost:3307";
$user="root";
$password="";
$dbname="infosectrain";

$conn=mysqli_connect($host,$user,$password,$dbname);

if(!$conn){
    die("connection failed" .mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name=$_POST['name'];
$email=$_POST['email'];
$course_name=$_POST['course_name'];
$trainer_name=$_POST['trainer_name'];
$date=$_POST['date'];
$comments=$_POST['comments'];
$agreed=isset($_POST['agree'])?'yes':'no';

$point1 = $_POST['knowledge'] ?? 0;
$point2 = $_POST['logical'] ?? 0;
$point3 = $_POST['concepts'] ?? 0;
$point4 = $_POST['participants'] ?? 0;

$sql="insert into `interimfeedback` (name,email,course_name,trainer,course_date,feedback_msg,
agree,knowledge,logical,concepts,participants) values('$name','$email','$course_name','$trainer_name','$date','$comments','$agreed','$point1','$point2','$point3','$point4')";


  if (mysqli_query($conn, $sql)) {
        // echo "Feedback successfully added!";
  $mail = new PHPMailer(true);
   try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'dobhaal070105@gmail.com'; // Your Gmail
            $mail->Password   = 'pxryqigegvunzroj '; // App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('dobhaal070105@gmail.com', 'InfosecTrain');
            $mail->addAddress($email); // User's email

            $mail->isHTML(true);
            $mail->Subject = 'Feedback Submitted Successfully';
            $mail->Body    = "Hi <b>$name</b>,<br><br>Your feedback has been received.<br><br>Thanks for your time!";

            $mail->send();

            // Show alert and redirect back
    //         echo "<script>
    //             alert('Your feedback is submitted successfully and confirmation email sent.');
    //             window.location.href = 'index.html';
    //         </script>";
    //     } catch (Exception $e) {
    //         echo "Email could not be sent. Error: {$mail->ErrorInfo}";
    //     }
    // } else {
    //     echo "Error: " . mysqli_error($conn);
    // }
    
  echo json_encode(["status" => "success", "message" => "Feedback submitted and confirmation email sent."]);
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Email error: {$mail->ErrorInfo}"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "DB Error: " . mysqli_error($conn)]);
    }
mysqli_close($conn);


}
?>