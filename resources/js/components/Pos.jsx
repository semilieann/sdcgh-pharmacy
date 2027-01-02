import React, {useEffect, useState, useCallback } from "react";
import axios from "axios";
import Swal from "sweetalert2";
import Cart from "./Cart";
import toast, { Toaster } from "react-hot-toast";
import CustomerSelect from "./CutomerSelect";

import SuccessSound from "../sounds/beep-07a.mp3";
import WarningSound from "../sounds/beep-02.mp3";
import playSound from "../utils/playSound";
import peso from "../utils/peso";

// The server's own message, or a plain one when the connection dropped
const errorText = (err) =>
    err.response?.data?.message || "No connection. Please try again.";

export default function Pos() {
    const [products, setProducts] = useState([]);
    const [carts, setCarts] = useState([]);
    const [orderDiscount, setOrderDiscount] = useState(0);
    const [paid, setPaid] = useState(0);
    const [change, setChange] = useState(0);
    const [total, setTotal] = useState(0);
    const [updateTotal, setUpdateTotal] = useState(0);

    const [customerId, setCustomerId] = useState();
    const [customerData, setCustomerData] = useState(null);
    const [isSeniorWalkin, setIsSeniorWalkin] = useState(false);
    // A registered senior customer, or a walk-in ticked as senior
    const isSenior = Boolean(customerData?.isSenior || isSeniorWalkin);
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

    const [category, setCategory] = useState("");
    // On phones the order panel opens over the medicine list
    const [showOrder, setShowOrder] = useState(false);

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
        // Show the full list on load, after a sale and when the search is cleared
        if (!searchQuery && !searchBarcode) {
            getUpdatedProducts();
        }
    }, [productUpdated, searchQuery, searchBarcode]);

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
        // Apply or remove the senior discount on items already in the cart
        if (carts.length > 0) {
            const discountPercent = isSenior ? 20 : 0;
            axios
                .put("/admin/cart/apply-discount", {
                    discount_percent: discountPercent,
                })
                .then((res) => {
                    setCartUpdated((prev) => !prev);
                    if (isSenior) {
                        toast.success("20% senior discount applied to all items");
                    } else {
                        toast.success("Discount removed from all items");
                    }
                })
                .catch((err) => {
                    toast.error("Failed to apply discount");
                });
        }
    }, [isSenior]);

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
        // Total = Subtotal - Discount (same as subtotal after discount, VAT is just for display)
        const updatedTotalAmount = subtotalAfterDiscount;
        const changeAmount = parseFloat(paid1) - updatedTotalAmount;
        setUpdateTotal(updatedTotalAmount?.toFixed(2));
        setChange(changeAmount >= 0 ? changeAmount?.toFixed(2) : 0);
    }, [orderDiscount, paid, total]);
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
        axios
            .post("/admin/cart", { 
                id,
                is_senior_customer: isSenior,
                item_discount_percent: isSenior ? 20 : 0
            })
            .then((res) => {
                setCartUpdated((prev) => !prev);
                playSound(SuccessSound);
                toast.success(res?.data?.message);
            })
            .catch((err) => {
                playSound(WarningSound);
                toast.error(errorText(err));
            });
    }
    function updateCart(action, id) {
        axios
            .put(`/admin/cart/${action}`, { id })
            .then((res) => {
                setCartUpdated((prev) => !prev);
                playSound(SuccessSound);
                toast.success(res?.data?.message);
            })
            .catch((err) => {
                playSound(WarningSound);
                toast.error(errorText(err));
            });
    }
    function removeFromCart(id) {
        Swal.fire({
            title: "Are you sure you want to delete this item?",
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
                updateCart("delete", id);
            }
        });
    }
    const increment = (item) => updateCart("increment", item.id);
    const decrement = (item) =>
        item.quantity > 1
            ? updateCart("decrement", item.id)
            : removeFromCart(item.id);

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
                        setCartUpdated((prev) => !prev);
                        playSound(SuccessSound);
                        toast.success(res?.data?.message);
                    })
                    .catch((err) => {
                        playSound(WarningSound);
                        toast.error(errorText(err));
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
            title: `Are you sure you want to complete this order? <br>Total: ${peso(updateTotal)}<br>${balance > 0 ? `Balance due: ${peso(balance)}` : `Change: ${peso(change)}`}`,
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
                        setCartUpdated((prev) => !prev);
                        setProductUpdated(!productUpdated);
                        toast.success(res?.data?.message);
                        // window.location.href = `orders/invoice/${res?.data?.order?.id}`;
                        window.location.href = `orders/pos-invoice/${res?.data?.order?.id}`;
                    })
                    .catch((err) => {
                        toast.error(errorText(err));
                    });
            } else if (result.isDenied) {
                return;
            }
        });
    }
    const totalAmount = parseFloat(updateTotal || 0);
    const netOfVat = totalAmount / 1.12;
    const balance = totalAmount - (parseFloat(paid) || 0);
    const vatRemoved = carts.reduce(
        (sum, item) => sum + item.vat_exemption * item.quantity,
        0
    );
    const seniorDiscount = carts.reduce(
        (sum, item) => sum + item.item_discount * item.quantity,
        0
    );
    const itemCount = carts.reduce((sum, item) => sum + item.quantity, 0);
    const cartByProduct = new Map(carts.map((item) => [item.product_id, item]));
    const uniqueProducts = [
        ...new Map(products.map((p) => [p.id, p])).values(),
    ];
    const categoryCounts = uniqueProducts.reduce((counts, p) => {
        if (p.category_name) {
            counts[p.category_name] = (counts[p.category_name] || 0) + 1;
        }
        return counts;
    }, {});
    const categories = Object.keys(categoryCounts).sort();
    // A search can leave the chosen category with no results, so fall back to all
    const activeCategory = categoryCounts[category] ? category : "";
    const shownProducts = activeCategory
        ? uniqueProducts.filter((p) => p.category_name === activeCategory)
        : uniqueProducts;

    return (
        <>
            <div className="pos">
                <section className="pos-main">
                    <div className="pos-search">
                        <label className="pos-field">
                            <i className="fas fa-search"></i>
                            <input
                                type="text"
                                aria-label="Medicine name"
                                placeholder="Search medicine name"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                            />
                        </label>
                        <label className="pos-field">
                            <i className="fas fa-barcode"></i>
                            <input
                                type="text"
                                aria-label="Barcode"
                                placeholder="Scan or type barcode"
                                value={searchBarcode}
                                autoFocus
                                onChange={(e) =>
                                    setSearchBarcode(e.target.value)
                                }
                            />
                        </label>
                    </div>

                    <div className="pos-tabs">
                        <button
                            type="button"
                            className={activeCategory === "" ? "active" : ""}
                            onClick={() => setCategory("")}
                        >
                            All <span>({uniqueProducts.length})</span>
                        </button>
                        {categories.map((name) => (
                            <button
                                type="button"
                                key={name}
                                className={
                                    activeCategory === name ? "active" : ""
                                }
                                onClick={() => setCategory(name)}
                            >
                                {name} <span>({categoryCounts[name]})</span>
                            </button>
                        ))}
                    </div>

                    <div className="pos-products">
                        {shownProducts.map((product) => {
                            const item = cartByProduct.get(product.id);
                            const add = () =>
                                item
                                    ? increment(item)
                                    : addProductToCart(product.id);
                            return (
                                <div
                                    className={`pos-card ${item ? "in-cart" : ""}`}
                                    key={product.id}
                                    onClick={add}
                                >
                                    {!!product.requires_prescription && (
                                        <span
                                            className="pos-rx"
                                            title="Requires Prescription"
                                        >
                                            Rx
                                        </span>
                                    )}
                                    <img
                                        src={
                                            product.image_url ||
                                            `${fullDomainWithPort}/storage/${product.image}`
                                        }
                                        alt=""
                                        onError={(e) => {
                                            e.target.onerror = null;
                                            e.target.src = `${fullDomainWithPort}/assets/images/no-image.png`;
                                        }}
                                    />
                                    <p className="product-name">
                                        {product.name}
                                    </p>
                                    <p className="pos-meta">
                                        {product.quantity} in stock
                                        {product.batch_number && (
                                            <span>
                                                Batch {product.batch_number}
                                            </span>
                                        )}
                                        {product.expire_date && (
                                            <span>
                                                Exp {product.expire_date}
                                            </span>
                                        )}
                                    </p>
                                    <div className="pos-card-foot">
                                        <strong>
                                            {peso(product.discounted_price)}
                                        </strong>
                                        <div
                                            className="pos-stepper"
                                            onClick={(e) => e.stopPropagation()}
                                        >
                                            <button
                                                type="button"
                                                aria-label={`Remove one ${product.name}`}
                                                disabled={!item}
                                                onClick={() => decrement(item)}
                                            >
                                                <i className="fas fa-minus"></i>
                                            </button>
                                            <span>{item?.quantity || 0}</span>
                                            <button
                                                type="button"
                                                aria-label={`Add one ${product.name}`}
                                                onClick={add}
                                            >
                                                <i className="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                        {!loading && shownProducts.length === 0 && (
                            <p className="pos-empty">No medicines found.</p>
                        )}
                        {loading && <p className="pos-empty">Loading...</p>}
                    </div>
                </section>

                <aside className={`pos-order ${showOrder ? "open" : ""}`}>
                    <div className="pos-order-head">
                        <button
                            type="button"
                            className="pos-icon-btn pos-back"
                            aria-label="Back to medicines"
                            onClick={() => setShowOrder(false)}
                        >
                            <i className="fas fa-arrow-left"></i>
                        </button>
                        <h2>
                            Current order
                            <small>
                                {itemCount} {itemCount === 1 ? "item" : "items"}
                            </small>
                        </h2>
                        <button
                            type="button"
                            className="pos-icon-btn danger"
                            aria-label="Clear cart"
                            title="Clear cart"
                            disabled={total <= 0}
                            onClick={() => cartEmpty()}
                        >
                            <i className="fas fa-trash"></i>
                        </button>
                    </div>

                    <CustomerSelect
                        setCustomerId={setCustomerId}
                        setCustomerData={setCustomerData}
                    />
                    <label className="pos-check">
                        <input
                            type="checkbox"
                            id="isSeniorCheckbox"
                            checked={isSeniorWalkin}
                            onChange={(e) => setIsSeniorWalkin(e.target.checked)}
                        />
                        Senior Citizen (20% discount)
                    </label>

                    <Cart
                        carts={carts}
                        increment={increment}
                        decrement={decrement}
                        removeFromCart={removeFromCart}
                    />

                    <div className="pos-totals">
                        {isSenior ? (
                            <>
                                <div className="pos-row">
                                    <span>Price with VAT</span>
                                    <span>
                                        {peso(total + vatRemoved + seniorDiscount)}
                                    </span>
                                </div>
                                <div className="pos-row exempt">
                                    <span>Less VAT (exempt)</span>
                                    <span>-{peso(vatRemoved)}</span>
                                </div>
                                <div className="pos-row exempt">
                                    <span>Less 20% senior discount</span>
                                    <span>-{peso(seniorDiscount)}</span>
                                </div>
                            </>
                        ) : (
                            <>
                                <div className="pos-row">
                                    <span>Subtotal</span>
                                    <span>{peso(netOfVat)}</span>
                                </div>
                                <div className="pos-row">
                                    <span>VAT</span>
                                    <span>{peso(totalAmount - netOfVat)}</span>
                                </div>
                            </>
                        )}
                        <div className="pos-row">
                            <label htmlFor="posDiscount">Discount</label>
                            <input
                                id="posDiscount"
                                type="number"
                                inputMode="decimal"
                                min={0}
                                disabled={total <= 0}
                                value={orderDiscount}
                                onFocus={(e) => e.target.select()}
                                onChange={(e) => {
                                    const value = e.target.value;
                                    if (
                                        parseFloat(value) > total ||
                                        parseFloat(value) < 0
                                    ) {
                                        return;
                                    }
                                    setOrderDiscount(value);
                                }}
                            />
                        </div>
                        <label className="pos-check">
                            <input
                                type="checkbox"
                                disabled={total <= 0}
                                onChange={(e) =>
                                    setOrderDiscount(
                                        e.target.checked
                                            ? (total % 1).toFixed(2)
                                            : 0
                                    )
                                }
                            />
                            Apply fractional discount
                        </label>
                        <div className="pos-row grand">
                            <span>Total payable</span>
                            <span>{peso(totalAmount)}</span>
                        </div>
                        <div className="pos-row">
                            <label htmlFor="posPaid">Paid</label>
                            <input
                                id="posPaid"
                                type="number"
                                inputMode="decimal"
                                min={0}
                                max={9999999999}
                                disabled={total <= 0}
                                value={paid}
                                onFocus={(e) => e.target.select()}
                                onChange={(e) => {
                                    const value = e.target.value;
                                    if (parseFloat(value) < 0) {
                                        return;
                                    }
                                    setPaid(value);
                                }}
                            />
                        </div>
                        <div className="pos-row">
                            <span>Change</span>
                            <span>{peso(change)}</span>
                        </div>
                    </div>
                    <button
                        type="button"
                        className="pos-checkout"
                        disabled={total <= 0}
                        onClick={() => orderCreate()}
                    >
                        Complete order
                    </button>
                </aside>

                <button
                    type="button"
                    className="pos-bar"
                    onClick={() => setShowOrder(true)}
                >
                    <span>
                        <i className="fas fa-shopping-cart"></i> View order (
                        {itemCount})
                    </span>
                    <strong>{peso(totalAmount)}</strong>
                </button>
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
                        width: 380, maxWidth: 'calc(100vw - 32px)', boxShadow: '0 4px 24px rgba(0,0,0,0.2)',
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