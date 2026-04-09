<div class="row mb-4">
    <div class="col-12">
        <a href="index.php?controller=actor" class="btn btn-outline-light mb-3">
            <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
        </a>
        <h1 class="text-white mb-4"><?= htmlspecialchars($actor->Actor_Name) ?></h1>
    </div>
</div>

<div class="row">
    <!-- Thông tin diễn viên -->
    <div class="col-lg-4 mb-4">
        <div class="card hover-shadow">
            <div class="card-img-top position-relative" style="height: 400px;">
                <img src="uploads/actors/<?= $actor->Actor_Img ?? 'default-avatar.png' ?>" 
                     class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($actor->Actor_Name) ?>"
                     onerror="this.src='https://via.placeholder.com/400x400/764ba2/ffffff?text=Diễn+viên'">
                <div class="position-absolute top-0 end-0 bg-warning p-2 rounded-bottom-start">
                    <i class="fas fa-star me-1"></i>
                    <span class="fw-bold"><?= number_format($actor->Actor_Rating ?? 0, 1) ?>/10</span>
                </div>
            </div>
            <div class="card-body">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($actor->Actor_Name) ?></h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-calendar me-2 text-primary"></i>
                        <?= date('d/m/Y', strtotime($actor->Actor_BirthDate)) ?? 'N/A' ?>
                    </li>
                    <?php if ($actor->Actor_Nationality): ?>
                    <li><i class="fas fa-globe me-2 text-success"></i>
                        <?= htmlspecialchars($actor->Actor_Nationality) ?>
                    </li>
                    <?php endif; ?>
                    <?php if ($actor->Actor_Height): ?>
                    <li><i class="fas fa-ruler-vertical me-2 text-info"></i>
                        <?= $actor->Actor_Height ?> cm
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="mt-3">
                    <span class="badge bg-primary me-2">
                        <i class="fas fa-film me-1"></i><?= count($movies) ?> phim
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tiểu sử -->
    <div class="col-lg-8 mb-4">
        <div class="card hover-shadow h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-book me-2"></i>Tiểu sử</h5>
            </div>
            <div class="card-body">
                <div class="actor-bio">
                    <?= $actor->Actor_Bio ? nl2br(htmlspecialchars($actor->Actor_Bio)) : 
                        '<p class="text-muted">Chưa có thông tin tiểu sử.</p>' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Danh sách phim -->
<?php if (!empty($movies)): ?>
<div class="row mt-4">
    <div class="col-12">
        <h3 class="text-white mb-4">
            <i class="fas fa-film me-2 text-warning"></i>Phim đã tham gia
        </h3>
    </div>
    <div class="row g-3">
        <?php foreach (array_slice($movies, 0, 12) as $movie): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 hover-shadow" style="height: 250px;">
                <img src="uploads/movies/<?= $movie->Movie_Img ?? 'default-poster.png' ?>" 
                     class="card-img-top h-75 object-fit-cover" alt="<?= htmlspecialchars($movie->Movie_Title) ?>"
                     onerror="this.src='https://via.placeholder.com/200x300/667eea/ffffff?text=Phim'">
                <div class="card-body p-2">
                    <h6 class="card-title mb-1">
                        <a href="#" class="text-decoration-none text-dark small fw-bold">
                            <?= htmlspecialchars($movie->Movie_Title) ?>
                        </a>
                    </h6>
                    <small class="text-muted"><?= $movie->Movie_ReleaseDate ?? 'N/A' ?></small>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>