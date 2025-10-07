<?php include 'header.php'; ?>

<!-- Hero kecil -->
<section class="hero-small">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Galeri Kegiatan</h1>
        <p class="lead">Kumpulan dokumentasi aktivitas siswa dan sekolah.</p>
    </div>
</section>

<main class="container py-5">
    <h2 class="section-title">Dokumentasi Terbaru</h2>
    <p class="section-desc">Berbagai momen penting yang terekam dalam kegiatan sekolah.</p>

    <div class="row g-4">
        <?php
        $items = [
            'https://mediabudayaindonesia.com/media/news-l-cbe0e47d-8acb-419f-8aa0-a1f0c23dee3f.jpeg',
            'https://asset-2.tribunnews.com/tribunnews/foto/bank/images/koramil-pondok-gede-bentuk-disiplin-siswa-siswi-baru_20180723_115059.jpg',
            'https://asset-2.tribunnews.com/tribunnews/foto/bank/images/koramil-pondok-gede-bentuk-disiplin-siswa-siswi-baru_20180723_115059.jpg',
            'https://i0.wp.com/mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.30.47.jpeg?resize=1200%2C900&ssl=1.jpg',
            'https://i0.wp.com/mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.30.47.jpeg?resize=1200%2C900&ssl=1.jpg',
            'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg',
            'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg',
            'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg',
            'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg',
            'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg',
            'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg',
            'https://youtu.be/JntDXVPLkzE?si=yt-ZxZeYcDFBtiwP'
        ];

        foreach ($items as $item):
            // cek tipe file/link
            $isYoutube = strpos($item, 'youtu') !== false;
            $isVideo = (pathinfo($item, PATHINFO_EXTENSION) === 'mp4');
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="gallery-card" data-bs-toggle="modal" data-bs-target="#modalGallery"
                    data-src="<?php echo $item; ?>"
                    data-type="<?php echo $isYoutube ? 'youtube' : ($isVideo ? 'video' : 'image'); ?>">

                    <?php if ($isYoutube): ?>
                        <img src="https://img.youtube.com/vi/<?php echo explode("v=", str_replace("youtu.be/", "watch?v=", $item))[1]; ?>/0.jpg"
                            alt="YouTube Thumbnail">
                    <?php elseif ($isVideo): ?>
                        <video class="w-100 rounded">
                            <source src="<?php echo $item; ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <img src="<?php echo $item; ?>" alt="Galeri">
                    <?php endif; ?>

                    <div class="overlay"><span>Lihat</span></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<!-- Modal untuk gambar & video -->
<div class="modal fade" id="modalGallery" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-body text-center p-0">
                <img src="" class="img-fluid rounded d-none" id="modal-img" alt="Zoom">
                <video class="w-100 d-none rounded" id="modal-video" controls></video>
                <iframe class="w-100 d-none rounded" id="modal-youtube" height="500" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- Script -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modalImg = document.getElementById("modal-img");
        const modalVideo = document.getElementById("modal-video");
        const modalYoutube = document.getElementById("modal-youtube");
        const galleryCards = document.querySelectorAll(".gallery-card");
        const modal = document.getElementById("modalGallery");

        galleryCards.forEach(card => {
            card.addEventListener("click", function () {
                const src = this.getAttribute("data-src");
                const type = this.getAttribute("data-type");

                // reset semua
                modalImg.classList.add("d-none");
                modalVideo.classList.add("d-none");
                modalYoutube.classList.add("d-none");
                modalImg.src = "";
                modalVideo.src = "";
                modalYoutube.src = "";

                if (type === "image") {
                    modalImg.src = src;
                    modalImg.classList.remove("d-none");
                } else if (type === "video") {
                    modalVideo.src = src;
                    modalVideo.classList.remove("d-none");
                } else if (type === "youtube") {
                    // convert youtu.be -> embed
                    let embedUrl = src.replace("watch?v=", "embed/").replace("youtu.be/", "youtube.com/embed/");
                    modalYoutube.src = embedUrl;
                    modalYoutube.classList.remove("d-none");
                }
            });
        });

        // stop video/youtube saat modal ditutup
        modal.addEventListener("hidden.bs.modal", function () {
            modalVideo.pause();
            modalVideo.src = "";
            modalYoutube.src = "";
        });
    });
</script>

<!-- CSS -->
<style>
    #modalGallery .modal-content {
        background: transparent;
        border: none;
        box-shadow: none;
    }

    #modalGallery img,
    #modalGallery video,
    #modalGallery iframe {
        max-height: 80vh;
        object-fit: contain;
    }

    .gallery-card {
        position: relative;
        cursor: pointer;
        overflow: hidden;
        border-radius: 10px;
    }

    .gallery-card img,
    .gallery-card video {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
    }

    .gallery-card .overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: bold;
        transition: opacity 0.3s;
        border-radius: 10px;
    }

    .gallery-card:hover .overlay {
        opacity: 1;
    }
</style>