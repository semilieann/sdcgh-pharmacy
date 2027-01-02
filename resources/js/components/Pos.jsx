import React, {useEffect, useState, useCallback } from "react";
import axios from "axios";
import Swal from "sweetalert2";
import Cart from "./Cart";
import toast, { Toaster } from "react-hot-toast";
import CustomerSelect from "./CutomerSelect";

import SuccessSound from "../sounds/beep-07a.mp3";
import WarningSound from "../sounds/beep-02.mp3";
import playSound from "../utils/playSound";

export default function Pos() {
    const [products, setProducts] = useState([]);
    const [carts, setCarts] = useState([]);
    const [orderDiscount, setOrderDiscount] = useState(0);
    const [paid, setPaid] = useState(0);
    const [due, setDue] = useState(0);
    const [change, setChange] = useState(0);
    const [total, setTotal] = useState(0);
    const [updateTotal, setUpdateTotal] = useState(0);

    const [customerId, setCustomerId] = useState();
    const [customerData, setCustomerData] = useState(null);
    const [isSeniorWalkin, setIsSeniorWalkin] = useState(false);
    const [cartUpdated, setCartUpdated] = useState(false);
    const [productUpdated, setProductUpdated] = useState(false);
    const [searchQuery, setSearchQuery] = useState("");
    const [searchBarcode, setSearchBarcode] = useState("");
    const { protocol, hostname, port } = window.location;
    const [currentPage, setCurrentPage] = useState(1);
    const [totalPages, setTotalPages] = useState(0);
    const [loading, setLoading] = useState(false);
    const [prescriptionModal, setPrescriptionModal] = useState({ show: false, productId: null, confirmed: false });
    const fullDomainWithPort = `${protocol}//${hostname}${
        port ? `:${port}` : ""
    }`;

    // Container styles for products grid
    const productsContainerStyle = {
        flex: 1,
        overflowY: 'auto',
        overflowX: 'hidden',
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fill, minmax(150px, 1fr))',
        gap: '1.5rem',
        alignContent: 'start',
        minHeight: 0,
        padding: '0 10px',
        paddingRight: '20px'
    };
    const getProducts = useCallback(
        async (search = "", page = 1, barcode = "") => {
            setLoading(true);
            try {
                const res = await axios.get('/admin/get/products', {
                    params: { search, page, barcode },
                });
                const productsData = res.data;
                setProducts((prev) => [...prev, ...productsData.data]); // Append new products
                if (productsData.data.length === 1 && barcode != "") {
                    addProductToCart(productsData.data[0].id);
                    getCarts();
                }
                setTotalPages(productsData.meta.last_page); // Get total pages
            } catch (error) {
                console.error("Error fetching products:", error);
            } finally {
                setLoading(false); // Set loading to false
            }
        },
        []
    );
    const getUpdatedProducts = useCallback(async () => {
        try {
            const res = await axios.get('/admin/get/products');
            const productsData = res.data;
            setProducts(productsData.data);
            setTotalPages(productsData.meta.last_page); // Get total pages
        } catch (error) {
            console.error("Error fetching products:", error);
        }
    }, []);
    useEffect(() => {
        getUpdatedProducts();
    }, [productUpdated]);

    const getCarts = async () => {
        try {
            const res = await axios.get('/admin/cart');
            const data = res.data;
            setTotal(data?.total);
            setUpdateTotal(data?.total - orderDiscount);
            setCarts(data?.carts);
        } catch (error) {
            console.error("Error fetching carts:", error);
        }
    };

    useEffect(() => {
        getCarts();
    }, []);

    useEffect(() => {
        getCarts();
    }, [cartUpdated]);

    useEffect(() => {
        // Reset walk-in senior checkbox when customer changes
        if (customerData?.isSenior) {
            setIsSeniorWalkin(false); // If registered senior, no need for walk-in checkbox
        }
    }, [customerData]);

    useEffect(() => {
        // Apply senior discount to all existing cart items when checkbox is toggled
        if (carts.length > 0) {
            const discountPercent = isSeniorWalkin ? 20 : 0;
            axios
                .put("/admin/cart/apply-discount", {
                    discount_percent: discountPercent,
                })
                .then((res) => {
                    setCartUpdated(!cartUpdated);
                    if (isSeniorWalkin) {
                        toast.success("20% senior discount applied to all items");
                    } else {
                        toast.success("Discount removed from all items");
                    }
                })
                .catch((err) => {
                    toast.error("Failed to apply discount");
                });
        }
    }, [isSeniorWalkin]);

    useEffect(() => {
        let paid1 = paid;
        let disc = orderDiscount;
        if (paid == "") {
            paid1 = 0;
        }
        if (orderDiscount == "") {
            disc = 0;
        }
        const subtotalAfterDiscount = parseFloat(total) - parseFloat(disc);
        // Check if customer is senior
        const isSenior = customerData?.isSenior || isSeniorWalkin;
        // VAT = subtotal / 112 * 12 (for display/tax purposes only)
        // VAT is 0 if customer is senior (VAT exempt)
        const vatAmount = isSenior ? 0 : (subtotalAfterDiscount / 112) * 12;
        // Total = Subtotal - Discount (same as subtotal after discount, VAT is just for display)
        const updatedTotalAmount = subtotalAfterDiscount;
        const changeAmount = parseFloat(paid1) - updatedTotalAmount;
        setUpdateTotal(updatedTotalAmount?.toFixed(2));
        setChange(changeAmount >= 0 ? changeAmount?.toFixed(2) : 0);
    }, [orderDiscount, paid, total, customerData, isSeniorWalkin]);
    useEffect(() => {
        if (searchQuery) {
            setProducts([]);
            getProducts(searchQuery, currentPage, "");
        }
        setSearchBarcode("");
    }, [currentPage, searchQuery]);

    useEffect(() => {
        if (searchBarcode) {
            setProducts([]);
           getProducts("", currentPage, searchBarcode);
        }
    }, [searchBarcode]);

    // Infinite scroll logic
    useEffect(() => {
        const handleScroll = () => {
            if (
                window.innerHeight + document.documentElement.scrollTop >=
                document.documentElement.offsetHeight
            ) {
                // Load next page if not on the last page
                if (currentPage < totalPages) {
                    setCurrentPage((prev) => prev + 1);
                }
            }
        };

        window.addEventListener("scroll", handleScroll);
        return () => {
            window.removeEventListener("scroll", handleScroll);
        };
    }, [currentPage, totalPages]);

    function addProductToCart(id) {
        // Check if this product requires prescription
        const product = products.find(p => p.id === id);
        if (product?.requires_prescription) {
            setPrescriptionModal({ show: true, productId: id, confirmed: false });
            return;
        }
        doAddProductToCart(id);
    }

    function doAddProductToCart(id) {
        const isSenior = customerData?.isSenior || isSeniorWalkin;
        axios
            .post("/admin/cart", { 
                id,
                is_senior_customer: isSenior,
                item_discount_percent: isSenior ? 20 : 0
            })
            .then((res) => {
                setCartUpdated(!cartUpdated);
                playSound(SuccessSound);
                toast.success(res?.data?.message);
            })
            .catch((err) => {
                playSound(WarningSound);
                toast.error(err.response.data.message);
            });
    }
    function cartEmpty() {
        if (total <= 0) {
            return;
        }
        Swal.fire({
            title: "Are you sure you want to delete Cart?",
            showDenyButton: true,
            confirmButtonText: "Yes",
            denyButtonText: "No",
            customClass: {
                actions: "my-actions",
                cancelButton: "order-1 right-gap",
                confirmButton: "order-2",
                denyButton: "order-3",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                axios
                    .put("/admin/cart/empty")
                    .then((res) => {
                        setCartUpdated(!cartUpdated);
                        playSound(SuccessSound);
                        toast.success(res?.data?.message);
                    })
                    .catch((err) => {
                        playSound(WarningSound);
                        toast.error(err.response.data.message);
                    });
            } else if (result.isDenied) {
                return;
            }
        });
    }
    function orderCreate() {
        if (total <= 0) {
            return;
        }
        if (!customerId) {
            toast.error("Please select customer");
            return;
        }
        Swal.fire({
            title: `Are you sure you want to complete this order? <br>Due: ${due}`,
            showDenyButton: true,
            confirmButtonText: "Yes",
            denyButtonText: "No",
            customClass: {
                actions: "my-actions",
                cancelButton: "order-1 right-gap",
                confirmButton: "order-2",
                denyButton: "order-3",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                axios
                    .put("/admin/order/create", {
                        customer_id: customerId,
                        order_discount: parseFloat(orderDiscount) || 0,
                        paid: parseFloat(paid) || 0,
                    })
                    .then((res) => {
                        setCartUpdated(!cartUpdated);
                        setProductUpdated(!productUpdated);
                        toast.success(res?.data?.message);
                        // window.location.href = `orders/invoice/${res?.data?.order?.id}`;
                        window.location.href = `orders/pos-invoice/${res?.data?.order?.id}`;
                    })
                    .catch((err) => {
                        toast.error(err.response.data.message);
                    });
            } else if (result.isDenied) {
                return;
            }
        });
    }
    return (
        <>
            <div style={{ width: '100%', display: 'flex', flexDirection: 'column', flex: 1, minHeight: 0, overflow: 'hidden' }}>
                <div className="card" style={{ flex: 1, display: 'flex', flexDirection: 'column', minHeight: 0, borderRadius: 0, margin: 0, boxShadow: 'none', border: 'none' }}>
                {/* <div class="mt-n5 mb-3 d-flex justify-content-end">
                    <a
                        href="/admin"
                        className="btn bg-gradient-primary mr-2"
                    >
                        Dashboard
                    </a>
                    <a
                        href="/admin/ordersma"
                        className="btn bg-gradient-primary"
                    >
                        Orders
                    </a>
                </div> */}

                <div className="card-body p-2 p-md-4 pt-0" style={{ display: 'flex', flexDirection: 'column', flex: 1, minHeight: 0, overflow: 'hidden', padding: '1rem' }}>
                    <div className="row" style={{ flex: 1, display: 'flex', minHeight: 0 }}>
                        <div className="col-md-6 col-lg-5 mb-2" style={{ display: 'flex', flexDirection: 'column', minHeight: 0 }}>
                            <div className="row mb-2">
                                <div className="col-12">
                                    <CustomerSelect
                                        setCustomerId={setCustomerId}
                                        setCustomerData={setCustomerData}
                                    />
                                </div>
                                <div className="col-12 mt-2">
                                    <div className="form-check">
                                        <input
                                            type="checkbox"
                                            className="form-check-input"
                                            id="isSeniorCheckbox"
                                            checked={isSeniorWalkin}
                                            onChange={(e) => setIsSeniorWalkin(e.target.checked)}
                                        />
                                        <label className="form-check-label" htmlFor="isSeniorCheckbox">
                                            Is Senior Citizen (20% Discount)
                                        </label>
                                    </div>
                                </div>
                                {/* <div className="col-6">
                                <form className="form">
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="Enter barcode"
                                        value={searchQuery}
                                        onChange={(e) =>
                                            setSearchQuery(e.target.value)
                                        }
                                    />
                                </form>
                            </div> */}
                            </div>
                            <Cart
                                carts={carts}
                                setCartUpdated={setCartUpdated}
                                cartUpdated={cartUpdated}
                            />
                            <div className="card">
                                <div className="card-body">
                                    <div className="row text-bold mb-1">
                                        <div className="col">Sub Total:</div>
                                        <div className="col text-right mr-2">
                                            {(customerData?.isSenior || isSeniorWalkin)
                                                ? parseFloat(updateTotal || 0).toFixed(2)
                                                : (parseFloat(updateTotal || 0) / 1.12).toFixed(2)}
                                        </div>
                                    </div>
                                    <div className="row text-bold mb-1">
                                        <div className="col">Discount:</div>
                                        <div className="col text-right mr-2">
                                            <input
                                                type="number"
                                                className="form-control form-control-sm"
                                                placeholder="Enter discount"
                                                min={0}
                                                disabled={total <= 0}
                                                value={orderDiscount}
                                                onChange={(e) => {
                                                    const value =
                                                        e.target.value;
                                                    if (
                                                        parseFloat(value) >
                                                            total ||
                                                        parseFloat(value) < 0
                                                    ) {
                                                        return;
                                                    }
                                                    setOrderDiscount(value);
                                                }}
                                            />
                                        </div>
                                    </div>
                                    <div className="row text-bold mb-1">
                                        <div className="col">
                                            Apply Fractional Discount:
                                        </div>
                                        <div className="col text-right mr-2">
                                            <input
                                                type="checkbox"
                                                className="form-control-sm"
                                                disabled={total <= 0}
                                                onChange={(e) => {
                                                    if (e.target.checked) {
                                                        const fractionalPart =
                                                            total % 1;
                                                        setOrderDiscount(
                                                            fractionalPart?.toFixed(
                                                                2
                                                            )
                                                        );
                                                    } else {
                                                        setOrderDiscount(0);
                                                    }
                                                }}
                                            />
                                        </div>
                                    </div>
                                    <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '10px', fontWeight: 'bold' }}>
                                        <span>VAT:</span>
                                        <span>{(customerData?.isSenior || isSeniorWalkin) ? '0.00' : (parseFloat(updateTotal || 0) - parseFloat(updateTotal || 0) / 1.12).toFixed(2)}</span>
                                    </div>
                                    {(customerData?.isSenior || isSeniorWalkin) && (
                                        <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '10px', fontWeight: 'bold', color: '#28a745' }}>
                                            <span>VAT Exempt Sale:</span>
                                            <span>{(parseFloat(updateTotal || 0) - parseFloat(updateTotal || 0) / 1.12).toFixed(2)}</span>
                                        </div>
                                    )}
                                    <div className="row text-bold mb-1">
                                        <div className="col">Total:</div>
                                        <div className="col text-right mr-2">
                                            {parseFloat(updateTotal || 0).toFixed(2)}
                                        </div>
                                    </div>
                                    <div className="row text-bold mb-1">
                                        <div className="col">Paid:</div>
                                        <div className="col text-right mr-2">
                                            <input
                                                type="number"
                                                className="form-control form-control-sm"
                                                placeholder="Enter paid"
                                                min={0}
                                                max={9999999999}
                                                disabled={total <= 0}
                                                value={paid}
                                                onChange={(e) => {
                                                    const value =
                                                        e.target.value;
                                                    if (
                                                        parseFloat(value) < 0
                                                    ) {
                                                        return;
                                                    }
                                                    setPaid(value);
                                                }}
                                            />
                                        </div>
                                    </div>
                                    <div className="row text-bold">
                                        <div className="col">Change:</div>
                                        <div className="col text-right mr-2">
                                            {parseFloat(change || 0).toFixed(2)}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div className="row">
                                <div className="col">
                                    <button
                                        onClick={() => cartEmpty()}
                                        type="button"
                                        className="btn bg-gradient-danger btn-block text-white text-bold"
                                    >
                                        Clear Cart
                                    </button>
                                </div>
                                <div className="col">
                                    <button
                                        onClick={() => {
                                            orderCreate();
                                        }}
                                        type="button"
                                        className="btn bg-gradient-primary btn-block text-white text-bold"
                                    >
                                        Checkout
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div className="col-md-6 col-lg-7" style={{ display: 'flex', flexDirection: 'column', flex: 1, minHeight: 0, overflow: 'hidden' }}>
                            <div className="row" style={{ flexShrink: 0, marginBottom: '10px' }}>
                                <div className="input-group mb-2 col-md-6">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-barcode"></i>
                                        </span>
                                    </div>
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="Enter Product Barcode"
                                        value={searchBarcode}
                                        autoFocus
                                        onChange={(e) =>
                                            setSearchBarcode(e.target.value)
                                        }
                                    />
                                </div>
                                <div className="mb-2 col-md-6">
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="Enter Product Name"
                                        value={searchQuery}
                                        onChange={(e) =>
                                            setSearchQuery(e.target.value)
                                        }
                                    />
                                </div>
                            </div>
                            <div className="products-card-container" style={productsContainerStyle}>
                                {products.length > 0 &&
                                    [...new Map(products.map(p => [p.id, p])).values()].map((product, index) => (
                                        <div
                                            onClick={() =>
                                                addProductToCart(product.id)
                                            }
                                            style={{ cursor: "pointer", display: 'flex', flexDirection: 'column', position: 'relative' }}
                                            key={index}
                                        >
                                            {!!product.requires_prescription && (
                                                <span
                                                    style={{
                                                        position: 'absolute',
                                                        top: 4,
                                                        right: 4,
                                                        backgroundColor: '#dc3545',
                                                        color: '#fff',
                                                        fontSize: '0.65rem',
                                                        fontWeight: 'bold',
                                                        padding: '2px 5px',
                                                        borderRadius: 4,
                                                        zIndex: 1,
                                                        letterSpacing: '0.05em',
                                                    }}
                                                    title="Requires Prescription"
                                                >
                                                    Rx
                                                </span>
                                            )}
                                            <div className="text-center">
                                                <img
                                                    src={product.image_url || `${fullDomainWithPort}/storage/${product.image}`}
                                                    alt={product.name}
                                                    className="mr-2 img-thumb"
                                                    onError={(e) => {
                                                        e.target.onerror = null;
                                                        e.target.src = `${fullDomainWithPort}/assets/images/no-image.png`;
                                                    }}
                                                    width={120}
                                                    height={100}
                                                />
                                                <div className="product-details">
                                                    <p className="mb-0 text-bold product-name">
                                                        {product.name} (
                                                        {product.quantity})
                                                    </p>
                                                    <p>
                                                        Price: ₱{" "}
                                                        {
                                                            product?.discounted_price
                                                        }
                                                    </p>
                                                    {product.batch_number && (
                                                        <p className="mb-0 text-muted small">
                                                            Batch: {product.batch_number}
                                                        </p>
                                                    )}
                                                    {product.expire_date && (
                                                        <p className="mb-0 text-muted small">
                                                            Exp: {product.expire_date}
                                                        </p>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                            </div>
                            {loading && (
                                <div className="loading-more">
                                    Loading more...
                                </div>
                            )}
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <Toaster position="top-right" reverseOrder={false} />

            {/* Prescription Confirmation Modal */}
            {prescriptionModal.show && (
                <div
                    style={{
                        position: 'fixed', top: 0, left: 0, right: 0, bottom: 0,
                        backgroundColor: 'rgba(0,0,0,0.5)', zIndex: 9999,
                        display: 'flex', alignItems: 'center', justifyContent: 'center',
                    }}
                >
                    <div style={{
                        backgroundColor: '#fff', borderRadius: 8, padding: 28,
                        width: 380, boxShadow: '0 4px 24px rgba(0,0,0,0.2)',
                    }}>
                        <h5 style={{ marginBottom: 8 }}>
                            <span style={{ color: '#dc3545', marginRight: 6 }}>Rx</span>
                            Prescription Required
                        </h5>
                        <p className="text-muted" style={{ fontSize: '0.9rem', marginBottom: 16 }}>
                            This medicine requires a valid prescription. Please confirm that the customer has presented a prescription before adding it to the cart.
                        </p>
                        <label style={{ display: 'flex', alignItems: 'center', gap: 8, cursor: 'pointer', marginBottom: 20 }}>
                            <input
                                type="checkbox"
                                checked={prescriptionModal.confirmed}
                                onChange={(e) =>
                                    setPrescriptionModal(prev => ({ ...prev, confirmed: e.target.checked }))
                                }
                                style={{ width: 16, height: 16 }}
                            />
                            <span>I confirm the customer has a valid prescription.</span>
                        </label>
                        <div style={{ display: 'flex', gap: 10, justifyContent: 'flex-end' }}>
                            <button
                                className="btn btn-secondary btn-sm"
                                onClick={() => setPrescriptionModal({ show: false, productId: null, confirmed: false })}
                            >
                                Cancel
                            </button>
                            <button
                                className="btn btn-danger btn-sm"
                                disabled={!prescriptionModal.confirmed}
                                onClick={() => {
                                    const id = prescriptionModal.productId;
                                    setPrescriptionModal({ show: false, productId: null, confirmed: false });
                                    doAddProductToCart(id);
                                }}
                            >
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </>
    );
}