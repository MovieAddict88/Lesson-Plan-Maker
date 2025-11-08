<?php
require_once 'includes/header.php';
require_once 'includes/db.php';

$template = $_GET['template'] ?? 'dlp';
$api_id = isset($_GET['api_id']) ? intval($_GET['api_id']) : 0;

$page_title = ($template === 'matatag') ? 'DepEd MATATAG Lesson Plan' : 'Detailed Lesson Plan (DLP)';
?>

<div class="form-container">
    <h2><?php echo $page_title; ?></h2>
    <p>Fill in the details below to generate your lesson plan.</p>

    <form action="generate_action.php" method="POST">
        <input type="hidden" name="template" value="<?php echo htmlspecialchars($template); ?>">
        <input type="hidden" name="api_id" value="<?php echo $api_id; ?>">

        <div class="form-group">
            <label for="topic">Topic</label>
            <input type="text" id="topic" name="topic" placeholder="e.g., The Solar System" required>
        </div>

        <div class="form-group">
            <label for="grade_level">Grade Level</label>
            <input type="text" id="grade_level" name="grade_level" placeholder="e.g., Grade 5" required>
        </div>

        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="e.g., Science" required>
        </div>

        <?php if ($template === 'dlp'): ?>
            <div class="form-group">
                <label for="objectives">Learning Objectives</label>
                <textarea id="objectives" name="objectives" rows="4" placeholder="Enter at least 3 objectives, separated by a new line."></textarea>
            </div>
            <div class="form-group">
                <label for="subject_matter">Subject Matter</label>
                <textarea id="subject_matter" name="subject_matter" rows="4" placeholder="e.g., The planets, moons, and other celestial bodies in our solar system."></textarea>
            </div>
        <?php elseif ($template === 'matatag'): ?>
            <div class="form-group">
                <label for="learning_outcomes">Learning Outcomes</label>
                <textarea id="learning_outcomes" name="learning_outcomes" rows="4" placeholder="Describe the expected learning outcomes."></textarea>
            </div>
            <div class="form-group">
                <label for="key_concepts">Key Concepts</label>
                <textarea id="key_concepts" name="key_concepts" rows="3" placeholder="List the key concepts to be covered."></textarea>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <button type="submit">Generate Lesson Plan</button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
