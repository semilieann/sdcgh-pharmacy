@extends('backend.master')
@section('title', 'POS - SDCGH Pharmacy')
@section('content')
<div id="cart"></div>
@push('style')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Mulish:wght@700;800&display=swap">
<style>
    /* The POS fills the screen below the top bar */
    .content-header,
    .main-footer {
        display: none;
    }

    .content-wrapper > .content,
    .content-wrapper > .content > .container-fluid {
        padding: 0;
    }

    .pos {
        --accent: #2b7f74;
        --accent-soft: #d5f5ee;
        --surface: #fff;
        --page: #f8fafb;
        --line: #e3e8ec;
        --text: #1f2933;
        --muted: #5f6b76;
        --danger: #c62f3b;
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        height: calc(100vh - 57px);
        height: calc(100dvh - 57px);
        background: var(--page);
        color: var(--text);
        font-family: Lato, "Source Sans Pro", sans-serif;
        font-size: 15px;
    }

    body.dark-mode .pos {
        --accent: #2f8a7e;
        --accent-soft: #1f4a44;
        --surface: #2a2a2a;
        --page: #1a1a1a;
        --line: #444;
        --text: #e8e8e8;
        --muted: #b0b6bc;
        --danger: #ff8089;
    }

    .pos button {
        font-family: inherit;
        color: inherit;
        background: none;
        border: 0;
        cursor: pointer;
    }

    .pos button:disabled {
        opacity: .5;
        cursor: default;
    }

    .pos p {
        margin: 0;
    }

    .pos label {
        margin: 0;
        font-weight: 400 !important;
    }

    /* Left: search, categories, medicine cards */
    .pos-main {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
        padding: 16px 16px 0;
    }

    .pos-search {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .pos-field {
        display: flex;
        align-items: center;
        gap: 10px;
        height: 44px;
        padding: 0 14px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 8px;
        color: var(--muted);
    }

    .pos-field:focus-within {
        border-color: var(--accent);
    }

    .pos-field input,
    body.dark-mode .pos-field input[type="text"] {
        flex: 1;
        min-width: 0;
        font-size: 16px;
        color: var(--text);
        background: none !important;
        border: 0;
        outline: 0;
    }

    .pos-tabs {
        display: flex;
        flex-shrink: 0;
        gap: 20px;
        margin: 10px 0 14px;
        overflow-x: auto;
        border-bottom: 1px solid var(--line);
        scrollbar-width: none;
    }

    .pos-tabs::-webkit-scrollbar {
        display: none;
    }

    .pos-tabs button {
        flex-shrink: 0;
        padding: 10px 2px;
        border-bottom: 2px solid transparent;
    }

    .pos-tabs span {
        color: var(--muted);
    }

    .pos-tabs .active {
        font-weight: 700;
        color: var(--accent);
        border-bottom-color: var(--accent);
    }

    body.dark-mode .pos-tabs .active {
        color: #6fd3c4;
    }

    .pos-products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(178px, 1fr));
        gap: 14px;
        align-content: start;
        flex: 1;
        min-height: 0;
        padding-bottom: 16px;
        overflow-y: auto;
    }

    .pos-card {
        position: relative;
        display: flex;
        flex-direction: column;
        padding: 14px 12px 12px;
        text-align: center;
        background: var(--surface);
        border: 2px solid transparent;
        border-radius: 12px;
        cursor: pointer;
    }

    .pos-card.in-cart {
        border-color: var(--accent);
    }

    .pos-card img {
        width: 100%;
        height: 96px;
        margin-bottom: 10px;
        object-fit: contain;
        border-radius: 8px;
    }

    .pos-card .product-name {
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .pos-card .pos-meta {
        margin: 4px 0 12px;
        font-size: 13px;
        line-height: 1.4;
        color: var(--muted);
    }

    .pos-meta span {
        display: block;
        overflow-wrap: anywhere;
    }

    .pos-card-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px 4px;
        margin-top: auto;
    }

    .pos-card-foot strong {
        font-size: 16px;
    }

    .pos-stepper {
        display: inline-flex;
        align-items: center;
        background: var(--page);
        border-radius: 8px;
    }

    .in-cart .pos-stepper,
    .pos-items .pos-stepper {
        background: var(--accent-soft);
    }

    .pos-stepper button {
        width: 34px;
        height: 36px;
        padding: 0;
        font-size: 12px;
    }

    .pos-stepper span {
        min-width: 20px;
        text-align: center;
        font-weight: 700;
    }

    .pos-rx {
        display: inline-block;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
        color: #fff;
        background: #c62f3b;
        border-radius: 4px;
    }

    .pos-card .pos-rx {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .pos .pos-empty {
        grid-column: 1 / -1;
        padding: 28px 8px;
        text-align: center;
        color: var(--muted);
    }

    /* Right: the order */
    .pos-order {
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-height: 0;
        padding: 16px;
        overflow-y: auto;
        background: var(--surface);
        border-left: 1px solid var(--line);
    }

    .pos-order > :not(.pos-items) {
        flex-shrink: 0;
    }

    .pos-order-head {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pos-order-head h2 {
        flex: 1;
        margin: 0;
        font: 800 19px/1.3 Mulish, Lato, sans-serif;
    }

    .pos-order-head small {
        display: block;
        font: 400 13px/1.4 Lato, sans-serif;
        color: var(--muted);
    }

    .pos .pos-icon-btn {
        width: 38px;
        height: 38px;
        padding: 0;
        border: 1px solid var(--line);
        border-radius: 8px;
    }

    .pos .pos-icon-btn.danger {
        color: var(--danger);
    }

    .pos .pos-back,
    .pos .pos-bar {
        display: none;
    }

    .pos-check {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 28px;
        cursor: pointer;
    }

    .pos-check input {
        width: 18px;
        height: 18px;
        accent-color: var(--accent);
    }

    .pos-items {
        flex: 1 1 0;
        min-height: 150px;
        margin: 0;
        padding: 0;
        overflow-y: auto;
        list-style: none;
        border-top: 1px solid var(--line);
    }

    .pos-items li {
        padding: 12px 0;
        border-bottom: 1px solid var(--line);
    }

    .pos-item-top,
    .pos-item-body,
    .pos-item-actions,
    .pos-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .pos-item-top {
        align-items: flex-start;
    }

    .pos-item-name {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .pos-item-name .pos-rx {
        margin-left: 6px;
    }

    .pos-item-info {
        min-width: 0;
        font-size: 13px;
        line-height: 1.4;
        color: var(--muted);
    }

    .pos-item-info span {
        display: block;
        overflow-wrap: anywhere;
    }

    .pos-item-actions {
        flex-shrink: 0;
        gap: 8px;
    }

    .pos .pos-senior,
    .pos-row.exempt {
        color: #1c7a35;
    }

    body.dark-mode .pos .pos-senior,
    body.dark-mode .pos-row.exempt {
        color: #7ddb95;
    }

    .pos-totals {
        display: grid;
        gap: 8px;
    }

    .pos-row > :last-child {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .pos-row input,
    body.dark-mode .pos-row input {
        width: 130px;
        height: 40px;
        padding: 0 10px;
        font-size: 16px;
        color: var(--text);
        background: var(--page);
        border: 1px solid var(--line);
        border-radius: 8px;
        appearance: textfield;
        -moz-appearance: textfield;
    }

    .pos-row input::-webkit-inner-spin-button,
    .pos-row input::-webkit-outer-spin-button {
        display: none;
    }

    .pos-row.grand {
        padding: 12px 0;
        font-size: 16px;
        font-weight: 700;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
    }

    .pos-row.grand > :last-child {
        font-size: 22px;
    }

    .pos .pos-checkout,
    .pos .pos-bar {
        min-height: 50px;
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        background: var(--accent);
        border-radius: 8px;
    }

    .pos button:focus-visible,
    .pos-row input:focus-visible {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }

    /* The customer menu keeps a light background in dark mode */
    .pos-select__menu {
        color: #1f2933;
    }

    @media (max-width: 1199.98px) {
        .pos {
            grid-template-columns: minmax(0, 1fr) 310px;
        }

        .pos-products {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
    }

    /* Phones: medicines first, the order opens from the bar at the bottom */
    @media (max-width: 767.98px) {
        .pos {
            display: flex;
            flex-direction: column;
        }

        .pos-main {
            flex: 1;
            padding: 12px 12px 0;
        }

        .pos-search {
            gap: 8px;
        }

        .pos-products {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            padding-bottom: 12px;
        }

        .pos-card {
            padding: 12px 10px 10px;
        }

        .pos-card img {
            height: 76px;
        }

        .pos-card-foot strong {
            font-size: 15px;
        }

        .pos-stepper button {
            width: 30px;
            height: 40px;
        }

        .pos .pos-bar {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: space-between;
            margin: 8px 12px 12px;
            padding: 0 18px;
        }

        .pos-order {
            display: none;
        }

        .pos-order.open {
            position: fixed;
            z-index: 1045;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            display: flex;
            border: 0;
        }

        .pos-items {
            flex: 1 0 auto;
            min-height: 0;
        }

        .pos .pos-back {
            display: block;
        }

        .pos .pos-icon-btn {
            width: 42px;
            height: 42px;
        }
    }

    @media (max-width: 479.98px) {
        .pos-search {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endpush
@endsection
