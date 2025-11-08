<?php
require_once 'includes/header.php';
require_once 'includes/db.php';

$template = $_GET['template'] ?? 'dlp';
$api_id = isset($_GET['api_id']) ? intval($_GET['api_id']) : 0;

$page_title = ($template === 'matatag') ? 'DepEd MATATAG Lesson Plan' : 'Detailed Lesson Plan (DLP)';
?>

<style>
    .form-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border-radius: 8px 8px 0 0;
    }
    .form-header h2 {
        margin: 0;
        font-size: 1.8rem;
    }
    .form-header p {
        margin: 0;
        color: #6c757d;
    }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .form-group.full-width {
        grid-column: 1 / -1;
    }
    .label-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .autogen-btn {
        background: none;
        border: none;
        color: #007bff;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: bold;
    }
    .autogen-btn:hover {
        text-decoration: underline;
    }
    .spinner {
        display: none;
        margin-left: 8px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #3498db;
        border-radius: 50%;
        width: 16px;
        height: 16px;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2><?php echo $page_title; ?></h2>
        <p>Fill in the details below to generate your lesson plan.</p>
    </div>

    <form action="generate_action.php" method="POST" style="padding: 1.5rem;">
        <input type="hidden" name="template" value="<?php echo htmlspecialchars($template); ?>">
        <input type="hidden" name="api_id" value="<?php echo $api_id; ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="topic">Topic</label>
                <input type="text" id="topic" name="topic" placeholder="e.g., The Solar System" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" placeholder="e.g., Science" required>
            </div>
            <div class="form-group full-width">
                <label for="grade_level">Grade Level</label>
                <input type="text" id="grade_level" name="grade_level" placeholder="e.g., Grade 5" required>
            </div>

            <?php if ($template === 'dlp'): ?>
                <div class="form-group full-width">
                    <div class="label-container">
                        <label for="objectives">Learning Objectives</label>
                        <button type="button" id="autogen-objectives" class="autogen-btn">
                            Auto-Generate
                            <div class="spinner" id="objectives-spinner"></div>
                        </button>
                    </div>
                    <textarea id="objectives" name="objectives" rows="5" placeholder="Enter at least 3 objectives, or auto-generate them from the topic."></textarea>
                </div>
                <div class="form-group full-width">
                    <label for="subject_matter">Subject Matter</label>
                    <textarea id="subject_matter" name="subject_matter" rows="4" placeholder="e.g., The planets, moons, and other celestial bodies in our solar system."></textarea>
                </div>
            <?php elseif ($template === 'matatag'): ?>
                <div class="form-group full-width">
                     <div class="label-container">
                        <label for="learning_outcomes">Learning Outcomes</label>
                         <button type="button" id="autogen-outcomes" class="autogen-btn">
                            Auto-Generate
                            <div class="spinner" id="outcomes-spinner"></div>
                        </button>
                    </div>
                    <textarea id="learning_outcomes" name="learning_outcomes" rows="5" placeholder="Describe the expected learning outcomes, or auto-generate them."></textarea>
                </div>
                <div class="form-group full-width">
                    <label for="key_concepts">Key Concepts</label>
                    <textarea id="key_concepts" name="key_concepts" rows="3" placeholder="List the key concepts to be covered."></textarea>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group" style="text-align: right; margin-top: 2rem;">
            <button type="submit" class="button-primary">Generate Lesson Plan</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const template = '<?php echo $template; ?>';
    const api_id = <?php echo $api_id; ?>;

    let autogenBtn, targetTextarea, spinner, type;

    if (template === 'dlp') {
        autogenBtn = document.getElementById('autogen-objectives');
        targetTextarea = document.getElementById('objectives');
        spinner = document.getElementById('objectives-spinner');
        type = 'objectives';
    } else if (template === 'matatag') {
        autogenBtn = document.getElementById('autogen-outcomes');
        targetTextarea = document.getElementById('learning_outcomes');
        spinner = document.getElementById('outcomes-spinner');
        type = 'outcomes';
    }

    if (autogenBtn) {
        autogenBtn.addEventListener('click', async function() {
            const topic = document.getElementById('topic').value;
            const grade_level = document.getElementById('grade_level').value;
            const subject = document.getElementById('subject').value;

            if (!topic) {
                alert('Please enter a Topic first.');
                return;
            }

            spinner.style.display = 'inline-block';
            autogenBtn.disabled = true;

            try {
                const response = await fetch('autogenerate_objectives.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        topic,
                        grade_level,
                        subject,
                        api_id,
                        type
                    })
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || `HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                targetTextarea.value = data.text.trim();

            } catch (error) {
                console.error('Error:', error);
                alert('Failed to generate content: ' + error.message);
            } finally {
                spinner.style.display = 'none';
                autogenBtn.disabled = false;
            }
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
