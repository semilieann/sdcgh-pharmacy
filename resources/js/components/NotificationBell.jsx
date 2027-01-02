import React, { useState, useEffect } from 'react';
import axios from 'axios';

const NotificationBell = () => {
    const [notifications, setNotifications] = useState([]);
    const [unreadCount, setUnreadCount] = useState(0);
    const [showDropdown, setShowDropdown] = useState(false);
    const [isLoading, setIsLoading] = useState(false);

    // Fetch unread count
    const fetchUnreadCount = async () => {
        try {
            const response = await axios.get('/admin/api/notifications/unread-count');
            setUnreadCount(response.data.count);
        } catch (error) {
            console.error('Error fetching unread count:', error);
        }
    };

    // Fetch unread notifications
    const fetchUnreadNotifications = async () => {
        setIsLoading(true);
        try {
            const response = await axios.get('/admin/api/notifications/unread');
            setNotifications(response.data.data);
        } catch (error) {
            console.error('Error fetching notifications:', error);
        } finally {
            setIsLoading(false);
        }
    };

    // Initial load
    useEffect(() => {
        fetchUnreadCount();
        // Refresh unread count every 2 minutes instead of 30 seconds
        // Use longer interval to reduce server load
        const interval = setInterval(fetchUnreadCount, 120000);
        return () => clearInterval(interval);
    }, []);

    // Fetch notifications when dropdown opens
    useEffect(() => {
        if (showDropdown) {
            fetchUnreadNotifications();
        }
    }, [showDropdown]);

    const handleOpen = async (notificationId) => {
        try {
            const response = await axios.post(`/admin/api/notifications/${notificationId}/click`);
            window.location.href = response.data.redirect_url;
        } catch (error) {
            console.error('Error opening notification:', error);
        }
    };

    const handleMarkAllAsRead = async () => {
        try {
            await axios.post('/admin/api/notifications/mark-all-read');
            fetchUnreadCount();
            setNotifications([]);
        } catch (error) {
            console.error('Error marking all notifications as read:', error);
        }
    };

    const getNotificationIcon = (type) => {
        switch (type) {
            case 'expiring':
                return <i className="fas fa-clock text-warning"></i>;
            case 'out_of_stock':
                return <i className="fas fa-box text-danger"></i>;
            case 'low_stock':
                return <i className="fas fa-exclamation-triangle text-info"></i>;
            case 'purchase_approval':
                return <i className="fas fa-clipboard-check text-success"></i>;
            case 'appointment':
                return <i className="fas fa-calendar-check text-primary"></i>;
            case 'contact_message':
                return <i className="fas fa-envelope text-primary"></i>;
            default:
                return <i className="fas fa-bell text-primary"></i>;
        }
    };

    return (
        <li className="nav-item dropdown">
            <button
                className="nav-link btn dropdown-toggle"
                aria-label={`Notifications, ${unreadCount} unread`}
                onClick={() => setShowDropdown(!showDropdown)}
                style={{ border: 'none', background: 'none', padding: '8px', cursor: 'pointer' }}
            >
                <span style={{ position: 'relative', display: 'inline-block', marginRight: unreadCount > 0 ? '12px' : 0 }}>
                    <i className="far fa-bell" style={{ fontSize: '1.25rem' }}></i>
                    {unreadCount > 0 && (
                        <span
                            className="badge badge-danger"
                            style={{
                                position: 'absolute', top: '-8px', left: '10px', minWidth: '20px', padding: '4px 5px',
                                borderRadius: '10px', fontSize: '12px', fontWeight: 700, lineHeight: '12px',
                            }}
                        >
                            {unreadCount > 99 ? '99+' : unreadCount}
                        </span>
                    )}
                </span>
            </button>
            {showDropdown && (
                <div className="dropdown-menu dropdown-menu-lg dropdown-menu-right show" style={{ display: 'block', maxHeight: '80vh', overflowY: 'auto' }}>
                    <span className="dropdown-item dropdown-header">
                        {unreadCount} {unreadCount === 1 ? 'Notification' : 'Notifications'}
                    </span>
                    <div className="dropdown-divider"></div>

                    {isLoading ? (
                        <div className="dropdown-item text-center py-2">
                            <small className="text-muted">Loading...</small>
                        </div>
                    ) : notifications.length === 0 ? (
                        <div className="dropdown-item text-center py-2">
                            <small className="text-muted">No unread notifications</small>
                        </div>
                    ) : (
                        notifications.map((notification) => (
                            <a
                                key={notification.id}
                                href="#"
                                className="dropdown-item text-wrap"
                                onClick={(e) => {
                                    e.preventDefault();
                                    handleOpen(notification.id);
                                }}
                                style={{ padding: '10px 15px' }}
                            >
                                <div className="d-flex align-items-start">
                                    <div className="mr-2" style={{ fontSize: '1.2rem', marginTop: '2px' }}>
                                        {getNotificationIcon(notification.type)}
                                    </div>
                                    <div className="flex-grow-1">
                                        <h5 style={{ fontSize: '0.875rem', marginBottom: '4px', fontWeight: '600' }}>
                                            {notification.title}
                                        </h5>
                                        <p style={{ fontSize: '0.8rem', marginBottom: '4px', color: '#666' }}>
                                            {notification.message}
                                        </p>
                                        <small className="text-muted">
                                            {new Date(notification.created_at).toLocaleString()}
                                        </small>
                                    </div>
                                </div>
                            </a>
                        ))
                    )}

                    {notifications.length > 0 && (
                        <>
                            <div className="dropdown-divider"></div>
                            <div className="dropdown-item" style={{ padding: '8px 15px' }}>
                                <button
                                    className="btn btn-sm btn-light btn-block"
                                    onClick={handleMarkAllAsRead}
                                    style={{ fontSize: '0.875rem' }}
                                >
                                    Mark All as Read
                                </button>
                            </div>
                        </>
                    )}
                    <div className="dropdown-divider"></div>
                    <a href="/admin/notifications" className="dropdown-item dropdown-footer">
                        See All Notifications
                    </a>
                </div>
            )}
        </li>
    );
};

export default NotificationBell;
