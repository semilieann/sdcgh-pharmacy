{{-- Look of the admin list pages: a table on wide screens, one card per row on phones and tablets --}}
@push('style')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Mulish:wght@700;800&display=swap">
<style>
  .content-header {
    display: none;
  }

  .list-page {
    --accent: #2b7f74;
    --accent-soft: #d5f5ee;
    --accent-text: #1d6259;
    --surface: #fff;
    --page: #f1f5f7;
    --line: #e3e8ec;
    --text: #1f2933;
    --muted: #5f6b76;
    --danger: #c62f3b;
    --danger-soft: #fde5e7;
    --warn: #8a5300;
    --warn-soft: #fdf0d5;
    padding: 20px 4px;
    color: var(--text);
    font-family: Lato, "Source Sans Pro", sans-serif;
    font-size: 15px;
  }

  body.dark-mode .list-page {
    --accent: #2f8a7e;
    --accent-soft: #1f4a44;
    --accent-text: #a5ebdf;
    --surface: #2a2a2a;
    --page: #383838;
    --line: #444;
    --text: #e8e8e8;
    --muted: #b0b6bc;
    --danger: #ff8089;
    --danger-soft: #4d2529;
    --warn: #ffcf7a;
    --warn-soft: #4a3a1a;
  }

  /* Repeated class: it has to outrank the light background in custom-style.css */
  body.dark-mode.dark-mode.dark-mode.dark-mode .content-wrapper {
    background-color: #1a1a1a !important;
  }

  /* Title and main button */
  .list-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
  }

  .list-head h1 {
    flex: 1;
    margin: 0;
    font: 800 24px/1.3 Mulish, Lato, sans-serif;
  }

  .list-head small {
    font: 400 15px/1 Lato, sans-serif;
    color: var(--muted);
  }

  body.dark-mode .list-head h1 {
    color: #e8e8e8;
  }

  .list-btn,
  .list-btn:hover {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 16px;
    font-weight: 700;
    color: #fff;
    background: var(--accent);
    border: 0;
    border-radius: 8px;
  }

  .list-btn.danger {
    background: #c62f3b;
  }

  /* Search and page size */
  .list-tools {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
  }

  .list-page .dataTables_wrapper .dataTables_filter,
  .list-page .dataTables_wrapper .dataTables_length {
    float: none;
    margin: 0;
    color: var(--muted);
    text-align: left;
  }

  .list-page .dataTables_filter {
    flex: 0 1 380px;
  }

  /* Excel, PDF and Print */
  .list-page .dt-buttons {
    display: flex;
    gap: 8px;
    margin-left: auto;
  }

  .list-page .dt-button,
  .list-link {
    min-height: 44px;
    padding: 0 14px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .list-page .list-link {
    min-height: 36px;
    padding: 0 12px;
    font-weight: 700;
    color: var(--accent-text);
  }

  .list-page .dataTables_wrapper label {
    display: block;
    margin: 0;
    font-weight: 400 !important;
  }

  .list-page .dataTables_wrapper .dataTables_filter input {
    width: 100%;
    height: 44px;
    margin: 0;
    padding: 0 14px;
    font-size: 16px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .list-page .dataTables_wrapper .dataTables_length select {
    height: 44px;
    padding: 0 8px;
    color: var(--text);
    background: var(--surface) !important;
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .list-page input:focus,
  .list-page select:focus {
    border-color: var(--accent) !important;
    outline: 0;
  }

  /* Table */
  .list-page table.list-table.dataTable {
    width: 100% !important;
    margin: 0;
    background: var(--surface);
    border: 0 !important;
    border-collapse: separate;
    border-radius: 12px;
  }

  .list-page table.list-table.dataTable thead th {
    padding: 14px 26px 14px 14px;
    font-size: 13px;
    font-weight: 700;
    color: var(--muted);
    text-align: left;
    vertical-align: bottom;
    border-bottom: 1px solid var(--line);
  }

  .list-page table.list-table.dataTable thead th.sorting_disabled {
    padding-right: 14px;
  }

  .list-page table.list-table.dataTable tbody tr {
    background: none;
  }

  .list-page table.list-table.dataTable tbody td {
    padding: 12px 14px;
    vertical-align: middle;
    border: 0;
    border-bottom: 1px solid var(--line);
  }

  .list-page table.list-table.dataTable tbody tr:last-child td {
    border-bottom: 0;
  }

  .list-page table.list-table.dataTable.no-footer {
    border: 0;
  }

  .list-page .select-all-text {
    display: none;
  }

  .list-page input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--accent);
  }

  /* Name with picture or initial */
  .list-media {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
  }

  .list-media img,
  .list-initial {
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    border-radius: 8px;
  }

  .list-media img {
    object-fit: contain;
  }

  .list-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: var(--accent-text);
    background: var(--accent-soft);
    border-radius: 50%;
  }

  .list-media strong,
  .list-media small {
    display: block;
    overflow-wrap: anywhere;
  }

  .list-media small {
    font-size: 13px;
    color: var(--muted);
  }

  .list-tag {
    display: inline-block;
    padding: 3px 9px;
    font-size: 13px;
    font-weight: 700;
    color: var(--muted);
    background: var(--page);
    border-radius: 6px;
  }

  .list-tag.good {
    color: var(--accent-text);
    background: var(--accent-soft);
  }

  .list-tag.bad {
    color: var(--danger);
    background: var(--danger-soft);
  }

  .list-tag.warn {
    color: var(--warn);
    background: var(--warn-soft);
  }

  .list-page del {
    margin-left: 4px;
    font-size: 13px;
    color: var(--muted);
  }

  /* Row menu: one dots button instead of the two-part Action button */
  .list-page td.col-action {
    width: 60px;
    text-align: right;
  }

  .list-page td.col-action .btn-group > .btn:not(.dropdown-toggle) {
    display: none;
  }

  .list-page td.col-action .dropdown-toggle,
  .list-page td.col-action > .btn {
    width: 40px;
    height: 40px;
    padding: 0;
    color: var(--text) !important;
    font-size: 0;
    background: none !important;
    border: 1px solid var(--line);
    border-radius: 8px !important;
    box-shadow: none;
  }

  /* A single link shows its icon only. Its words stay for screen readers. */
  .list-page td.col-action > .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .list-page td.col-action > .btn i {
    font-size: 16px;
  }

  .list-page td.col-action .dropdown-toggle i,
  .list-page td.col-action .dropdown-toggle .sr-only {
    display: none;
  }

  .list-page td.col-action .dropdown-toggle::after {
    margin: 0;
    font: 900 15px/1 "Font Awesome 5 Free";
    content: "\f142";
    border: 0;
  }

  .list-page .dropdown-menu {
    border-radius: 8px;
  }

  .list-page .dropdown-menu .dropdown-item {
    padding: 10px 16px;
  }

  .list-page .dropdown-menu .dropdown-divider {
    display: none;
  }

  .list-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0 22px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--line);
  }

  .list-tabs a {
    padding: 10px 2px;
    color: var(--text);
    border-bottom: 2px solid transparent;
  }

  .list-tabs .active {
    font-weight: 700;
    color: var(--accent-text);
    border-bottom-color: var(--accent);
  }

  .list-page .list-note {
    white-space: pre-line;
  }

  /* Count and pages */
  .list-foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 14px;
  }

  .list-page .dataTables_wrapper .dataTables_info,
  .list-page .dataTables_wrapper .dataTables_paginate {
    float: none;
    margin: 0;
    padding: 0;
    color: var(--muted) !important;
  }

  .list-page .dataTables_wrapper .dataTables_paginate .paginate_button {
    min-width: 40px;
    margin: 0 2px;
    padding: 9px 12px;
    line-height: 1.3;
    color: var(--text) !important;
    background: var(--surface);
    border: 1px solid var(--line) !important;
    border-radius: 8px;
  }

  .list-page .dataTables_wrapper .dataTables_paginate .paginate_button.current,
  .list-page .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    color: #fff !important;
    background: var(--accent);
  }

  .list-page .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    opacity: .5;
  }

  @media (min-width: 1200px) {
    .list-page td.col-main {
      min-width: 190px;
    }
  }

  /* Phones and tablets: every row becomes a card */
  @media (max-width: 1199.98px) {

    .list-page table.list-table.dataTable,
    .list-page table.list-table.dataTable thead {
      display: block;
      background: none;
    }

    .list-page table.list-table.dataTable thead tr {
      display: block;
    }

    .list-page table.list-table.dataTable thead th {
      display: none;
    }

    .list-page table.list-table.dataTable thead th.col-check {
      display: block;
      width: auto !important;
      padding: 0 4px 12px;
      border: 0;
    }

    .list-page .col-check label {
      display: inline-flex !important;
      align-items: center;
      gap: 10px;
    }

    .list-page .select-all-text {
      display: inline;
    }

    .list-page table.list-table.dataTable tbody {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
      gap: 12px;
    }

    .list-page table.list-table.dataTable tbody tr {
      position: relative;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px 14px;
      align-content: start;
      padding: 14px;
      background: var(--surface);
      border-radius: 12px;
    }

    .list-page table.list-table.dataTable tbody td {
      display: block;
      min-width: 0;
      padding: 0;
      border: 0;
      overflow-wrap: anywhere;
    }

    .list-page tbody td[data-label]::before {
      display: block;
      margin-bottom: 2px;
      font-size: 13px;
      color: var(--muted);
      content: attr(data-label);
    }

    .list-page table.list-table.dataTable tbody td.col-main,
    .list-page table.list-table.dataTable tbody td.col-wide {
      grid-column: 1 / -1;
    }

    .list-page tr:has(.col-action) td.col-main {
      padding-right: 52px !important;
    }

    .list-page table.list-table.dataTable tbody td.col-check {
      position: absolute;
      top: 27px;
      left: 14px;
    }

    .list-page tbody td.col-check + td.col-main {
      padding-left: 32px !important;
    }

    .list-page table.list-table.dataTable tbody td.col-action {
      position: absolute;
      top: 16px;
      right: 14px;
      width: auto;
    }

    .list-page table.list-table.dataTable tbody td.dataTables_empty {
      grid-column: 1 / -1;
      padding: 20px 0;
      text-align: center;
    }
  }

  @media (max-width: 575.98px) {
    .list-page {
      padding: 16px 0;
    }

    .list-head h1 {
      font-size: 21px;
    }

    .list-page .dataTables_filter {
      flex: 1;
    }

    .list-tools:has(.dt-buttons) {
      flex-wrap: wrap;
    }

    .list-tools:has(.dt-buttons) .dataTables_filter {
      flex-basis: 100%;
    }

    .list-page .dt-buttons {
      flex: 1;
      margin: 0;
    }

    .list-page .dt-button {
      flex: 1;
    }

    .list-foot {
      flex-direction: column;
    }
  }
</style>
@endpush
