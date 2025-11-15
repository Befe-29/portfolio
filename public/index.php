<?php include "../php/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.section { margin: 40px 0; }
.section h2 { text-align: center; margin-bottom: 30px; }

.cards-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    width: 300px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.card h3 { font-size: 1.2em; margin-bottom: 8px; }
.card p { font-size: 0.95em; color: #555; flex-grow: 1; }
.card .date { font-size: 0.8em; color: #888; margin-top: 10px; text-align: right; }

/* Single view container */
.single-view {
    display: none;
    max-width: 800px;
    margin: 40px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
.single-view img {
    max-width:100%;
    border-radius:8px;
    margin-bottom:20px;
}
.single-view h2 { margin-bottom:15px; }
.single-view .date { color:#888; font-size:0.9em; margin-bottom:20px; }
.single-view .back {
    margin-bottom:20px;
    display:inline-block;
    cursor:pointer;
    color:#0984e3;
}
</style>
</head>
<body>

<?php include "header.php"; ?>

<!-- Projects -->
<section class="section">
    <h2>Recent Projects</h2>
    <div class="cards-container" id="projectsList">
        <?php
        $projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        foreach($projects as $p):
        ?>
        <div class="card" data-type="project" data-id="<?= $p['id']; ?>">
            <?php if($p['image']): ?>
            <img src="../uploads/<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($p['title']); ?></h3>
            <p><?= htmlspecialchars(substr($p['description'],0,100)); ?>...</p>
            <div class="date"><?= $p['created_at']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Blogs -->
<section class="section">
    <h2>Recent Blogs</h2>
    <div class="cards-container" id="blogsList">
        <?php
        $blogs = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        foreach($blogs as $b):
        ?>
        <div class="card" data-type="blog" data-id="<?= $b['id']; ?>">
            <?php if($b['image']): ?>
            <img src="../uploads/blog_images/<?= htmlspecialchars($b['image']); ?>" alt="<?= htmlspecialchars($b['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($b['title']); ?></h3>
            <p><?= htmlspecialchars(substr($b['content'],0,120)); ?>...</p>
            <div class="date"><?= $b['created_at']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Posts -->
<section class="section">
    <h2>Recent Posts</h2>
    <div class="cards-container" id="postsList">
        <?php
        try {
            $posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            $posts = [];
        }
        foreach($posts as $post):
        ?>
        <div class="card" data-type="post" data-id="<?= $post['id']; ?>">
            <?php if(!empty($post['image'])): ?>
            <img src="../uploads/post_images/<?= htmlspecialchars($post['image']); ?>" alt="<?= htmlspecialchars($post['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($post['title']); ?></h3>
            <p><?= htmlspecialchars(substr($post['content'],0,120)); ?>...</p>
            <div class="date"><?= $post['created_at']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Single View -->
<div class="single-view" id="singleView">
    <span class="back" id="backBtn">⬅ Back</span>
    <h2 id="svTitle"></h2>
    <div class="date" id="svDate"></div>
    <img id="svImage" src="" alt="" style="display:none;">
    <div id="svContent"></div>
</div>

<script>
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', () => {
        const type = card.dataset.type;
        const id = card.dataset.id;

        fetch(`../php/get_${type}.php?id=${id}`)
            .then(res => res.json())
            .then(data => {
                // Hide all sections (titles + cards)
                document.querySelectorAll('.section').forEach(section => section.style.display = 'none');

                // Show single view
                singleView.style.display = 'block';
                svTitle.textContent = data.title;
                svDate.textContent = data.created_at;

                // Fix image path
                let imgPath = '';
                if(data.image) {
                    if(type === 'project') imgPath = `../uploads/${data.image}`;
                    else if(type === 'blog') imgPath = `../uploads/blog_images/${data.image}`;
                    else if(type === 'post') imgPath = `../uploads/post_images/${data.image}`;
                    svImage.src = imgPath;
                    svImage.style.display = 'block';
                } else {
                    svImage.style.display = 'none';
                }

                svContent.innerHTML = data.description || data.content.replace(/\n/g,'<br>');
            });
    });
});

backBtn.addEventListener('click', () => {
    singleView.style.display = 'none';
    // Show all sections back
    document.querySelectorAll('.section').forEach(section => section.style.display = 'block');
});
</script>

</body>
</html>
