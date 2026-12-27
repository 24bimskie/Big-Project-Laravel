let galleryLightboxItems = [];
let galleryLightboxIndex = 0;
let galleryLightboxOpener = null;

document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const visitorNavLinks = document.getElementById('visitorNavLinks');

    if (mobileMenuToggle && visitorNavLinks) {
        mobileMenuToggle.addEventListener('click', function () {
            visitorNavLinks.classList.toggle('is-open');
        });
    }

    const adminSidebarToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');

    if (adminSidebarToggle && adminSidebar) {
        adminSidebarToggle.addEventListener('click', function () {
            adminSidebar.classList.toggle('is-open');
        });
    }

    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (event) {
            if (event.target === backdrop) {
                closeModal(backdrop.id);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop').forEach(function (modal) {
                if (!modal.classList.contains('hidden')) {
                    closeModal(modal.id);
                }
            });
            return;
        }

        const galleryModal = document.getElementById('galleryImageModal');
        if (galleryModal && !galleryModal.classList.contains('hidden')) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showGalleryImage(galleryLightboxIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showGalleryImage(galleryLightboxIndex + 1);
            }
        }
    });

    document.querySelectorAll('[data-gallery-scroll]').forEach(function (button) {
        button.addEventListener('click', function () {
            const track = button.closest('.container-app')?.querySelector('.gallery-carousel');
            if (!track) return;

            const direction = button.dataset.galleryScroll === 'next' ? 1 : -1;
            track.scrollBy({ left: direction * track.clientWidth * 0.82, behavior: 'smooth' });
        });
    });

    document.querySelectorAll('.gallery-carousel').forEach(function (track) {
        let dragStartX = 0;
        let dragStartScroll = 0;
        let didDrag = false;
        let suppressClick = false;
        let activePointerId = null;

        track.addEventListener('pointerdown', function (event) {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            dragStartX = event.clientX;
            dragStartScroll = track.scrollLeft;
            didDrag = false;
            activePointerId = event.pointerId;
        });

        track.addEventListener('pointermove', function (event) {
            if (activePointerId !== event.pointerId) return;
            const distance = event.clientX - dragStartX;
            if (Math.abs(distance) < 5 && !didDrag) return;
            didDrag = true;
            if (!track.hasPointerCapture(event.pointerId)) {
                track.setPointerCapture(event.pointerId);
            }
            track.classList.add('is-dragging');
            track.scrollLeft = dragStartScroll - distance;
            event.preventDefault();
        });

        const endDrag = function (event) {
            if (activePointerId !== event.pointerId) return;
            if (track.hasPointerCapture(event.pointerId)) {
                track.releasePointerCapture(event.pointerId);
            }
            track.classList.remove('is-dragging');
            activePointerId = null;
            if (didDrag) {
                suppressClick = true;
                window.setTimeout(function () {
                    suppressClick = false;
                }, 0);
            }
            didDrag = false;
        };

        track.addEventListener('pointerup', endDrag);
        track.addEventListener('pointercancel', endDrag);
        track.addEventListener('click', function (event) {
            if (suppressClick) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);
    });

    const galleryPrev = document.getElementById('galleryLightboxPrev');
    const galleryNext = document.getElementById('galleryLightboxNext');
    if (galleryPrev) {
        galleryPrev.addEventListener('click', function () {
            showGalleryImage(galleryLightboxIndex - 1);
        });
    }
    if (galleryNext) {
        galleryNext.addEventListener('click', function () {
            showGalleryImage(galleryLightboxIndex + 1);
        });
    }

    const lightboxImageWrap = document.querySelector('.gallery-lightbox-image-wrap');
    if (lightboxImageWrap) {
        let swipeStartX = null;
        lightboxImageWrap.addEventListener('touchstart', function (event) {
            swipeStartX = event.changedTouches[0].clientX;
        }, { passive: true });
        lightboxImageWrap.addEventListener('touchend', function (event) {
            if (swipeStartX === null) return;
            const swipeDistance = event.changedTouches[0].clientX - swipeStartX;
            swipeStartX = null;
            if (Math.abs(swipeDistance) > 50) {
                showGalleryImage(galleryLightboxIndex + (swipeDistance < 0 ? 1 : -1));
            }
        }, { passive: true });
    }
});

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
    }
    if (modalId === 'galleryImageModal' && galleryLightboxOpener) {
        galleryLightboxOpener.focus();
        galleryLightboxOpener = null;
    }
}

