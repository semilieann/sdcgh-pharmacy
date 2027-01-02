import React from "react";
import peso from "../utils/peso";

export default function Cart({ carts, increment, decrement, removeFromCart }) {
    if (carts.length === 0) {
        return (
            <p className="pos-items pos-empty">
                Tap a medicine to add it to the order.
            </p>
        );
    }
    return (
        <ul className="pos-items">
            {carts.map((item) => {
                const product = item.product;
                return (
                    <li key={item.id}>
                        <div className="pos-item-top">
                            <span className="pos-item-name">
                                {product.name}
                                {!!product.requires_prescription && (
                                    <span
                                        className="pos-rx"
                                        title="Requires Prescription"
                                    >
                                        Rx
                                    </span>
                                )}
                            </span>
                            <strong>{peso(item.row_total)}</strong>
                        </div>
                        <div className="pos-item-body">
                            <div className="pos-item-info">
                                <span>
                                    {peso(product.discounted_price)} each{" "}
                                    {product.price > product.discounted_price && (
                                        <del>{peso(product.price)}</del>
                                    )}
                                </span>
                                {product.batch_number && (
                                    <span>Batch {product.batch_number}</span>
                                )}
                                {product.expire_date && (
                                    <span>Exp {product.expire_date}</span>
                                )}
                                {parseFloat(item.item_discount_percent) > 0 && (
                                    <span className="pos-senior">
                                        Less VAT {peso(item.vat_exemption)}, senior{" "}
                                        {parseFloat(item.item_discount_percent)}%{" "}
                                        {peso(item.item_discount)} each
                                    </span>
                                )}
                            </div>
                            <div className="pos-item-actions">
                                <div className="pos-stepper">
                                    <button
                                        type="button"
                                        aria-label={`Remove one ${product.name}`}
                                        onClick={() => decrement(item)}
                                    >
                                        <i className="fas fa-minus"></i>
                                    </button>
                                    <span>{item.quantity}</span>
                                    <button
                                        type="button"
                                        aria-label={`Add one ${product.name}`}
                                        onClick={() => increment(item)}
                                    >
                                        <i className="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    className="pos-icon-btn danger"
                                    aria-label={`Delete ${product.name}`}
                                    onClick={() => removeFromCart(item.id)}
                                >
                                    <i className="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </li>
                );
            })}
        </ul>
    );
}
