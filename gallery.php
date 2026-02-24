<?php include 'comman/header.php'; ?>

<style>
/* Tab styling */
.nav-tabs .nav-link {
    color: #555;
    font-weight: 500;
    border: none;
    padding: 12px 20px;
    transition: all 0.3s ease;
    border-bottom: 2px solid transparent;
}

.nav-tabs .nav-link:hover {
    color: #0d6efd;
    border-bottom: 2px solid #0d6efd;
}

.nav-tabs .nav-link.active {
    color: #0d6efd;
    border-bottom: 3px solid #0d6efd;
    font-weight: 600;
}

.tab-content {
    padding-top: 20px;
}

/* Gallery item hover effect */
.gallery-item {
    overflow: hidden;
    border-radius: 8px;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.gallery-item img, .gallery-item video {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 8px;
}

.gallery-item:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}
</style>

<div class="container-fluid page-header py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url(assets/img/carousel-1.jpg) center center/cover no-repeat;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3">Our Gallery</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                <li class="breadcrumb-item text-white active">Gallery</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <h1 class="display-5">Moments That Matter</h1>
            <hr class="w-25 mx-auto bg-primary">
        </div>

        <?php
        include 'admin/common/db_connection.php';

        // Fetch categories dynamically
        $categories = [];
        $catRes = $conn->query("SELECT * FROM gallery_categories ORDER BY name ASC");
        while($cat = $catRes->fetch_assoc()){
            $categories[] = $cat['name'];
        }
        ?>

        <!-- Tabs navigation -->
        <ul class="nav nav-tabs mb-4 justify-content-center" id="galleryTabs" role="tablist">
            <?php foreach($categories as $index => $cat): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $index==0 ? 'active' : '' ?>" id="<?= $cat ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= $cat ?>" type="button" role="tab" aria-controls="<?= $cat ?>" aria-selected="<?= $index==0 ? 'true' : 'false' ?>">
                        <?= ucwords(str_replace('_',' ',$cat)) ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Tabs content -->
        <div class="tab-content" id="galleryTabsContent">
            <?php foreach($categories as $index => $cat): ?>
                <div class="tab-pane fade <?= $index==0 ? 'show active' : '' ?>" id="<?= $cat ?>" role="tabpanel" aria-labelledby="<?= $cat ?>-tab">
                    <div class="row g-4">
                        <?php
                        $gallery = $conn->query("SELECT * FROM gallery WHERE category='$cat' ORDER BY created_at DESC");
                        if($gallery->num_rows > 0):
                            while($row = $gallery->fetch_assoc()):
                                $filePath = "admin/uploads/".$row['filename'];
                        ?>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <?php if($row['filetype']=='image' && file_exists($filePath)): ?>
                                    <a href="<?= $filePath ?>" data-lightbox="gallery">
                                        <div class="gallery-item">
                                            <img src="<?= $filePath ?>" class="img-fluid" alt="Gallery Image">
                                        </div>
                                    </a>
                                <?php elseif($row['filetype']=='video' && file_exists($filePath)): ?>
                                    <div class="gallery-item">
                                        <video width="100%" controls>
                                            <source src="<?= $filePath ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <div class="col-12">
                                <p class="text-center">No media available in this category.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<?php include 'comman/footer.php'; ?>
