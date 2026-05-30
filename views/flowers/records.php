    <main role="main">
        <section class="records-section">
            <div class="records-header">
                <div class="records-title">
                    <div class="records-welcome">
                        <iconify-icon icon="fa6-solid:user-shield"></iconify-icon>
                        Welcome back, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
                    </div>
                    <h2><iconify-icon icon="fa6-solid:database"></iconify-icon> Flower Records</h2>
                    <p>Manage all flower catalog entries — add, edit, or remove records below.</p>
                </div>
                <div class="records-actions-top">
                    <span class="record-count">
                        <iconify-icon icon="fa6-solid:list"></iconify-icon> <?= count($flowers) ?> Total Records
                    </span>
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><iconify-icon icon="fa6-solid:circle-check"></iconify-icon> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="records-search">
                <input type="text" id="recordSearch" placeholder="Search records..."
                    class="search-input" autocomplete="off">
            </div>

            <div class="table-wrapper">
                <table class="records-table" id="recordsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Scientific Name</th>
                            <th>Type</th>
                            <th>Origin</th>
                            <th>Climate</th>
                            <th>Color</th>
                            <th>Description</th>
                            <th>Fact</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th class="actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($flowers)): ?>
                            <tr>
                                <td colspan="13" class="empty-row">
                                    <iconify-icon icon="fa6-solid:inbox"></iconify-icon> No flower records found.
                                    <a href="index.php?page=addFlower">Add one!</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($flowers as $flower): ?>
                                <tr>
                                    <td class="id-cell"><?= $flower->id ?></td>
                                    <td class="img-cell">
                                        <img src="<?= htmlspecialchars($flower->image) ?>"
                                            alt="<?= htmlspecialchars($flower->alt) ?>"
                                            class="record-thumb">
                                    </td>
                                    <td class="name-cell">
                                        <strong><?= htmlspecialchars($flower->name) ?></strong>
                                    </td>
                                    <td class="sci-cell">
                                        <em><?= htmlspecialchars($flower->scientific) ?></em>
                                    </td>
                                    <td><?= htmlspecialchars($flower->type) ?></td>
                                    <td><?= htmlspecialchars($flower->origin) ?></td>
                                    <td><?= htmlspecialchars($flower->climate) ?></td>
                                    <td>
                                        <span class="color-badge"><?= htmlspecialchars($flower->color) ?></span>
                                    </td>
                                    <td class="desc-cell" title="<?= htmlspecialchars($flower->description) ?>">
                                        <?= htmlspecialchars(mb_strimwidth($flower->description, 0, 60, '...')) ?>
                                    </td>
                                    <td class="fact-cell" title="<?= htmlspecialchars($flower->fact) ?>">
                                        <?= htmlspecialchars(mb_strimwidth($flower->fact, 0, 50, '...')) ?>
                                    </td>
                                    <td class="date-cell"><?= date('M d, Y', strtotime($flower->created_at)) ?></td>
                                    <td class="date-cell"><?= date('M d, Y', strtotime($flower->updated_at)) ?></td>
                                    <td class="actions-cell">
                                        <div class="action-buttons">
                                            <a href="index.php?page=viewFlower&id=<?= $flower->id ?>"
                                            class="btn-action btn-view-sm" title="View">
                                                <iconify-icon icon="fa6-solid:eye"></iconify-icon>
                                            </a>
                                            <a href="index.php?page=editFlower&id=<?= $flower->id ?>"
                                            class="btn-action btn-edit-sm" title="Edit">
                                                <iconify-icon icon="fa6-solid:pen"></iconify-icon>
                                            </a>
                                            <a href="index.php?page=confirmDelete&id=<?= $flower->id ?>"
                                            class="btn-action btn-delete-sm" title="Delete">
                                                <iconify-icon icon="fa6-solid:trash"></iconify-icon>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination" id="paginationBar">
                <span class="pagination-info" id="pageInfo"></span>
                <div class="pagination-controls">
                    <button class="page-btn" id="prevBtn" onclick="changePage(-1)" disabled>
                        <iconify-icon icon="fa6-solid:chevron-left"></iconify-icon> Previous
                    </button>
                    <span class="page-indicator" id="pageIndicator"></span>
                    <button class="page-btn" id="nextBtn" onclick="changePage(1)">
                        Next <iconify-icon icon="fa6-solid:chevron-right"></iconify-icon>
                    </button>
                </div>
            </div>
        </section>
    </main>

    <script>
    (function () {
        const ROWS_PER_PAGE = 8;
        let currentPage = 1;
        let visibleRows = [];

        function getAllRows() {
            return Array.from(document.querySelectorAll('#recordsTable tbody tr:not(.empty-row)'));
        }

        function updateVisibleRows() {
            const term = document.getElementById('recordSearch').value.toLowerCase().trim();
            const all  = getAllRows();
            visibleRows = term
                ? all.filter(r => r.textContent.toLowerCase().includes(term))
                : all;
            currentPage = 1;
            render();
        }

        function render() {
            const total      = visibleRows.length;
            const totalPages = Math.max(1, Math.ceil(total / ROWS_PER_PAGE));
            currentPage      = Math.min(currentPage, totalPages);

            const start = (currentPage - 1) * ROWS_PER_PAGE;
            const end   = start + ROWS_PER_PAGE;

            getAllRows().forEach(r => r.style.display = 'none');
            visibleRows.forEach((r, i) => {
                r.style.display = (i >= start && i < end) ? '' : 'none';
            });

            const from = total === 0 ? 0 : start + 1;
            const to   = Math.min(end, total);
            document.getElementById('pageInfo').textContent =
                total === 0 ? 'No results' : `Showing ${from}–${to} of ${total} records`;
            document.getElementById('pageIndicator').textContent =
                `Page ${currentPage} of ${totalPages}`;

            document.getElementById('prevBtn').disabled = currentPage <= 1;
            document.getElementById('nextBtn').disabled = currentPage >= totalPages;

            const bar = document.getElementById('paginationBar');
            bar.style.display = total <= ROWS_PER_PAGE && currentPage === 1 && !document.getElementById('recordSearch').value ? 'none' : 'flex';
        }

        window.changePage = function (dir) {
            currentPage += dir;
            render();
        };

        document.getElementById('recordSearch').addEventListener('input', updateVisibleRows);

        updateVisibleRows();
    })();
    </script>
