<?php
// Get all active frames
$dataFrame = $db->sql("
    SELECT id, nama_frame, gambar_frame
    FROM frames
    WHERE status = 'aktif'
    ORDER BY id DESC");
?>
<main class="app-main">
    <div class="container-fluid p-4">
        <div class="studio-heading mb-4">
            <h3>Studio Photobooth</h3>
            <p>Capture fun moments with MokaLens!</p>
        </div>
        <!-- FRAME CATALOG -->
        <div class="studio-card mb-4">
            <div class="studio-card-header">
                <div>
                    <h5>
                        <i class="bi bi-images"></i>
                        Pick Your Frame Template
                    </h5>
                    <small class="catalog-subtitle">
                        Pick a frame design you love. The photo count will be detected automatically.
                    </small>
                </div>
                <span class="template-total">
                    <?= count($dataFrame) + 1 ?> Templates
                </span>
            </div>
            <select id="frameSelect" class="form-select" hidden>
                <option value="" data-image="">No Frame</option>
                <?php foreach ($dataFrame as $frame): ?>
                    <option
                        value="<?= (int)$frame['id'] ?>"
                        data-image="../uploads/frames/<?= htmlspecialchars(basename($frame['gambar_frame']), ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($frame['nama_frame'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="frame-catalog">
                <!-- NO FRAME -->
                <article class="frame-item selected" data-frame-id="">
                    <div class="frame-image-box no-frame-image">
                        <span class="frame-label-top">MokaLens</span>
                        <i class="bi bi-camera"></i>
                        <span class="frame-label-bottom">No Frame</span>
                        <span class="frame-count-badge" id="frameCountNone">
                            4 Shots
                        </span>
                    </div>
                    <div class="frame-item-info">
                        <div class="frame-item-name">No Frame</div>
                        <div class="frame-item-description">
                            Standard MokaLens photo
                        </div>
                    </div>
                    <button
                        type="button"
                        class="frame-use-button"
                        data-frame-id="">
                        <i class="bi bi-camera"></i>
                        Pick Frame
                    </button>
                </article>
                <?php foreach ($dataFrame as $frame): ?>
                    <?php
                        $frameId = (int)$frame['id'];
                        $frameName = htmlspecialchars(
                            $frame['nama_frame'],
                            ENT_QUOTES,
                            'UTF-8');
                        $frameImage = "../uploads/frames/" . htmlspecialchars(
                            basename($frame['gambar_frame']),
                            ENT_QUOTES,
                            'UTF-8');
                    ?>
                    <article
                        class="frame-item"
                        data-frame-id="<?= $frameId ?>">
                        <div class="frame-image-box">
                            <img
                                src="<?= $frameImage ?>"
                                alt="Frame <?= $frameName ?>"
                                loading="lazy">
                        </div>
                        <div class="frame-item-info">
                            <div class="frame-item-name">
                                <?= $frameName ?>
                            </div>

                            <div class="frame-item-description">
                                Frame photobooth
                            </div>
                        </div>
                        <button
                            type="button"
                            class="frame-use-button"
                            data-frame-id="<?= $frameId ?>">
                            <i class="bi bi-camera"></i>
                            Pick Frame
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="frame-selection-info">
                <strong id="selectedPhotoInfo">4 photos</strong>
                <span id="detectionStatus">
                    NO frame: using 4 photos.
                </span>
            </div>
            <img
                id="framePreview"
                src=""
                alt="Preview Frame"
                style="display:none;">
            <p id="noFramePreview" style="display:none;">
                No Frame
            </p>
        </div>
        <div class="row g-4">
            <!-- CAMERA -->
            <div class="col-lg-7">
                <div class="studio-card">
                    <div class="studio-card-header">
                        <h5>
                            <i class="bi bi-camera-video"></i>
                            Photobooth Camera
                        </h5>
                        <span id="cameraStatus">Camera off</span>
                    </div>
                    <div class="camera-area">
                        <video id="video" autoplay playsinline></video>
                        <div id="cameraPlaceholder">
                            <i class="bi bi-camera-video"></i>
                            <p>Camera preview will show up here</p>
                        </div>
                    </div>
                    <div class="camera-actions">
                        <button
                            type="button"
                            id="startCamera"
                            class="btn-pink">
                            <i class="bi bi-camera-video"></i>
                            Turn On Camera
                        </button>
                        <button
                            type="button"
                            id="startPhoto"
                            class="btn-pink"
                            disabled>
                            <i class="bi bi-camera-fill"></i>
                            Take Photo
                        </button>
                    </div>
                    <div id="countdown" class="countdown"></div>
                    <p class="camera-note">
                        Photos will be captured automatically to match the slots in your frame.
                    </p>
                </div>
            </div>
            <!-- PHOTO STRIP -->
            <div class="col-lg-5">
                <div class="studio-card">
                    <div class="studio-card-header">
                        <h5>
                            <i class="bi bi-images"></i>
                            Your Photo Strip
                        </h5>
                    </div>
                    <div class="strip-area">
                        <!-- PREVIEW FRAME -->
                        <div id="stripPreview">
                            <img
                                id="stripFrameImage"
                                src=""
                                alt="Selected Frame Preview">
                            <div id="stripPreviewPlaceholder">
                                <i class="bi bi-images"></i>
                                <p>Your photo strip will appear here</p>
                            </div>
                        </div>
                        <!-- FINAL PHOTO -->
                        <canvas
                            id="photoStrip"
                            width="591"
                            height="1772"
                        ></canvas>
                        <div id="resultPlaceholder">
                            <i class="bi bi-images"></i>
                            <p>Your photo strip will appear here</p>
                        </div>
                    </div>
                    <div class="photo-progress">
                        <span>Captured:</span>
                        <strong id="photoCount">0 / 4</strong>
                    </div>
                    <div class="result-actions">
                        <button
                            type="button"
                            id="downloadPhoto"
                            class="btn-outline-pink"
                            disabled>
                            <i class="bi bi-download"></i>
                            Download
                        </button>
                        <button
                            type="button"
                            id="savePhoto"
                            class="btn-pink"
                            disabled>
                            <i class="bi bi-save"></i>
                            Save To Gallery
                        </button>
                    </div>
                    <p id="saveStatus" class="save-status"></p>
                </div>
            </div>
        </div>
    </div>
</main>
<style>
/* PAGE HEADING */
.studio-heading h3 {
    color: #8D737B !important;
    font-weight: 700;
}
.studio-heading p {
    color: #80515D !important;
}
/* MAIN CARD */
.studio-card {
    background: #FFFFFF !important;
    border: none;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(73,53,47,.06);
    height: auto;
}
.studio-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}
.studio-card-header h5 {
    color: #8D737B !important;
    font-weight: 700;
    margin: 0;
}
.studio-card-header h5 i {
    color: #C98798;
}
.studio-card p,
.studio-card label {
    color: #80515D !important;
}
.studio-card small {
    color: #8D737B !important;
}
.catalog-subtitle {
    display: block;
    margin-top: 7px;
    font-size: 13px;
    color: #80515D !important;
}
.template-total {
    background: #FBE8EF;
    color: #80515D;
    border: 1px solid #F4CEDA;
    border-radius: 20px;
    padding: 7px 13px;
    font-size: 12px;
    font-weight: 700;
}
/* FRAME CATALOG */
.frame-catalog {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(210px,1fr));
    gap: 22px;
    margin-top: 10px;
}
.frame-item {
    min-width: 0;
    padding: 10px;
    background: #FFFFFF;
    border: 1px solid #F4CEDA;
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(73,53,47,.06);
    transition: all .25s ease;
}
.frame-item:hover {
    transform: translateY(-4px);
}
.frame-item.selected {
    border: 2px solid #C98798;
    box-shadow: 0 5px 18px rgba(201,135,152,.15);
}
.frame-image-box {
    height: 245px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 12px;
    background: #FBE8EF;
    padding: 12px;
}
.frame-image-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.frame-count-badge {
    position: absolute;
    right: 8px;
    bottom: 8px;
    padding: 6px 10px;
    border: 1px solid #E9AFC1;
    border-radius: 18px;
    background: #FFFFFF;
    color: #80515D;
    font-size: 11px;
    font-weight: 700;
}
.no-frame-image {
    flex-direction: column;
    gap: 12px;
    color: #C98798;
    background: linear-gradient(145deg,#FBE8EF,#F4CEDA);
}
.no-frame-image > i {
    font-size: 65px;
}
.frame-label-top,
.frame-label-bottom {
    font-weight: 800;
    letter-spacing: 2px;
}
.frame-label-top {
    font-size: 20px;
}
.frame-label-bottom {
    font-size: 13px;
}
.frame-item-info {
    min-height: 75px;
    padding: 12px 2px 8px;
}
.frame-item-name {
    color: #49352F;
    font-size: 16px;
    font-weight: 700;
    overflow-wrap: anywhere;
}
.frame-item-description {
    color: #8D737B;
    font-size: 12px;
    margin-top: 4px;
}
.frame-use-button {
    width: 100%;
    border: 1px solid #80515D;
    border-radius: 25px;
    padding: 10px 8px;
    background: #80515D;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}
.frame-use-button:hover {
    background: #49352F;
}
.frame-item.selected .frame-use-button {
    background: #C98798;
    border-color: #C98798;
}
.frame-selection-info {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px 18px;
    margin-top: 22px;
    padding-top: 15px;
    border-top: 1px solid #F4CEDA;
}
#selectedPhotoInfo {
    color: #80515D !important;
}
#detectionStatus {
    color: #8D737B !important;
    font-size: 12px;
}
/* CAMERA */
.camera-area {
    background: #FBE8EF;
    border: 1px solid #F4CEDA;
    border-radius: 14px;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}
