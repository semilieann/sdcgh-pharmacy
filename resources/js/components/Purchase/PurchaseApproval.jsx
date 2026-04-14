import React, { useState, useEffect } from 'react';
import axios from 'axios';

const PurchaseApproval = ({ purchaseId, onStatusUpdate }) => {
    const [purchase, setPurchase] = useState(null);
    const [loading, setLoading] = useState(true);
    const [updating, setUpdating] = useState(false);
    const [error, setError] = useState(null);
    const [successMessage, setSuccessMessage] = useState(null);

    const statusOptions = [
        { value: 0, label: 'Pending', color: 'secondary' },
        { value: 1, label: 'In Progress', color: 'info' },
        { value: 2, label: 'Delivered', color: 'primary' },
        { value: 3, label: 'Paid', color: 'success' },
        { value: 4, label: 'Returned', color: 'danger' },
    ];

    useEffect(() => {
        if (purchaseId) {
            fetchPurchase();
        }
    }, [purchaseId]);

    const fetchPurchase = async () => {
        try {
            setLoading(true);
            const response = await axios.get(`/api/purchases/${purchaseId}`);
            setPurchase(response.data);
            setError(null);
        } catch (err) {
            setError('Failed to load purchase details');
            console.error(err);
        } finally {
            setLoading(false);
        }
    };

    const handleStatusChange = async (newStatus) => {
        try {
            setUpdating(true);
            setError(null);
            setSuccessMessage(null);

            const response = await axios.put(
                `/admin/purchase/${purchaseId}/update-status`,
                { status: newStatus }
            );

            if (response.data.success) {
                setSuccessMessage(response.data.message);
                setPurchase(prev => ({
                    ...prev,
                    status: newStatus
                }));
                
                if (onStatusUpdate) {
                    onStatusUpdate(newStatus);
                }

                // Clear success message after 3 seconds
                setTimeout(() => setSuccessMessage(null), 3000);
            } else {
                setError(response.data.message);
            }
        } catch (err) {
            setError(err.response?.data?.message || 'Failed to update status');
            console.error(err);
        } finally {
            setUpdating(false);
        }
    };

    const getStatusLabel = (statusValue) => {
        return statusOptions.find(opt => opt.value === statusValue)?.label || 'Unknown';
    };

    const getStatusColor = (statusValue) => {
        return statusOptions.find(opt => opt.value === statusValue)?.color || 'secondary';
    };

    if (loading) {
        return <div className="text-center"><div className="spinner-border" role="status"><span className="visually-hidden">Loading...</span></div></div>;
    }

    if (!purchase) {
        return <div className="alert alert-danger">Purchase not found</div>;
    }

    return (
        <div className="purchase-approval-container">
            <div className="card">
                <div className="card-header bg-light">
                    <h5 className="mb-0">Purchase Approval - Invoice: {purchase.invoice_number}</h5>
                </div>
                <div className="card-body">
                    {error && (
                        <div className="alert alert-danger alert-dismissible fade show" role="alert">
                            {error}
                            <button type="button" className="btn-close" onClick={() => setError(null)}></button>
                        </div>
                    )}
                    {successMessage && (
                        <div className="alert alert-success alert-dismissible fade show" role="alert">
                            {successMessage}
                            <button type="button" className="btn-close" onClick={() => setSuccessMessage(null)}></button>
                        </div>
                    )}

                    <div className="row mb-4">
                        <div className="col-md-6">
                            <h6>Current Status</h6>
                            <div className="mb-3">
                                <span className={`badge bg-${getStatusColor(purchase.status)}`}>
                                    {getStatusLabel(purchase.status)}
                                </span>
                            </div>
                            <p className="text-muted">
                                <small>Supplier: <strong>{purchase.supplier?.name}</strong></small>
                            </p>
                            <p className="text-muted">
                                <small>Total Amount: <strong>₱{parseFloat(purchase.total_amount).toLocaleString()}</strong></small>
                            </p>
                            <p className="text-muted">
                                <small>Date: <strong>{new Date(purchase.date).toLocaleDateString()}</strong></small>
                            </p>
                        </div>
                        <div className="col-md-6">
                            <h6>Update Status</h6>
                            <div className="btn-group-vertical w-100" role="group">
                                {statusOptions.map((option) => (
                                    <button
                                        key={option.value}
                                        type="button"
                                        className={`btn btn-outline-${option.color} text-start`}
                                        onClick={() => handleStatusChange(option.value)}
                                        disabled={updating || purchase.status === option.value}
                                    >
                                        {option.label}
                                        {purchase.status === option.value && (
                                            <i className="fas fa-check float-end text-success"></i>
                                        )}
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>

                    {purchase.items && purchase.items.length > 0 && (
                        <div className="mt-4">
                            <h6>Items in this Purchase</h6>
                            <div className="table-responsive">
                                <table className="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {purchase.items.map((item, index) => (
                                            <tr key={index}>
                                                <td>{item.product?.name || 'N/A'}</td>
                                                <td>{item.quantity}</td>
                                                <td>₱{parseFloat(item.price).toLocaleString()}</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
};

export default PurchaseApproval;
