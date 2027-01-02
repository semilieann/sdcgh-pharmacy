{{--
    Shared layout for the admin list pages (people, medicines, sales, purchases and stock reports).
    Shows a table on wide screens and one card per row on phones and tablets.
    Parameters: $heading, $createUrl (null hides the button), $createLabel, $searchHint,
    $columns (header cells, may hold HTML). Optional: $bulkDelete (pair with listBulkDelete below),
    $tabs (rows of label, url, active), $note (a line above the table), $above (a view to
    show above the table) and $exports (adds the Excel, PDF and Print buttons).
--}}
<div class="list-page">
  <div class="list-head">
    <h1>{{ $heading }} <small id="list-count"></small></h1>
    @isset($bulkDelete)
    <button id="bulk-delete-btn" type="button" class="list-btn danger" style="display:none;">
      <i class="fas fa-trash"></i> Delete (<span id="selected-count">0</span>)
    </button>
    @endisset
    @if ($createUrl)
    <a href="{{ $createUrl }}" class="list-btn">
      <i class="fas fa-plus"></i> {{ $createLabel }}
    </a>
    @endif
  </div>

  @isset($tabs)
  <nav class="list-tabs">
    @foreach ($tabs as [$label, $url, $active])
    <a href="{{ $url }}" @class(['active' => $active])>{{ $label }}</a>
    @endforeach
  </nav>
  @endisset

  @isset($above)
  @include($above)
  @endisset

  @isset($note)
  <p>{{ $note }}</p>
  @endisset

  <table id="datatables" class="list-table" data-search-hint="{{ $searchHint }}" data-title="{{ $heading }}">
    <thead>
      <tr>
        @foreach ($columns as $column)
        <th>{!! $column !!}</th>
        @endforeach
      </tr>
    </thead>
  </table>
</div>

@include('backend.layouts.list-styles')

@push('script')
@if (!empty($exports))
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
@endif
<script>
  // Cell helpers. Values are escaped here because the server sends them as typed.
  const listCell = {
    text: (value) => $('<div>').text(value ?? '').html() || '-',
    // Text of a cell that the server sends as HTML. Parsed apart from the page, so nothing in it can run.
    plain: (html) => new DOMParser().parseFromString(html ?? '', 'text/html').body.textContent.trim(),
    tag: (value, tone = '') => `<span class="list-tag ${tone}">${listCell.text(value)}</span>`,
    status: (value, type, row) => listCell.plain(value) === 'Active'
      ? listCell.tag('Active', 'good') : listCell.tag('Inactive', 'bad'),
    media: (picture, title, note = '') => `<div class="list-media">${picture}<div>
      <strong>${listCell.text(title)}</strong>${note && note !== '-' ? `<small>${listCell.text(note)}</small>` : ''}</div></div>`,
    // Menu with the links that are given. remove also needs question, which is asked before deleting.
    menu: ({ view, edit, remove, question }) => {
      const link = (url, icon, label) => url ? `<a class="dropdown-item" href="${listCell.text(url)}"><i class="fas fa-${icon}"></i> ${label}</a>` : '';
      if (!view && !edit && !remove) return '';
      return `<div class="btn-group">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
        <div class="dropdown-menu">${link(view, 'eye', 'View')}${link(edit, 'edit', 'Edit')}${remove ? `
          <form method="POST" action="${listCell.text(remove)}" data-question="${listCell.text(question)}" onsubmit="return confirm(this.dataset.question)">
            @csrf
            @method('DELETE')
            <button type="submit" class="dropdown-item"><i class="fas fa-trash"></i> Delete</button>
          </form>` : ''}
        </div></div>`;
    },
    initial: (name) => `<span class="list-initial">${listCell.text(String(name ?? '').trim().charAt(0).toUpperCase())}</span>`,
  };

  const peso = (amount) => '₱' + (parseFloat(amount) || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  // Columns without their own render are shown as plain text. Sorting in the browser and exports
  // use the value sent by the server, or the column's plain(value, row, type).
  // options go to DataTables as they are; exports: true adds the Excel, PDF and Print buttons.
  function listTable(url, columns, order = [], { exports = false, ...options } = {}) {
    const $table = $('#datatables');
    return $table.DataTable({
      processing: true,
      serverSide: true,
      ajax: url ? { url } : null,
      order,
      dom: exports ? '<"list-tools"fBl>rt<"list-foot"ip>' : '<"list-tools"fl>rt<"list-foot"ip>',
      buttons: !exports ? [] : ['excel', 'pdf', 'print'].map((extend) => ({
        extend,
        text: { excel: 'Excel', pdf: 'PDF', print: 'Print' }[extend],
        title: $table.data('title'),
        exportOptions: { orthogonal: 'export', columns: ':not(.col-action)' },
      })),
      autoWidth: false,
      language: {
        search: '',
        searchPlaceholder: $table.data('search-hint'),
        lengthMenu: '_MENU_',
        info: '_START_ to _END_ of _TOTAL_',
        infoEmpty: '',
        infoFiltered: '',
        zeroRecords: 'Nothing matches your search.',
        emptyTable: 'Nothing here yet.',
        paginate: { previous: 'Back', next: 'Next' },
      },
      columns: columns.map((column) => ({
        name: column.data,
        ...column,
        render: (value, type, row) => {
          if (type !== 'display') return column.plain ? column.plain(value, row, type) : value;
          if (column.render === null) return value;
          return column.render ? column.render(value, type, row) : listCell.text(value);
        },
      })),
      drawCallback() {
        const api = this.api();
        $('#list-count').text(api.page.info().recordsTotal || '');

        // Cards on small screens have no header row, so each cell carries its label
        // (not the ':visible' selector: small screens hide the header cells it looks at)
        const labels = api.columns().indexes().toArray()
          .filter((index) => api.column(index).visible())
          .map((index) => $(api.column(index).header()).text().trim());
        $(api.rows({ page: 'current' }).nodes()).each(function() {
          $(this).children().each(function(index) {
            if (labels[index] && !$(this).is('.col-main, .col-check, .col-action')) {
              $(this).attr('data-label', labels[index]);
            }
          });
          $(this).find('.dropdown-menu').addClass('dropdown-menu-right');
          $(this).find('.dropdown-toggle').attr('aria-label', 'Actions');
        });
      },
      ...options,
    });
  }

  // Checkboxes, "Select all" and the Delete button. noun is used in the messages, such as "medicine".
  function listBulkDelete(table, url, noun) {
    const checked = () => $('.row-checkbox:checked');

    function updateButton() {
      $('#selected-count').text(checked().length);
      $('#bulk-delete-btn').toggle(checked().length > 0);
    }

    $('#select-all').on('click', function() {
      $('.row-checkbox').prop('checked', this.checked);
      updateButton();
    });

    $(document).on('change', '.row-checkbox', function() {
      $('#select-all').prop('checked', checked().length === $('.row-checkbox').length);
      updateButton();
    });

    // A new page or search starts with nothing selected
    table.on('draw', function() {
      $('#select-all').prop('checked', false);
      updateButton();
    });

    $('#bulk-delete-btn').on('click', function() {
      const ids = checked().map(function() { return $(this).val(); }).get();
      if (ids.length === 0) return;
      if (!confirm(`Are you sure you want to delete ${ids.length} ${noun}(s)? This cannot be undone.`)) return;

      $.ajax({
        url,
        method: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), ids },
        success(response) {
          if (response.success) {
            alert(response.message);
            table.ajax.reload();
          }
        },
        error(xhr) {
          alert(xhr.responseJSON?.message || `Error deleting ${noun}s`);
        },
      });
    });
  }
</script>
@endpush