#video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
    transform: scaleX(-1);
}
#cameraPlaceholder,
#resultPlaceholder {
    text-align: center;
    color: #C98798;
}
#cameraPlaceholder i,
#resultPlaceholder i {
    font-size: 45px;
}
#cameraStatus {
    font-size: 12px;
    color: #8D737B;
}
.camera-actions,
.result-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 18px;
}
.btn-pink,
.btn-outline-pink {
    border-radius: 25px;
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
}
.btn-pink {
    background: #80515D;
    border: 1px solid #80515D;
    color: #FFFFFF !important;
}
.btn-pink:hover {
    background: #49352F;
    border-color: #49352F;
}
.btn-outline-pink {
    background: #FFFFFF;
    color: #80515D !important;
    border: 1px solid #C98798;
}
.btn-outline-pink:hover {
    background: #FBE8EF;
}
.btn-pink:disabled,
.btn-outline-pink:disabled {
    opacity: .45;
    cursor: not-allowed;
}
.countdown {
    text-align: center;
    font-size: 40px;
    font-weight: bold;
    color: #C98798;
    min-height: 50px;
    margin-top: 10px;
}
.camera-note {
    font-size: 12px;
    margin-top: 15px;
}
/* PHOTO STRIP */
.strip-area {
    background: #FBE8EF;
    border: 1px solid #F4CEDA;
    border-radius: 14px;
    min-height: 350px;
    padding: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}
