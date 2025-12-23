<!-- <?php

// session_start();

// if(isset($_POST['send'])){

//   $name = $_POST['name'];
//   $email = $_POST['email'];
//   $sub = $_POST['sub'];
//   $msg = $_POST['msg'];

//     $conn = mysqli_connect('localhost', 'root', '', 'eduadda');
//     if (!$conn) {
//         die("Connection failed: " . mysqli_connect_error());
//     }
    
//     $insert = "INSERT INTO contact_mst(name, email, subject, msg) VALUES('$name','$email','$sub','$msg')";
//     $res = mysqli_query($conn, $insert);
    
//     if ($res) {
//         echo '<script>alert("Send Successfully");</script>';
//     } else {
//         echo '<script>alert("Failed to Send: ' . mysqli_error($conn) . '");</script>';
//     }

// };

// if (isset($_POST['send'])) {
//     $name = $_POST['name'];
//     $visitor_email = $_POST['email'];
//     $subject = $_POST['sub'];
//     $message = $_POST['msg'];

//     $email_from = 'info@yourwebsite.com';
//     $email_subject = 'New Form Submission';

//     $email_body = "User Name: $name\n" .
//                   "User Email: $visitor_email\n" .
//                   "Subject: $subject\n" .
//                   "User Message: $message";

//     $to = 'darshanroy68@gmail.com';
    
//     $headers = "From: $email_from\r\n";
//     $headers .= "Reply-To: $visitor_email\r\n";

//     if (mail($to, $email_subject, $email_body, $headers)) {
//         echo '<script>alert("Email sent successfully");</script>';
//     } else {
//         echo '<script>alert("Email not sent");</script>';
//     }
    
//     // Redirect the user back to the contact page or another page as needed
//     header("Location: contact.php");
// }


?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Website Design - EduAdda</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@200;300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <section class="sub-header">
        <nav>
            <a href="index.html"><img src="EduAdda_img/logo.png" alt=""></a>
                <div class="nav-links" id="navLinks">
                    <i class="fa fa-times" onclick="hideMenu()"></i>
                    <ul>
                        <li><a href="index.html">HOME</a></li>
                        <li><a href="about.html">ABOUT</a></li>
                        <li><a href="course.html">COURSE</a></li>
                        <li><a href="blog.html">BLOG</a></li>
                        <li><a href="contact.html">CONTACT</a></li>
                    </ul>
                </div>
                <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
    <h1>Contact Us</h1>
    </section>
    

    <!-----------------contact us---------------------->

    <section class="location">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7381.955882102323!2d73.20789710000003!3d22.316674000000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395fcf69c23e8d25%3A0x81ececcd84123fbf!2sNirvana%20Residency!5e0!3m2!1sen!2sin!4v1655542872339!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

    <section class="contact-us">

        <div class="row">
            <div class="contact-cal">
                <div>
                    <i class="fa fa-home"></i>
                    <span>
                        <h5>XYZ Road, ABC buuilding</h5>
                        <p>Vadodara, Gujarat, India</p>
                    </span>
                </div>
                <div>
                    <i class="fa fa-phone"></i>
                    <span>
                        <h5>+91 9876543210</h5>
                        <p>Monday to Saturday, 10AM to 5PM</p>
                    </span>
                </div>
                <div>
                    <i class="fa fa-envelope-o"></i>
                    <span>
                        <h5>info@darshan.com</h5>
                        <p>Email us to Your Query</p>
                    </span>
                </div>
            </div>
            <div class="contact-cal">

                <form action="form-handler.php" method="post">
                    <input type="text" name="name" placeholder="Enter Your Name" required>
                    <input type="email" name="email" placeholder="Enter Your Email Address" required>
                    <input type="text" name="sub" placeholder="Enter Your Subject" required>
                    <textarea rows="8" name="msg" placeholder="Message" required></textarea>
                    <button type="submit" class="hero-btn red-btn" name="send" >Send Massage</button>
                </form>
            </div>
        </div>
    </section>

    <!-----------------------Footer-------------------------->

    <section class="footer">
        <h4>About Us</h4>
        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Atque, nesciunt? Temporibus at commodi vel blanditiis <br> rem ratione saepe nulla adipisci voluptas optio odit.</p>

        <div class="icons">
            <i class="fa fa-facebook"></i>
            <i class="fa fa-twitter"></i>
            <i class="fa fa-instagram"></i>
            <i class="fa fa-linkedin"></i>
        </div>
        <p>Made with <i class="fa fa-heart-o"></i> By Darshan </p>
    </section>
    <!-------------JavaScript for Toggle Menu----------------->
    <script>
        var navLinks = document.getElementById("navLinks");

        function showMenu(){
            navLinks.style.right = "0";
        }
        function hideMenu(){
            navLinks.style.right = "-200px";
        }
    </script>
</body>
</html>