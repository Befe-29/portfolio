<?php include "../php/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Posts</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.posts-section { margin: 40px 0; }
.posts-section h1 { text-align: center; margin-bottom: 30px; }

.cards-container {
    display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;
}

.card {
    background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    width: 300px; padding: 15px; display: flex; flex-direction: column; cursor: pointer;
}
.card img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
.card h3 { font-size: 1.2em; margin-bottom: 10px; }
.card p { font-size: 0.95em; color: #555; flex-grow: 1; }
.card .date { font-size: 0.8em; color: #888; margin-top: 10px; text-align: right; }

/* Single post view */
.single-post { display: none; max-width: 800px; margin: 40px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);}
.single-post img { max-width:100%; border-radius:8px; margin-bottom:20px; }
.single-post h2 { margin-bottom:15px; }
.single-post .date { color:#888; font-size:0.9em; margin-bottom:20px; }
.single-post .back { margin-bottom:20px; display:inline-block; cursor:pointer; color:#0984e3; }
</style>
</head>
<body>

<?php include "header.php"; ?>

<section class="posts-section">
    <div class="container">
        <h1>Posts</h1>
        <div class="cards-container" id="postList">
            <?php
            $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($posts as $post):
            ?>
            <div class="card" data-id="<?= $post['id']; ?>">
                <?php if(!empty($post['image'])): ?>
                    <img src="../uploads/post_images/<?= htmlspecialchars($post['image']); ?>" alt="<?= htmlspecialchars($post['title']); ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($post['title']); ?></h3>
                <p><?= htmlspecialchars(substr($post['content'],0,120)); ?>...</p>
                <div class="date"><?= $post['created_at']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Single post view -->
        <div class="single-post" id="singlePost">
            <span class="back" id="backBtn">⬅ Back to list</span>
            <h2 id="spTitle"></h2>
            <div class="date" id="spDate"></div>
            <img id="spImage" src="" alt="" style="display:none;">
            <div id="spContent"></div>
        </div>

    </div>
</section>

<script>
const postList = document.getElementById('postList');
const singlePost = document.getElementById('singlePost');
const spTitle = document.getElementById('spTitle');
const spDate = document.getElementById('spDate');
const spImage = document.getElementById('spImage');
const spContent = document.getElementById('spContent');
const backBtn = document.getElementById('backBtn');

postList.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', () => {
        const id = card.dataset.id;

        fetch('../php/get_post.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                postList.style.display = 'none';
                singlePost.style.display = 'block';

                spTitle.textContent = data.title;
                spDate.textContent = data.created_at;
                if(data.image) {
                    spImage.src = '../uploads/post_images/' + data.image;
                    spImage.style.display = 'block';
                } else {
                    spImage.style.display = 'none';
                }
                spContent.innerHTML = data.content.replace(/\n/g,'<br>');
            });
    });
});

backBtn.addEventListener('click', () => {
    singlePost.style.display = 'none';
    postList.style.display = 'flex';
});
</script>

</body>
</html>
