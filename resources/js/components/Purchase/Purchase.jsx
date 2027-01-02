import React, { useCallback, useEffect, useState } from "react";
import Suppliers from "./Suppliers";
import axios from "axios";
import Swal from "sweetalert2";
import toast, { Toaster } from "react-hot-toast";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";

// Today's date as YYYY-MM-DD in the computer's local time (Asia/Manila)
const todayLocal = () => {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
};
const formatLocalDate = (d) =>
    d ? `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}` : null;

export default function Purchase() {
    console.log("Purchase component mounted!");
    const [searchTerm, setSearchTerm] = useState("");
    const [barcode, setBarcode] = useState("");
    const [selectedSupplier, setSelectedSupplier] = useState({
        value: 1,
        label: "Own Supplier",
    });
    const [purchaseId, setPurchaseId] = useState(null);
    const [date, setDate] = useState(todayLocal());
    const [invoiceNumber, setInvoiceNumber] = useState("");
    const [supplierId, setSupplierId] = useState(null);
    const [tax, setTax] = useState(0);
    const [discount, setDiscount] = useState(0);
    const [shipping, setShipping] = useState(0);
    const [products, setProducts] = useState([]);
    const [searchResults, setSearchResults] = useState([]);
    const [status, setStatus] = useState(null);
    const [originalTax, setOriginalTax] = useState(0);
    const [originalSubTotal, setOriginalSubTotal] = useState(0);
    const [originalDiscountAmount, setOriginalDiscountAmount] = useState(0);
    const [isEditingExisting, setIsEditingExisting] = useState(false);

    const getStatusLabel = (statusValue) => {
        const statusLabels = {
            0: 'Pending',
            1: 'In Progress',
            2: 'Delivered',
            3: 'Paid',
            4: 'Returned'
        };
        return statusLabels[statusValue] || 'Unknown';
    };
    useEffect(() => {
        const searchParams = new URLSearchParams(window.location.search);
        const barcodeParam = searchParams.get("barcode");
        if (barcodeParam) {
            setSearchTerm(barcodeParam);
            setBarcode(barcodeParam);
        }
    }, []);

    /**
     * Generate a unique batch number from the backend
     * The backend generates random 4-digit numbers and checks for uniqueness
     */
    const generateBatchNumber = useCallback(() => {
        const now = new Date();
        const year = String(now.getFullYear()).slice(-2);
        const month = String(now.getMonth() + 1).padStart(2, "0");
        const day = String(now.getDate()).padStart(2, "0");
        const dateStr = `${year}${month}${day}`;
        const randomNum = String(Math.floor(Math.random() * 9000) + 1000); // 1000-9999
        const batchNum = `BN-${dateStr}-${randomNum}`;
        console.group('🔍 BATCH NUMBER DEBUG');
        console.log('📅 Date:', dateStr);
        console.log('🎲 Random Number:', randomNum);
        console.log('📦 Generated Batch Number:', batchNum);
        console.log('✅ Time:', new Date().toLocaleTimeString());
        console.groupEnd();
        return batchNum;
    }, []);
    useEffect(() => {
        if (barcode) {
            getProducts();
        }
    }, [barcode]);

    const getPurchaseProducts = useCallback(async () => {
        try {
            const res = await axios.get(`/admin/purchase/${purchaseId}`);
            const purchaseData = res.data;
            const purchaseProducts = purchaseData?.items?.map((item) => ({
                item_id: item.id,
                id: item.product_id,
                name: item.name,
                price: item.price,
                purchase_price: item.purchase_price,
                stock: item.stock,
                qty: item.quantity,
                batch_number: item.batch_number || "",
                expiry_date: item.expiry_date || "",
                subTotal: item.purchase_price * item.quantity,
            }));
            setProducts(purchaseProducts);
            setDate(purchaseData?.date ? purchaseData.date.split(" ")[0] : todayLocal());
            setInvoiceNumber(purchaseData?.invoice_number || "");
            setSelectedSupplier({
                value: purchaseData?.supplier_id,
                label: purchaseData?.supplier?.name,
            });
            setDiscount(purchaseData?.discount_value);
            setShipping(purchaseData?.shipping);
            setTax(purchaseData?.tax);
            setOriginalTax(purchaseData?.tax);
            setOriginalSubTotal(purchaseData?.sub_total);
            setOriginalDiscountAmount(purchaseData?.discount_value);
            setStatus(purchaseData?.status);
            setIsEditingExisting(true);
        } catch (error) {
            console.error("Error fetching products:", error);
        } finally {
        }
    }, [purchaseId]);

    const getProducts = useCallback(async () => {
        if (!searchTerm.trim()) {
            console.log("Search term is empty");
            return;
        }

        // Optional: Uncomment if you want to show loading state
        // setLoading(true);

        try {
            const res = await axios.get("/admin/medicines", {
                params: { search: searchTerm },
            });

            const productsData = res.data;

            // Ensure productsData and productsData.data exist
            if (productsData?.data && productsData.data.length) {
                productsData.data.forEach((product) => {
                    const existingProductIndex = products.findIndex(
                        (p) => p.id === product.id
                    );
                    if (existingProductIndex !== -1) {
                        // Product exists, increment qty
                        setProducts((prevProducts) => {
                            const updatedProducts = [...prevProducts];
                            updatedProducts[existingProductIndex].qty += 1; // Increment qty
                            updatedProducts[existingProductIndex].subTotal =
                                updatedProducts[existingProductIndex]
                                    .purchase_price *
                                updatedProducts[existingProductIndex].qty; // Update subTotal
                            return updatedProducts;
                        });
                    } else {
                        // New product, add to the list with auto-generated batch number
                        const newProduct = {
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            purchase_price: product.purchase_price,
                            stock: product.quantity,
                            qty: 1,
                            batch_number: generateBatchNumber(),
                            expiry_date: "",
                            supplier_name: product.supplier_name || "-",
                            unit_name: product.unit_name || "-",
                            subTotal: product.purchase_price,
                        };
                        setProducts((prevProducts) => [
                            ...prevProducts,
                            newProduct,
                        ]);
                    }
                });
            }
        } catch (error) {
            console.error("Error fetching products:", error);
        } finally {
            // Optional: Uncomment if you want to hide loading state
            // setLoading(false);

            // Clear searchTerm if needed
            setSearchTerm("");
        }
    }, [searchTerm, generateBatchNumber]);

    // Handle deletion of a product
    const handleDelete = (id) => {
        setProducts(products.filter((product) => product.id !== id));
    };

    // Update quantity and recalculate subtotal
    const handleQtyChange = (id, value) => {
        const updatedProducts = products.map((product) => {
            if (product.id === id) {
                const newQty = parseInt(value) || 0;
                return {
                    ...product,
                    qty: newQty,
                    subTotal: parseFloat(
                        (product.purchase_price * newQty).toFixed(2)
                    ),
                };
            }
            return product;
        });
        setProducts(updatedProducts);
    };

    // Update purchase price and recalculate subtotal
    const handlePriceChange = (id, value) => {
        const updatedProducts = products.map((product) => {
            if (product.id === id) {
                const newPrice = parseFloat(value) || 0;
                return {
                    ...product,
                    purchase_price: newPrice,
                    subTotal: parseFloat((product.qty * newPrice).toFixed(2)),
                };
            }
            return product;
        });
        setProducts(updatedProducts);
    };

    // Update batch number
    const handleBatchNumberChange = (id, value) => {
        const updatedProducts = products.map((product) => {
            if (product.id === id) {
                return {
                    ...product,
                    batch_number: value,
                };
            }
            return product;
        });
        setProducts(updatedProducts);
    };

    // Update expiry date
    const handleExpiryDateChange = (id, value) => {
        const updatedProducts = products.map((product) => {
            if (product.id === id) {
                return {
                    ...product,
                    expiry_date: value,
                };
            }
            return product;
        });
        setProducts(updatedProducts);
    };

    // Add a new product by searching
    const handleSearchAdd = () => {
        getProducts();
    };

    // Calculate totals with two decimal places
    const calculateTotals = () => {
        try {
            // Sum the gross totals (VAT-inclusive prices)
            const grossTotal = parseFloat(
                products.reduce((sum, product) => sum + (product?.subTotal || 0), 0).toFixed(2)
            );
            
            // Extract VAT from inclusive prices: VAT = (Price / 1.12) gives net, then VAT = Price - Net
            const netSubTotal = parseFloat((grossTotal / 1.12).toFixed(2));
            const vatAmount = parseFloat((grossTotal - netSubTotal).toFixed(2));
            
            // Discount amount: percentage of net subtotal
            const discountAmount = parseFloat((((netSubTotal * (discount || 0)) / 100) || 0).toFixed(2));
            
            // Shipping amount
            const formattedShipping = parseFloat(((shipping || 0) || 0).toFixed(2));
            
            // Total = Net Subtotal + VAT - Discount + Shipping
            const grandTotal = parseFloat(
                (netSubTotal + vatAmount - discountAmount + formattedShipping).toFixed(2)
            );

            return {
                subTotal: netSubTotal,
                originalSubTotal: netSubTotal,
                vat: vatAmount,
                discountPercentage: discount,
                discountAmount: discountAmount,
                shipping: formattedShipping,
                grandTotal,
            };
        } catch (error) {
            console.error("Error calculating totals:", error);
            return {
                subTotal: 0,
                originalSubTotal: 0,
                vat: 0,
                discountPercentage: 0,
                discountAmount: 0,
                shipping: 0,
                grandTotal: 0,
            };
        }
    };

    const totals = calculateTotals();
    const handleSubmit = async () => {
        if (totals.grandTotal <= 0) {
            //    toast.error("Total must be greater than zero.");
            return;
        }
        if (!date) {
            toast.error("Please select purchase date.");
            return;
        }
        if (!supplierId) {
            toast.error("Please select a supplier.");
            return;
        }

        // Show confirmation dialog
        Swal.fire({
            title: `Are you sure you want to save this purchase?`,
            showDenyButton: true,
            confirmButtonText: "Yes",
            denyButtonText: "No",
            customClass: {
                actions: "my-actions",
                cancelButton: "order-1 right-gap",
                confirmButton: "order-2",
                denyButton: "order-3",
            },
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    console.group('📤 SENDING PURCHASE DATA TO BACKEND');
                    console.log('Products being sent:', products);
                    console.log('Batch numbers:',products.map(p => p.batch_number));
                    console.groupEnd();
                    
                    const res = await axios.post("/admin/purchase", {
                        purchase_id: purchaseId,
                        date,
                        invoice_number: invoiceNumber,
                        products: products.map(p => ({
                            ...p,
                            batch_number: null  // Don't send batch number - let backend generate it
                        })),
                        supplierId,
                        totals,
                    });
                    setProducts([]);
                    toast.success(res?.data?.message);
                    window.location.href = "/admin/purchase";
                } catch (err) {
                    toast.error(
                        err.response?.data?.message || "An error occurred"
                    );
                }
            }
        });
    };

    // product search
    useEffect(() => {
        // Define the asynchronous function
        async function getProducts() {
            if (!searchTerm.trim()) {
                setSearchResults([]);
                return;
            }

            try {
                const res = await axios.get("/admin/medicines", {
                    params: { search: searchTerm },
                });

                const productsData = res.data;
                setSearchResults(productsData?.data || []);
            } catch (error) {
                console.error("Error fetching products:", error);
            }
        }
        // Call the async function inside useEffect
        getProducts();
    }, [searchTerm]);
    // Handle adding selected product to the products list
    // Handle adding selected product to the products list
    const handleProductSelect = (product) => {
        const existingProductIndex = products.findIndex(
            (p) => p.id === product.id
        );

        if (existingProductIndex !== -1) {
            // If product exists, increment quantity
            setProducts((prevProducts) => {
                const updatedProducts = [...prevProducts];
                updatedProducts[existingProductIndex].qty += 1;
                updatedProducts[existingProductIndex].subTotal =
                    updatedProducts[existingProductIndex].purchase_price *
                    updatedProducts[existingProductIndex].qty;
                return updatedProducts;
            });
        } else {
            // Add new product to the list with auto-generated batch number
            const newProduct = {
                id: product.id,
                name: product.name,
                price: product.price,
                purchase_price: product.purchase_price,
                stock: product.quantity,
                qty: 1,
                batch_number: generateBatchNumber(),
                expiry_date: "",
                supplier_name: product.supplier_name || "-",
                unit_name: product.unit_name || "-",
                subTotal: product.purchase_price,
            };
            setProducts((prevProducts) => [...prevProducts, newProduct]);
        }

        // Clear search term and results
        setSearchTerm("");
        setSearchResults([]);
    };
    return (
        <>
            <div className="container-fluid">
                <div className="card">
                    <div className="card-body">
                        <div className="row mb-3">
                            <div className="col-12">
                                <a href="/admin/purchase" className="btn btn-secondary btn-sm">
                                    <i className="fas fa-arrow-left"></i> Back to Purchases
                                </a>
                            </div>
                        </div>
                        <div className="row">
                            <div className="mb-3 col-md-6">
                                <label htmlFor="date" className="form-label">
                                    Purchase Date
                                    <span className="text-danger">*</span>
                                </label>
                                <div>
                                    <DatePicker
                                        name="date"
                                        className="form-control"
                                        placeholderText="Enter purchase date"
                                        selected={date ? new Date(date + "T00:00:00") : null}
                                        dateFormat="yyyy-MM-dd"
                                        onChange={(date) => {
                                            const formattedDate = formatLocalDate(date);
                                            setDate(formattedDate);
                                        }}
                                    />
                                </div>
                            </div>
                            <div className="mb-3 col-md-6">
                                <label
                                    htmlFor="invoice_number"
                                    className="form-label"
                                >
                                    Invoice Number
                                    <small className="text-muted ms-1">(Auto-generated if empty)</small>
                                </label>
                                <input
                                    type="text"
                                    className="form-control"
                                    id="invoice_number"
                                    placeholder="Leave blank for auto-generation (INV-YYYY-XXXXX)"
                                    value={invoiceNumber}
                                    onChange={(e) =>
                                        setInvoiceNumber(e.target.value)
                                    }
                                />
                            </div>
                        </div>
                        <div className="row">
                            <div className="mb-3 col-md-6">
                                <label
                                    htmlFor="supplier"
                                    className="form-label"
                                >
                                    Vendor Name
                                    <span className="text-danger">*</span>
                                </label>
                                <Suppliers
                                    setSupplierId={setSupplierId}
                                    oldSupplier={selectedSupplier}
                                />
                            </div>
                            {purchaseId && (
                                <div className="mb-3 col-md-6">
                                    <label htmlFor="status" className="form-label">
                                        Purchase Status
                                    </label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        id="status"
                                        value={getStatusLabel(status)}
                                        readOnly
                                        placeholder="Status"
                                    />
                                </div>
                            )}
                        </div>
                    </div>
                </div>
                <div className="card">
                    <div className="card-body">
                        <div className="row mb-2">
                            <div className="input-group col-6">
                                <div className="input-group-prepend">
                                    <span className="input-group-text">
                                        <i className="fas fa-search"></i>
                                    </span>
                                </div>
                                <input
                                    type="search"
                                    className="form-control form-control-lg"
                                    value={searchTerm}
                                    onChange={(e) =>
                                        setSearchTerm(e.target.value)
                                    }
                                    placeholder="Enter product barcode/name"
                                />
                                <button
                                    className="btn bg-gradient-primary ml-2"
                                    onClick={handleSearchAdd}
                                >
                                    Add Product
                                </button>
                            </div>
                        </div>
                        {/* Display search results below the input */}
                        {searchResults.length > 0 && (
                            <div className="row mb-2">
                                <div
                                    className="col-6"
                                    style={{
                                        maxHeight: "200px",
                                        overflowY: "auto",
                                    }}
                                >
                                    <ul className="list-group">
                                        {searchResults.map((product) => (
                                            <li
                                                key={product.id}
                                                className="list-group-item"
                                                onClick={() =>
                                                    handleProductSelect(product)
                                                }
                                                style={{ cursor: "pointer" }}
                                            >
                                                {product.name}
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            </div>
                        )}
                        <div className="row">
                            <div className="col-12">
                                <table className="table table-sm table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Product Name</th>
                                            <th>Supplier Name</th>
                                            <th>Unit</th>
                                            <th>Purchase Price</th>
                                            <th>Current Stock</th>
                                            <th>Qty</th>
                                            <th>Sub Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {products.map((product, index) => (
                                            <tr key={product.id}>
                                                <td>{index + 1}</td>
                                                <td>{product.name}</td>
                                                <td>{product.supplier_name || '-'}</td>
                                                <td>{product.unit_name || '-'}</td>
                                                <td className="d-flex align-items-center justify-content-center">
                                                    <input
                                                        type="number"
                                                        min="1"
                                                        className="form-control w-50"
                                                        value={
                                                            product.purchase_price
                                                        }
                                                        onChange={(e) =>
                                                            handlePriceChange(
                                                                product.id,
                                                                e.target.value
                                                            )
                                                        }
                                                    />
                                                </td>
                                                <td>{product.stock}</td>
                                                <td className="d-flex align-items-center justify-content-center">
                                                    <input
                                                        type="number"
                                                        min="1"
                                                        className="form-control w-50"
                                                        value={product.qty}
                                                        onChange={(e) =>
                                                            handleQtyChange(
                                                                product.id,
                                                                e.target.value
                                                            )
                                                        }
                                                    />
                                                </td>
                                                <td>
                                                    {product?.subTotal?.toFixed(
                                                        2
                                                    )}
                                                </td>
                                                <td>
                                                    <button
                                                        className="btn btn-danger btn-sm"
                                                        onClick={() =>
                                                            handleDelete(
                                                                product.id
                                                            )
                                                        }
                                                    >
                                                        Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div className="row mt-3">
                            <div className="col-12">
                                <h6>Batch Numbers & Expiry Dates</h6>
                                <div className="table-responsive">
                                    <table className="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Batch Number</th>
                                                <th>Expiry Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {products.map((product) => (
                                                <tr key={product.id}>
                                                    <td>{product.name}</td>
                                                    <td>
                                                        <span className="badge bg-primary" style={{ fontSize: '0.9rem', padding: '0.5rem' }}>
                                                            {product.batch_number || 'Generating...'}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="date"
                                                            className="form-control form-control-sm"
                                                            value={product.expiry_date || ""}
                                                            onChange={(e) =>
                                                                handleExpiryDateChange(
                                                                    product.id,
                                                                    e.target.value
                                                                )
                                                            }
                                                        />
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div className="row">
                            <div className="col-6"></div>
                            <div className="col-6">
                                <div className="table-responsive">
                                    <table className="table table-sm">
                                        <tbody>
                                            <tr>
                                                <th>VAT:</th>
                                                <td className="text-right">
                                                    {totals.vat?.toFixed(2)}
                                                </td>
                                            </tr>
                                            <tr style={{ fontWeight: 'bold', backgroundColor: '#f0f0f0' }}>
                                                <th>Subtotal:</th>
                                                <td className="text-right">
                                                    {totals.subTotal?.toFixed(2)}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Discount:</th>
                                                <td className="text-right">
                                                    -{totals.discountAmount?.toFixed(2)}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Shipping:</th>
                                                <td className="text-right">
                                                    {totals?.shipping?.toFixed(2)}
                                                </td>
                                            </tr>
                                            <tr style={{ fontWeight: 'bold', backgroundColor: '#d4edda' }}>
                                                <th>Total:</th>
                                                <td className="text-right">
                                                    {totals?.grandTotal?.toFixed(
                                                        2
                                                    )}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div className="card">
                    <div className="card-body">
                        <div className="row">
                            <div className="mb-3 col-md-4">
                                <label htmlFor="vat" className="form-label">
                                    VAT (12% - Auto Calculated)
                                </label>
                                <input
                                    type="number"
                                    className="form-control"
                                    value={totals?.vat?.toFixed(2) || '0.00'}
                                    readOnly
                                    placeholder="Auto calculated"
                                    name="vat"
                                />
                            </div>
                            <div className="mb-3 col-md-4">
                                <label
                                    htmlFor="discount"
                                    className="form-label"
                                >
                                    Discount (%)
                                </label>
                                <input
                                    type="number"
                                    min="0"
                                    max="100"
                                    className="form-control"
                                    value={discount}
                                    onChange={(e) =>
                                        setDiscount(
                                            parseFloat(e.target.value) || 0
                                        )
                                    }
                                    placeholder="Enter discount percentage"
                                    name="discount"
                                    readOnly={purchaseId ? true : false}
                                    required
                                />
                            </div>
                            <div className="mb-3 col-md-4">
                                <label
                                    htmlFor="shipping"
                                    className="form-label"
                                >
                                    Shipping Charge
                                </label>
                                <input
                                    type="number"
                                    min="0"
                                    className="form-control"
                                    value={shipping}
                                    onChange={(e) =>
                                        setShipping(
                                            parseFloat(e.target.value) || 0
                                        )
                                    }
                                    placeholder="Enter shipping"
                                    name="shipping"
                                    readOnly={purchaseId ? true : false}
                                    required
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <button
                    type="submit"
                    className="btn btn-md bg-gradient-primary"
                    onClick={handleSubmit}
                >
                    Create
                </button>
                <a href="/admin/purchase" className="btn btn-md btn-secondary ms-2">
                    Cancel
                </a>
            </div>

            <Toaster position="top-right" reverseOrder={false} />
        </>
    );
}