function openVisitorTanamanModal(button) {
    const modal = document.getElementById('visitorTanamanModal');
    if (!modal || !button) return;

    document.getElementById('vtmFoto').src = button.dataset.foto || '';
    document.getElementById('vtmFoto').alt = button.dataset.nama || '';
    document.getElementById('vtmKategori').textContent = button.dataset.kategori || '';
    document.getElementById('vtmNama').textContent = button.dataset.nama || '';
    document.getElementById('vtmIlmiah').textContent = button.dataset.ilmiah || '';
    document.getElementById('vtmDeskripsi').textContent = button.dataset.deskripsi || '';
    document.getElementById('vtmManfaat').textContent = button.dataset.manfaat || '';
    document.getElementById('vtmPenggunaan').textContent = button.dataset.penggunaan || '';

    modal.classList.remove('hidden');
}

function openVisitorResepModal(button) {
    const modal = document.getElementById('visitorResepModal');
    if (!modal || !button) return;

    document.getElementById('vrmFoto').src = button.dataset.foto || '';
    document.getElementById('vrmFoto').alt = button.dataset.nama || '';
    document.getElementById('vrmTanaman').textContent = 'Bahan Utama: ' + (button.dataset.tanaman || 'Herbal Pilihan');
    document.getElementById('vrmNama').textContent = button.dataset.nama || '';
    document.getElementById('vrmDeskripsi').textContent = button.dataset.deskripsi || '';
    document.getElementById('vrmBahan').textContent = button.dataset.bahan || '';
    document.getElementById('vrmLangkah').textContent = button.dataset.langkah || '';

    const keamanan = button.dataset.keamanan || '';
    document.getElementById('vrmKeamanan').innerHTML = keamanan
        .split(/\r?\n/)
        .filter(paragraf => paragraf.trim() !== '')
        .map(paragraf => `<span>${paragraf}</span>`)
        .join('');

    modal.classList.remove('hidden');
}

function openGalleryImage(button) {
    const modal = document.getElementById('galleryImageModal');
    if (!modal || !button) return;

    const carousel = button.closest('.gallery-carousel');
    galleryLightboxItems = carousel
        ? Array.from(carousel.querySelectorAll('.gallery-image-button'))
        : [button];
    galleryLightboxIndex = Math.max(0, galleryLightboxItems.indexOf(button));
    galleryLightboxOpener = button;
    showGalleryImage(galleryLightboxIndex);
    modal.classList.remove('hidden');
    document.getElementById('galleryLightboxClose')?.focus();
}

function showGalleryImage(index) {
    if (!galleryLightboxItems.length) return;
    galleryLightboxIndex = (index + galleryLightboxItems.length) % galleryLightboxItems.length;

    const button = galleryLightboxItems[galleryLightboxIndex];
    const image = document.getElementById('galleryLightboxImage');
    const title = document.getElementById('galleryLightboxTitle');
    const description = document.getElementById('galleryLightboxDescription');
    const count = document.getElementById('galleryLightboxCount');
    const previous = document.getElementById('galleryLightboxPrev');
    const next = document.getElementById('galleryLightboxNext');
    if (!button || !image || !title || !description) return;

    image.src = button.dataset.image || '';
    image.alt = button.dataset.title || '';
    title.textContent = button.dataset.title || '';
    description.textContent = button.dataset.caption || '';
    description.hidden = !button.dataset.caption;

    const hasMultipleImages = galleryLightboxItems.length > 1;
    if (count) {
        count.textContent = `${galleryLightboxIndex + 1} / ${galleryLightboxItems.length}`;
        count.hidden = !hasMultipleImages;
    }
    if (previous) previous.hidden = !hasMultipleImages;
    if (next) next.hidden = !hasMultipleImages;
}

function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview || !input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
    };
    reader.readAsDataURL(input.files[0]);
}
