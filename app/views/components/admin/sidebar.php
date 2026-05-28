<?php

$AdminPageModels = [];

if (
    class_exists('AdminPageModel') &&
    method_exists('AdminPageModel', 'all')
) {
    $AdminPageModels = AdminPageModel::all();
}

$currentPage = $currentPage ?? ($_GET['page'] ?? 'dashboard');

?>

<aside
    class="admin-sidebar d-flex flex-column py-4"
    style="width:270px;min-height:100vh;position:sticky;top:0;left:0;height:100vh;overflow-y:auto;"
>

    <div class="px-4 mb-4">

        <h1 class="fw-bold fs-4 text-white mb-0">
            Real Spaces
        </h1>

        <p
            class="text-uppercase small mb-0"
            style="color:rgba(89,212,255,0.6);letter-spacing:.1em;font-size:.7rem;"
        >
            Admin Console
        </p>

    </div>

    <nav class="flex-grow-1" aria-label="Admin navigation">

        <?php foreach ($AdminPageModels as $key => $item): ?>

            <?php if ($key === 'settings') continue; ?>

            <?php $isActive = $currentPage === $key; ?>

            <a
                class="admin-nav-link <?= $isActive ? 'admin-nav-link-active' : '' ?>"
                href="<?= htmlspecialchars(admin_page_url($key), ENT_QUOTES, 'UTF-8') ?>"
            >

                <span class="material-symbols-outlined me-2">
                    <?= htmlspecialchars($item['icon']) ?>
                </span>

                <span>
                    <?= htmlspecialchars($item['label']) ?>
                </span>

            </a>

        <?php endforeach; ?>

    </nav>

    <div
        class="mt-auto pt-3"
        style="border-top:1px solid rgba(89,212,255,0.1);"
    >

        <?php $isActive = $currentPage === 'settings'; ?>

        <a
            class="admin-nav-link <?= $isActive ? 'admin-nav-link-active' : '' ?>"
            href="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>"
        >

            <span class="material-symbols-outlined me-2">
                settings
            </span>

            <span>
                Settings
            </span>

        </a>

        <a
            class="admin-nav-link"
            href="<?= htmlspecialchars(auth_page_url('logout'), ENT_QUOTES, 'UTF-8') ?>"
        >

            <span class="material-symbols-outlined me-2">
                logout
            </span>

            <span>
                Logout
            </span>

        </a>

    </div>

</aside>
