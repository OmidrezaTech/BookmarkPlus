<?php
// db.php
$host = 'localhost';
$dbname = 'bookmarkplus';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("خطا در اتصال به دیتابیس: " . $e->getMessage());
}

$message = '';
$folders = [];
$links = [];

try {
    $stmt = $pdo->query("SELECT * FROM folders ORDER BY id DESC");
    $folders = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT * FROM links ORDER BY id DESC");
    $links = $stmt->fetchAll();
} catch (PDOException $e) {
    $message = "خطا در اتصال به دیتابیس.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_folder'])) {
    $name = trim($_POST['folder_name']);
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO folders (name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_folder'])) {
    $id = $_POST['folder_id'];
    $name = trim($_POST['folder_name']);
    if (!empty($name) && !empty($id)) {
        $stmt = $pdo->prepare("UPDATE folders SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_link'])) {
    $title = trim($_POST['link_title']);
    $url = trim($_POST['link_url']);
    $folderId = !empty($_POST['link_folder']) ? $_POST['link_folder'] : null;

    if (!empty($title) && !empty($url)) {
        if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
            $url = "https://" . $url;
        }
        $stmt = $pdo->prepare("INSERT INTO links (title, url, folder_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $url, $folderId]);
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_link'])) {
    $id = $_POST['link_id'];
    $title = trim($_POST['link_title']);
    $url = trim($_POST['link_url']);
    $folderId = !empty($_POST['link_folder']) ? $_POST['link_folder'] : null;

    if (!empty($title) && !empty($url) && !empty($id)) {
        if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
            $url = "https://" . $url;
        }
        $stmt = $pdo->prepare("UPDATE links SET title = ?, url = ?, folder_id = ? WHERE id = ?");
        $stmt->execute([$title, $url, $folderId, $id]);
        header("Location: index.php");
        exit;
    }
}

if (isset($_GET['delete_folder'])) {
    $id = $_GET['delete_folder'];
    $stmt = $pdo->prepare("DELETE FROM folders WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete_link'])) {
    $id = $_GET['delete_link'];
    $stmt = $pdo->prepare("DELETE FROM links WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

$php_folders_json = json_encode($folders);
$php_links_json = json_encode($links);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوکمارک پلاس</title>
    <style>
        /* --- تنظیمات کلی --- */
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f3f4f6;
            --bg-card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --border: #e5e7eb;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; outline: none; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            background: var(--bg-card);
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }

        h1 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .controls {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            padding: 10px 15px;
            border: 2px solid var(--border);
            border-radius: 10px;
            width: 250px;
            font-size: 0.95rem;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover { background-color: var(--primary-hover); }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover { background-color: #d1d5db; }

        /* --- گرید نشانک‌ها --- */
        .folder-section {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .folder-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            border-bottom: 2px solid #f3f4f6;
            margin-bottom: 20px;
        }

        .folder-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .badge {
            background: #e0e7ff;
            color: var(--primary);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .bookmarks-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        /* --- کارت (اصلاح شده) --- */
        .bookmark-card {
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: all 0.2s ease;
            position: relative;
            height: 100%;
        }

        .bookmark-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-color: var(--primary);
            background: white;
        }

        .bookmark-link {
            text-decoration: none;
            color: inherit;
            font-weight: 700;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .bookmark-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        .bookmark-url {
            font-size: 0.75rem;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-actions {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px solid #f3f4f6;
        }

        /* دکمه‌های آیکون */
        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            padding: 5px;
            border-radius: 4px;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
        }

        .icon-btn:hover { background: #e5e7eb; }
        .icon-btn.delete:hover { background: #fee2e2; color: var(--danger); }
        .icon-btn.edit:hover { background: #dbeafe; color: var(--primary); }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.show {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            transform: scale(0.9);
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal.show .modal-content { transform: scale(1); }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 { margin: 0; font-size: 1.5rem; color: var(--text-main); }

        .close-btn {
            background: #f3f4f6;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
        }

        .close-btn:hover { background: #e5e7eb; color: var(--danger); }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-main);
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
        }

        .form-group input:focus, .form-group select:focus { border-color: var(--primary); }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        @media (max-width: 900px) {
            .bookmarks-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 600px) {
            .bookmarks-grid { grid-template-columns: repeat(2, 1fr); }
            header { flex-direction: column; align-items: stretch; text-align: center; }
            .controls { flex-direction: column; }
            .search-box { width: 100%; }
            button { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>🔖 بوکمارک پلاس</h1>
        <div class="controls">
            <input type="text" id="searchInput" class="search-box" placeholder="🔍 جستجو...">
            <button class="btn-primary" onclick="openModal('folderModal')">+ پوشه جدید</button>
            <button class="btn-primary" onclick="openModal('linkModal')">+ لینک جدید</button>
        </div>
    </header>

    <div id="bookmarksContainer"></div>
</div>

<div id="folderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="folderModalTitle">📂 پوشه جدید</h3>
            <button class="close-btn" onclick="closeModal('folderModal')">&times;</button>
        </div>
        <form action="index.php" method="POST">
            <input type="hidden" name="folder_id" id="folder_id">
            <div class="form-group">
                <label>نام پوشه</label>
                <input type="text" name="folder_name" id="folder_name_input" placeholder="نام پوشه را وارد کنید" required autofocus>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeModal('folderModal')">انصراف</button>
                <button type="submit" name="add_folder" id="folder_submit_btn" class="btn-primary">ذخیره</button>
            </div>
        </form>
    </div>
</div>

<div id="linkModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="linkModalTitle">🔗 لینک جدید</h3>
            <button class="close-btn" onclick="closeModal('linkModal')">&times;</button>
        </div>
        <form action="index.php" method="POST">
            <input type="hidden" name="link_id" id="link_id">
            <div class="form-group">
                <label>عنوان سایت</label>
                <input type="text" name="link_title" id="link_title_input" placeholder="مثلاً: گوگل" required>
            </div>
            <div class="form-group">
                <label>آدرس (URL)</label>
                <input type="url" name="link_url" id="link_url_input" placeholder="https://example.com" required>
            </div>
            <div class="form-group">
                <label>انتخاب پوشه</label>
                <select name="link_folder" id="linkFolderSelect">
                    <option value="">-- بدون پوشه --</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeModal('linkModal')">انصراف</button>
                <button type="submit" name="add_link" id="link_submit_btn" class="btn-primary">ذخیره</button>
            </div>
        </form>
    </div>
</div>

<script>
    const dbData = {
        folders: <?php echo $php_folders_json; ?>,
        links: <?php echo $php_links_json; ?>
    };

    function renderBookmarks() {
        const container = document.getElementById('bookmarksContainer');
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        container.innerHTML = '';

        const filteredLinks = dbData.links.filter(link =>
            link.title.toLowerCase().includes(searchTerm) ||
            link.url.toLowerCase().includes(searchTerm)
        );

        const soloLinks = filteredLinks.filter(l => !l.folder_id);
        if (soloLinks.length > 0) {
            container.innerHTML += createSectionHTML('لینک‌های عمومی', soloLinks, null);
        }

        dbData.folders.forEach(folder => {
            const linksInFolder = filteredLinks.filter(l => l.folder_id == folder.id);
            if (searchTerm && linksInFolder.length === 0) return;

            container.innerHTML += createSectionHTML(folder.name, linksInFolder, folder.id);
        });

        if (container.innerHTML === '') {
            container.innerHTML = '<div class="empty-state">هیچ موردی یافت نشد.</div>';
        }
    }

    function createSectionHTML(title, links, folderId) {
        let linksHTML = links.map(link => `
            <div class="bookmark-card">
                <a href="${link.url}" target="_blank" class="bookmark-link">
                    ${link.title}
                </a>

                <div class="bookmark-url">${link.url}</div>

                <div class="card-actions">
                    <button class="icon-btn edit" onclick="openEditLink(${link.id}, '${link.title.replace(/'/g, "\\'")}', '${link.url}', ${link.folder_id})" title="ویرایش">✏️</button>

                    <a href="index.php?delete_link=${link.id}" class="icon-btn delete" onclick="return confirm('حذف شود؟')" title="حذف">🗑️</a>
                </div>
            </div>
        `).join('');

        let folderActions = '';
        if (folderId) {
            folderActions = `
                <div style="display:flex; gap:10px;">
                    <button class="icon-btn edit" onclick="openEditFolder(${folderId}, '${title.replace(/'/g, "\\'")}')" title="ویرایش پوشه">✏️</button>
                    <a href="index.php?delete_folder=${folderId}" class="icon-btn delete" onclick="return confirm('پوشه حذف شود؟')" title="حذف پوشه">🗑️</a>
                </div>
            `;
        }

        return `
            <div class="folder-section">
                <div class="folder-header">
                    <span class="folder-title">${title} <span class="badge">${links.length}</span></span>
                    <div>${folderActions}</div>
                </div>
                <div class="bookmarks-grid">
                    ${linksHTML || '<div style="color:#999; grid-column: 1/-1; text-align:center;">خالی</div>'}
                </div>
            </div>
        `;
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.add('show'), 10);

            if (modalId === 'linkModal') {
                populateFolderSelect();
            }
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            setTimeout(() => { modal.style.display = 'none'; }, 300);
            if(modalId === 'folderModal') resetFolderForm();
            if(modalId === 'linkModal') resetLinkForm();
        }
    }

    function populateFolderSelect() {
        const select = document.getElementById('linkFolderSelect');
        select.innerHTML = '<option value="">-- بدون پوشه --</option>';
        dbData.folders.forEach(f => {
            select.innerHTML += `<option value="${f.id}">${f.name}</option>`;
        });
    }

    function openEditFolder(id, name) {
        document.getElementById('folderModalTitle').innerText = '✏️ ویرایش پوشه';
        document.getElementById('folder_id').value = id;
        document.getElementById('folder_name_input').value = name;

        const btn = document.getElementById('folder_submit_btn');
        btn.name = 'edit_folder';
        btn.innerText = 'بروزرسانی';

        openModal('folderModal');
    }

    function resetFolderForm() {
        document.getElementById('folderModalTitle').innerText = '📂 پوشه جدید';
        document.getElementById('folder_id').value = '';
        document.getElementById('folder_name_input').value = '';

        const btn = document.getElementById('folder_submit_btn');
        btn.name = 'add_folder';
        btn.innerText = 'ذخیره';
    }

    function openEditLink(id, title, url, folderId) {
        document.getElementById('linkModalTitle').innerText = '✏️ ویرایش لینک';
        document.getElementById('link_id').value = id;
        document.getElementById('link_title_input').value = title;
        document.getElementById('link_url_input').value = url;

        populateFolderSelect();
        document.getElementById('linkFolderSelect').value = folderId || "";

        const btn = document.getElementById('link_submit_btn');
        btn.name = 'edit_link';
        btn.innerText = 'بروزرسانی';

        openModal('linkModal');
    }

    function resetLinkForm() {
        document.getElementById('linkModalTitle').innerText = '🔗 لینک جدید';
        document.getElementById('link_id').value = '';
        document.getElementById('link_title_input').value = '';
        document.getElementById('link_url_input').value = '';
        document.getElementById('linkFolderSelect').value = "";

        const btn = document.getElementById('link_submit_btn');
        btn.name = 'add_link';
        btn.innerText = 'ذخیره';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            closeModal(event.target.id);
        }
    }

    document.getElementById('searchInput').addEventListener('input', renderBookmarks);
    renderBookmarks();
</script>

</body>
</html>