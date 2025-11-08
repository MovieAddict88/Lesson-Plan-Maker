<?php
// index.php
require_once 'includes/header.php';
require_once 'includes/db.php';

// --- Fetch API Keys ---
$api_keys = [];
$result = $conn->query("SELECT id, name FROM api_keys ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $api_keys[] = $row;
    }
}
$conn->close();
?>

<style>
    .hero { text-align: center; margin-bottom: 3rem; }
    .hero h1 { font-size: 2.5rem; margin-bottom: 0.5rem; }
    .hero p { font-size: 1.2rem; color: #6c757d; }

    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
    }

    .grid-item {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding: 1.5rem;
        text-align: center;
        transition: transform 0.2s;
        cursor: pointer;
    }

    .grid-item:hover {
        transform: translateY(-5px);
    }

    .grid-item h3 { margin-top: 0; }

    .dropdown {
        margin-top: 1rem;
        display: none; /* Hidden by default */
    }

    .dropdown select {
        width: 100%;
        padding: 0.5rem;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
</style>

<div class="hero">
    <h1>FREE AI LESSON PLAN MAKER</h1>
    <p>Select a lesson plan format to get started.</p>
</div>

<div class="grid-container">
    <div class="grid-item" onclick="toggleDropdown('dlp')">
        <h3>Detailed Lesson Plan (DLP)</h3>
        <p>A comprehensive, in-depth lesson plan format, often used for teaching demonstrations.</p>
        <div id="dlp-dropdown" class="dropdown" onclick="event.stopPropagation();">
            <select onchange="if(this.value) window.location.href=this.value;">
                <option value="">Select AI Provider...</option>
                <?php foreach ($api_keys as $key): ?>
                    <option value="/generate.php?template=dlp&api_id=<?php echo $key['id']; ?>">
                        <?php echo htmlspecialchars($key['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="grid-item" onclick="toggleDropdown('matatag')">
        <h3>DepEd MATATAG Format</h3>
        <p>The latest lesson plan format based on the MATATAG curriculum from the Department of Education.</p>
        <div id="matatag-dropdown" class="dropdown" onclick="event.stopPropagation();">
            <select onchange="if(this.value) window.location.href=this.value;">
                <option value="">Select AI Provider...</option>
                 <?php foreach ($api_keys as $key): ?>
                    <option value="/generate.php?template=matatag&api_id=<?php echo $key['id']; ?>">
                        <?php echo htmlspecialchars($key['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- More lesson plan types can be added here -->
    <div class="grid-item">
        <h3>Weekly Lesson Plan</h3>
        <p>Plan your entire week with this efficient and organized format.</p>
        <!-- Dropdown placeholder -->
    </div>
</div>

<script>
function toggleDropdown(id) {
    // Hide all other dropdowns
    document.querySelectorAll('.dropdown').forEach(function(div) {
        if (div.id !== id + '-dropdown') {
            div.style.display = 'none';
        }
    });

    // Toggle the clicked one
    var dropdown = document.getElementById(id + '-dropdown');
    if (dropdown) {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }
}
</script>

<?php
require_once 'includes/footer.php';
?>
