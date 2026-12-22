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
                backdrop.classList.add('hidden');
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop').forEach(function (modal) {
                modal.classList.add('hidden');
            });
        }
    });
});

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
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
    const image = document.getElementById('galleryLightboxImage');
    const title = document.getElementById('galleryLightboxTitle');
    const description = document.getElementById('galleryLightboxDescription');

    if (!modal || !image || !title || !description || !button) return;

    image.src = button.dataset.image || '';
    image.alt = button.dataset.title || '';
    title.textContent = button.dataset.title || '';
    description.textContent = button.dataset.caption || '';
    description.hidden = !button.dataset.caption;
    modal.classList.remove('hidden');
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
