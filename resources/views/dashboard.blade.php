<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memoline — Home</title>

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
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        button, input, textarea { font: inherit; }
        button { cursor: pointer; }

        .app { min-height: 100vh; }

        /* SIDEBAR */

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
            flex-shrink: 0;
            display: grid;
            place-items: center;
        }

        .brand-logo {
            display: block;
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
            flex-shrink: 0;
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
            flex-shrink: 0;
            border-radius: 50%;
            background: linear-gradient(135deg,#c7b9a0,#728c78);
            display: grid;
            place-items: center;
            color: #18221b;
            font-weight: 700;
        }

        .profile-name { font-size: 12px; font-weight: 600; }
        .profile-sub { color: var(--muted); font-size: 10px; margin-top: 3px; }

        /* MAIN LAYOUT */

        .main {
            margin-left: 245px;
            min-height: 100vh;
            min-width: 0;
            transition: margin-left .28s ease;
        }

        body.sidebar-collapsed .sidebar { transform: translateX(-100%); }
        body.sidebar-collapsed .main { margin-left: 0; }

        .topbar-start {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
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
            line-height: 1;
            transition: .2s;
        }

        .sidebar-toggle:hover {
            background: var(--surface-hover);
            border-color: rgba(168,205,177,.35);
        }

        .sidebar-toggle:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px;
        }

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

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        .breadcrumb span { color: var(--text); }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .search {
            width: 230px;
            max-width: 100%;
            padding: 10px 13px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 9px;
            color: white;
            outline: none;
            font-size: 12px;
        }

        .search:focus { border-color: #789b80; }

        .icon-btn {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: #c4cec7;
            font-size: 16px;
        }

        .content {
            width: 100%;
            max-width: 1500px;
            margin: auto;
            padding: 38px 42px 70px;
        }

        /* PAGE HEADER */

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 29px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 500;
            margin: 0 0 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .add-btn {
            background: var(--green);
            color: #17251b;
            border: 0;
            border-radius: 9px;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .add-btn:hover {
            background: #c2dfc9;
            transform: translateY(-1px);
        }

        /* TABS */

        .main-tabs {
            display: flex;
            gap: 28px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 27px;
        }

        .main-tab {
            position: relative;
            border: 0;
            background: transparent;
            color: #78847c;
            padding: 0 2px 15px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .main-tab:hover { color: #dce8df; }
        .main-tab.active { color: var(--green); }

        .main-tab.active::after {
            content: "";
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--green);
            border-radius: 3px;
        }

        /* FILTERS */

        .feed-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 23px;
        }

        .filters {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .filter {
            padding: 8px 12px;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 7px;
            color: var(--muted);
            font-size: 11px;
            white-space: nowrap;
        }

        .filter:hover { color: white; }

        .filter.active {
            color: #c0dfc8;
            background: var(--green-bg);
            border-color: #344d3c;
        }

        .feed-count {
            color: var(--muted);
            font-size: 11px;
            white-space: nowrap;
        }

        /* MY MEMORIES */

        .memory-grid {
            columns: 4 190px;
            column-gap: 17px;
        }

        .memory-card {
            break-inside: avoid;
            margin-bottom: 20px;
            cursor: pointer;
            outline: none;
        }

        .memory-card:focus-visible .memory-cover-wrap {
            outline: 2px solid var(--green);
            outline-offset: 3px;
        }

        .memory-image {
            display: block;
            width: 100%;
            object-fit: cover;
            border-radius: 10px;
            background: #252d28;
            transition: .3s;
        }

        .memory-card:hover .memory-image { filter: brightness(.78); }

        .memory-info { padding: 10px 2px 2px; }
        .memory-title { font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        .memory-date { color: var(--muted); font-size: 10px; }

        .memory-cover-wrap {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            background: #252d28;
        }

        .memory-cover-wrap .memory-image { margin: 0; }

        .photo-count {
            position: absolute;
            right: 9px;
            bottom: 9px;
            padding: 6px 9px;
            border-radius: 7px;
            background: rgba(10,15,12,.78);
            color: #edf1ed;
            font-size: 10px;
            backdrop-filter: blur(8px);
        }

        .database-empty {
            column-span: all;
            width: 100%;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 35px 18px;
            border: 1px dashed rgba(255,255,255,.12);
            border-radius: 13px;
            background: rgba(255,255,255,.015);
        }

        .database-empty-icon {
            font-size: 34px;
            color: var(--green);
            margin-bottom: 12px;
        }

        .database-empty h3 {
            margin: 0 0 8px;
            color: var(--text);
            font: 500 22px 'Playfair Display',serif;
        }

        .database-empty p {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .empty-add-btn {
            border: 1px solid rgba(168,205,177,.3);
            border-radius: 8px;
            padding: 10px 14px;
            background: var(--green-bg);
            color: #c0dfc8;
            font-size: 11px;
            font-weight: 600;
        }

        /* PEOPLE FEED */

        #peopleView { display: none; }

        .people-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 18px;
            align-items: start;
        }

        .post {
            min-width: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: .25s;
        }

        .post:hover {
            border-color: rgba(168,205,177,.25);
            transform: translateY(-2px);
        }

        .post-image {
            width: 100%;
            display: block;
            object-fit: cover;
            max-height: 330px;
            background: #252d28;
        }

        .post-content { padding: 14px; }

        .post-user {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 13px;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #17251b;
            font-size: 11px;
            font-weight: 700;
            background: linear-gradient(135deg,#d7c4a4,#819b86);
        }

        .user-name { font-size: 11px; font-weight: 600; }
        .post-time { color: var(--muted); font-size: 9px; margin-top: 3px; }

        .post-caption {
            font-size: 12px;
            line-height: 1.7;
            color: #d1d9d2;
            margin-bottom: 13px;
            overflow-wrap: anywhere;
        }

        .post-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-top: 11px;
            border-top: 1px solid var(--border);
        }

        .post-action {
            border: 0;
            background: transparent;
            color: var(--muted);
            padding: 3px 0;
            font-size: 11px;
        }

        .post-action:hover { color: white; }
        .post-action.liked { color: #e99b9b; }

        /* QUOTE CARDS */

        .quote-card {
            min-height: 260px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(145deg,#30483a,#1b2923 75%);
        }

        .quote-mark {
            font-family: 'Playfair Display',serif;
            color: #a8cdb1;
            font-size: 43px;
            line-height: 1;
        }

        .quote-text {
            font-family: 'Playfair Display',serif;
            font-size: 22px;
            line-height: 1.55;
            color: #e8f0e9;
            overflow-wrap: anywhere;
        }

        .quote-author { color: #a8cdb1; font-size: 11px; }

        .quote-card.alt {
            background: linear-gradient(145deg,#3c394a,#24232e 80%);
        }

        .quote-card.alt .quote-author,
        .quote-card.alt .quote-mark { color: #c5b8df; }

        /* EMPTY STATE */

        .empty-state {
            display: none;
            text-align: center;
            padding: 65px 20px;
            color: var(--muted);
            font-size: 13px;
        }

        /* MODALS */

        .overlay {
            position: fixed;
            inset: 0;
            z-index: 200;
            background: rgba(0,0,0,.76);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .overlay.show { display: flex; }

        .modal {
            width: min(460px,100%);
            max-height: 90vh;
            overflow-y: auto;
            background: #1a211e;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 25px;
        }

        .modal h2 {
            font-family: 'Playfair Display',serif;
            font-size: 24px;
            font-weight: 500;
            margin: 0 0 22px;
        }

        .field { margin-bottom: 16px; }

        .field label {
            display: block;
            font-size: 11px;
            color: #a5b0a8;
            margin-bottom: 8px;
        }

        .field input,
        .field textarea,
        .field select {
            width: 100%;
            background: #111715;
            color: white;
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: 8px;
            outline: none;
            font-size: 12px;
        }

        .field textarea { resize: vertical; min-height: 85px; }

        .field input:focus,
        .field textarea:focus,
        .field select:focus { border-color: #789b80; }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 22px;
        }

        .cancel-btn,
        .save-btn {
            padding: 10px 15px;
            border-radius: 8px;
            border: 0;
            font-size: 11px;
        }

        .cancel-btn { background: #29312c; color: #c6d0c8; }
        .save-btn { background: var(--green); color: #17251b; font-weight: 700; }
        .save-btn:disabled { opacity: .6; cursor: wait; }

        .upload-dropzone {
            display: block;
            border: 1px dashed rgba(168,205,177,.35);
            border-radius: 10px;
            padding: 22px 14px;
            text-align: center;
            background: rgba(168,205,177,.035);
            cursor: pointer;
            transition: .2s;
        }

        .upload-dropzone:hover {
            border-color: var(--green);
            background: rgba(168,205,177,.07);
        }

        .upload-dropzone strong {
            display: block;
            color: #dce8df;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .upload-dropzone span {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .upload-dropzone input { display: none; }

        .selected-files {
            margin-top: 11px;
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 8px;
        }

        .selected-file {
            position: relative;
            min-width: 0;
            aspect-ratio: 1;
            border-radius: 7px;
            overflow: hidden;
            background: #111715;
        }

        .selected-file img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .selected-file span {
            position: absolute;
            left: 4px;
            bottom: 4px;
            right: 4px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            color: white;
            font-size: 8px;
            text-shadow: 0 1px 4px #000;
        }

        .upload-note {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
            margin-top: 9px;
        }

        .form-error {
            display: none;
            color: #f0a2a2;
            font-size: 11px;
            margin-top: 8px;
        }

        .success-message {
            margin: 0 0 20px;
            padding: 11px 14px;
            border-radius: 8px;
            color: #c5e4ce;
            background: rgba(65,125,80,.16);
            border: 1px solid rgba(120,180,135,.2);
            font-size: 12px;
        }

        .flash-errors { margin: 0 0 18px; color: #f0a2a2; font-size: 11px; }
        .flash-errors ul { margin: 0; padding-left: 18px; }

        /* SLIDESHOW */

        .preview-image {
            max-width: min(900px,90vw);
            max-height: 82vh;
            border-radius: 10px;
            object-fit: contain;
        }

        .preview-close {
            position: fixed;
            top: 25px;
            right: 30px;
            background: #29312c;
            border: 0;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 20px;
        }

        .slideshow-panel {
            width: min(1050px,94vw);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 13px;
            position: relative;
        }

        .slideshow-image {
            max-width: 100%;
            max-height: 75vh;
            border-radius: 10px;
            object-fit: contain;
            display: block;
        }

        .slideshow-meta { text-align: center; color: #e7eee8; font-size: 12px; }
        .slideshow-date { color: #aab6ad; font-size: 10px; margin-top: 5px; }
        .slideshow-controls { display: flex; align-items: center; gap: 16px; }

        .slide-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: #29312c;
            color: white;
            font-size: 18px;
        }

        .slide-position {
            min-width: 55px;
            text-align: center;
            color: #c5d0c8;
            font-size: 11px;
        }

        /* TABLET */

        @media (max-width:1100px) and (min-width:761px) {
            .sidebar { width: 205px; padding-left: 13px; padding-right: 13px; }
            .main { margin-left: 205px; }
            .content { padding-left: 25px; padding-right: 25px; }
            .topbar { padding-left: 25px; padding-right: 25px; }
            .memory-grid { columns: 3 150px; }
            .people-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }

        /* MOBILE */

        @media (max-width:760px) {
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
                display: flex;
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
                border-radius: 9px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 5px;
                font-size: 9px;
                color: #849087;
            }

            .nav-item.active { background: transparent; color: var(--green); }
            .nav-icon { width: auto; font-size: 19px; line-height: 1; }
            .nav-text { display: block; white-space: nowrap; font-size: 9px; }

            .main {
                margin-left: 0;
                width: 100%;
                padding-bottom: 76px;
            }

            .topbar { height: 60px; padding: 0 15px; gap: 8px; }
            .breadcrumb { font-size: 10px; }
            .top-actions { gap: 7px; }
            .search { width: 145px; min-width: 0; padding: 9px 10px; font-size: 11px; }
            .icon-btn { width: 34px; height: 34px; }

            .content { width: 100%; padding: 25px 16px 35px; }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
                margin-bottom: 25px;
            }

            .page-heading h1 { font-size: 29px; line-height: 1.2; }
            .page-heading p { font-size: 11px; line-height: 1.6; }
            .add-btn { padding: 10px 14px; }
            .main-tabs { gap: 25px; margin-bottom: 22px; }
            .main-tab { font-size: 12px; padding-bottom: 13px; }

            .feed-toolbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .filters { width: 100%; gap: 5px; }
            .filter { padding: 8px 10px; font-size: 10px; }
            .feed-count { font-size: 10px; }

            .memory-grid { columns: 2; column-gap: 12px; }
            .memory-card { margin-bottom: 14px; }
            .memory-image { border-radius: 8px; }
            .memory-title { font-size: 11px; }
            .memory-date { font-size: 9px; }

            .people-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
                gap: 10px;
            }

            .post { border-radius: 9px; }
            .post-content { padding: 10px; }
            .post-caption { font-size: 11px; }
            .post-actions { gap: 10px; }
            .post-action { font-size: 10px; }
            .quote-card { min-height: 220px; padding: 15px; }
            .quote-text { font-size: 17px; }
            .quote-mark { font-size: 34px; }
            .quote-author { font-size: 10px; }
        }

        /* SMALL MOBILE */

        @media (max-width:380px) {
            .topbar { padding: 0 11px; }
            .breadcrumb { font-size: 9px; }
            .search { width: 115px; padding: 9px 8px; }
            .icon-btn { width: 32px; height: 32px; }
            .content { padding: 23px 13px 30px; }
            .page-heading h1 { font-size: 27px; }
            .main-tabs { gap: 22px; }
            .nav-item { gap: 4px; }
            .nav-text { font-size: 8px; }
            .memory-grid { column-gap: 9px; }
            .people-grid { grid-template-columns: 1fr; }
            .quote-card { min-height: 190px; }
        }

        /* LANDSCAPE MOBILE */

        @media (max-height:500px) and (max-width:760px) {
            .sidebar { height: 56px; }
            .nav-item { height: 48px; }
            .main { padding-bottom: 65px; }
        }
    </style>
</head>

<body>
<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="appSidebar">

        <div class="brand">
            <div class="brand-mark">
                <img
                    src="{{ asset('images/memoline-logo.png') }}"
                    alt="Memoline logo"
                    class="brand-logo"
                >
            </div>
            <div class="brand-name">memoline</div>
        </div>

        <div class="nav-label">WORKSPACE</div>

        <nav class="nav-list">
            <a href="{{ route('dashboard') }}" class="nav-item active">
                <span class="nav-icon">⌂</span>
                <span class="nav-text">Home</span>
            </a>

            <a href="#" class="nav-item">
                <span class="nav-icon">▧</span>
                <span class="nav-text">Memories</span>
            </a>

            <a href="#" class="nav-item">
                <span class="nav-icon">▤</span>
                <span class="nav-text">Collections</span>
            </a>

            <a href="#" class="nav-item">
                <span class="nav-icon">♡</span>
                <span class="nav-text">Favorites</span>
            </a>

            <a href="#" class="nav-item">
                <span class="nav-icon">◷</span>
                <span class="nav-text">Timeline</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="profile">
                <div class="avatar">M</div>
                <div class="profile-details">
                    <div class="profile-name">My Space</div>
                    <div class="profile-sub">Personal memories</div>
                </div>
            </div>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <header class="topbar">
            <div class="topbar-start">
                <button
                    type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Hide sidebar"
                    aria-controls="appSidebar"
                    aria-expanded="true"
                    title="Hide sidebar"
                >‹</button>

                <div class="breadcrumb">
                    Workspace / <span>Home</span>
                </div>
            </div>

            <div class="top-actions">
                <input
                    type="search"
                    class="search"
                    id="searchInput"
                    placeholder="Search..."
                >
                <button class="icon-btn" title="Notifications">♧</button>
            </div>
        </header>

        <section class="content">

            @if(session('success'))
                <div class="success-message">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="flash-errors">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- PAGE HEADER -->
            <div class="page-heading">
                <div>
                    <h1 id="pageTitle">My Memories</h1>
                    <p id="pageSubtitle">
                        A little place for everything you want to keep.
                    </p>
                </div>

                <button class="add-btn" id="openCreate">
                    ＋ Add memory
                </button>
            </div>

            <!-- MAIN TABS -->
            <div class="main-tabs">
                <button class="main-tab active" data-tab="mine">
                    My Memories
                </button>

                <button class="main-tab" data-tab="people">
                    People
                </button>
            </div>

            <!-- MY MEMORIES -->
            <section id="myView">

                <div class="feed-toolbar">
                    <div class="filters">
                        <button class="filter active" data-filter="all">All</button>
                        <button class="filter" data-filter="photo">Photos</button>
                        <button class="filter" data-filter="video">Videos</button>
                        <button class="filter" data-filter="quote">Quotes</button>
                    </div>

                    <div class="feed-count" id="myCount">0 memories</div>
                </div>

                <div class="memory-grid" id="memoryGrid">

                    @forelse(($memories ?? collect()) as $memory)
                        @php
                            $firstPhoto = $memory->photos->first();

                            $albumPhotos = $memory->photos->map(function ($photo) {
                                return [
                                    'url' => Storage::url($photo->path),
                                    'date' => ($photo->captured_at ?? $photo->created_at)?->format('F j, Y · H:i'),
                                ];
                            })->values();

                            $displayDate = $firstPhoto?->captured_at ?? $memory->created_at;
                        @endphp

                        @if($firstPhoto)
                            <article
                                class="memory-card"
                                data-type="photo"
                                data-title="{{ strtolower($memory->title) }}"
                                data-photos='{{ $albumPhotos->toJson() }}'
                                data-album-title="{{ $memory->title }}"
                                data-detail-url="{{ route('memories.show', $memory) }}"
                                role="link"
                                tabindex="0"
                                aria-label="Open memory: {{ $memory->title }}"
                            >
                                <div class="memory-cover-wrap">
                                    <img
                                        class="memory-image"
                                        style="height:245px"
                                        src="{{ Storage::url($firstPhoto->path) }}"
                                        alt="{{ $memory->title }}"
                                        loading="lazy"
                                    >

                                    @if($memory->photos->count() > 1)
                                        <span class="photo-count">
                                            ▧ {{ $memory->photos->count() }} photos
                                        </span>
                                    @endif
                                </div>

                                <div class="memory-info">
                                    <div class="memory-title">{{ $memory->title }}</div>
                                    <div class="memory-date">
                                        {{ $displayDate?->format('F j, Y') ?? 'Date not available' }}
                                    </div>
                                </div>
                            </article>
                        @endif

                    @empty
                        <div class="database-empty">
                            <div class="database-empty-icon">▧</div>
                            <h3>Your memories will live here</h3>
                            <p>Start with a photo, or collect several moments in one album.</p>
                            <button
                                type="button"
                                class="empty-add-btn"
                                onclick="document.getElementById('openCreate').click()"
                            >
                                ＋ Create your first memory
                            </button>
                        </div>
                    @endforelse

                </div>
            </section>

            <!-- PEOPLE -->
            <section id="peopleView">

                <div class="feed-toolbar">
                    <div class="filters" id="peopleFilters">
                        <button class="filter active" data-filter="all">For you</button>
                        <button class="filter" data-filter="photo">Photos</button>
                        <button class="filter" data-filter="quote">Quotes</button>
                        <button class="filter" data-filter="story">Stories</button>
                    </div>

                    <div class="feed-count">Community feed</div>
                </div>

                <div class="people-grid" id="peopleGrid">

                    <article class="post" data-type="photo" data-title="A place I could stay forever">
                        <img
                            class="post-image"
                            style="height:230px"
                            src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=700"
                            alt="Lake and mountains"
                        >

                        <div class="post-content">
                            <div class="post-user">
                                <div class="user-avatar">A</div>
                                <div>
                                    <div class="user-name">alexa.m</div>
                                    <div class="post-time">2 hours ago</div>
                                </div>
                            </div>

                            <div class="post-caption">
                                A place I could stay forever. Somewhere between silence and the sound of nature.
                            </div>

                            <div class="post-actions">
                                <button class="post-action like-btn">♡ <span>24</span></button>
                                <button class="post-action comment-btn">○ Comment</button>
                            </div>
                        </div>
                    </article>

                    <article class="post quote-card" data-type="quote" data-title="Some things take time">
                        <div class="quote-mark">“</div>

                        <div class="quote-text">
                            Some things take time. Even the most beautiful flowers need their own season.
                        </div>

                        <div>
                            <div class="quote-author">— written by nara</div>
                            <div class="post-actions">
                                <button class="post-action like-btn">♡ <span>56</span></button>
                                <button class="post-action comment-btn">○ Comment</button>
                            </div>
                        </div>
                    </article>

                    <article class="post" data-type="photo" data-title="Sunday little things">
                        <img
                            class="post-image"
                            style="height:270px"
                            src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=700"
                            alt="Coffee"
                        >

                        <div class="post-content">
                            <div class="post-user">
                                <div class="user-avatar">J</div>
                                <div>
                                    <div class="user-name">june.days</div>
                                    <div class="post-time">5 hours ago</div>
                                </div>
                            </div>

                            <div class="post-caption">
                                Sunday, coffee, and absolutely nowhere to be.
                            </div>

                            <div class="post-actions">
                                <button class="post-action like-btn">♡ <span>18</span></button>
                                <button class="post-action comment-btn">○ Comment</button>
                            </div>
                        </div>
                    </article>

                    <article class="post quote-card alt" data-type="quote" data-title="A collection of moments">
                        <div class="quote-mark">“</div>

                        <div class="quote-text">
                            Maybe a life is just a collection of little moments we never want to forget.
                        </div>

                        <div>
                            <div class="quote-author">— written by elin</div>
                            <div class="post-actions">
                                <button class="post-action like-btn">♡ <span>91</span></button>
                                <button class="post-action comment-btn">○ Comment</button>
                            </div>
                        </div>
                    </article>

                    <article class="post" data-type="photo" data-title="The world after rain">
                        <img
                            class="post-image"
                            style="height:220px"
                            src="https://images.unsplash.com/photo-1439853949127-fa647821eba0?w=700"
                            alt="Nature after rain"
                        >

                        <div class="post-content">
                            <div class="post-user">
                                <div class="user-avatar">R</div>
                                <div>
                                    <div class="user-name">rainy.archive</div>
                                    <div class="post-time">Yesterday</div>
                                </div>
                            </div>

                            <div class="post-caption">
                                The world looks a little softer after the rain.
                            </div>

                            <div class="post-actions">
                                <button class="post-action like-btn">♡ <span>37</span></button>
                                <button class="post-action comment-btn">○ Comment</button>
                            </div>
                        </div>
                    </article>

                    <article class="post" data-type="story" data-title="A letter to my younger self">
                        <div class="post-content">
                            <div class="post-user">
                                <div class="user-avatar">K</div>
                                <div>
                                    <div class="user-name">kira.notes</div>
                                    <div class="post-time">Yesterday</div>
                                </div>
                            </div>

                            <div class="post-caption">
                                A letter to my younger self:
                                <br><br>
                                You don't have to figure everything out today. It's okay to grow slowly. One day, you'll look back and understand why some things had to happen the way they did.
                            </div>

                            <div class="post-actions">
                                <button class="post-action like-btn">♡ <span>42</span></button>
                                <button class="post-action comment-btn">○ Comment</button>
                            </div>
                        </div>
                    </article>

                </div>
            </section>

            <div class="empty-state" id="emptyState">
                Nothing found here.
            </div>

        </section>
    </main>
</div>

<!-- CREATE MEMORY MODAL -->

<div class="overlay" id="createOverlay">
    <div class="modal">
        <h2>Add a memory</h2>

        <form
            id="memoryForm"
            action="{{ route('memories.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="field">
                <label for="memoryTitle">Title</label>
                <input
                    id="memoryTitle"
                    name="title"
                    type="text"
                    maxlength="255"
                    placeholder="Give this moment a name..."
                    required
                >
            </div>

            <div class="field">
                <label>Photos</label>

                <label class="upload-dropzone" for="memoryPhotos">
                    <strong>＋ Choose your photos</strong>
                    <span>
                        Select one or multiple images for this album.<br>
                        JPG, PNG, or WEBP · Maximum 10 MB per photo
                    </span>

                    <input
                        id="memoryPhotos"
                        name="photos[]"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        required
                    >
                </label>

                <div class="selected-files" id="selectedFiles"></div>

                <div class="upload-note">
                    We'll use each photo's original capture date when its metadata is available.
                    Otherwise, the upload date will be used as a fallback.
                </div>

                <div class="form-error" id="photoError"></div>
            </div>

            <div class="field">
                <label for="memoryDescription">A little description (optional)</label>
                <textarea
                    id="memoryDescription"
                    name="story"
                    placeholder="Write something about this moment..."
                ></textarea>
            </div>

            <div class="field">
                <label for="memoryVisibility">Who can see this memory?</label>
                <select id="memoryVisibility" name="visibility" required>
                    <option value="private">Only me · Private</option>
                    <option value="public">Everyone · Public</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-btn" id="closeCreate">Cancel</button>
                <button type="submit" class="save-btn" id="saveMemory">Save memory</button>
            </div>
        </form>
    </div>
</div>

<!-- PEOPLE PHOTO SLIDESHOW -->

<div class="overlay" id="previewOverlay">
    <button
        class="preview-close"
        id="closePreview"
        type="button"
        aria-label="Close"
    >×</button>

    <div class="slideshow-panel">
        <img
            class="slideshow-image"
            id="previewImage"
            src=""
            alt="Memory photo"
        >

        <div class="slideshow-meta">
            <div id="slideTitle"></div>
            <div class="slideshow-date" id="slideDate"></div>
        </div>

        <div class="slideshow-controls">
            <button class="slide-btn" id="previousSlide" type="button" aria-label="Previous photo">‹</button>
            <span class="slide-position" id="slidePosition">1 / 1</span>
            <button class="slide-btn" id="nextSlide" type="button" aria-label="Next photo">›</button>
        </div>
    </div>
</div>

<script>
    const myView = document.getElementById('myView');
    const peopleView = document.getElementById('peopleView');
    const pageTitle = document.getElementById('pageTitle');
    const pageSubtitle = document.getElementById('pageSubtitle');
    const searchInput = document.getElementById('searchInput');
    const emptyState = document.getElementById('emptyState');

    let currentTab = 'mine';
    let myFilter = 'all';
    let peopleFilter = 'all';

    /* MAIN TAB SWITCHING */

    document.querySelectorAll('.main-tab').forEach(button => {
        button.addEventListener('click', () => {
            currentTab = button.dataset.tab;

            document.querySelectorAll('.main-tab').forEach(tab => {
                tab.classList.toggle('active', tab === button);
            });

            const isMine = currentTab === 'mine';

            myView.style.display = isMine ? 'block' : 'none';
            peopleView.style.display = isMine ? 'none' : 'block';

            pageTitle.textContent = isMine ? 'My Memories' : 'People';

            pageSubtitle.textContent = isMine
                ? 'A little place for everything you want to keep.'
                : 'Discover moments, stories, and thoughts from others.';

            document.getElementById('openCreate').textContent =
                isMine ? '＋ Add memory' : '＋ Share a moment';

            searchInput.placeholder = isMine
                ? 'Search your memories...'
                : 'Search people and posts...';

            searchInput.value = '';

            updateDisplay();
        });
    });

    /* FILTERS */

    document.querySelectorAll('#myView .filter').forEach(button => {
        button.addEventListener('click', () => {
            myFilter = button.dataset.filter;

            document.querySelectorAll('#myView .filter').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            updateDisplay();
        });
    });

    document.querySelectorAll('#peopleFilters .filter').forEach(button => {
        button.addEventListener('click', () => {
            peopleFilter = button.dataset.filter;

            document.querySelectorAll('#peopleFilters .filter').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            updateDisplay();
        });
    });

    /* SEARCH AND DISPLAY */

    function updateDisplay() {
        const query = searchInput.value.toLowerCase();
        let visibleCount = 0;

        if (currentTab === 'mine') {
            document.querySelectorAll('.memory-card').forEach(card => {
                const matchesType =
                    myFilter === 'all' || card.dataset.type === myFilter;

                const matchesSearch =
                    card.dataset.title.toLowerCase().includes(query);

                const visible = matchesType && matchesSearch;

                card.style.display = visible ? '' : 'none';

                if (visible) visibleCount++;
            });
        } else {
            document.querySelectorAll('.post').forEach(post => {
                const matchesType =
                    peopleFilter === 'all' || post.dataset.type === peopleFilter;

                const matchesSearch =
                    post.dataset.title.toLowerCase().includes(query);

                const visible = matchesType && matchesSearch;

                post.style.display = visible ? '' : 'none';

                if (visible) visibleCount++;
            });
        }

        const hasMemoryCards =
            document.querySelectorAll('.memory-card').length > 0;

        emptyState.style.display =
            visibleCount === 0 &&
            (currentTab === 'people' || hasMemoryCards)
                ? 'block'
                : 'none';

        if (currentTab === 'mine') {
            document.getElementById('myCount').textContent =
                visibleCount + ' memories';
        }
    }

    searchInput.addEventListener('input', updateDisplay);

    /* LIKE INTERACTION */

    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', () => {
            const count = button.querySelector('span');
            const liked = button.classList.toggle('liked');

            button.firstChild.textContent = liked ? '♥ ' : '♡ ';

            if (count) {
                count.textContent =
                    Number(count.textContent) + (liked ? 1 : -1);
            }
        });
    });

    /* COMMENT DEMO */

    document.querySelectorAll('.comment-btn').forEach(button => {
        button.addEventListener('click', () => {
            alert('Comment feature will be available in the community system.');
        });
    });

    /* PEOPLE PHOTO SLIDESHOW */

    const previewOverlay = document.getElementById('previewOverlay');
    const previewImage = document.getElementById('previewImage');

    let slideshowPhotos = [];
    let slideshowIndex = 0;
    let slideshowTitle = '';

    function renderSlide() {
        if (!slideshowPhotos.length) return;

        const photo = slideshowPhotos[slideshowIndex];

        previewImage.src = photo.url;
        document.getElementById('slideTitle').textContent = slideshowTitle;
        document.getElementById('slideDate').textContent =
            photo.date || 'Capture date unavailable';

        document.getElementById('slidePosition').textContent =
            `${slideshowIndex + 1} / ${slideshowPhotos.length}`;

        document.getElementById('previousSlide').style.visibility =
            slideshowPhotos.length > 1 ? 'visible' : 'hidden';

        document.getElementById('nextSlide').style.visibility =
            slideshowPhotos.length > 1 ? 'visible' : 'hidden';
    }

    function openSlideshow(photos, title = 'Memory') {
        slideshowPhotos = photos;
        slideshowIndex = 0;
        slideshowTitle = title;

        renderSlide();
        previewOverlay.classList.add('show');
    }

    function showPreview(src) {
        openSlideshow([{ url: src, date: '' }], 'Photo');
    }

    function moveSlide(direction) {
        if (!slideshowPhotos.length) return;

        slideshowIndex =
            (slideshowIndex + direction + slideshowPhotos.length) %
            slideshowPhotos.length;

        renderSlide();
    }

    document.getElementById('previousSlide').addEventListener('click', () => {
        moveSlide(-1);
    });

    document.getElementById('nextSlide').addEventListener('click', () => {
        moveSlide(1);
    });

    let touchStartX = 0;

    previewOverlay.addEventListener('touchstart', event => {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });

    previewOverlay.addEventListener('touchend', event => {
        const delta = event.changedTouches[0].screenX - touchStartX;

        if (Math.abs(delta) > 45) {
            moveSlide(delta < 0 ? 1 : -1);
        }
    }, { passive: true });

    /*
       MEMORY CARD NAVIGATION

       Album tidak lagi membuka slideshow.
       Klik kartu akan membuka halaman detail memory.
    */

    document.querySelectorAll('.memory-card').forEach(card => {

        function openMemoryDetail() {
            const detailUrl = card.dataset.detailUrl;

            if (detailUrl) {
                window.location.href = detailUrl;
            }
        }

        card.addEventListener('click', openMemoryDetail);

        card.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openMemoryDetail();
            }
        });

    });

    /*
       PEOPLE IMAGE PREVIEW

       Slideshow tetap aktif untuk gambar di People.
    */

    document.querySelectorAll('.post-image').forEach(image => {
        image.addEventListener('click', () => {
            showPreview(image.src);
        });

        image.style.cursor = 'pointer';
    });

    document.getElementById('closePreview').addEventListener('click', () => {
        previewOverlay.classList.remove('show');
        previewImage.src = '';
    });

    previewOverlay.addEventListener('click', event => {
        if (event.target === previewOverlay) {
            previewOverlay.classList.remove('show');
            previewImage.src = '';
        }
    });

    document.addEventListener('keydown', event => {
        if (!previewOverlay.classList.contains('show')) return;

        if (event.key === 'Escape') {
            previewOverlay.classList.remove('show');
            previewImage.src = '';
        }

        if (event.key === 'ArrowLeft') moveSlide(-1);
        if (event.key === 'ArrowRight') moveSlide(1);
    });

    /* CREATE MEMORY / MULTI PHOTO UPLOAD */

    const createOverlay = document.getElementById('createOverlay');
    const memoryForm = document.getElementById('memoryForm');
    const photoInput = document.getElementById('memoryPhotos');
    const selectedFiles = document.getElementById('selectedFiles');
    const photoError = document.getElementById('photoError');

    document.getElementById('openCreate').addEventListener('click', () => {
        if (currentTab === 'people') {
            alert('Community sharing will be available when user accounts are connected.');
            return;
        }

        createOverlay.classList.add('show');
    });

    document.getElementById('closeCreate').addEventListener('click', () => {
        createOverlay.classList.remove('show');
    });

    createOverlay.addEventListener('click', event => {
        if (event.target === createOverlay) {
            createOverlay.classList.remove('show');
        }
    });

    photoInput.addEventListener('change', () => {
        selectedFiles.innerHTML = '';
        photoError.style.display = 'none';

        const files = Array.from(photoInput.files || []);

        const invalid = files.find(file => !file.type.startsWith('image/'));
        const tooLarge = files.find(file => file.size > 10 * 1024 * 1024);

        if (invalid) {
            photoError.textContent = 'Please select image files only.';
            photoError.style.display = 'block';
            photoInput.value = '';
            return;
        }

        if (tooLarge) {
            photoError.textContent = 'Each photo must be 10 MB or smaller.';
            photoError.style.display = 'block';
            photoInput.value = '';
            return;
        }

        files.forEach(file => {
            const item = document.createElement('div');
            item.className = 'selected-file';

            const image = document.createElement('img');
            const objectUrl = URL.createObjectURL(file);

            image.src = objectUrl;
            image.alt = file.name;

            image.onload = () => URL.revokeObjectURL(objectUrl);

            const name = document.createElement('span');
            name.textContent = file.name;

            item.append(image, name);
            selectedFiles.appendChild(item);
        });
    });

    memoryForm.addEventListener('submit', event => {
        const files = Array.from(photoInput.files || []);

        if (!files.length) {
            event.preventDefault();

            photoError.textContent =
                'Choose at least one photo for your memory.';

            photoError.style.display = 'block';
            return;
        }

        const submitButton = document.getElementById('saveMemory');

        submitButton.disabled = true;
        submitButton.textContent = 'Saving...';
    });

    /* DESKTOP SIDEBAR TOGGLE */

    const sidebarToggle = document.getElementById('sidebarToggle');
    const desktopSidebarQuery = window.matchMedia('(min-width: 761px)');

    function setSidebarCollapsed(collapsed, savePreference = true) {
        if (!desktopSidebarQuery.matches) {
            document.body.classList.remove('sidebar-collapsed');
            return;
        }

        document.body.classList.toggle('sidebar-collapsed', collapsed);

        if (sidebarToggle) {
            sidebarToggle.textContent = collapsed ? '›' : '‹';

            sidebarToggle.setAttribute(
                'aria-expanded',
                String(!collapsed)
            );

            sidebarToggle.setAttribute(
                'aria-label',
                collapsed ? 'Show sidebar' : 'Hide sidebar'
            );

            sidebarToggle.title =
                collapsed ? 'Show sidebar' : 'Hide sidebar';
        }

        if (savePreference) {
            try {
                localStorage.setItem(
                    'memoline-sidebar-collapsed',
                    collapsed ? '1' : '0'
                );
            } catch (error) {
                // Sidebar toggle still works if storage is unavailable.
            }
        }
    }

    if (sidebarToggle) {
        let savedSidebarState = false;

        try {
            savedSidebarState =
                localStorage.getItem('memoline-sidebar-collapsed') === '1';
        } catch (error) {
            savedSidebarState = false;
        }

        setSidebarCollapsed(savedSidebarState, false);

        sidebarToggle.addEventListener('click', () => {
            const isCollapsed =
                document.body.classList.contains('sidebar-collapsed');

            setSidebarCollapsed(!isCollapsed);
        });

        desktopSidebarQuery.addEventListener('change', event => {
            if (!event.matches) {
                document.body.classList.remove('sidebar-collapsed');
            } else {
                let shouldCollapse = false;

                try {
                    shouldCollapse =
                        localStorage.getItem('memoline-sidebar-collapsed') === '1';
                } catch (error) {
                    shouldCollapse = false;
                }

                setSidebarCollapsed(shouldCollapse, false);
            }
        });
    }

    /* INITIALIZE */

    updateDisplay();
</script>

</body>
</html>