/* PREVIEW CONTAINER */
#stripPreview {
    display: none;
    width: 100%;
    max-height: 450px;
    justify-content: center;
    align-items: center;
    position: relative;
}
/* FRAME PREVIEW */
#stripFrameImage {
    display: block;
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 410px;
    object-fit: contain;
    border-radius: 5px;
    box-shadow: 0 3px 12px rgba(73,53,47,.12);
}
/* FINAL CANVAS */
#photoStrip {
    display: none;
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 410px;
    object-fit: contain;
    border-radius: 5px;
    box-shadow: 0 3px 12px rgba(73,53,47,.12);
}
#stripPreviewPlaceholder {
    display: none;
    text-align: center;
    color: #C98798;
}
#stripPreviewPlaceholder i {
    font-size: 45px;
}
.photo-progress {
    display: flex;
    justify-content: space-between;
    color: #80515D;
    font-size: 13px;
    margin-top: 18px;
}
.photo-progress strong {
    color: #C98798;
}
.save-status {
    font-size: 13px;
    margin-top: 12px;
}
/* RESPONSIVE */
@media(max-width:576px) {
    .studio-card {
        padding: 16px;
    }
    .frame-catalog {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 14px;
    }
    .frame-item {
        padding: 7px;
    }
    .frame-image-box {
        height: 175px;
        padding: 7px;
    }
    .frame-item-name {
        font-size: 13px;
    }
    .frame-use-button {
        font-size: 11px;
        padding: 9px 5px;
    }
    .template-total {
        font-size: 10px;
        padding: 6px 9px;
    }
    #stripFrameImage,
    #photoStrip {
        max-height: 350px;
    }
}

