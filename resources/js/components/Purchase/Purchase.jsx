import React, { useEffect, useRef, useState } from "react";
import Suppliers from "./Suppliers";
import axios from "axios";
import Swal from "sweetalert2";
import toast, { Toaster } from "react-hot-toast";
import peso from "../../utils/peso";

// Today's date as YYYY-MM-DD in the computer's local time (Asia/Manila)
const todayLocal = () => {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
};

const round2 = (amount) => parseFloat(amount.toFixed(2));
const lineTotal = (product) =>
    round2((parseFloat(product.purchase_price) || 0) * (parseInt(product.qty) || 0));

const findMedicines = async (search) =>
    (await axios.get("/admin/medicines", { params: { search } })).data?.data || [];

const errorText = (error) =>
    error.response?.data?.message ||
    error.response?.data?.error ||
    "No connection. Please try again.";

// New purchase, or an existing one when purchaseId is given
export default function Purchase({ purchaseId = null }) {
    const [vendor, setVendor] = useState({ value: 1, label: "Own Supplier" });
    const [supplierId, setSupplierId] = useState(null);
    const [date, setDate] = useState(todayLocal());
    const [invoiceNumber, setInvoiceNumber] = useState("");
    const [discount, setDiscount] = useState("");
    const [shipping, setShipping] = useState("");
    const [products, setProducts] = useState([]);
    const [search, setSearch] = useState("");
    const [results, setResults] = useState(null); // null until a search has finished
    const [saving, setSaving] = useState(false);
    const [loaded, setLoaded] = useState(!purchaseId);
    const searchBox = useRef(null);

    useEffect(() => {
        if (purchaseId) {
            loadPurchase();
            return;
        }
        const barcode = new URLSearchParams(window.location.search).get("barcode");
        if (barcode) addTyped(barcode);
    }, []);

    const loadPurchase = async () => {
        try {
            const { data } = await axios.get(`/admin/purchase/${purchaseId}`);
            setProducts(
                data.items.map((item) => ({
                    item_id: item.id,
                    id: item.medicine_id,
                    name: item.name,
                    price: item.price,
                    purchase_price: item.purchase_price,
                    stock: item.stock,
                    qty: item.quantity,
                    batch_number: item.batch_number,
                    expiry_date: item.expiry_date?.slice(0, 10) || "",
                }))
            );
            setDate(data.date.slice(0, 10));
            setInvoiceNumber(data.invoice_number || "");
            setVendor({ value: data.supplier_id, label: data.supplier?.name });
            // Saved as an amount, typed as a percentage
            setDiscount(data.discount_value > 0 ? (data.discount_value / data.sub_total) * 100 : "");
            setShipping(data.shipping || "");
            setLoaded(true);
        } catch (error) {
            toast.error(errorText(error));
        }
    };

    // Medicines that match what is typed
    useEffect(() => {
        setResults(null);
        if (!search.trim()) return;

        let current = true;
        const timer = setTimeout(async () => {
            try {
                const found = await findMedicines(search.trim());
                if (current) setResults(found);
            } catch (error) {
                if (current) toast.error(errorText(error));
            }
        }, 200);
        return () => {
            current = false;
            clearTimeout(timer);
        };
    }, [search]);

    const addProduct = (medicine) => {
        setProducts((list) =>
            list.some((product) => product.id === medicine.id)
                ? list.map((product) =>
                      product.id === medicine.id
                          ? { ...product, qty: (parseInt(product.qty) || 0) + 1 }
                          : product
                  )
                : [
                      ...list,
                      {
                          id: medicine.id,
                          name: medicine.name,
                          price: medicine.price,
                          purchase_price: medicine.purchase_price || "",
                          stock: medicine.quantity,
                          qty: 1,
                          expiry_date: "",
                          supplier_name: medicine.supplier_name,
                          unit_name: medicine.unit_name,
                      },
                  ]
        );
        setSearch("");
        searchBox.current?.focus();
    };

    // Enter key and barcode scanners: add the medicine only when it is clear which one is meant
    const addTyped = async (text) => {
        if (!text.trim()) return;
        try {
            const found = await findMedicines(text.trim());
            const match =
                found.find((medicine) => medicine.sku === text.trim()) ||
                (found.length === 1 ? found[0] : null);
            if (match) {
                addProduct(match);
            } else {
                setSearch(text);
                toast(found.length ? "Tap the product you want to add." : "No product found.");
            }
        } catch (error) {
            toast.error(errorText(error));
        }
    };

    const change = (id, values) =>
        setProducts((list) =>
            list.map((product) => (product.id === id ? { ...product, ...values } : product))
        );

    // Prices include VAT, so VAT is taken out of them. The discount is on the net amount.
    const gross = round2(products.reduce((sum, product) => sum + lineTotal(product), 0));
    const subTotal = round2(gross / 1.12);
    const discountPercentage = parseFloat(discount) || 0;
    const discountAmount = round2((subTotal * discountPercentage) / 100);
    const shippingAmount = round2(parseFloat(shipping) || 0);
    const totals = {
        subTotal,
        originalSubTotal: subTotal,
        vat: round2(gross - subTotal),
        discountPercentage,
        discountAmount,
        shipping: shippingAmount,
        grandTotal: round2(gross - discountAmount + shippingAmount),
    };

    const problem = () => {
        if (!date) return "Please choose the purchase date.";
        if (!supplierId) return "Please choose a vendor.";
        if (!products.length) return "Please add at least one product.";
        const noQty = products.find((product) => !(parseInt(product.qty) >= 1));
        if (noQty) return `Please enter the quantity of ${noQty.name}.`;
        if (discountPercentage < 0 || discountPercentage > 100) return "The discount must be from 0 to 100%.";
        if (totals.grandTotal <= 0) return "Please enter the purchase price of your products.";
        return null;
    };

    const save = async () => {
        const message = problem();
        if (message) {
            toast.error(message);
            return;
        }

        const count = `${products.length} ${products.length === 1 ? "product" : "products"}`;
        const answer = await Swal.fire({
            title: purchaseId ? "Save the changes?" : "Save this purchase?",
            text: `${count}, ${peso(totals.grandTotal)} in total`,
            showCancelButton: true,
            confirmButtonText: "Save",
            cancelButtonText: "Go back",
            confirmButtonColor: "#2b7f74",
            reverseButtons: true,
        });
        if (!answer.isConfirmed) return;

        setSaving(true);
        try {
            await axios.post("/admin/purchase", {
                purchase_id: purchaseId,
                date,
                invoice_number: invoiceNumber,
                products: products.map((product) => ({
                    ...product,
                    qty: parseInt(product.qty),
                    purchase_price: parseFloat(product.purchase_price) || 0,
                })),
                supplierId,
                totals,
            });
            window.location.href = "/admin/purchase";
        } catch (error) {
            toast.error(errorText(error));
            setSaving(false);
        }
    };

    const saveButton = (
        <button type="button" className="list-btn" onClick={save} disabled={saving || !loaded}>
            {saving ? "Saving..." : purchaseId ? "Save changes" : "Save purchase"}
        </button>
    );

    return (
        <div className="list-page buy">
            <a href="/admin/purchase" className="buy-back">
                <i className="fas fa-arrow-left"></i> Purchases
            </a>
            <div className="list-head">
                <h1>{purchaseId ? "Edit purchase" : "New purchase"}</h1>
            </div>

            <div className="buy-layout">
                <div>
                    <section className="buy-card buy-details">
                        <div className="buy-field">
                            <span>Vendor</span>
                            <Suppliers setSupplierId={setSupplierId} oldSupplier={vendor} />
                        </div>
                        <label className="buy-field">
                            <span>Purchase date</span>
                            <input type="date" value={date} onChange={(e) => setDate(e.target.value)} />
                        </label>
                        <label className="buy-field">
                            <span>Invoice number</span>
                            <input
                                type="text"
                                value={invoiceNumber}
                                placeholder="Leave blank for automatic"
                                readOnly={!!purchaseId}
                                onChange={(e) => setInvoiceNumber(e.target.value)}
                            />
                        </label>
                    </section>

                    <div className="buy-search">
                        <i className="fas fa-search" aria-hidden="true"></i>
                        <input
                            ref={searchBox}
                            type="search"
                            value={search}
                            placeholder="Add product by name or barcode"
                            aria-label="Add product by name or barcode"
                            autoComplete="off"
                            onChange={(e) => setSearch(e.target.value)}
                            onKeyDown={(e) => {
                                if (e.key === "Enter") {
                                    e.preventDefault();
                                    addTyped(search);
                                }
                                if (e.key === "Escape") setSearch("");
                            }}
                        />
                        {results && (
                            <div className="buy-results">
                                {results.map((medicine) => (
                                    <button type="button" key={medicine.id} onClick={() => addProduct(medicine)}>
                                        <span>
                                            <strong>{medicine.name}</strong>
                                            <small>
                                                {medicine.quantity} {medicine.unit_name} in stock
                                                {medicine.supplier_name ? ` · ${medicine.supplier_name}` : ""}
                                            </small>
                                        </span>
                                        <i className="fas fa-plus" aria-hidden="true"></i>
                                    </button>
                                ))}
                                {!results.length && <p>No product found.</p>}
                            </div>
                        )}
                    </div>

                    {products.map((product) => (
                        <section className="buy-card buy-item" key={product.item_id ?? `new-${product.id}`}>
                            <div className="buy-name">
                                <strong>{product.name}</strong>
                                <small>
                                    {product.stock} {product.unit_name} in stock
                                    {product.supplier_name ? ` · ${product.supplier_name}` : ""}
                                    {product.batch_number ? ` · Batch ${product.batch_number}` : ""}
                                </small>
                            </div>
                            {/* Products already saved in a purchase can't be taken out of it here */}
                            {!product.item_id && (
                                <button
                                    type="button"
                                    className="buy-remove"
                                    aria-label={`Remove ${product.name}`}
                                    onClick={() => setProducts(products.filter((other) => other.id !== product.id))}
                                >
                                    <i className="fas fa-trash"></i>
                                </button>
                            )}
                            <div className="buy-field">
                                <span>Quantity</span>
                                <div className="buy-qty">
                                    <button
                                        type="button"
                                        aria-label="One less"
                                        disabled={!(product.qty > 1)}
                                        onClick={() => change(product.id, { qty: parseInt(product.qty) - 1 })}
                                    >
                                        −
                                    </button>
                                    <input
                                        type="number"
                                        inputMode="numeric"
                                        min="1"
                                        aria-label="Quantity"
                                        value={product.qty}
                                        onChange={(e) => change(product.id, { qty: e.target.value })}
                                    />
                                    <button
                                        type="button"
                                        aria-label="One more"
                                        onClick={() => change(product.id, { qty: (parseInt(product.qty) || 0) + 1 })}
                                    >
                                        +
                                    </button>
                                </div>
                            </div>
                            <label className="buy-field">
                                <span>Purchase price (₱)</span>
                                <input
                                    type="number"
                                    inputMode="decimal"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                    value={product.purchase_price}
                                    onChange={(e) => change(product.id, { purchase_price: e.target.value })}
                                />
                            </label>
                            <label className="buy-field">
                                <span>Expiry date</span>
                                <input
                                    type="date"
                                    value={product.expiry_date}
                                    onChange={(e) => change(product.id, { expiry_date: e.target.value })}
                                />
                            </label>
                            <div className="buy-field buy-line">
                                <span>Amount</span>
                                <strong>{peso(lineTotal(product))}</strong>
                            </div>
                        </section>
                    ))}

                    {!products.length && loaded && (
                        <p className="buy-empty">No products yet. Search above and tap a product to add it.</p>
                    )}
                    {!purchaseId && products.length > 0 && (
                        <p className="buy-hint">Each product gets its batch number when you save.</p>
                    )}
                </div>

                <aside className="buy-card buy-summary">
                    <h2>Summary</h2>
                    <div className="buy-extra">
                        <label className="buy-field">
                            <span>Discount (%)</span>
                            <input
                                type="number"
                                inputMode="decimal"
                                min="0"
                                max="100"
                                placeholder="0"
                                value={discount === "" ? "" : typeof discount === "number" ? round2(discount) : discount}
                                onChange={(e) => setDiscount(e.target.value)}
                            />
                        </label>
                        <label className="buy-field">
                            <span>Shipping (₱)</span>
                            <input
                                type="number"
                                inputMode="decimal"
                                min="0"
                                placeholder="0.00"
                                value={shipping}
                                onChange={(e) => setShipping(e.target.value)}
                            />
                        </label>
                    </div>
                    <dl>
                        <dt>Subtotal</dt>
                        <dd>{peso(totals.subTotal)}</dd>
                        <dt>VAT (12%)</dt>
                        <dd>{peso(totals.vat)}</dd>
                        {totals.discountAmount > 0 && (
                            <>
                                <dt>Discount</dt>
                                <dd>-{peso(totals.discountAmount)}</dd>
                            </>
                        )}
                        {totals.shipping > 0 && (
                            <>
                                <dt>Shipping</dt>
                                <dd>{peso(totals.shipping)}</dd>
                            </>
                        )}
                    </dl>
                    {/* Stays at the bottom of the screen on phones and tablets */}
                    <div className="buy-pay">
                        <div>
                            <span>Total</span>
                            <strong>{peso(totals.grandTotal)}</strong>
                        </div>
                        {saveButton}
                    </div>
                </aside>
            </div>

            <Toaster position="top-center" />
        </div>
    );
}
