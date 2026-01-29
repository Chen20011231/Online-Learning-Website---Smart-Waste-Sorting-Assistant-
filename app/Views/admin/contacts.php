<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-envelope-open-text me-2 text-primary"></i>Message Center
            </h1>
            <p class="text-muted mb-0">Manage contact messages from users</p>
        </div>
        <div>
            <button class="btn btn-sm btn-outline-primary rounded-pill me-2" id="refreshContacts">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
            <a href="<?= base_url('admin/contact-replies') ?>" class="btn btn-sm btn-outline-success rounded-pill me-2">
                <i class="fas fa-paper-plane me-1"></i> Sent Replies
            </a>
            <div class="dropdown d-inline-block">
                <button class="btn btn-sm btn-outline-primary rounded-pill" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown">
                    <li><a class="dropdown-item filter-item active" href="#" data-filter="all">All Messages</a></li>
                    <li><a class="dropdown-item filter-item" href="#" data-filter="unread">Unread Only</a></li>
                    <li><a class="dropdown-item filter-item" href="#" data-filter="read">Read Only</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#" id="markAllRead"><i class="fas fa-check-double me-1"></i> Mark All as Read</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Stats cards -->
    <div class="row justify-content-center mb-4">
        <div class="col-xl-4 col-md-4 col-sm-12 mb-4">
            <div class="card stats-card primary-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">TOTAL MESSAGES</div>
                            <div class="h5 mb-0 font-weight-bold"><?= count($contacts) ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-sm-12 mb-4">
            <div class="card stats-card danger-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">UNREAD MESSAGES</div>
                            <div class="h5 mb-0 font-weight-bold">
                                <?php 
                                $unreadCount = count(array_filter($contacts, function($contact) { return $contact['status'] === 'unread'; }));
                                echo $unreadCount;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-danger">
                                <i class="fas fa-envelope-open"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-sm-12 mb-4">
            <div class="card stats-card success-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">READ MESSAGES</div>
                            <div class="h5 mb-0 font-weight-bold">
                                <?php 
                                $readCount = count(array_filter($contacts, function($contact) { return $contact['status'] === 'read'; }));
                                echo $readCount;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Message list container -->
    <div class="message-list-container">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-comments me-2"></i>Message List
                </h6>
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="text" class="form-control" id="searchInput" placeholder="Search messages...">
                    <button class="btn btn-outline-secondary" type="button" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        <div class="card-body">
            <?php if (empty($contacts)): ?>
                <div class="text-center py-5">
                    
                    <h4 class="text-gray-800">No Contact Messages</h4>
                    <p class="text-muted">When users submit information through the contact form, it will appear here</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="contactsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">#</th>
                                <th width="18%">Name</th>
                                <th width="22%">Email</th>
                                <th width="20%">Subject</th>
                                <th width="20%">Submitted</th>
                                <th width="15%" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contacts as $index => $contact): ?>
                                <tr class="<?= $contact['status'] == 'unread' ? 'table-row-unread' : '' ?>" data-status="<?= $contact['status'] ?>">
                                    <td class="text-center align-middle"><?= $index + 1 ?></td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs me-2">
                                                <span class="avatar-title rounded-circle bg-<?= $contact['status'] == 'unread' ? 'primary' : 'secondary' ?>">
                                                    <?= substr($contact['name'], 0, 1) ?>
                                                </span>
                                            </div>
                                            <div>
                                                <span class="fw-medium"><?= $contact['name'] ?></span>
                                                <?php if ($contact['status'] == 'unread'): ?>
                                                    <span class="badge bg-danger rounded-pill ms-2">New</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <a href="mailto:<?= $contact['email'] ?>" class="text-decoration-none">
                                            <?= $contact['email'] ?>
                                        </a>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($contact['status'] == 'unread'): ?>
                                            <span class="fw-medium"><?= $contact['subject'] ?></span>
                                        <?php else: ?>
                                            <?= $contact['subject'] ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <i class="far fa-clock me-2 text-muted"></i>
                                            <div>
                                                <div><?= date('M d, Y', strtotime($contact['created_at'])) ?></div>
                                                <small class="text-muted"><?= date('h:i A', strtotime($contact['created_at'])) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-end">
                                        <a href="<?= base_url('admin/view-contact/' . $contact['id']) ?>" class="btn btn-sm btn-success btn-action-icon me-1" data-bs-toggle="tooltip" title="View Message">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger btn-action-icon delete-btn" data-id="<?= $contact['id'] ?>" data-name="<?= $contact['name'] ?>" data-bs-toggle="tooltip" title="Delete Message">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Global Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the contact message from <strong id="deleteContactName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-action" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form id="deleteContactForm" action="<?= base_url('admin/delete-contact') ?>" method="post" style="display: inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="contact_id" id="deleteContactId">
                    <button type="submit" class="btn btn-danger btn-action">
                        <i class="fas fa-trash me-1"></i> Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom styling for the contacts page */
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    .table-row-unread {
        background-color: rgba(13, 110, 253, 0.05);
        font-weight: 500;
    }
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    .table-striped > tbody > tr:nth-of-type(odd) > * {
        --bs-table-accent-bg: rgba(0, 0, 0, 0.02);
    }
    #contactsTable th {
        border-top: none;
    }
    .rounded-pill {
        border-radius: 50rem !important;
    }
    .fw-medium {
        font-weight: 500 !important;
    }
    
    /* Action button styling */
    .btn-action {
        min-width: 90px;
        border-radius: 50rem;
        padding: 0.375rem 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-action.btn-success {
        background-color: #2ecc71;
        border-color: #2ecc71;
    }
    .btn-action.btn-danger {
        background-color: #e74c3c;
        border-color: #e74c3c;
    }
    
    /* Icon button styling */
    .btn-action-icon {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }
    .btn-action-icon:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-action-icon.btn-success {
        background-color: #2ecc71;
        border-color: #2ecc71;
    }
    .btn-action-icon.btn-danger {
        background-color: #e74c3c;
        border-color: #e74c3c;
    }
    
    /* Avatar styling */
    .avatar-xs {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-title {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 500;
    }
    
    /* Stats card styling */
    .stats-card {
        border-radius: 8px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s;
        overflow: hidden;
        background-color: #fff;
        height: 100%;
    }
    .stats-card:hover {
        transform: translateY(-5px);
    }
    .stats-card .card-body {
        padding: 1.5rem;
    }
    .stats-card .text-xs {
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }
    .stats-card .h5 {
        font-size: 2.5rem;
        margin-top: 0.5rem;
        font-weight: 700;
    }
    
    /* Icon circle styling */
    .icon-circle {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .icon-circle i {
        font-size: 1.75rem;
        color: #fff;
    }
    .bg-primary {
        background-color: #2196f3 !important;
    }
    .bg-danger {
        background-color: #e74a3b !important;
    }
    .bg-success {
        background-color: #1cc88a !important;
    }
    
    .stats-card.primary-card {
        border-left: 4px solid #2196f3;
    }
    .stats-card.primary-card .text-xs {
        color: #2196f3;
    }
    .stats-card.danger-card {
        border-left: 4px solid #e74a3b;
    }
    .stats-card.danger-card .text-xs {
        color: #e74a3b;
    }
    .stats-card.success-card {
        border-left: 4px solid #1cc88a;
    }
    .stats-card.success-card .text-xs {
        color: #1cc88a;
    }
    
    /* Message list container */
    .message-list-container {
        margin-top: 2rem;
    }

    /* Dropdown styling */
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border-radius: 0.5rem;
        padding: 0.5rem 0;
    }
    .dropdown-item {
        padding: 0.5rem 1.25rem;
        font-size: 0.875rem;
    }
    .dropdown-item.active, 
    .dropdown-item:active {
        background-color: rgba(33, 150, 243, 0.1);
        color: #2196f3;
    }
    .dropdown-item:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }
    .dropdown-divider {
        margin: 0.5rem 0;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize filter button text
    const filterButton = document.getElementById('filterDropdown');
    if (filterButton) {
        const activeFilter = document.querySelector('.filter-item.active');
        if (activeFilter) {
            const filterText = activeFilter.textContent.trim();
            filterButton.innerHTML = `<i class="fas fa-filter me-1"></i> ${filterText}`;
        }
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const contactsTable = document.getElementById('contactsTable');
    const tableRows = contactsTable ? contactsTable.querySelectorAll('tbody tr') : [];
    
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    if (searchButton) {
        searchButton.addEventListener('click', performSearch);
    }
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
    
    // Filter functionality
    const filterItems = document.querySelectorAll('.filter-item');
    
    filterItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Update active state
            filterItems.forEach(fi => fi.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            const filterText = this.textContent.trim();
            
            // Update filter button text to show current filter
            filterButton.innerHTML = `<i class="fas fa-filter me-1"></i> ${filterText}`;
            
            tableRows.forEach(row => {
                const status = row.getAttribute('data-status');
                
                if (filter === 'all' || status === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
    
    // Refresh button
    const refreshButton = document.getElementById('refreshContacts');
    if (refreshButton) {
        refreshButton.addEventListener('click', function() {
            window.location.reload();
        });
    }

    // Mark all as read functionality
    const markAllReadLink = document.getElementById('markAllRead');
    if (markAllReadLink) {
        markAllReadLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to mark all messages as read?')) {
                window.location.href = '<?= base_url('admin/mark-all-read-contacts') ?>';
            }
        });
    }
    
    // Delete functionality
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const contactId = this.getAttribute('data-id');
            const contactName = this.getAttribute('data-name');
            
            document.getElementById('deleteContactId').value = contactId;
            document.getElementById('deleteContactName').textContent = contactName;
            
            const deleteConfirmModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            deleteConfirmModal.show();
        });
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

<?= $this->endSection() ?> 