</style>
<script>
const video = document.getElementById('video');
const startCamera = document.getElementById('startCamera');
const startPhoto = document.getElementById('startPhoto');
const downloadPhoto = document.getElementById('downloadPhoto');
const savePhoto = document.getElementById('savePhoto');
const canvas = document.getElementById('photoStrip');
const ctx = canvas.getContext('2d');
const countdown = document.getElementById('countdown');
const photoCount = document.getElementById('photoCount');
const cameraStatus = document.getElementById('cameraStatus');
const cameraPlaceholder =
    document.getElementById('cameraPlaceholder');
const resultPlaceholder =
    document.getElementById('resultPlaceholder');
const saveStatus = document.getElementById('saveStatus');
const frameSelect = document.getElementById('frameSelect');
const framePreview = document.getElementById('framePreview');
const noFramePreview =
    document.getElementById('noFramePreview');
const selectedPhotoInfo =
    document.getElementById('selectedPhotoInfo');
const detectionStatus =
    document.getElementById('detectionStatus');
const stripPreview =
    document.getElementById('stripPreview');
const stripFrameImage =
    document.getElementById('stripFrameImage');
const stripPreviewPlaceholder =
    document.getElementById('stripPreviewPlaceholder');
const frameItems = document.querySelectorAll('.frame-item');
const frameUseButtons =
    document.querySelectorAll('.frame-use-button');

// ======================================
// VARIABLES
// ======================================

let cameraStream = null;
let photos = [];
let totalPhotos = 4;
let photoSlots = [];
let selectedFrameImage = null;
let stripReady = false;
let isCapturing = false;
let frameReady = true;

// ======================================
// UPDATE FRAME CATALOG
// ======================================

function updateFrameCatalog(selectedId, photoTotal = null) {
    frameItems.forEach(item => {
        const itemId = item.dataset.frameId || '';
        item.classList.toggle(
            'selected',
            itemId === String(selectedId ?? ''));
        const countBadge =
            item.querySelector('.frame-count-badge');
        if (
            countBadge &&
            itemId === String(selectedId ?? '') &&
            photoTotal !== null
        ) {
            countBadge.textContent = photoTotal + ' Shots';
        }
    });
}


// ======================================
// RESET RESULT
// ======================================

function resetResult() {
    photos = [];
    stripReady = false;
    photoCount.textContent = '0 / ' + totalPhotos;
    canvas.style.display = 'none';
    downloadPhoto.disabled = true;
    savePhoto.disabled = true;
    saveStatus.textContent = '';
    countdown.textContent = '';
}


// ======================================
// PREVIEW SELECTED FRAME
// ======================================

function showFramePreview(image = null) {
    canvas.style.display = 'none';
    if (image) {
        stripPreview.style.display = 'flex';
        stripFrameImage.style.display = 'block';
        stripPreviewPlaceholder.style.display = 'none';
        stripFrameImage.src = image.src;
        resultPlaceholder.style.display = 'none';
    } else {
        stripPreview.style.display = 'none';
        stripFrameImage.removeAttribute('src');
        resultPlaceholder.style.display = 'block';
    }
}

// ======================================
// DETECT TRANSPARENT PNG SLOTS
// ======================================

