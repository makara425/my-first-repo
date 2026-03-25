<?php include 'connect.php'; session_start(); ?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Movie-KH | Home</title>
    <style>
    body {
    animation: fadeInPage 0.8s ease-in-out;
}

@keyframes fadeInPage {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes spin { to { transform: rotate(360deg); } }
    .overlay-active { opacity: 1 !important; pointer-events: all !important; }
</style>
</head>
<body>

<nav>
    <div class="logo">គុណ <a class="hub">ភាព</a></div>
    <div class="search-container">
        <input type="text" id="movieSearch" class="search-box" placeholder="ស្វែងរករឿងដែលអ្នកចង់មើល...">
    </div>
    
    <div class="menu">
    <?php if(isset($_SESSION['user'])): 
        // ១. ទាញទិន្នន័យភេទ (Sex) ពី Database
        $user_sex = 'ប្រុស'; // តម្លៃលំនាំដើម
        if(isset($_SESSION['user_id'])) {
            $stmt = $conn->prepare("SELECT sex FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $u_info = $stmt->fetch();
            if($u_info) $user_sex = $u_info['sex'];
        }

        // ២. កំណត់ពណ៌ និង Icon តាមភេទ
        $theme_color = ($user_sex == 'ស្រី') ? '#ff8800' : '#ff8800'; 
        $user_icon = ($user_sex == 'ស្រី') ? 'fas fa-female' : 'fas fa-male';
    ?>
        
        <?php if($_SESSION['user'] === 'admin'): ?>
            <a href="admin.php" class="btn-animate" title="គ្រប់គ្រង" style="color: #fff; background: rgba(255,255,255,0.05); width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration:none; border: 2px solid #ff0088; transition: 0.3s;">
                <i class="fas fa-user-shield" style="font-size: 1.1rem;"></i>
            </a>
        <?php else: ?>
            <a href="profile.php" class="btn-animate btn-play-animate" title="<?= htmlspecialchars($_SESSION['user']) ?>" 
   style="color: #fff; background: rgba(255,255,255,0.05); width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration:none; border: 2px solid <?= $theme_color ?>; transition: 0.3s;">
    <i class="<?= $user_icon ?>" style="color: <?= $theme_color ?>; font-size: 1.3rem;"></i>
</a>
        <?php endif; ?>

    <?php else: ?>
        <a href="login.php" class="btn-watch">Login</a>
    <?php endif; ?>
    </div>
</nav>

<div class="hero">
    <h1 style="font-size: 3.5rem; margin-bottom: 10px;">ពិភពភាពយន្តឥតដែនកំណត់</h1>
    <p style="font-size: 1.2rem; color: #ccc;">ទស្សនាកុនខ្មែរ និងបរទេសថ្មីៗ ជារៀងរាល់ថ្ងៃ</p>
</div>

<div class="movie-grid" id="movieList">
    <?php
    $stmt = $conn->query("SELECT * FROM movies ORDER BY id DESC");
    while($row = $stmt->fetch()): ?>
        <div class="card" data-title="<?= strtolower($row['title']) ?>">
            <img src="uploads/<?= $row['poster'] ?>" alt="poster">
            <div style="padding: 15px;">
                <h4 style="margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?= $row['title'] ?>
                </h4>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                    <div onclick="favorite(<?= $row['id'] ?>)" style="cursor: pointer; color: #ff4444;">
                        <i class="fas fa-heart"></i> <span id="like-count-<?= $row['id'] ?>"><?= $row['likes'] ?></span>
                    </div>
                    <a href="watch.php?id=<?= $row['id'] ?>" class="btn-watch btn-play-animate">មើលឥឡូវ</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script>
    // Search Function
    document.getElementById('movieSearch').addEventListener('input', function(e) {
        let filter = e.target.value.toLowerCase();
        document.querySelectorAll('.card').forEach(card => {
            let title = card.getAttribute('data-title');
            card.style.display = title.includes(filter) ? "" : "none";
        });
    });

    // Favorite Function
    function favorite(id) {
        fetch('favorite_action.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('like-count-' + id).innerText = data.likes;
            } else if(data.status === 'error' && data.message === 'unauthorized') {
                window.location.href = 'login.php';
            }
        });
    }

    document.querySelectorAll('.btn-play-animate').forEach(button => {
        button.addEventListener('click', function(e) {
            // ឆែកមើលថាតើវាជា Link ឬយ៉ាងណា
            const url = this.getAttribute('href');
            if (url) {
                e.preventDefault(); // បញ្ឈប់ការលោតទៅភ្លាមៗ
                
                // បង្ហាញផ្ទាំង Overlay (ដែលយើងបានបង្កើតក្នុងជំហានមុនៗ)
                const overlay = document.getElementById('transitionOverlay');
                if (overlay) {
                    overlay.classList.add('overlay-active');
                }

                // ពន្យារពេល 0.5 វិនាទីឱ្យ Animation ដើរចប់ រួចទើបទៅកាន់ទំព័រ Profile
                setTimeout(() => {
                    window.location.href = url;
                }, 500);
            }
        });
    });

    // ចាប់យកគ្រប់ប៊ូតុងដែលមាន class 'btn-play-animate'
    document.querySelectorAll('.btn-play-animate').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // ផ្អាកការទៅកាន់ទំព័រថ្មីភ្លាមៗ
            const url = this.getAttribute('href');
            
            // បង្ហាញ Overlay
            document.getElementById('transitionOverlay').classList.add('overlay-active');
            
            // ពន្យារពេល 0.5 វិនាទី ទើបប្តូរទៅទំព័រ Profile
            setTimeout(() => {
                window.location.href = url;
            }, 500);
        });
    });

</script>
<div id="transitionOverlay" class="page-transition-overlay">
    <div class="loader-spin"></div>
</div>

<div id="transitionOverlay" style="position:fixed; top:0; left:0; width:100%; height:100%; background:#000; z-index:10000; display:flex; justify-content:center; align-items:center; opacity:0; pointer-events:none; transition:opacity 0.5s ease-in-out;">
    <div class="loader-spin" style="width:40px; height:40px; border:3px solid rgba(255,136,0,0.1); border-top:3px solid #ff8800; border-radius:50%; animation:spin 0.8s linear infinite;"></div>
</div>

</body>
</html>