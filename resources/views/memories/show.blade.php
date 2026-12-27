<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $memory->title }} — Memoline</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #101413;
            --sidebar: #141a17;
            --surface: #1a211e;
            --surface-hover: #222c26;
            --border: rgba(255,255,255,.075);
            --text: #edf1ed;
            --muted: #849087;
            --green: #a8cdb1;
            --green-bg: #293d30;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, a { font: inherit; }
        button { cursor: pointer; }

        .sidebar {
            width: 245px;
            position: fixed;
            inset: 0 auto 0 0;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 20;
            transition: transform .28s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 52px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 0 9px rgba(220,238,224,.16));
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
        }

        .nav-label {
            color: #68746c;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            border-radius: 9px;
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .nav-item:hover {
            color: white;
            background: rgba(255,255,255,.04);
        }

        .nav-item.active {
            background: var(--green-bg);
            color: #c0dfc8;
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom { margin-top: auto; }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 8px 0;
            border-top: 1px solid var(--border);
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg,#c7b9a0,#728c78);
            display: grid;
            place-items: center;
            color: #18221b;
            font-weight: 700;
        }

        .profile-name { font-size: 12px; font-weight: 600; }
        .profile-sub { color: var(--muted); font-size: 10px; margin-top: 3px; }

        .main {
            margin-left: 245px;
            min-height: 100vh;
            min-width: 0;
            transition: margin-left .28s ease;
        }

        body.sidebar-collapsed .sidebar { transform: translateX(-100%); }
        body.sidebar-collapsed .main { margin-left: 0; }

        .topbar {
            height: 72px;
            padding: 0 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(16,20,19,.92);
            backdrop-filter: blur(15px);
        }

        .topbar-start {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .sidebar-toggle {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: inline-grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            color: #dce7de;
            font-size: 19px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb span { color: var(--text); }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search {
            width: 230px;
            padding: 10px 13px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 9px;
            color: white;
            outline: none;
            font-size: 12px;
        }

        .icon-btn {
            width: 37px;
            height: 37px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: #c4cec7;
        }

        .content {
            width: 100%;
            max-width: 1500px;
            margin: auto;
            padding: 38px 42px 70px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 30px;
            transition: .2s;
        }

        .back-link:hover { color: var(--green); }

        .memory-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--green);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            font-size: clamp(30px,4vw,45px);
            margin: 0 0 12px;
            overflow-wrap: anywhere;
        }

        .memory-meta {
            color: var(--muted);
            font-size: 11px;
        }

        .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 15px;
            background: var(--surface);
            color: #dce8df;
            font-size: 11px;
            transition: .2s;
        }

        .action-btn:hover { background: var(--surface-hover); }

        .action-delete {
            color: #e8a2a2;
            background: rgba(160,65,65,.08);
            border-color: rgba(220,100,100,.15);
        }

        .story-section {
            max-width: 760px;
            margin: 0 0 35px;
            padding: 21px 23px;
            background: rgba(255,255,255,.025);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .story-label {
            color: var(--green);
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .story {
            color: #cbd5ce;
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .gallery-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 35px 0 18px;
        }

        .gallery-heading h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            font-size: 23px;
            margin: 0;
        }

        .gallery-heading span {
            color: var(--muted);
            font-size: 11px;
        }

        .photo-grid {
            columns: 4 190px;
            column-gap: 17px;
        }

        .photo-item {
            break-inside: avoid;
            margin-bottom: 17px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            background: var(--surface);
        }

        .photo-item img {
            width: 100%;
            display: block;
            object-fit: cover;
            transition: transform .4s, filter .3s;
        }

        .photo-item:hover img {
            transform: scale(1.035);
            filter: brightness(.8);
        }

        .photo-date {
            padding: 9px 10px;
            color: var(--muted);
            font-size: 10px;
        }

        .viewer {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,.94);
            backdrop-filter: blur(10px);
            padding: 25px;
        }

        .viewer.show { display: flex; }

        .viewer img {
            max-width: 90%;
            max-height: 78vh;
            object-fit: contain;
            border-radius: 9px;
        }

        .viewer-close {
            position: absolute;
            top: 22px;
            right: 25px;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: var(--surface);
            color: white;
            font-size: 22px;
        }

        .viewer-controls {
            position: absolute;
            bottom: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .viewer-controls button {
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: var(--surface);
            color: white;
            font-size: 19px;
        }

        .viewer-position {
            color: #dce8df;
            font-size: 11px;
        }

        @media(max-width:1100px) and (min-width:761px) {
            .sidebar { width: 205px; padding-inline: 13px; }
            .main { margin-left: 205px; }
            .content { padding-inline: 25px; }
            .topbar { padding-inline: 25px; }
            .photo-grid { columns: 3 150px; }
        }

        @media(max-width:760px) {
            body.sidebar-collapsed .sidebar { transform: none; }
            body.sidebar-collapsed .main { margin-left: 0; }
            .sidebar-toggle { display: none; }
            .topbar-start { gap: 0; }

            .sidebar {
                position: fixed;
                inset: auto 0 0 0;
                width: 100%;
                height: 66px;
                padding: 4px 5px;
                background: rgba(20,26,23,.97);
                border-top: 1px solid var(--border);
                border-right: none;
                display: block;
                backdrop-filter: blur(18px);
                z-index: 100;
            }

            .brand, .nav-label, .sidebar-bottom { display: none; }

            .nav-list {
                height: 100%;
                flex-direction: row;
                align-items: center;
                justify-content: space-around;
                gap: 3px;
            }

            .nav-item {
                flex: 1;
                min-width: 0;
                height: 56px;
                padding: 5px 2px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 5px;
                font-size: 9px;
            }

            .nav-icon { width: auto; font-size: 19px; }
            .main { margin-left: 0; padding-bottom: 76px; }

            .topbar {
                height: 60px;
                padding: 0 15px;
            }

            .breadcrumb { font-size: 10px; }
            .search { width: 145px; font-size: 11px; }
            .content { padding: 25px 16px 35px; }

            .memory-header {
                flex-direction: column;
                gap: 18px;
            }

            .actions { width: 100%; }
            .action-btn { flex: 1; }

            .photo-grid { columns: 2; column-gap: 12px; }
            .photo-item { margin-bottom: 13px; }
            .story-section { padding: 17px; }
        }

        @media(max-width:380px) {
            .topbar { padding-inline: 11px; }
            .search { width: 115px; }
            .content { padding-inline: 13px; }
            .photo-grid { column-gap: 9px; }
        }
    </style>
</head>

<body>
<aside class="sidebar" id="appSidebar">
    <div class="brand">
        <div class="brand-mark">
            <img src="{{ asset('images/memoline-logo.png') }}" class="brand-logo" alt="Memoline">
        </div>
        <div class="brand-name">memoline</div>
    </div>

    <div class="nav-label">WORKSPACE</div>

    <nav class="nav-list">
        <a href="{{ route('dashboard') }}" class="nav-item">
            <span class="nav-icon">⌂</span>
            <span>Home</span>
        </a>
        <a href="{{ route('dashboard') }}" class="nav-item active">
            <span class="nav-icon">▧</span>
            <span>Memories</span>
        </a>
        <a href="{{ route('dashboard') }}" class="nav-item">
            <span class="nav-icon">▤</span>
            <span>Collections</span>
        </a>
        <a href="{{ route('dashboard') }}" class="nav-item">
            <span class="nav-icon">♡</span>
            <span>Favorites</span>
        </a>
        <a href="{{ route('dashboard') }}" class="nav-item">
            <span class="nav-icon">◷</span>
            <span>Timeline</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="profile">
            <div class="avatar">M</div>
            <div>
                <div class="profile-name">My Space</div>
                <div class="profile-sub">Personal memories</div>
            </div>
        </div>
    </div>
</aside>

<main class="main">
    <header class="topbar">
        <div class="topbar-start">
            <button class="sidebar-toggle" id="sidebarToggle" type="button">‹</button>
            <div class="breadcrumb">
                Workspace / Memories / <span>Detail</span>
            </div>
        </div>

        <div class="top-actions">
            <input class="search" type="search" placeholder="Search..." disabled>
            <button class="icon-btn" type="button" title="Notifications">♧</button>
        </div>
    </header>

    <section class="content">
        <a href="{{ route('dashboard') }}" class="back-link">
            ← Back to My Memories
        </a>

        <div class="memory-header">
            <div>
                <div class="eyebrow">A moment worth keeping</div>
                <h1>{{ $memory->title }}</h1>
                <div class="memory-meta">
                    {{ $memory->created_at->format('F j, Y') }}
                    &nbsp; · &nbsp;
                    {{ $memory->photos->count() }} photos
                    &nbsp; · &nbsp;
                    {{ ucfirst($memory->visibility) }}
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('memories.edit', $memory) }}" class="action-btn">
                    ✎ Edit memory
                </a>

                <form action="{{ route('memories.destroy', $memory) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this memory?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="action-btn action-delete">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        @if($memory->story)
            <div class="story-section">
                <div class="story-label">The story behind it</div>
                <div class="story">{{ $memory->story }}</div>
            </div>
        @endif

        <div class="gallery-heading">
            <h2>Captured moments</h2>
            <span>{{ $memory->photos->count() }} photographs</span>
        </div>

        <div class="photo-grid">
            @foreach($memory->photos as $index => $photo)
                <div class="photo-item"
                     onclick="openViewer({{ $index }})">
                    <img
                        src="{{ Storage::url($photo->path) }}"
                        alt="{{ $memory->title }}"
                        loading="lazy"
                    >

                    <div class="photo-date">
                        {{ ($photo->captured_at ?? $photo->created_at)?->format('F j, Y · H:i') ?? 'Date unavailable' }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</main>

<div class="viewer" id="photoViewer">
    <button class="viewer-close" type="button" onclick="closeViewer()">×</button>

    <img id="viewerImage" src="" alt="Memory photo">

    <div class="viewer-controls">
        <button type="button" onclick="moveViewer(-1)">‹</button>
        <span class="viewer-position" id="viewerPosition"></span>
        <button type="button" onclick="moveViewer(1)">›</button>
    </div>
</div>

<script>
    const photos = @json(
        $memory->photos->map(fn($photo) => Storage::url($photo->path))->values()
    );

    let currentPhoto = 0;

    function openViewer(index) {
        currentPhoto = index;
        renderViewer();

        document.getElementById('photoViewer').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function renderViewer() {
        if (!photos.length) return;

        document.getElementById('viewerImage').src = photos[currentPhoto];
        document.getElementById('viewerPosition').textContent =
            `${currentPhoto + 1} / ${photos.length}`;
    }

    function moveViewer(direction) {
        if (photos.length < 2) return;

        currentPhoto = (currentPhoto + direction + photos.length) % photos.length;
        renderViewer();
    }

    function closeViewer() {
        document.getElementById('photoViewer').classList.remove('show');
        document.getElementById('viewerImage').src = '';
        document.body.style.overflow = '';
    }

    document.getElementById('photoViewer').addEventListener('click', event => {
        if (event.target.id === 'photoViewer') closeViewer();
    });

    document.addEventListener('keydown', event => {
        if (!document.getElementById('photoViewer').classList.contains('show')) return;

        if (event.key === 'Escape') closeViewer();
        if (event.key === 'ArrowLeft') moveViewer(-1);
        if (event.key === 'ArrowRight') moveViewer(1);
    });

    const sidebarToggle = document.getElementById('sidebarToggle');
    const desktopQuery = window.matchMedia('(min-width: 761px)');

    function setSidebar(collapsed, save = true) {
        if (!desktopQuery.matches) {
            document.body.classList.remove('sidebar-collapsed');
            return;
        }

        document.body.classList.toggle('sidebar-collapsed', collapsed);

        sidebarToggle.textContent = collapsed ? '›' : '‹';
        sidebarToggle.setAttribute('aria-expanded', String(!collapsed));

        if (save) {
            try {
                localStorage.setItem('memoline-sidebar-collapsed', collapsed ? '1' : '0');
            } catch (error) {}
        }
    }

    let saved = false;

    try {
        saved = localStorage.getItem('memoline-sidebar-collapsed') === '1';
    } catch (error) {}

    setSidebar(saved, false);

    sidebarToggle.addEventListener('click', () => {
        setSidebar(!document.body.classList.contains('sidebar-collapsed'));
    });

    desktopQuery.addEventListener('change', event => {
        if (!event.matches) {
            document.body.classList.remove('sidebar-collapsed');
        } else {
            let collapsed = false;
            try {
                collapsed = localStorage.getItem('memoline-sidebar-collapsed') === '1';
            } catch (error) {}
            setSidebar(collapsed, false);
        }
    });
</script>
</body>
</html>