function detectTransparentSlots(image) {
    const width = image.naturalWidth;
    const height = image.naturalHeight;
    const tempCanvas = document.createElement('canvas');
    tempCanvas.width = width;
    tempCanvas.height = height;
    const tempCtx = tempCanvas.getContext('2d', {
        willReadFrequently: true
    });
    tempCtx.drawImage(image, 0, 0);
    const imageData = tempCtx.getImageData(
        0,
        0,
        width,
        height);
    const pixels = imageData.data;
    const totalPixels = width * height;
    const visited = new Uint8Array(totalPixels);
    const queue = new Int32Array(totalPixels);
    const slots = [];
    const alphaThreshold = 10;
    const minArea = Math.max(
        3000,
        Math.floor(totalPixels * 0.0005));
    for (let start = 0; start < totalPixels; start++) {
        const alpha = pixels[start * 4 + 3];
        if (
            visited[start] === 1 ||
            alpha > alphaThreshold
        ) {
            continue;
        }
        let head = 0;
        let tail = 0;
        queue[tail++] = start;
        visited[start] = 1;
        let minX = width;
        let minY = height;
        let maxX = 0;
        let maxY = 0;
        let area = 0;
        while (head < tail) {
            const index = queue[head++];
            const x = index % width;
            const y = Math.floor(index / width);
            area++;
            minX = Math.min(minX, x);
            minY = Math.min(minY, y);
            maxX = Math.max(maxX, x);
            maxY = Math.max(maxY, y);
            // RIGHT
            if (x + 1 < width) {
                const next = index + 1;
                if (
                    visited[next] === 0 &&
                    pixels[next * 4 + 3] <= alphaThreshold
                ) {
                    visited[next] = 1;
                    queue[tail++] = next;
                }
            }
            // LEFT
            if (x > 0) {
                const next = index - 1;
                if (
                    visited[next] === 0 &&
                    pixels[next * 4 + 3] <= alphaThreshold
                ) {
                    visited[next] = 1;
                    queue[tail++] = next;
                }
            }
            // DOWN
            if (y + 1 < height) {
                const next = index + width;
                if (
                    visited[next] === 0 &&
                    pixels[next * 4 + 3] <= alphaThreshold
                ) {
                    visited[next] = 1;
                    queue[tail++] = next;
                }
            }
            // UP
            if (y > 0) {
                const next = index - width;
                if (
                    visited[next] === 0 &&
                    pixels[next * 4 + 3] <= alphaThreshold
                ) {
                    visited[next] = 1;
                    queue[tail++] = next;
                }
            }
        }
        const slotWidth = maxX - minX + 1;
        const slotHeight = maxY - minY + 1;
        const boundingArea = slotWidth * slotHeight;
        const fillRatio = area / boundingArea;
        if (
            area >= minArea &&
            slotWidth >= 30 &&
            slotHeight >= 30 &&
            fillRatio >= 0.65
        ) {
            slots.push({
                x: minX,
                y: minY,
                width: slotWidth,
                height: slotHeight,
                area: area
            });
        }
    }
    slots.sort((a, b) => {
        const centerA = a.y + a.height / 2;
        const centerB = b.y + b.height / 2;
        if (Math.abs(centerA - centerB) < 10) {
            return a.x - b.x;
        }
        return centerA - centerB;
    });
    return slots;
}

// ======================================
// LOAD FRAME IMAGE
// ======================================

function loadFrameImage(src) {
    return new Promise((resolve, reject) => {
        const image = new Image();
        image.onload = function() {
            resolve(image);
        };
        image.onerror = function() {
            reject(new Error('Frame image failed to load.'));
        };
        image.src = src;
    });
}

// ======================================
// UPDATE PHOTO INFO
// ======================================

function updatePhotoInfo() {
    selectedPhotoInfo.textContent =
        'Total photos: ' + totalPhotos;
    photoCount.textContent =
        photos.length + ' / ' + totalPhotos;
}

// ======================================
// CHANGE FRAME
// ======================================

async function changeFrame() {
    if (isCapturing) return;
    resetResult();
    photoSlots = [];
    selectedFrameImage = null;
    const selectedOption =
        frameSelect.options[frameSelect.selectedIndex];
    const framePath = selectedOption.dataset.image;
    frameReady = false;
    startPhoto.disabled = true;
    // NO FRAME
    if (!framePath) {
        totalPhotos = 4;
        updateFrameCatalog('', 4);
        frameReady = true;
        frameReadyUpdate();
        framePreview.style.display = 'none';
        noFramePreview.style.display = 'none';
        showFramePreview(null);
        detectionStatus.textContent =
            'No Frame: Using 4 Photos.';
        return;
    }
    try {
        detectionStatus.textContent =
            'Detecting photo slots...';
        framePreview.src = framePath;
        framePreview.style.display = 'none';
        noFramePreview.style.display = 'none';
        const image = await loadFrameImage(framePath);
        selectedFrameImage = image;
        showFramePreview(image);
        photoSlots = detectTransparentSlots(image);
        if (photoSlots.length === 0) {
            throw new Error(
                'No transparent photo slots found. ' +
                'Please use a PNG frame with transparent areas.');
        }
        totalPhotos = photoSlots.length;
        updateFrameCatalog(frameSelect.value, totalPhotos);
        frameReady = true;
        frameReadyUpdate();
        detectionStatus.textContent =
            'Successfully detected ' +
            totalPhotos +
            ' photo slots.';
    } catch (error) {
        totalPhotos = 0;
        frameReady = false;
        showFramePreview(selectedFrameImage);
        selectedPhotoInfo.textContent =
            'Photo Count: Not Detected';
        detectionStatus.textContent =
            error.message;
        alert(error.message);
    }
}

