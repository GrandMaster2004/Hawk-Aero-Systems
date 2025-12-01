<?php
require 'auth.php';
require 'config.php';

// Fetch unique pages for dropdown
$pages = $conn->query("SELECT DISTINCT page_url FROM heatmap_logs ORDER BY page_url ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Heatmap Dashboard</title>
    <link rel="stylesheet" href="admin.css">

<style>
/* ----- HEATMAP UI STYLES ----- */
.page-title {
    font-size: 24px;
    font-weight: 700;
}

.selector-container {
    margin: 15px 0;
    display: flex;
    gap: 10px;
}

select {
    padding: 8px 12px;
    font-size: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

#heatmapCanvas {
    width: 100%;
    height: 800px;
    border-radius: 10px;
    background: #f8f9fa;
    position: relative;
    overflow: hidden;
    border: 1px solid #ddd;
}

.heat-point {
    position: absolute;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    opacity: 0.6;
    transform: translate(-50%, -50%);
    pointer-events: none;
}

.scroll-bar {
    margin-top: 20px;
    height: 20px;
    background: linear-gradient(to right, #00f, #0f0, #ff0, #f00);
    border-radius: 10px;
    position: relative;
}

.scroll-indicator {
    padding: 5px;
    font-size: 14px;
}
</style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<main class="main">
    
    <h1 class="page-title">Heatmap Dashboard</h1>

    <!-- PAGE SELECTOR -->
    <div class="selector-container">
        <select id="pageSelector">
            <option value="">Select Page</option>
            <?php while($p = $pages->fetch_assoc()): ?>
                <option value="<?= $p['page_url'] ?>"><?= $p['page_url'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- CANVAS AREA -->
    <div id="heatmapCanvas"></div>

    <!-- Scroll Depth Bar -->
    <div class="scroll-bar" id="scrollBar"></div>
    <div class="scroll-indicator" id="scrollIndicator"></div>

</main>

<script>
// --------- LOAD HEATMAP DATA ----------
document.getElementById("pageSelector").addEventListener("change", function () {
    let page = this.value;
    if (!page) return;

    fetch("heatmap_fetch.php?page=" + encodeURIComponent(page))
        .then(res => res.json())
        .then(data => renderHeatmap(data));
});

// --------- RENDER CLICK HEATMAP ----------
function renderHeatmap(data) {
    let canvas = document.getElementById("heatmapCanvas");
    canvas.innerHTML = "";

    let maxClicks = Math.max(...data.map(p => p.intensity));

    data.forEach(point => {
        if (point.click_x > 0 && point.click_y > 0) {

            let heat = document.createElement("div");
            heat.className = "heat-point";

            let intensity = (point.intensity / maxClicks);

            // Color based on intensity
            let color = `rgba(255, 0, 0, ${intensity})`; // Red for high density

            heat.style.background = color;

            heat.style.left = point.click_x + "px";
            heat.style.top = point.click_y + "px";

            canvas.appendChild(heat);
        }
    });

    renderScrollData(data);
}

// --------- RENDER SCROLL DEPTH ANALYSIS ----------
function renderScrollData(data) {
    let bar = document.getElementById("scrollBar");
    let indicator = document.getElementById("scrollIndicator");

    let scrolls = data.filter(x => x.scroll_depth > 0).map(x => x.scroll_depth);

    if (scrolls.length === 0) {
        bar.style.display = "none";
        indicator.innerHTML = "";
        return;
    }

    bar.style.display = "block";

    let avg = Math.round(scrolls.reduce((a,b)=>a+b) / scrolls.length);
    indicator.innerHTML = `Average Scroll Depth: <b>${avg}%</b>`;
}
</script>

</body>
</html>
