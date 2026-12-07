<?php include 'includes/header.php'; ?>
<?php
include_once __DIR__.'/includes/db_connect.php';
$feedback_saved = false;
// Handle product name update
if (isset($_POST['edit_product_name_id'], $_POST['new_product_name'])) {
    $edit_id = intval($_POST['edit_product_name_id']);
    $new_product_name = trim($_POST['new_product_name']);
    $stmt = $conn->prepare('UPDATE feedback SET product_name = ? WHERE id = ?');
    $stmt->bind_param('si', $new_product_name, $edit_id);
    $stmt->execute();
    $stmt->close();
}
if (
    isset($_POST['feedback']) && trim($_POST['feedback']) !== ''
) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $product_name = isset($_POST['product_name']) ? trim($_POST['product_name']) : '';
    $feedback = trim($_POST['feedback']);
    $stmt = $conn->prepare('INSERT INTO feedback (name, email, product_name, feedback) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $name, $email, $product_name, $feedback);
    if ($stmt->execute()) {
        $feedback_saved = true;
    }
    $stmt->close();
}
?>
<div class="container" style="margin-top:2rem;max-width:600px;">
    <h1>Feedback</h1>
    <div style="display:flex;gap:1.5rem;justify-content:center;margin-bottom:2rem;">
        <button id="showFormBtn" class="btn" type="button">Give Feedback</button>
        <button id="showListBtn" class="btn btn-secondary" type="button">See Other Users' Feedback</button>
    </div>
    <div id="feedbackFormSection" style="display:none;">
        <?php if ($feedback_saved): ?>
            <div class="alert alert-success">Thank you for your feedback! We appreciate your input.</div>
        <?php else: ?>
        <p>We value your experience at ElectroMart. Please let us know your thoughts, suggestions, or any issues you faced. Your feedback helps us improve!</p>
        <form method="post" action="">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Your name">
            <label for="email">Email (optional):</label>
            <input type="email" id="email" name="email" placeholder="you@example.com">
            <label for="product_name">Product Name (optional):</label>
            <input type="text" id="product_name" name="product_name" placeholder="e.g. iPhone 14 Pro">
            <label for="feedback"><strong>Your Feedback:</strong></label>
            <textarea id="feedback" name="feedback" rows="5" required placeholder="Type your feedback here..." style="resize:vertical;"></textarea>
            <input type="submit" class="btn" value="Submit Feedback">
        </form>
        <?php endif; ?>
    </div>
    <div id="feedbackListSection" style="display:none;">
        <hr style="margin:2.5rem 0 1.5rem 0;">
        <h2 style="margin-bottom:1rem;">Recent Feedback from Our Users</h2>
        <?php
        $result = $conn->query("SELECT id, name, product_name, feedback, created_at FROM feedback WHERE feedback != '' ORDER BY created_at DESC LIMIT 10");
        if ($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()):
                $display_name = trim($row['name']) !== '' ? htmlspecialchars($row['name']) : 'Anonymous';
                $date = date('M d, Y H:i', strtotime($row['created_at']));
                $product = trim($row['product_name']) !== '' ? htmlspecialchars($row['product_name']) : '<em>Not specified</em>';
        ?>
            <div class="card" style="margin-bottom:1.2rem;padding:1.2rem 1.5rem;">
                <div style="font-weight:600;color:#6366f1;margin-bottom:0.3rem;">
                    <?php echo $display_name; ?>
                </div>
                <div style="color:#2563eb;font-size:1em;margin-bottom:0.3rem;">
                    Product: <?php echo $product; ?>
                </div>
                <div style="color:#ffffff;font-size:1.08em;">
                    <?php echo nl2br(htmlspecialchars($row['feedback'])); ?>
                </div>
            </div>
        <?php
            endwhile;
        else:
        ?>
            <div style="color:#888;">No feedback has been submitted yet. Be the first to share your thoughts!</div>
        <?php endif; ?>
    </div>
</div>
<script>
    const showFormBtn = document.getElementById('showFormBtn');
    const showListBtn = document.getElementById('showListBtn');
    const formSection = document.getElementById('feedbackFormSection');
    const listSection = document.getElementById('feedbackListSection');
    // Show form by default if feedback was just submitted
    <?php if ($feedback_saved): ?>
        formSection.style.display = 'block';
    <?php endif; ?>
    showFormBtn.onclick = function() {
        formSection.style.display = 'block';
        listSection.style.display = 'none';
    };
    showListBtn.onclick = function() {
        formSection.style.display = 'none';
        listSection.style.display = 'block';
    };
</script>
<?php include 'includes/footer.php'; ?> 