// ======================================
// FRAME READY UPDATE
// ======================================

function frameReadyUpdate() {
    updatePhotoInfo();
    startPhoto.disabled =
        !cameraStream || !frameReady;
}

// ======================================
// FRAME EVENTS
// ======================================

frameSelect.addEventListener(
    'change',
    changeFrame);
frameUseButtons.forEach(button => {
    button.addEventListener('click', async function() {
        if (isCapturing) return;
        const selectedId = this.dataset.frameId || '';
        frameSelect.value = selectedId;
        updateFrameCatalog(selectedId);
        await changeFrame();
    });
});

// ======================================
// DRAW PHOTO TO FILL SLOT
// ======================================

function drawPhotoCover(photo, slot) {
    const sourceWidth = photo.width;
    const sourceHeight = photo.height;
    const sourceRatio = sourceWidth / sourceHeight;
    const targetRatio = slot.width / slot.height;
    let sx = 0;
    let sy = 0;
    let sw = sourceWidth;
    let sh = sourceHeight;
    if (sourceRatio > targetRatio) {
        sw = sourceHeight * targetRatio;
        sx = (sourceWidth - sw) / 2;
    } else {
        sh = sourceWidth / targetRatio;
        sy = (sourceHeight - sh) / 2;
    }
    ctx.drawImage(
        photo,
        sx,
        sy,
        sw,
        sh,
        slot.x,
        slot.y,
        slot.width,
        slot.height);
}

// ======================================
// LIVE PHOTO STRIP
// ======================================

function updateLiveStrip() {
    if (!photos.length) return;
    if (selectedFrameImage) {
        canvas.width = selectedFrameImage.naturalWidth;
        canvas.height = selectedFrameImage.naturalHeight;
    } else {
        canvas.width = 591;
        canvas.height = 1772;
    }
    ctx.clearRect(
        0,
        0,
        canvas.width,
        canvas.height);
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(
        0,
        0,
        canvas.width,
        canvas.height);
    // WITH FRAME
    if (selectedFrameImage) {
        for (let i = 0; i < photos.length; i++) {
            drawPhotoCover(
                photos[i],
                photoSlots[i]);
        }
        // Frame stays above photos
        ctx.drawImage(
            selectedFrameImage,
            0,
            0,
            canvas.width,
            canvas.height);
    } else {
        // WITHOUT FRAME
        const top = 100;
        const bottom = 100;
        const gap = 20;
        const availableHeight =
            canvas.height -
            top -
            bottom -
            gap * (totalPhotos - 1);
        const photoHeight =
            availableHeight / totalPhotos;
        for (let i = 0; i < photos.length; i++) {
            const y = top + i * (photoHeight + gap);
            drawPhotoCover(
                photos[i],
                {
                    x: 30,
                    y: y,
                    width: canvas.width - 60,
                    height: photoHeight
                }
            );
        }
        ctx.fillStyle = '#d65b91';
        ctx.textAlign = 'center';
        ctx.font = 'bold 30px Arial';
        ctx.fillText(
            'MOKALENS',
            canvas.width / 2,
            50);

    }
    // SHOW LIVE RESULT
    stripPreview.style.display = 'none';
    resultPlaceholder.style.display = 'none';
    canvas.style.display = 'block';
}

// ======================================
// DRAW FINAL PHOTO STRIP
// ======================================

