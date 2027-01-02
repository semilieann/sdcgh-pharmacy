{{--
    Shared layout for the admin list pages (customers, vendors, medicines, brands, categories, units).
    Shows a table on wide screens and one card per row on phones and tablets.
    Parameters: $heading, $createUrl (null hides the button), $createLabel, $searchHint,
    $columns (header cells, may hold HTML), $bulkDelete (optional).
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

  <table id="datatables" class="list-table" data-search-hint="{{ $searchHint }}">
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
<script>
  // Cell helpers. Values are escaped here because the server sends them as typed.
  const listCell = {
    text: (value) => $('<div>').text(value ?? '').html() || '-',
    tag: (value, tone = '') => `<span class="list-tag ${tone}">${listCell.text(value)}</span>`,
    status: (value, type, row) => $(`<div>${value}</div>`).text().trim() === 'Active'
      ? listCell.tag('Active', 'good') : listCell.tag('Inactive', 'bad'),
    media: (picture, title, note = '') => `<div class="list-media">${picture}<div>
      <strong>${listCell.text(title)}</strong>${note && note !== '-' ? `<small>${listCell.text(note)}</small>` : ''}</div></div>`,
    initial: (name) => `<span class="list-initial">${listCell.text(String(name ?? '').trim().charAt(0).toUpperCase())}</span>`,
  };

  const peso = (amount) => '₱' + (parseFloat(amount) || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  // Columns without their own render are shown as plain text
  function listTable(url, columns, order = []) {
    const $table = $('#datatables');
    return $table.DataTable({
      processing: true,
      serverSide: true,
      ajax: { url },
      order,
      dom: '<"list-tools"fl>rt<"list-foot"ip>',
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
        render: (value) => listCell.text(value),
        ...column,
      })),
      drawCallback() {
        const api = this.api();
        $('#list-count').text(api.page.info().recordsTotal);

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
    });
  }
</script>
@endpush
