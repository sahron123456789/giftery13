<?php
$page_title = 'Contact Us';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to access the contact page';
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO contacts (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')");
    $_SESSION['success'] = 'Message sent successfully! We will get back to you soon.';
    redirect('contact.php');
}

require_once 'includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title">Contact Us</h2>
    <div class="row g-4">
        <div class="col-md-5">
            <div class="contact-info-item">
                <i class="bi bi-geo-alt-fill"></i>
                <div><h6 class="mb-0">Address</h6><p class="mb-0 text-muted">123 Gift Street, Andheri West, Mumbai - 400053</p></div>
            </div>
            <div class="contact-info-item">
                <i class="bi bi-envelope-fill"></i>
                <div><h6 class="mb-0">Email</h6><p class="mb-0 text-muted">info@giftery.com</p></div>
            </div>
            <div class="contact-info-item">
                <i class="bi bi-telephone-fill"></i>
                <div><h6 class="mb-0">Phone</h6><p class="mb-0 text-muted">+91 98765 43210</p></div>
            </div>
            <div class="contact-info-item">
                <i class="bi bi-clock-fill"></i>
                <div><h6 class="mb-0">Working Hours</h6><p class="mb-0 text-muted">Mon-Sat: 9:00 AM - 8:00 PM</p></div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card p-4">
                <h4>Send us a Message</h4>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Your Name" required></div>
                        <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Your Email" required></div>
                        <div class="col-12"><input type="text" name="subject" class="form-control" placeholder="Subject"></div>
                        <div class="col-12"><textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary">Send Message</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
