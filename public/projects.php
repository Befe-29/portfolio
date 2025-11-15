<?php include "../php/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Projects</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.projects-section { margin: 40px 0; }
.projects-section h1 { text-align: center; margin-bottom: 30px; }

.projects-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.project-card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    width: 300px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
}

.project-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.project-card h3 { font-size: 1.2em; margin-bottom: 10px; }
.project-card p { font-size: 0.95em; color: #555; flex-grow: 1; }
.project-card .date { font-size: 0.8em; color: #888; margin-top: 10px; text-align: right; }

/* Single project view */
.single-project {
    display: none;
    max-width: 800px;
    margin: 40px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.single-project img {
    max-width:100%;
    border-radius:8px;
    margin-bottom:20px;
}

.single-project h2 { margin-bottom:15px; }
.single-project .date { color:#888; font-size:0.9em; margin-bottom:20px; }
.single-project .back {
    margin-bottom:20px;
    display:inline-block;
    cursor:pointer;
    color:#0984e3;
}
</style>
</head>
<body>

<?php include "header.php"; ?>

<section class="projects-section">
    <div class="container">
        <h1>My Projects</h1>
        <div class="projects-grid" id="projectList">
            <?php
            $projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($projects as $p):
            ?>
            <div class="project-card" data-id="<?= $p['id']; ?>">
                <?php if($p['image']): ?>
                    <img src="../uploads/<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['title']); ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($p['title']); ?></h3>
                <p><?= htmlspecialchars(substr($p['description'],0,120)); ?>...</p>
                <div class="date"><?= $p['created_at']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Single project view -->
        <div class="single-project" id="singleProject">
            <span class="back" id="backBtn">⬅ Back to list</span>
            <h2 id="spTitle"></h2>
            <div class="date" id="spDate"></div>
            <img id="spImage" src="" alt="" style="display:none;">
            <div id="spContent"></div>
        </div>

    </div>
</section>

<script>
const projectList = document.getElementById('projectList');
const singleProject = document.getElementById('singleProject');
const spTitle = document.getElementById('spTitle');
const spDate = document.getElementById('spDate');
const spImage = document.getElementById('spImage');
const spContent = document.getElementById('spContent');
const backBtn = document.getElementById('backBtn');

projectList.querySelectorAll('.project-card').forEach(card => {
    card.addEventListener('click', () => {
        const id = card.dataset.id;

        fetch('../php/get_project.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                projectList.style.display = 'none';
                singleProject.style.display = 'block';

                spTitle.textContent = data.title;
                spDate.textContent = data.created_at;
                if(data.image) {
                    spImage.src = '../uploads/' + data.image;
                    spImage.style.display = 'block';
                } else {
                    spImage.style.display = 'none';
                }
                spContent.innerHTML = data.description.replace(/\n/g,'<br>');
            });
    });
});

backBtn.addEventListener('click', () => {
    singleProject.style.display = 'none';
    projectList.style.display = 'flex';
});
</script>

</body>
</html>
