<?php
$notificationCounts = $notificationCounts ?? ['all' => 160, 'unread' => 63];
$notificationItems = $notificationItems ?? [];
?>
<div class="notifications-page">
    <div class="notifications-hero">
        <div class="notifications-copy">
            <h1>Notifications</h1>
            <p>Stay updated with the latest activities and requests.</p>
        </div>
        <div class="notifications-actions">
            <button class="notify-action-btn" type="button" data-mark-all>
                <span class="notify-action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"></path><path d="m9 12 4 4"></path></svg>
                </span>
                <span>Mark all as read</span>
            </button>
            <button class="notify-icon-btn" type="button" aria-label="Hapus notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"></path><path d="M9 7V4h6v3"></path><path d="M8 7v11a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V7"></path><path d="M10 11v5"></path><path d="M14 11v5"></path></svg>
            </button>
        </div>
    </div>

    <div class="notify-filter-shell">
        <div class="notify-tabs" role="tablist" aria-label="Filter notifications">
            <button class="notify-tab active" type="button" data-notify-tab="all" aria-selected="true">
                <span>ALL</span>
                <strong data-count-all><?php echo e(number_format((int) ($notificationCounts['all'] ?? 160), 0, ',', '.')); ?></strong>
            </button>
            <button class="notify-tab" type="button" data-notify-tab="unread" aria-selected="false">
                <span>UNREAD</span>
                <strong data-count-unread><?php echo e(number_format((int) ($notificationCounts['unread'] ?? 63), 0, ',', '.')); ?></strong>
            </button>
        </div>
        <label class="notify-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            <input type="text" placeholder="Search notifications..." data-notify-search>
        </label>
    </div>

    <div class="notify-list" data-notify-list>
        <?php foreach ($notificationItems as $item): ?>
            <?php
                $accent = $item['accent'] ?? 'purple';
                $badge = $item['badge'] ?? 'time';
                $isUnread = !empty($item['unread']);
                $searchText = strtolower(trim(($item['title'] ?? '') . ' ' . ($item['message'] ?? '') . ' ' . ($item['date_label'] ?? '')));
            ?>
            <article class="notify-card<?php echo $isUnread ? ' is-unread' : ''; ?>" data-notify-item data-tab-state="<?php echo $isUnread ? 'unread' : 'read'; ?>" data-search-text="<?php echo e($searchText); ?>">
                <div class="notify-card-main">
                    <div class="notify-avatar-wrap">
                        <div class="notify-avatar <?php echo e($accent); ?>">
                            <span class="notify-avatar-head"></span>
                            <span class="notify-avatar-body"></span>
                        </div>
                        <span class="notify-avatar-badge <?php echo e($accent); ?>">
                            <?php if ($badge === 'check'): ?>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 12 4 4 8-8"></path></svg>
                            <?php elseif ($badge === 'doc'): ?>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3h6l5 5v12a1 1 0 0 1-1 1H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"></path><path d="M14 3v5h5"></path></svg>
                            <?php else: ?>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 2.5"></path></svg>
                            <?php endif; ?>
                        </span>
                    </div>

                    <div class="notify-content">
                        <div class="notify-title-row">
                            <h3><?php echo e($item['title'] ?? 'Pemberitahuan'); ?></h3>
                            <div class="notify-date mobile-only"><?php echo e($item['date_label'] ?? ''); ?></div>
                        </div>
                        <p><?php echo e($item['message'] ?? ''); ?></p>
                        <div class="notify-actions-row">
                            <a class="notify-detail-btn" href="index.php?route=notifications"><?php echo e($item['action_label'] ?? 'LIHAT DETAIL'); ?></a>
                        </div>
                    </div>
                </div>

                <div class="notify-card-side">
                    <div class="notify-date"><?php echo e($item['date_label'] ?? ''); ?></div>
                    <button class="notify-menu-btn" type="button" aria-label="Menu notifikasi">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="1.8"></circle><circle cx="12" cy="12" r="1.8"></circle><circle cx="12" cy="19" r="1.8"></circle></svg>
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('.notifications-page');
    if (!page) return;

    var tabs = page.querySelectorAll('[data-notify-tab]');
    var input = page.querySelector('[data-notify-search]');
    var items = page.querySelectorAll('[data-notify-item]');
    var markAll = page.querySelector('[data-mark-all]');
    var countUnread = page.querySelector('[data-count-unread]');
    var currentTab = 'all';

    function formatNumber(value) {
        try { return new Intl.NumberFormat('id-ID').format(value); } catch (e) { return String(value); }
    }

    function applyFilter() {
        var query = ((input && input.value) || '').trim().toLowerCase();
        var unreadVisible = 0;
        items.forEach(function (item) {
            var isUnread = item.getAttribute('data-tab-state') === 'unread';
            var matchesTab = currentTab === 'all' || isUnread;
            var haystack = item.getAttribute('data-search-text') || '';
            var matchesSearch = !query || haystack.indexOf(query) !== -1;
            var visible = matchesTab && matchesSearch;
            item.style.display = visible ? '' : 'none';
            if (visible && isUnread) unreadVisible += 1;
        });
        if (countUnread) {
            var base = parseInt(countUnread.textContent.replace(/\D+/g, ''), 10) || 0;
            if (currentTab === 'unread' || query) {
                countUnread.textContent = formatNumber(unreadVisible || 0);
            } else {
                countUnread.textContent = formatNumber(base);
            }
        }
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            currentTab = tab.getAttribute('data-notify-tab') || 'all';
            tabs.forEach(function (btn) {
                var active = btn === tab;
                btn.classList.toggle('active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            applyFilter();
        });
    });

    if (input) {
        input.addEventListener('input', applyFilter);
    }

    if (markAll) {
        markAll.addEventListener('click', function () {
            items.forEach(function (item) {
                item.classList.remove('is-unread');
                item.setAttribute('data-tab-state', 'read');
            });
            if (countUnread) countUnread.textContent = '0';
            currentTab = 'all';
            tabs.forEach(function (btn) {
                var active = (btn.getAttribute('data-notify-tab') || '') === 'all';
                btn.classList.toggle('active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            applyFilter();
        });
    }

    applyFilter();
})();
</script>
