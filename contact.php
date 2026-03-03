<?php
$page_title = 'Contact Us | PTFE Industrial Solutions';
$page_description = 'Get in touch for quotes, technical support or inquiries.';
$form_success = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email)) $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (empty($phone)) $errors[] = 'Phone is required.';
    if (empty($message)) $errors[] = 'Message is required.';

    if (empty($errors)) {
        require_once __DIR__ . '/config/database.php';
        $stmt = $conn->prepare('INSERT INTO contact_inquiries (name, email, phone, message) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $phone, $message);
        if ($stmt->execute()) {
            $form_success = true;
        } else {
            $form_error = 'Sorry, we could not save your message. Please try again or email us directly.';
        }
        $stmt->close();
        $conn->close();
    } else {
        $form_error = implode(' ', $errors);
    }
}
include 'includes/header.php';
?>

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="page-banner-content">
        <h1>Contact Us</h1>
        <p>We would like to hear from you</p>
    </div>
</section>

<section class="section contact-page">
    <div class="container">
        <?php if ($form_success): ?>
        <div class="alert alert-success">
            Thank you for your message. We will get back to you shortly.
        </div>
        <?php endif; ?>
        <?php if ($form_error): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($form_error); ?>
        </div>
        <?php endif; ?>

        <div class="contact-layout">
            <div class="contact-info-block">
                <h2>Contact Information</h2>
                <ul class="contact-details">
                    <li><strong>Address:</strong> Industrial Park, Zone A</li>
                    <li><strong>Phone:</strong> <a href="tel:+1234567890">+1 (234) 567-890</a></li>
                    <li><strong>Email:</strong> <a href="mailto:info@company.com">info@company.com</a></li>
                </ul>
                <div class="map-embed">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.184133373047!2d-73.987844684286!3d40.748440979326!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b30eac9f%3A0xaca05ca48ab5ac2c!2s350%205th%20Ave%2C%20New%20York%2C%20NY%2010118%2C%20USA!5e0!3m2!1sen!2sin!4v1234567890" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" title="Office location"></iframe>
                </div>
            </div>
            <div class="contact-form-block">
                <h2>Send a Message</h2>
                <form id="contact-form" class="contact-form" method="post" action="contact.php">
                    <div class="form-group">
                        <label for="name">Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
