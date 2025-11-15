<?php include "../php/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.blog-section { margin: 40px 0; }
.blog-section h1 { text-align: center; margin-bottom: 30px; }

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

.card h3 { font-size: 1.2em; margin-bottom: 10px; }
.card p { font-size: 0.95em; color: #555; flex-grow: 1; }
.card .date { font-size: 0.8em; color: #888; margin-top: 10px; text-align: right; }

/* Single blog view */
.single-blog {
    display: none;
    max-width: 800px;
    margin: 40px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.single-blog img {
    max-width:100%;
    border-radius:8px;
    margin-bottom:20px;
}

.single-blog h2 { margin-bottom:15px; }
.single-blog .date { color:#888; font-size:0.9em; margin-bottom:20px; }
.single-blog .back {
    margin-bottom:20px;
    display:inline-block;
    cursor:pointer;
    color:#0984e3;
}
</style>
</head>
<body>

<?php include "header.php"; ?>

<section class="blog-section">
    <div class="container">
        <h1>Articles</h1>
        <div class="cards-container" id="blogList">
            <?php
            $stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
            $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($blogs as $b):
            ?>
            <div class="card" data-id="<?= $b['id']; ?>">
                <?php if(!empty($b['image'])): ?>
                    <img src="../uploads/blog_images/<?= htmlspecialchars($b['image']); ?>" alt="<?= htmlspecialchars($b['title']); ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($b['title']); ?></h3>
                <p><?= htmlspecialchars(substr($b['content'],0,120)); ?>...</p>
                <div class="date"><?= $b['created_at']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Single blog view -->
        <div class="single-blog" id="singleBlog">
            <span class="back" id="backBtn">⬅ Back to list</span>
            <h2 id="sbTitle"></h2>
            <div class="date" id="sbDate"></div>
            <img id="sbImage" src="" alt="" style="display:none;">
            <div id="sbContent"></div>
        </div>

    </div>
</section>

<script>
const blogList = document.getElementById('blogList');
const singleBlog = document.getElementById('singleBlog');
const sbTitle = document.getElementById('sbTitle');
const sbDate = document.getElementById('sbDate');
const sbImage = document.getElementById('sbImage');
const sbContent = document.getElementById('sbContent');
const backBtn = document.getElementById('backBtn');

blogList.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', () => {
        const id = card.dataset.id;

        fetch('../php/get_blog.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                blogList.style.display = 'none';
                singleBlog.style.display = 'block';

                sbTitle.textContent = data.title;
                sbDate.textContent = data.created_at;
                if(data.image) {
                    sbImage.src = '../uploads/blog_images/' + data.image;
                    sbImage.style.display = 'block';
                } else {
                    sbImage.style.display = 'none';
                }
                sbContent.innerHTML = data.content.replace(/\n/g,'<br>');
            });
    });
});

backBtn.addEventListener('click', () => {
    singleBlog.style.display = 'none';
    blogList.style.display = 'flex';
});
</script>

</body>
</html>
