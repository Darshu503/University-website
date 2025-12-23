<?php
//     error_reporting(E_ALL);
//     ini_set('display_errors', 1);
    

// $name = $_POST['name'];
// $visitor_email = $_POST['email'];
// $subject = $_POST['subject'];
// $message = $_POST['message'];

// $email_from = 'info@yourwebsite.com';

// $email_subject = 'New Form Submission';

// $email_body = "User Name: $name.\n".
//                "User Email: $visitor_email.\n".
//                "Subject: $subject.\n".
//                "User Message: $message.\n";

// $to = 'darshanroy68@gmail.com';

// $headers = "From: $email_from \r\n";

// $headers .= "Reply-To: $visitor_email \r\n";


// if (mail($to,$email_subject,$email_body,$headers)) {
//     ?>
//         <script>
//             alert('E-Mail sent');
//             </script>
//     <?php
// }else {
//     ?>
//         <script>
//             alert('E-Mail not sent');
//             </script>
//     <?php
// }

// header("Location: contact.php");

session_start();

if(isset($_POST['send'])){

  $name = $_POST['name'];
  $email = $_POST['email'];
  $sub = $_POST['sub'];
  $msg = $_POST['msg'];

    $conn = mysqli_connect('localhost', 'root', '', 'eduadda');
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    $insert = "INSERT INTO contact_mst(name, email, subject, msg) VALUES('$name','$email','$sub','$msg')";
    $res = mysqli_query($conn, $insert);
    
    if ($res) {
        echo '<script>alert("Send Successfully");</script>';
    } else {
        echo '<script>alert("Failed to Send: ' . mysqli_error($conn) . '");</script>';
    }

    header("Location: contact.php");

};

?>