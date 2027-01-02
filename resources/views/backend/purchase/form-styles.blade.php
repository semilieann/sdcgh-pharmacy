{{-- Look of the admin forms (purchases, returns and healthcare), on top of the shared list styles --}}
@include('backend.layouts.list-styles')

@push('style')
<style>
  .buy-back,
  .buy-back:hover {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 32px;
    color: var(--accent-text);
  }

  .buy-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 16px;
    align-items: start;
  }

  .buy-card {
    margin-bottom: 12px;
    padding: 16px;
    background: var(--surface);
    border-radius: 12px;
  }

  .buy-details {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
  }

  /* Label above its box */
  .buy-field {
    display: block;
    min-width: 0;
    margin: 0;
    font-weight: 400 !important;
  }

  .buy [hidden] {
    display: none;
  }

  .buy-field > span {
    display: block;
    margin-bottom: 4px;
    font-size: 13px;
    color: var(--muted);
  }

  .buy input,
  .buy select {
    width: 100%;
    min-width: 0;
    height: 44px;
    padding: 0 12px;
    font-size: 16px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .buy input[readonly] {
    background: var(--page);
  }

  .buy input[type=file] {
    padding: 8px 12px;
  }

  .buy textarea {
    display: block;
    width: 100%;
    padding: 10px 12px;
    font-size: 16px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .buy .is-wrong {
    border-color: var(--danger);
  }

  .buy small.buy-error {
    margin-top: 4px;
    color: var(--danger);
  }

  /* Forms without a totals panel */
  .list-page.buy-form {
    max-width: 860px;
  }

  .buy-form h2 {
    margin: 0 0 14px;
    font: 800 18px/1.3 Mulish, Lato, sans-serif;
  }

  .buy-form .buy-details {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .buy-details > .buy-full {
    grid-column: 1 / -1;
  }

  .buy-save {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px 20px;
  }

  .buy-save .list-btn {
    min-height: 48px;
  }

  body.dark-mode .buy input {
    color-scheme: dark;
  }

  .buy .vendor__control {
    min-height: 44px;
    font-size: 16px;
    background: var(--surface);
    border-color: var(--line);
    border-radius: 8px;
  }

  .buy .vendor__single-value,
  .buy .vendor__input-container {
    color: var(--text);
  }

  .buy .vendor__input {
    height: auto;
  }

  .buy .vendor__menu {
    z-index: 30;
    background: var(--surface);
  }

  .buy .vendor__option--is-focused {
    color: var(--text);
    background: var(--page);
  }

  .buy .vendor__option--is-selected {
    color: #fff;
    background: var(--accent);
  }

  /* Product search */
  .buy-search {
    position: relative;
    margin-bottom: 12px;
  }

  .buy-search > i {
    position: absolute;
    top: 17px;
    left: 16px;
    color: var(--muted);
  }

  .buy-search > input {
    height: 50px;
    padding-left: 44px;
  }

  .buy-results {
    position: absolute;
    z-index: 20;
    top: 54px;
    right: 0;
    left: 0;
    max-height: 320px;
    overflow-y: auto;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 10px 24px rgba(0, 0, 0, .14);
  }

  .buy-results button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
    padding: 12px 16px;
    color: var(--text);
    text-align: left;
    background: none;
    border: 0;
    border-bottom: 1px solid var(--line);
  }

  .buy-results button:hover,
  .buy-results button:focus {
    background: var(--page);
  }

  .buy-results i {
    color: var(--accent-text);
  }

  .buy-results p {
    margin: 0;
    padding: 16px;
  }

  .buy strong {
    overflow-wrap: anywhere;
  }

  .buy small {
    display: block;
    font-size: 13px;
    color: var(--muted);
  }

  /* One added product */
  .buy-item {
    position: relative;
    display: grid;
    grid-template-columns: 150px minmax(0, 1fr) minmax(0, 1fr) minmax(90px, auto);
    gap: 12px 14px;
  }

  .buy-name {
    grid-column: 1 / -1;
    padding-right: 48px;
  }

  .buy-remove {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 42px;
    height: 42px;
    color: var(--danger);
    background: none;
    border: 0;
  }

  .buy-qty {
    display: flex;
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .buy-qty button {
    flex: 0 0 42px;
    height: 42px;
    font-size: 20px;
    color: var(--accent-text);
    background: none;
    border: 0;
  }

  .buy-qty button:disabled {
    opacity: .35;
  }

  .buy-qty input {
    height: 42px;
    padding: 0;
    text-align: center;
    border: 0;
    -moz-appearance: textfield;
  }

  .buy-qty input::-webkit-inner-spin-button {
    appearance: none;
  }

  .buy-line {
    text-align: right;
  }

  .buy-line strong {
    line-height: 44px;
  }

  .buy-empty {
    margin: 0 0 12px;
    padding: 32px 16px;
    color: var(--muted);
    text-align: center;
    border: 1px dashed var(--line);
    border-radius: 12px;
  }

  .buy-hint {
    font-size: 13px;
    color: var(--muted);
  }

  /* Totals */
  .buy-summary {
    position: sticky;
    top: 16px;
  }

  .buy-summary h2 {
    margin: 0 0 12px;
    font: 800 18px/1.3 Mulish, Lato, sans-serif;
  }

  .buy-extra {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .buy-summary dl {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 8px;
    margin: 16px 0;
  }

  .buy-summary dt {
    font-weight: 400;
    color: var(--muted);
  }

  .buy-summary dd {
    margin: 0;
  }

  .buy-pay > div {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--line);
  }

  .buy-pay strong {
    font-size: 22px;
  }

  .buy-pay .list-btn {
    justify-content: center;
    width: 100%;
    min-height: 48px;
  }

  .buy-pay .list-btn:disabled {
    opacity: .6;
  }

  @media (max-width: 1199.98px) {
    .buy-layout {
      display: block;
      padding-bottom: 84px;
    }

    .buy-summary {
      position: static;
    }

    .buy-summary dl {
      margin-bottom: 0;
    }

    .buy-pay {
      position: fixed;
      z-index: 1030;
      right: 0;
      bottom: 0;
      left: 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 10px 16px calc(10px + env(safe-area-inset-bottom));
      background: var(--surface);
      border-top: 1px solid var(--line);
    }

    .buy-pay > div {
      display: block;
      margin: 0;
      padding: 0;
      border: 0;
    }

    .buy-pay span {
      display: block;
      font-size: 13px;
      color: var(--muted);
    }

    .buy-pay .list-btn {
      width: auto;
      min-width: 150px;
    }
  }

  @media (min-width: 992px) and (max-width: 1199.98px) {
    body:not(.sidebar-collapse) .buy-pay {
      left: 250px;
    }
  }

  @media (max-width: 767.98px) {
    .buy-details,
    .buy-item {
      grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }

    .buy-details > :first-child {
      grid-column: 1 / -1;
    }
  }

  @media (max-width: 575.98px) {
    .buy-details,
    .buy-form .buy-details {
      grid-template-columns: minmax(0, 1fr);
    }

    .buy-save .list-btn {
      justify-content: center;
      width: 100%;
    }
  }
</style>
@endpush