async function drawStrip() {
    if (photos.length !== totalPhotos) {
        throw new Error(
            'The number of photos does not match the frame.');

    }
    // Render final result
    updateLiveStrip();
    stripReady = true;
    downloadPhoto.disabled = false;
    savePhoto.disabled = false;
}

// ======================================
// ACTIVATE CAMERA
// ======================================

async function activateCamera() {
    try {
        if (
            !navigator.mediaDevices ||
            !navigator.mediaDevices.getUserMedia
        ) {
            throw new Error(
                'Browser does not support camera access.');
        }
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: 'user',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: false
        });
        video.srcObject = cameraStream;
        video.style.display = 'block';
        cameraPlaceholder.style.display = 'none';
        cameraStatus.textContent = 'Camera Active';
        startCamera.disabled = true;
        startPhoto.disabled = !frameReady;
    } catch (error) {
        alert(
            'Camera cannot be accessed: ' + error.message);
    }
}

// ======================================
// WAIT
// ======================================

function wait(ms) {
    return new Promise(resolve => {
        setTimeout(resolve, ms);
    });
}

// ======================================
// TAKE ONE PHOTO
// ======================================

async function takeOnePhoto() {
    for (let i = 3; i >= 1; i--) {
        countdown.textContent = i;
        await wait(1000);
    }
    countdown.textContent = 'Smile! ♡';
    await wait(500);
    const photoCanvas = document.createElement('canvas');
    photoCanvas.width = video.videoWidth;
    photoCanvas.height = video.videoHeight;
    const photoContext = photoCanvas.getContext('2d');
    // Mirror front camera
    photoContext.translate(
        photoCanvas.width,
        0);
    photoContext.scale(-1, 1);
    photoContext.drawImage(
        video,
        0,
        0,
        photoCanvas.width,
        photoCanvas.height);
    // Store new photo
    photos.push(photoCanvas);
    // Update progress
    photoCount.textContent =
        photos.length + ' / ' + totalPhotos;
    // SHOW PHOTO IMMEDIATELY
    updateLiveStrip();
}

// ======================================
// START PHOTOBOOTH
// ======================================

async function startPhotobooth() {
    if (
        !cameraStream ||
        isCapturing ||
        !frameReady ||
        totalPhotos <= 0
    ) {
        return;
    }
    isCapturing = true;
    frameSelect.disabled = true;
    startPhoto.disabled = true;
    resetResult();
    try {
        for (let i = 0; i < totalPhotos; i++) {
            await takeOnePhoto();
            countdown.textContent =
                'Photo ' + (i + 1) + ' completed!';
            await wait(700);
        }
        // Finish final strip
        await drawStrip();
        countdown.textContent =
            'Photoshoot completed! ♡';
    } catch (error) {
        alert(error.message);
        countdown.textContent =
            'An error occurred.';
        resetResult();
        showFramePreview(selectedFrameImage);
    } finally {
        isCapturing = false;
        frameSelect.disabled = false;
        startPhoto.disabled = !frameReady;
    }
}

// ======================================
// DOWNLOAD PHOTO
// ======================================
function downloadStrip() {
    if (!stripReady) return;
    const link = document.createElement('a');
    link.download = 'mokalens-photobooth.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}

// ======================================
// SAVE TO GALLERY
// ======================================

async function saveStrip() {
    if (!stripReady) return;
    savePhoto.disabled = true;
    saveStatus.textContent = 'Saving photo...';
    try {
        const response = await fetch('save_photo.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                image: canvas.toDataURL('image/png'),
                frame_id: frameSelect.value || null
            })
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Failed to save photo.');
        }
        saveStatus.textContent =
            'Photo successfully saved to gallery! ♡';
    } catch (error) {
        saveStatus.textContent = error.message;
        savePhoto.disabled = false;
    }
}

// ======================================
// BUTTON EVENTS
// ======================================

startCamera.addEventListener(
    'click',
    activateCamera);
startPhoto.addEventListener(
    'click',
    startPhotobooth);
downloadPhoto.addEventListener(
    'click',
    downloadStrip);
savePhoto.addEventListener(
    'click',
    saveStrip);

// ======================================
// INITIALIZATION
// ======================================

changeFrame();
</script>
