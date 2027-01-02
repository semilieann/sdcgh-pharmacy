{{-- One medicine of the prescription form. Parameters: $index, $item, $medicines --}}
@php($wrong = fn ($field) => $errors->has("items.$index.$field") ? 'is-wrong' : '')
<section class="buy-card buy-item rx-item">
  <label class="buy-field buy-name">
    <span>Medicine *</span>
    <select name="items[{{ $index }}][medicine_id]" class="{{ $wrong('medicine_id') }}" required>
      <option value="">Choose a medicine</option>
      @foreach ($medicines as $medicine)
      <option value="{{ $medicine->id }}" @selected($medicine->id == ($item['medicine_id'] ?? null))>{{ $medicine->name }}{{ $medicine->sku ? " ({$medicine->sku})" : '' }}</option>
      @endforeach
    </select>
  </label>
  <label class="buy-field">
    <span>Dosage *</span>
    <input type="text" name="items[{{ $index }}][dosage]" class="{{ $wrong('dosage') }}" value="{{ $item['dosage'] ?? '' }}" placeholder="500mg" required>
  </label>
  <label class="buy-field">
    <span>Quantity *</span>
    <input type="number" name="items[{{ $index }}][quantity]" class="{{ $wrong('quantity') }}" value="{{ $item['quantity'] ?? 1 }}" min="1" required>
  </label>
  <label class="buy-field">
    <span>How often</span>
    <input type="text" name="items[{{ $index }}][frequency]" value="{{ $item['frequency'] ?? '' }}" placeholder="Twice daily">
  </label>
  <label class="buy-field">
    <span>Instructions</span>
    <input type="text" name="items[{{ $index }}][instructions]" value="{{ $item['instructions'] ?? '' }}" placeholder="With food">
  </label>
  <button type="button" class="buy-remove" aria-label="Remove medicine"><i class="fas fa-trash"></i></button>
</section>
