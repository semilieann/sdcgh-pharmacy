

<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header with-border">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="card-title">All Notifications</h3>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-sm btn-danger" id="deleteAllReadBtn">
                            <i class="fas fa-trash"></i> Delete Read
                        </button>
                        <button type="button" class="btn btn-sm btn-info" id="markAllReadBtn">
                            <i class="fas fa-check"></i> Mark All as Read
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="notifications-list">
                    <div class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading notifications...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .notification-item {
        border-left: 4px solid;
        padding: 15px;
        margin-bottom: 10px;
        background-color: #f9f9f9;
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    .notification-item:hover {
        background-color: #f0f0f0;
    }

    .notification-item.unread {
        background-color: #e7f3ff;
        border-left-color: #2196F3;
    }

    .notification-item.expiring {
        border-left-color: #ff9800;
    }

    .notification-item.out_of_stock {
        border-left-color: #f44336;
    }

    .notification-item.low_stock {
        border-left-color: #2196F3;
    }

    .notification-title {
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 5px;
    }

    .notification-message {
        font-size: 0.95rem;
        color: #555;
        margin-bottom: 8px;
    }

    .notification-time {
        font-size: 0.8rem;
        color: #999;
    }

    .notification-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .notification-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 10px;
    }

    .notification-badge.unread {
        background-color: #2196F3;
        color: white;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page loaded, attempting to load notifications...');
        loadNotifications();

        document.getElementById('markAllReadBtn').addEventListener('click', function() {
            if (confirm('Mark all notifications as read?')) {
                axios.post('/admin/api/notifications/mark-all-read')
                    .then(response => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'All notifications marked as read'
                        });
                        loadNotifications();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to mark all notifications as read'
                        });
                    });
            }
        });

        document.getElementById('deleteAllReadBtn').addEventListener('click', function() {
            if (confirm('Delete all read notifications? This action cannot be undone.')) {
                axios.delete('/admin/api/notifications/delete-read')
                    .then(response => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Read notifications deleted'
                        });
                        loadNotifications();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete read notifications'
                        });
                    });
            }
        });
    });

    function loadNotifications(page = 1) {
        const url = '/admin/api/notifications?page=' + page + '&per_page=20';
        console.log('Loading from URL:', url);
        
        axios.get(url)
            .then(response => {
                console.log('Success! Response data:', response.data);
                renderNotifications(response.data);
            })
            .catch(error => {
                console.error('Axios error:', error);
                const notificationsList = document.getElementById('notifications-list');
                
                if (error.response) {
                    console.error('Response Error:', error.response.status, error.response.data);
                    notificationsList.innerHTML = `<div class="alert alert-danger">
                        <strong>Error:</strong> ${error.response.status} - ${error.response.data.error || 'Failed to load notifications'}
                        <br><small>${JSON.stringify(error.response.data)}</small>
                    </div>`;
                } else if (error.request) {
                    console.error('No response from server');
                    notificationsList.innerHTML = '<div class="alert alert-danger">No response from server. Check your connection.</div>';
                } else {
                    console.error('Request setup error:', error.message);
                    notificationsList.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
                }
            });
    }

    function renderNotifications(data) {
        const notificationsList = document.getElementById('notifications-list');
        
        // Handle different response formats
        const notifications = data.data || data || [];
        
        console.log('Rendering notifications. Count:', notifications.length, 'Data:', data);

        if (!notifications || notifications.length === 0) {
            notificationsList.innerHTML = '<div class="alert alert-info">No notifications</div>';
            return;
        }

        let html = '';

        notifications.forEach(notification => {
            const isRead = notification.is_read;
            const typeClass = notification.type || 'default';
            const typeIcon = getTypeIcon(notification.type);
            const createdAt = new Date(notification.created_at).toLocaleString();
            
            // Determine if this notification has an action link
            let actionButton = '';
            if (notification.type === 'purchase_approval') {
                actionButton = `<button class="btn btn-xs btn-success" onclick="viewNotification(${notification.id})">
                    <i class="fas fa-arrow-right"></i> View Approvals
                </button>`;
            }

            html += `
                <div class="notification-item ${isRead ? '' : 'unread'} ${typeClass}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="notification-title">
                                ${typeIcon}
                                ${notification.title}
                                ${!isRead ? '<span class="notification-badge unread">NEW</span>' : ''}
                            </div>
                            <div class="notification-message">${notification.message}</div>
                            <div class="notification-time">${createdAt}</div>
                            <div class="notification-actions">
                                ${actionButton}
                                ${!isRead ? `
                                    <button class="btn btn-xs btn-info" onclick="markAsRead(${notification.id})">
                                        <i class="fas fa-check"></i> Mark as Read
                                    </button>
                                ` : ''}
                                <button class="btn btn-xs btn-danger" onclick="deleteNotification(${notification.id})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        notificationsList.innerHTML = html;

        // Add pagination if needed
        if (data.last_page && data.last_page > 1) {
            let paginationHtml = '<nav aria-label="Page navigation"><ul class="pagination">';
            
            for (let i = 1; i <= data.last_page; i++) {
                paginationHtml += `
                    <li class="page-item ${i === data.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="loadNotifications(${i}); return false;">${i}</a>
                    </li>
                `;
            }
            
            paginationHtml += '</ul></nav>';
            notificationsList.innerHTML += paginationHtml;
        }
    }

    function getTypeIcon(type) {
        const icons = {
            'expiring': '<i class="fas fa-clock" style="color: #ff9800; margin-right: 8px;"></i>',
            'out_of_stock': '<i class="fas fa-box" style="color: #f44336; margin-right: 8px;"></i>',
            'low_stock': '<i class="fas fa-exclamation-triangle" style="color: #2196F3; margin-right: 8px;"></i>',
            'purchase_approval': '<i class="fas fa-clipboard-check" style="color: #4caf50; margin-right: 8px;"></i>'
        };
        return icons[type] || '<i class="fas fa-bell" style="margin-right: 8px;"></i>';
    }

    function markAsRead(notificationId) {
        axios.post(`/admin/api/notifications/${notificationId}/mark-as-read`)
            .then(response => {
                loadNotifications();
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
    }

    function viewNotification(notificationId) {
        axios.post(`/admin/api/notifications/${notificationId}/click`)
            .then(response => {
                if (response.data.redirect_url) {
                    window.location.href = response.data.redirect_url;
                } else {
                    loadNotifications();
                }
            })
            .catch(error => {
                console.error('Error viewing notification:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to process notification'
                });
            });
    }

    function deleteNotification(notificationId) {
        if (confirm('Delete this notification?')) {
            axios.delete(`/admin/api/notifications/${notificationId}`)
                .then(response => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Notification deleted'
                    });
                    loadNotifications();
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete notification'
                    });
                });
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\notifications\index.blade.php ENDPATH**/ ?>