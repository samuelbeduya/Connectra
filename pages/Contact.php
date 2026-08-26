<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../design/Contact.css">
    <title>Contact Us - Connectra</title>
</head>
<body>
    <header class="header d-flex justify-content-between align-items-center px-3 px-md-4">
        <div class="Company-logo d-flex align-items-center">
            <img src="../images/logo-hamnida.png" alt="Connectra Logo" class="logo2 me-2">
            <h2 class="Company-name mb-0">Connectra</h2>
        </div>

        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <nav class="collapse d-lg-block" id="navbarNav">
            <ul class="list d-flex gap-3 gap-md-4 mb-0">
                <li><a href="Home.html">Home</a></li>
                <li><a href="Services.html">Services</a></li>
                <li><a href="About.html">About</a></li>
                <li><a href="Contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="container-fluid px-3 px-md-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-sm-12">
                <section id="reservation" class="my-4 my-md-5 p-3 p-md-4">
                    <h2 class="text-center mb-4">Reserve a Service</h2>

                    <?php
                    if (isset($_GET['reservation'])) {
                        if ($_GET['reservation'] === 'success' && isset($_SESSION['reservation_data'])) {
                            $data = $_SESSION['reservation_data'];
                            $reservation_id = isset($_SESSION['reservation_id']) ? $_SESSION['reservation_id'] : 'N/A';
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                            echo '<strong>✓ Reservation Successful!</strong><br>';
                            echo 'Thank you, <strong>' . htmlspecialchars($data['name']) . '</strong>!<br>';
                            echo 'Your reservation for <strong>' . htmlspecialchars($data['service']) . '</strong> on <strong>' . htmlspecialchars($data['date']) . '</strong> has been received.<br>';
                            echo '<small>Reference ID: #' . $reservation_id . '</small>';
                            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            echo '</div>';
                            unset($_SESSION['reservation_data']);
                            unset($_SESSION['reservation_id']);
                        } elseif ($_GET['reservation'] === 'error' && isset($_SESSION['reservation_errors'])) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                            echo '<strong>⚠️ Please fix the following errors:</strong><br>';
                            echo '<ul class="mb-0 mt-2">';
                            foreach ($_SESSION['reservation_errors'] as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul>';
                            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            echo '</div>';
                            unset($_SESSION['reservation_errors']);
                        }
                    }
                    ?>

                    <form method="POST" action="../php/process_reservation.php">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control custom-input" required
                                   value="<?php echo isset($_SESSION['reservation_data']['name']) ? htmlspecialchars($_SESSION['reservation_data']['name']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control custom-input" required
                                   value="<?php echo isset($_SESSION['reservation_data']['email']) ? htmlspecialchars($_SESSION['reservation_data']['email']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Service</label>
                            <select name="service" class="form-select custom-select">
                                <option value="Video Editing" <?php echo (isset($_SESSION['reservation_data']['service']) && $_SESSION['reservation_data']['service'] == 'Video Editing') ? 'selected' : ''; ?>>Video Editing</option>
                                <option value="Photo Editing" <?php echo (isset($_SESSION['reservation_data']['service']) && $_SESSION['reservation_data']['service'] == 'Photo Editing') ? 'selected' : ''; ?>>Photo Editing</option>
                                <option value="Event Coverage Editing" <?php echo (isset($_SESSION['reservation_data']['service']) && $_SESSION['reservation_data']['service'] == 'Event Coverage Editing') ? 'selected' : ''; ?>>Event Coverage Editing</option>
                                <option value="Graphic Design" <?php echo (isset($_SESSION['reservation_data']['service']) && $_SESSION['reservation_data']['service'] == 'Graphic Design') ? 'selected' : ''; ?>>Graphic Design</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Reservation Date</label>
                            <input type="date" name="date" class="form-control custom-input" required
                                   value="<?php echo isset($_SESSION['reservation_data']['date']) ? htmlspecialchars($_SESSION['reservation_data']['date']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Details</label>
                            <textarea name="details" rows="4" class="form-control custom-input" placeholder="Write details about your project..."><?php echo isset($_SESSION['reservation_data']['details']) ? htmlspecialchars($_SESSION['reservation_data']['details']) : ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn custom-btn w-100">Reserve Now</button>
                    </form>
                </section>

                <section id="Contact-Information" class="my-4 my-md-5 p-3 p-md-4">
                    <h2 class="text-center">Send Us Feedback</h2>
                    <p class="text-center">We'd love to hear your thoughts! Share your feedback with us.</p>

                    <?php
                    if (isset($_GET['feedback'])) {
                        if ($_GET['feedback'] === 'success' && isset($_SESSION['feedback_data'])) {
                            $data = $_SESSION['feedback_data'];
                            $feedback_id = isset($_SESSION['feedback_id']) ? $_SESSION['feedback_id'] : 'N/A';
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                            echo '<strong>✓ Thank You, ' . htmlspecialchars($data['name']) . '!</strong><br>';
                            echo 'Your feedback has been received. We appreciate your input!<br>';
                            echo '<small>Reference ID: #' . $feedback_id . '</small>';
                            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            echo '</div>';
                            unset($_SESSION['feedback_data']);
                            unset($_SESSION['feedback_id']);
                        } elseif ($_GET['feedback'] === 'error' && isset($_SESSION['feedback_errors'])) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                            echo '<strong>⚠️ Please fix the following errors:</strong><br>';
                            echo '<ul class="mb-0 mt-2">';
                            foreach ($_SESSION['feedback_errors'] as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul>';
                            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            echo '</div>';
                            unset($_SESSION['feedback_errors']);
                        }
                    }
                    ?>

                    <ul class="list-group list-group-flush bg-transparent mb-4">
                        <li class="list-group-item bg-transparent text-white border-secondary">
                            <strong>Email:</strong> Connectra@gmail.com
                        </li>
                        <li class="list-group-item bg-transparent text-white border-secondary">
                            <strong>Phone:</strong> +63 09484982617
                        </li>
                    </ul>

                    <div class="feedback-box mt-4">
                        <form method="POST" action="../php/process_feedback.php">
                            <div class="mb-3">
                                <label for="feedback-name" class="form-label">Your Name</label>
                                <input type="text" id="feedback-name" name="feedback_name" class="form-control custom-input" 
                                       placeholder="Enter your name"
                                       value="<?php echo isset($_SESSION['feedback_data']['name']) ? htmlspecialchars($_SESSION['feedback_data']['name']) : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label for="feedback-email" class="form-label">Your Email</label>
                                <input type="email" id="feedback-email" name="feedback_email" class="form-control custom-input" 
                                       placeholder="Enter your email"
                                       value="<?php echo isset($_SESSION['feedback_data']['email']) ? htmlspecialchars($_SESSION['feedback_data']['email']) : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label for="feedback-message" class="form-label">Your Feedback</label>
                                <textarea id="feedback-message" name="feedback_message" class="form-control custom-textarea" 
                                          rows="5" placeholder="Write your feedback here..."><?php echo isset($_SESSION['feedback_data']['message']) ? htmlspecialchars($_SESSION['feedback_data']['message']) : ''; ?></textarea>
                            </div>

                            <button type="submit" class="btn Submit-Button mt-3 w-100 w-md-auto">Send Feedback</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="text-center py-3">
        <p class="mb-0">&copy; 2026 Connectra. all rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/Contact.js"></script>
</body>
</html>