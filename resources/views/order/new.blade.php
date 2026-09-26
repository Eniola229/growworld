@include('components.g-header')
@include('components.nav')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ── Custom Service Picker ─────────────────────────────────────────── */
.service-picker-wrapper { position: relative; }

.service-picker-trigger {
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 10px 14px !important;
    border: 1px solid #dee2e6 !important;
    border-radius: 8px !important;
    background: #ffffff !important;
    background-image: none !important;
    cursor: pointer !important;
    font-size: 14px !important;
    color: #212529 !important;
    text-align: left !important;
    box-shadow: none !important;
    transition: border-color 0.15s, box-shadow 0.15s !important;
    line-height: 1.5 !important;
    appearance: none !important;
    -webkit-appearance: none !important;
}
.service-picker-trigger:hover,
.service-picker-trigger:focus {
    border-color: #adb5bd !important;
    outline: none !important;
    box-shadow: none !important;
    background: #ffffff !important;
    color: #212529 !important;
}
.service-picker-trigger.open {
    border-color: #0d6efd !important;
    box-shadow: 0 0 0 3px rgba(13,110,253,0.12) !important;
    border-radius: 8px 8px 0 0 !important;
    background: #ffffff !important;
}
.service-picker-trigger.no-platform {
    cursor: default !important;
    color: #6c757d !important;
    background: #ffffff !important;
}
.service-picker-trigger .trigger-text {
    flex: 1 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    display: block !important;
    color: #212529 !important;
}
.service-picker-trigger .trigger-text.placeholder { color: #adb5bd !important; }
.service-picker-trigger .trigger-meta {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    flex-shrink: 0 !important;
    margin-left: 10px !important;
}
.service-picker-trigger .trigger-price {
    font-size: 12px !important;
    font-weight: 600 !important;
    color: #0d6efd !important;
    background: #e7f1ff !important;
    padding: 2px 8px !important;
    border-radius: 20px !important;
    white-space: nowrap !important;
}
.service-picker-trigger .trigger-chevron {
    font-size: 11px !important;
    color: #6c757d !important;
    transition: transform 0.2s;
    flex-shrink: 0 !important;
}
.service-picker-trigger.open .trigger-chevron { transform: rotate(180deg); }

/* Dropdown panel */
.service-picker-panel {
    display: none;
    position: absolute;
    left: 0; right: 0; top: 100%;
    z-index: 1000;
    background: #fff;
    border: 1px solid #0d6efd;
    border-top: none;
    border-radius: 0 0 10px 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.10);
    overflow: hidden;
}
.service-picker-panel.open {
    display: block;
    animation: spSlideIn 0.15s ease;
}
@keyframes spSlideIn {
    from { opacity: 0; transform: translateY(-4px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Search bar */
.service-picker-search {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border-bottom: 1px solid #f0f0f0;
    background: #f8f9fa;
}
.service-picker-search i { color: #adb5bd; font-size: 13px; flex-shrink: 0; }
.service-picker-search input {
    flex: 1; border: none; background: transparent;
    outline: none; font-size: 13px; color: #212529;
}
.service-picker-search input::placeholder { color: #adb5bd; }
.sp-count { font-size: 11px; color: #adb5bd; flex-shrink: 0; }

/* List */
.service-picker-list {
    max-height: 300px;
    overflow-y: auto;
    overscroll-behavior: contain;
}
.service-picker-list::-webkit-scrollbar { width: 5px; }
.service-picker-list::-webkit-scrollbar-track { background: #f8f9fa; }
.service-picker-list::-webkit-scrollbar-thumb { background: #dee2e6; border-radius: 10px; }

/* Each item */
.sp-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 14px;
    cursor: pointer;
    transition: background 0.1s;
    border-bottom: 1px solid #f5f5f5;
}
.sp-item:last-child { border-bottom: none; }
.sp-item:hover { background: #f0f7ff; }
.sp-item.selected { background: #e7f1ff; }
.sp-item-name {
    font-size: 13px; color: #212529; flex: 1; line-height: 1.4;
}
.sp-item-name mark {
    background: #fff3cd; color: #212529; border-radius: 2px; padding: 0 1px;
}
.sp-item-right { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }
.sp-item-price {
    font-size: 12px; font-weight: 600; color: #0d6efd;
    background: #e7f1ff; padding: 3px 9px;
    border-radius: 20px; white-space: nowrap;
}
.sp-item.selected .sp-item-price { background: #0d6efd; color: #fff; }
.sp-item-check { font-size: 12px; color: #0d6efd; display: none; }
.sp-item.selected .sp-item-check { display: block; }
.sp-empty { padding: 24px; text-align: center; color: #adb5bd; font-size: 13px; }
.sp-empty i { display: block; font-size: 22px; margin-bottom: 6px; }
</style>

<main class="nxl-container">
    <div class="nxl-content">
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">New Order</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Order</li>
                    <li class="breadcrumb-item">New</li>
                </ul>
            </div>
        </div>

        <div class="main-content">
            @if(session('alert'))
                <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
                    <div class="toast show bg-white shadow-lg border-0" role="alert">
                        <div class="toast-header">
                            <strong class="me-auto text-uppercase">{{ session('alert')['type'] }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                        </div>
                        <div class="toast-body">{{ session('alert')['message'] }}</div>
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Place a New Order</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('order.store') }}">
                                @csrf

                                <!-- 1. Platform Selection -->
                                <div class="mb-4">
                                    <label class="form-label mb-3">Select Platform</label>
                                    <div class="d-flex flex-wrap gap-4" id="platform-container">
                                        @foreach($groupedServices as $platformName => $data)
                                            <button type="button"
                                                    class="btn platform-btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center"
                                                    style="width: 65px; height: 75px; border-radius: 12px; padding: 10px 5px;"
                                                    data-platform="{{ $platformName }}"
                                                    onclick="selectPlatform('{{ $platformName }}')">
                                                <i class="{{ $data['icon'] }} fa-lg" style="margin-bottom: 6px;"></i>
                                                <small class="mt-2" style="font-size: 9px; line-height: 1.1; text-align: center; word-wrap: break-word;">{{ $platformName }}</small>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- 2. Category Selection -->
                                <div class="mb-4" id="category-section" style="display: none;">
                                    <label class="form-label mb-3">Select Category</label>
                                    <div class="d-flex flex-wrap gap-2" id="category-container"></div>
                                </div>

                                <!-- 2b. Server Selection (shown only when services > 10) -->
                                <div class="mb-3" id="server-section" style="display: none;">
                                    <label class="form-label mb-2">Select Server</label>
                                    <div class="d-flex flex-wrap gap-2" id="server-container"></div>
                                    <div class="form-text mt-1">All servers deliver the same result — different speed/quality options.</div>
                                </div>

                                <!-- 3. Service Selection — Custom Picker -->
                                <div class="mb-3">
                                    <label class="form-label">Select Service</label>

                                    <!-- Hidden real select (submitted with form) -->
                                    <select name="service_id" id="service_id" style="display:none;" required>
                                        <option value="">-- select --</option>
                                    </select>

                                    <!-- Custom picker UI -->
                                    <div class="service-picker-wrapper" id="service-picker-wrapper">
                                        <button type="button" class="service-picker-trigger no-platform" id="sp-trigger" onclick="spToggle()">
                                            <span class="trigger-text placeholder" id="sp-trigger-text">👆 Select a platform first</span>
                                            <div class="trigger-meta">
                                                <span class="trigger-price" id="sp-trigger-price" style="display:none;"></span>
                                                <i class="fas fa-chevron-down trigger-chevron"></i>
                                            </div>
                                        </button>
                                        <div class="service-picker-panel" id="sp-panel">
                                            <div class="service-picker-search">
                                                <i class="fas fa-search"></i>
                                                <input type="text" id="sp-search" placeholder="Search services…" oninput="spSearch(this.value)" autocomplete="off">
                                                <span class="sp-count" id="sp-count"></span>
                                            </div>
                                            <div class="service-picker-list" id="sp-list"></div>
                                        </div>
                                    </div>

                                    <div class="form-text mt-1" id="service_info"></div>
                                </div>

                                <!-- Description Button -->
                                <div class="mb-3">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#orderDescription">
                                        <i class="fas fa-info-circle me-1"></i> How to Place Orders
                                    </button>
                                    <div class="collapse mt-3" id="orderDescription">
                                        <div class="card card-body bg-light">
                                            <p class="mb-2">Welcome to t.me/Virextrahq, let help you grow your social media account's.</p>
                                            <p class="mb-2">This section is packed with discounted services just for you. Same powerful results, but way easier on your wallet. 😉</p>
                                            <p class="mb-3">If you're unsure about our services, you can place an order with a very low price to test first before going bigger.</p>
                                            <p class="mb-3">🎵 TikTok • 📸 Instagram • 📱 Telegram • 🎮 Twitch • 📘 Facebook • 🎧 Spotify • 💬 WhatsApp • ▶️ YouTube • ✖️ Twitter • 👾 Discord • 👻 Snapchat • 💼 LinkedIn • 📌 Pinterest</p>
                                            <h6 class="fw-bold mb-2">How to get started immediately</h6>
                                            <ol class="mb-3">
                                                <li>📱 Select a service</li>
                                                <li>🔗 Paste a valid link</li>
                                                <li>🚀 Place the order - delivery starts soon and builds naturally</li>
                                            </ol>
                                            <p class="mb-3">💬 Got questions before ordering? <a href="{{ route('support.index') }}" class="fw-bold">Chat our support</a> or reach us on WhatsApp at <a href="https://wa.me/2348152880128" class="fw-bold" target="_blank">+234 815 288 0128</a> - we reply fast</p>
                                            <div class="alert alert-warning mb-0">
                                                <p class="mb-1">⚠️ Always Keep the post/profile public while delivery runs</p>
                                                <p class="mb-1">✂️ Don't edit or delete the content during delivery</p>
                                                <p class="mb-0">➕ Avoid stacking multiple orders on the same link</p>
                                            </div>
                                            <p class="mt-3 mb-0"><strong>At t.me/Virextrahq, we're all about helping you grow.</strong></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden Service Name -->
                                <input type="hidden" name="service_name" id="service_name">

                                <!-- Link -->
                                <div class="mb-3">
                                    <label class="form-label">Link</label>
                                    <input type="url" name="link" class="form-control" placeholder="https://..." required>
                                    <div class="form-text">Make sure your account is public.</div>
                                </div>

                                <!-- Quantity -->
                                <div class="mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Min: 10" disabled oninput="calculateTotal()">
                                    <div class="form-text" id="quantity_info">Select a service to see limits.</div>
                                </div>

                                <!-- Total Charge Display -->
                                <div class="d-flex justify-content-between align-items-center mb-3 px-3 py-3 rounded-3"
                                     id="charge_alert"
                                     style="border: 1px solid #f7c1c1; background: #fcebeb; transition: all 0.3s ease;">
                                    <div>
                                        <div id="charge_status_text" style="font-size: 13px; font-weight: 500; color: #a32d2d;">
                                            <i class="fas fa-lock me-1"></i> Minimum charge is ₦200
                                        </div>
                                        <small id="charge_hint" style="color: #888;">Increase quantity to continue</small>
                                    </div>
                                    <div class="text-end">
                                        <div style="font-size: 11px; color: #888; margin-bottom: 2px;">Total charge</div>
                                        <h4 class="m-0 fw-bold" id="total_charge_display" style="color: #a32d2d; transition: color 0.3s ease;">
                                            ₦<span id="total_charge">0.00</span>
                                        </h4>
                                    </div>
                                </div>

                                <input type="hidden" name="charge" id="charge" value="0">

                                <!-- Submit Button -->
                                <div class="d-grid">
                                    <button type="submit" id="submit_btn" class="btn btn-lg btn-secondary" disabled
                                            onclick="ttq.track('PlaceAnOrder')" style="transition: all 0.3s ease;">
                                        <i class="fas fa-lock me-2"></i> Place Order — ₦200 minimum
                                    </button>
                                </div>

                                @error('service_id')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@include('components.g-footer')

<script>
const groupedData = {!! json_encode($groupedServices) !!};

const CATEGORY_MAP = [
    { key: 'followers',   label: 'Followers',   icon: 'fas fa-user-plus',   keywords: ['follower', 'follow'] },
    { key: 'subscribers', label: 'Subscribers', icon: 'fas fa-bell',        keywords: ['subscriber', 'subscribe'] },
    { key: 'likes',       label: 'Likes',       icon: 'fas fa-heart',       keywords: ['like', 'heart', 'reaction'] },
    { key: 'views',       label: 'Views',       icon: 'fas fa-eye',         keywords: ['view', 'watch', 'impression', 'reach', 'play', 'stream'] },
    { key: 'comments',    label: 'Comments',    icon: 'fas fa-comment',     keywords: ['comment'] },
    { key: 'shares',      label: 'Shares',      icon: 'fas fa-share-nodes', keywords: ['share', 'retweet', 'repost', 'rt '] },
    { key: 'saves',       label: 'Saves',       icon: 'fas fa-bookmark',    keywords: ['save', 'bookmark', 'favorite'] },
    { key: 'members',     label: 'Members',     icon: 'fas fa-users',       keywords: ['member', 'join', 'group'] },
    { key: 'downloads',   label: 'Downloads',   icon: 'fas fa-download',    keywords: ['download'] },
    { key: 'live',        label: 'Live',        icon: 'fas fa-circle-dot',  keywords: ['live'] },
    { key: 'other',       label: 'Other',       icon: 'fas fa-ellipsis',    keywords: [] },
];

const SERVER_SIZE = 30; // services per server group

let currentPlatform  = null;
let currentCategory  = null;
let currentServiceId = null;
let spServices       = [];
let spOpen           = false;
let allMappedServices = []; // full list before server split
let serverChunks     = [];  // array of arrays

// ── Clean brand name ──────────────────────────────────────────────────────────
function cleanServiceName(name) {
    let s = name.replace(/OGAVIRAL/gi, 'Virextra');
    s = s.replace(/^[\s\-\u2013\u2014|]+|[\s\-\u2013\u2014|]+$/g, '');
    return s.replace(/\s+/g, ' ').trim();
}

// ── Short display name ────────────────────────────────────────────────────────
function shortServiceName(name) {
    let s = cleanServiceName(name);
    s = s.replace(/\[[\w\s\/\-]+\]/g, '');
    s = s.replace(/Speed\s*:\s*[\d\w\-\/]+/gi, '');
    s = s.replace(/[\d]+-[\dKkMm]+\/Day/gi, '');
    s = s.replace(/\b(NEW!?|INSTANT|UHQ|HQ\b|MQ\b|MIX QUALITY|Profiles|South Africaza?)\b/gi, '');
    s = s.replace(/\bMax\s+[\dKkMm,]+\b/gi, '');
    s = s.replace(/\bMin\s*:\s*[\d,]+/gi, '');
    s = s.replace(/[\s|,\-\u2013\u2014]+$/, '').replace(/^[\s|,\-\u2013\u2014]+/, '');
    s = s.replace(/\s{2,}/g, ' ').replace(/\|\s*\|/g, '|');
    return s.trim();
}

// ── Detect category ───────────────────────────────────────────────────────────
function detectCategory(serviceName) {
    const lower = serviceName.toLowerCase();
    for (const cat of CATEGORY_MAP) {
        if (cat.key === 'other') continue;
        if (cat.keywords.some(kw => lower.includes(kw))) return cat.key;
    }
    return 'other';
}

// ── Highlight search match ────────────────────────────────────────────────────
function highlight(text, query) {
    if (!query) return escHtml(text);
    const esc = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    return escHtml(text).replace(new RegExp('(' + esc + ')', 'gi'), '<mark>$1</mark>');
}
function escHtml(t) {
    return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Picker: open / close ──────────────────────────────────────────────────────
function spToggle() {
    if (document.getElementById('sp-trigger').classList.contains('no-platform')) {
        const plat = document.getElementById('platform-container');
        plat.style.transition = 'transform 0.1s';
        plat.style.transform = 'translateX(6px)';
        setTimeout(function(){ plat.style.transform = 'translateX(-6px)'; }, 100);
        setTimeout(function(){ plat.style.transform = 'translateX(4px)'; },  200);
        setTimeout(function(){ plat.style.transform = 'translateX(0)'; },    300);
        return;
    }
    spOpen ? spClose() : spOpen_();
}
function spOpen_() {
    spOpen = true;
    document.getElementById('sp-trigger').classList.add('open');
    document.getElementById('sp-panel').classList.add('open');
    const search = document.getElementById('sp-search');
    search.value = '';
    spRenderItems('');
    setTimeout(function(){ search.focus(); }, 50);
}
function spClose() {
    spOpen = false;
    document.getElementById('sp-trigger').classList.remove('open');
    document.getElementById('sp-panel').classList.remove('open');
}
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('service-picker-wrapper');
    if (wrapper && !wrapper.contains(e.target)) spClose();
});

// ── Render picker list ────────────────────────────────────────────────────────
function spRenderItems(query) {
    const list = document.getElementById('sp-list');
    const countEl = document.getElementById('sp-count');
    const q = (query || '').toLowerCase().trim();
    const filtered = q ? spServices.filter(function(s){ return s.short.toLowerCase().includes(q); }) : spServices;
    countEl.textContent = filtered.length + ' service' + (filtered.length !== 1 ? 's' : '');
    if (filtered.length === 0) {
        list.innerHTML = '<div class="sp-empty"><i class="fas fa-search-minus"></i>No services match "' + escHtml(query) + '"</div>';
        return;
    }
    list.innerHTML = filtered.map(function(s) {
        const sel = s.id == currentServiceId ? 'selected' : '';
        return '<div class="sp-item ' + sel + '" data-id="' + s.id + '" onclick="spSelect(\'' + s.id + '\')">'
            + '<span class="sp-item-name">' + highlight(s.short, query) + '</span>'
            + '<div class="sp-item-right">'
            + '<span class="sp-item-price">&#8358;' + parseFloat(s.price).toFixed(2) + '/1k</span>'
            + '<i class="fas fa-check sp-item-check"></i>'
            + '</div></div>';
    }).join('');
}
function spSearch(val) { spRenderItems(val); }

// ── Select a service ──────────────────────────────────────────────────────────
function spSelect(serviceId) {
    const service = spServices.find(function(s){ return s.id == serviceId; });
    if (!service) return;
    currentServiceId = serviceId;

    document.getElementById('service_id').value = serviceId;
    document.getElementById('service_name').value = service.name;

    const triggerText  = document.getElementById('sp-trigger-text');
    const triggerPrice = document.getElementById('sp-trigger-price');
    triggerText.textContent = service.short;
    triggerText.classList.remove('placeholder');
    triggerPrice.textContent = '\u20a6' + parseFloat(service.price).toFixed(2) + '/1k';
    triggerPrice.style.display = '';

    document.getElementById('service_info').innerHTML =
        'Category: ' + cleanServiceName(service.category) + '&nbsp;&nbsp;|&nbsp;&nbsp;Min: <strong>' + service.min + '</strong>&nbsp;&nbsp;Max: <strong>' + service.max + '</strong>';

    const qty = document.getElementById('quantity');
    qty.disabled = false;
    qty.min = service.min;
    qty.max = service.max;
    qty.placeholder = 'Min: ' + service.min + ' \u2014 Max: ' + service.max;
    qty.value = '';

    document.getElementById('quantity_info').innerHTML =
        'Enter quantity between <strong>' + service.min + '</strong> and <strong>' + service.max + '</strong>.';

    calculateTotal();
    spClose();
}

// ── Server: select a server tab ───────────────────────────────────────────────
function selectServer(idx, chunks) {
    // Update button styles
    document.querySelectorAll('.server-btn').forEach(function(btn) {
        const active = parseInt(btn.dataset.server) === idx;
        btn.classList.toggle('btn-primary', active);
        btn.classList.toggle('btn-outline-secondary', !active);
        const badge = btn.querySelector('.badge');
        if (badge) {
            badge.className = active ? 'badge bg-white text-dark ms-1' : 'badge bg-secondary ms-1';
            badge.style.fontSize = '10px';
        }
    });
    loadServer(idx, chunks);
}

function loadServer(idx, chunks) {
    spServices = chunks[idx];
    loadPickerServices(spServices);

    // Reset service selection
    currentServiceId = null;
    document.getElementById('service_id').value = '';
    const triggerText  = document.getElementById('sp-trigger-text');
    const triggerPrice = document.getElementById('sp-trigger-price');
    triggerText.textContent = '\ud83d\udd3d Click to select a service (' + spServices.length + ' available)';
    triggerText.classList.add('placeholder');
    triggerPrice.style.display = 'none';

    const qty = document.getElementById('quantity');
    qty.disabled = true;
    qty.value = '';
    document.getElementById('service_info').innerText = '';
    document.getElementById('quantity_info').innerText = 'Select a service to see limits.';
    document.getElementById('service_name').value = '';
    updateTotalDisplay(0);
}

// ── Sync hidden <select> options with current spServices ─────────────────────
function loadPickerServices(services) {
    const sel = document.getElementById('service_id');
    sel.innerHTML = '<option value="">-- select --</option>';
    services.forEach(function(s) {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.text  = s.short;
        opt.setAttribute('data-name', s.name);
        opt.setAttribute('data-rate', s.price);
        opt.setAttribute('data-original-rate', s.origRate);
        opt.setAttribute('data-min', s.min);
        opt.setAttribute('data-max', s.max);
        opt.setAttribute('data-category', s.category);
        sel.appendChild(opt);
    });
}

// ── Step 1: Platform selected ─────────────────────────────────────────────────
function selectPlatform(platformName) {
    currentPlatform  = platformName;
    currentCategory  = null;
    currentServiceId = null;

    document.querySelectorAll('.platform-btn').forEach(function(btn) {
        const active = btn.dataset.platform === platformName;
        btn.classList.toggle('btn-primary', active);
        btn.classList.toggle('btn-outline-secondary', !active);
    });

    const services = groupedData[platformName].services;
    const categoryCounts = {};
    services.forEach(function(s) {
        const cat = detectCategory(s.name);
        categoryCounts[cat] = (categoryCounts[cat] || 0) + 1;
    });

    const container = document.getElementById('category-container');
    container.innerHTML = '';

    const allBtn = document.createElement('button');
    allBtn.type = 'button';
    allBtn.className = 'btn btn-sm btn-primary category-btn';
    allBtn.dataset.category = '__all__';
    allBtn.innerHTML = '<i class="fas fa-border-all me-1"></i> All <span class="badge bg-white text-dark ms-1" style="font-size:10px;">' + services.length + '</span>';
    allBtn.onclick = function(){ selectCategory('__all__'); };
    container.appendChild(allBtn);

    CATEGORY_MAP.forEach(function(cat) {
        const count = categoryCounts[cat.key];
        if (!count) return;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm btn-outline-secondary category-btn';
        btn.dataset.category = cat.key;
        btn.innerHTML = '<i class="' + cat.icon + ' me-1"></i> ' + cat.label + ' <span class="badge bg-secondary ms-1" style="font-size:10px;">' + count + '</span>';
        btn.onclick = function(){ selectCategory(cat.key); };
        container.appendChild(btn);
    });

    document.getElementById('category-section').style.display = '';
    selectCategory('__all__');
}

// ── Step 2: Category selected ─────────────────────────────────────────────────
function selectCategory(categoryKey) {
    currentCategory  = categoryKey;
    currentServiceId = null;

    document.querySelectorAll('.category-btn').forEach(function(btn) {
        const active = btn.dataset.category === categoryKey;
        btn.classList.toggle('btn-primary', active);
        btn.classList.toggle('btn-outline-secondary', !active);
        const badge = btn.querySelector('.badge');
        if (badge) {
            badge.className = active ? 'badge bg-white text-dark ms-1' : 'badge bg-secondary ms-1';
            badge.style.fontSize = '10px';
        }
    });

    const allServices = groupedData[currentPlatform].services;
    const filtered = categoryKey === '__all__'
        ? allServices
        : allServices.filter(function(s){ return detectCategory(s.name) === categoryKey; });

    // Map to display objects
    allMappedServices = filtered.map(function(s) {
        return {
            id:       s.service,
            name:     s.name,
            short:    shortServiceName(s.name),
            price:    s.marked_up_price || s.rate,
            origRate: s.rate || s.original_price,
            min:      s.min,
            max:      s.max,
            category: s.category,
        };
    });

    // ── Server splitting ──────────────────────────────────────────────────────
    const serverSection   = document.getElementById('server-section');
    const serverContainer = document.getElementById('server-container');
    serverContainer.innerHTML = '';

    if (allMappedServices.length > SERVER_SIZE) {
        serverChunks = [];
        for (let i = 0; i < allMappedServices.length; i += SERVER_SIZE) {
            serverChunks.push(allMappedServices.slice(i, i + SERVER_SIZE));
        }

        serverChunks.forEach(function(chunk, idx) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm ' + (idx === 0 ? 'btn-primary' : 'btn-outline-secondary') + ' server-btn';
            btn.dataset.server = idx;
            const badgeCls = idx === 0 ? 'bg-white text-dark' : 'bg-secondary';
            btn.innerHTML = '<i class="fas fa-server me-1"></i> Server ' + (idx + 1)
                + ' <span class="badge ' + badgeCls + ' ms-1" style="font-size:10px;">' + chunk.length + '</span>';
            btn.onclick = (function(i, c){ return function(){ selectServer(i, c); }; })(idx, serverChunks);
            serverContainer.appendChild(btn);
        });

        serverSection.style.display = '';
        spServices = serverChunks[0];
    } else {
        serverChunks = [];
        serverSection.style.display = 'none';
        spServices = allMappedServices;
    }

    loadPickerServices(spServices);

    // Reset trigger
    const trigger = document.getElementById('sp-trigger');
    trigger.classList.remove('no-platform');
    const triggerText  = document.getElementById('sp-trigger-text');
    const triggerPrice = document.getElementById('sp-trigger-price');
    triggerText.textContent = '\ud83d\udd3d Click to select a service (' + spServices.length + ' available)';
    triggerText.classList.add('placeholder');
    triggerPrice.style.display = 'none';

    // Reset quantity
    const qty = document.getElementById('quantity');
    qty.disabled = true;
    qty.value = '';
    document.getElementById('service_info').innerText = '';
    document.getElementById('quantity_info').innerText = 'Select a service to see limits.';
    document.getElementById('service_name').value = '';
    updateTotalDisplay(0);
}

// ── Calculate total ───────────────────────────────────────────────────────────
function calculateTotal() {
    if (!currentServiceId) { updateTotalDisplay(0); return; }
    const service = spServices.find(function(s){ return s.id == currentServiceId; });
    if (!service) { updateTotalDisplay(0); return; }

    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const rate     = parseFloat(service.price) || 0;
    const minQty   = parseFloat(service.min) || 0;
    const maxQty   = parseFloat(service.max) || 0;

    let quantityValid = true;
    if (quantity > 0 && (quantity < minQty || quantity > maxQty)) {
        quantityValid = false;
        document.getElementById('quantity_info').innerHTML =
            '<span class="text-danger">Quantity must be between ' + minQty + ' and ' + maxQty + '!</span>';
    } else if (quantity > 0) {
        document.getElementById('quantity_info').innerHTML =
            'Enter quantity between <strong>' + minQty + '</strong> and <strong>' + maxQty + '</strong>.';
    }

    const total = (quantity / 1000) * rate;
    updateTotalDisplay(total, quantityValid, { minQty: minQty, maxQty: maxQty });
}

// ── Update charge display + submit button ─────────────────────────────────────
function updateTotalDisplay(total, quantityValid, limits) {
    const formattedTotal = (total || 0).toFixed(2);
    document.getElementById('total_charge').innerText = formattedTotal;
    document.getElementById('charge').value = formattedTotal;

    const btn          = document.getElementById('submit_btn');
    const alert        = document.getElementById('charge_alert');
    const statusText   = document.getElementById('charge_status_text');
    const hint         = document.getElementById('charge_hint');
    const chargeDisplay = document.getElementById('total_charge_display');

    const chargeOk = total >= 200;
    const qtyOk    = quantityValid !== false;

    if (!qtyOk && limits) {
        alert.style.border     = '1px solid #f7c1c1';
        alert.style.background = '#fcebeb';
        statusText.style.color = '#a32d2d';
        statusText.innerHTML   = '<i class="fas fa-exclamation-triangle me-1"></i> Quantity must be between ' + limits.minQty + ' and ' + limits.maxQty;
        hint.textContent       = 'Fix the quantity to continue';
        hint.style.color       = '#888';
        chargeDisplay.style.color = '#a32d2d';
        btn.disabled = true;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-secondary');
        btn.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> Invalid quantity';

    } else if (!chargeOk) {
        alert.style.border     = '1px solid #f7c1c1';
        alert.style.background = '#fcebeb';
        statusText.style.color = '#a32d2d';
        statusText.innerHTML   = '<i class="fas fa-lock me-1"></i> Minimum charge is \u20a6200';
        hint.textContent       = total > 0 ? '\u20a6' + (200 - total).toFixed(2) + ' more needed' : 'Increase quantity to continue';
        hint.style.color       = '#888';
        chargeDisplay.style.color = '#a32d2d';
        btn.disabled = true;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-secondary');
        btn.innerHTML = '<i class="fas fa-lock me-2"></i> Place Order \u2014 \u20a6200 minimum';

    } else {
        alert.style.border     = '1px solid #c0dd97';
        alert.style.background = '#eaf3de';
        statusText.style.color = '#3b6d11';
        statusText.innerHTML   = '<i class="fas fa-lock-open me-1"></i> Ready to go!';
        hint.textContent       = '';
        hint.style.color       = '#3b6d11';
        chargeDisplay.style.color = '#3b6d11';
        btn.disabled = false;
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-primary');
        btn.innerHTML = '<i class="fas fa-bolt me-2"></i> Place Order';
    }
}
</script>