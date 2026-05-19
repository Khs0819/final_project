@php
    $initialStock     = old('stock', isset($product) ? $product->stock : 0);
    $initialPrice     = old('price', isset($product) ? $product->price : 0);
    $initialSalePrice = old('sale_price', isset($product) ? $product->sale_price : '');
    $initialColors    = old('colors', isset($product) && is_array($product->colors) ? $product->colors : []);
    $initialSizes     = old('sizes', isset($product) && is_array($product->sizes) ? $product->sizes : []);

    $presetColors = [
        ['name' => 'Black',  'value' => '#000000'],
        ['name' => 'White',  'value' => '#ffffff'],
        ['name' => 'Red',    'value' => '#e74c3c'],
        ['name' => 'Blue',   'value' => '#3498db'],
        ['name' => 'Green',  'value' => '#19853f'],
        ['name' => 'Yellow', 'value' => '#f1c40f'],
        ['name' => 'Pink',   'value' => '#ff6b9d'],
        ['name' => 'Purple', 'value' => '#9b59b6'],
        ['name' => 'Brown',  'value' => '#8b4513'],
        ['name' => 'Gray',   'value' => '#7f8c8d'],
        ['name' => 'Orange', 'value' => '#e67e22'],
        ['name' => 'Navy',   'value' => '#001f5f'],
    ];

    $presetSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', '38', '40', '42', '44', '46'];
@endphp

<style>
    .inv-card {
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 12px;
        padding: 20px 22px;
        margin-bottom: 22px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .inv-card h5 {
        font-size: 15px;
        font-weight: 700;
        color: #222;
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .inv-card h5 i { color: #19853f; }

    /* ── Number stepper (stock + price) ── */
    .num-stepper {
        display: inline-flex;
        align-items: stretch;
        border: 1.5px solid #e5e5e5;
        border-radius: 10px;
        overflow: hidden;
        background: #fafafa;
    }

    .num-stepper button {
        background: #fff;
        border: none;
        width: 44px;
        font-size: 20px;
        font-weight: 700;
        color: #19853f;
        cursor: pointer;
        transition: background 0.15s ease;
        line-height: 1;
    }

    .num-stepper button:hover { background: #e8f8ef; }
    .num-stepper button:active { background: #d3f0e0; }

    .num-stepper input {
        width: 90px;
        border: none;
        text-align: center;
        font-size: 16px;
        font-weight: 700;
        color: #222;
        background: #fafafa;
        outline: none;
        -moz-appearance: textfield;
    }

    .num-stepper input::-webkit-outer-spin-button,
    .num-stepper input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .stepper-row {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        align-items: center;
    }

    .stepper-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
    }

    .stock-quick {
        display: inline-flex;
        gap: 6px;
        margin-inline-start: 12px;
    }

    .stock-quick button {
        background: #f0f0f0;
        border: 1px solid #ddd;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        color: #555;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .stock-quick button:hover {
        background: #19853f;
        color: #fff;
        border-color: #19853f;
    }

    /* ── Color buttons ── */
    .color-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .color-chip {
        position: relative;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 3px solid #e5e5e5;
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        outline: none;
        padding: 0;
    }

    .color-chip:hover {
        transform: scale(1.08);
        border-color: #19853f;
    }

    .color-chip.selected {
        border-color: #19853f;
        box-shadow: 0 0 0 3px rgba(25, 133, 63, 0.2);
    }

    .color-chip.selected::after {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
        font-size: 18px;
    }

    .color-chip[data-light="1"].selected::after {
        color: #19853f;
        text-shadow: none;
    }

    .add-custom-color {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        flex-wrap: wrap;
    }

    .add-custom-color input[type="color"] {
        width: 50px;
        height: 50px;
        border: 2px dashed #d0d0d0;
        border-radius: 50%;
        cursor: pointer;
        padding: 2px;
    }

    .add-custom-color input[type="text"] {
        padding: 10px 12px;
        border: 1.5px solid #e5e5e5;
        border-radius: 8px;
        font-size: 14px;
        width: 160px;
    }

    .add-custom-color button {
        background: #19853f;
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .add-custom-color button:hover { background: #14723a; }

    /* ── Size buttons ── */
    .size-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .size-chip {
        min-width: 56px;
        padding: 12px 18px;
        background: #fff;
        border: 2px solid #e5e5e5;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        color: #444;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .size-chip:hover {
        border-color: #19853f;
        color: #19853f;
        transform: translateY(-2px);
    }

    .size-chip.selected {
        background: #19853f;
        color: #fff;
        border-color: #19853f;
        box-shadow: 0 4px 10px rgba(25, 133, 63, 0.3);
    }

    .add-custom-size {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
    }

    .add-custom-size input[type="text"] {
        padding: 10px 14px;
        border: 1.5px solid #e5e5e5;
        border-radius: 8px;
        font-size: 14px;
        width: 140px;
    }

    .add-custom-size button {
        background: #19853f;
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
    }

    .inv-empty-hint {
        color: #aaa;
        font-style: italic;
        font-size: 13px;
        margin-top: 8px;
    }

    .inv-summary {
        font-size: 13px;
        color: #555;
        margin-top: 10px;
    }

    .inv-summary strong { color: #19853f; }
</style>

{{-- Stock & Price Stepper Card --}}
<div class="inv-card">
    <h5><i class="fa-solid fa-boxes-stacked"></i> Inventory & Pricing</h5>

    <div class="stepper-row">
        <div class="stepper-field">
            <label for="stock-input">Stock Quantity</label>
            <div class="num-stepper">
                <button type="button" data-step-target="stock-input" data-step="-1">&minus;</button>
                <input type="number" id="stock-input" name="stock" min="0" step="1"
                    value="{{ $initialStock }}">
                <button type="button" data-step-target="stock-input" data-step="1">+</button>
            </div>
            <span class="stock-quick">
                <button type="button" data-step-target="stock-input" data-step="10">+10</button>
                <button type="button" data-step-target="stock-input" data-step="50">+50</button>
                <button type="button" data-step-target="stock-input" data-step="100">+100</button>
                <button type="button" data-set-target="stock-input" data-value="0">Reset</button>
            </span>
            <div class="inv-summary">
                <i class="fa-solid fa-circle-info"></i> Customers can only order up to this quantity.
            </div>
        </div>
    </div>
</div>

{{-- Colors --}}
<div class="inv-card">
    <h5><i class="fa-solid fa-palette"></i> Available Colors</h5>

    <div class="color-grid" id="color-grid">
        @foreach ($presetColors as $c)
            @php
                $isSelected = collect($initialColors)->contains(fn($x) => is_array($x) && (($x['value'] ?? null) === $c['value']));
                $isLight = in_array(strtolower($c['value']), ['#ffffff', '#ffff00', '#f1c40f']);
            @endphp
            <button type="button" class="color-chip {{ $isSelected ? 'selected' : '' }}"
                style="background: {{ $c['value'] }};"
                data-value="{{ $c['value'] }}" data-name="{{ $c['name'] }}"
                data-light="{{ $isLight ? '1' : '0' }}"
                title="{{ $c['name'] }}"></button>
        @endforeach

        {{-- Any custom colors saved earlier that aren't in presets --}}
        @foreach ($initialColors as $c)
            @php
                $val = is_array($c) ? ($c['value'] ?? null) : null;
                $nm  = is_array($c) ? ($c['name']  ?? $val) : null;
                if (!$val) continue;
                $inPreset = collect($presetColors)->contains(fn($p) => $p['value'] === $val);
            @endphp
            @if (!$inPreset)
                <button type="button" class="color-chip selected"
                    style="background: {{ $val }};"
                    data-value="{{ $val }}" data-name="{{ $nm }}"
                    title="{{ $nm }}"></button>
            @endif
        @endforeach
    </div>

    <div class="add-custom-color">
        <input type="color" id="custom-color-picker" value="#19853f">
        <input type="text" id="custom-color-name" placeholder="Color name (optional)">
        <button type="button" id="add-color-btn"><i class="fa-solid fa-plus"></i> Add Custom Color</button>
    </div>

    <div class="inv-summary">Selected: <strong id="color-summary">0</strong> color(s)</div>

    {{-- Hidden field that holds final JSON --}}
    <input type="hidden" name="colors" id="colors-hidden" value="{{ is_array($initialColors) ? json_encode($initialColors) : '[]' }}">
</div>

{{-- Sizes --}}
<div class="inv-card">
    <h5><i class="fa-solid fa-ruler"></i> Available Sizes</h5>

    <div class="size-grid" id="size-grid">
        @foreach ($presetSizes as $s)
            @php $isSel = in_array($s, (array) $initialSizes); @endphp
            <button type="button" class="size-chip {{ $isSel ? 'selected' : '' }}" data-value="{{ $s }}">{{ $s }}</button>
        @endforeach

        @foreach ((array) $initialSizes as $s)
            @if (!in_array($s, $presetSizes))
                <button type="button" class="size-chip selected" data-value="{{ $s }}">{{ $s }}</button>
            @endif
        @endforeach
    </div>

    <div class="add-custom-size">
        <input type="text" id="custom-size-input" placeholder="e.g. 38, EU40, Free">
        <button type="button" id="add-size-btn"><i class="fa-solid fa-plus"></i> Add Custom Size</button>
    </div>

    <div class="inv-summary">Selected: <strong id="size-summary">0</strong> size(s)</div>

    <input type="hidden" name="sizes" id="sizes-hidden" value="{{ is_array($initialSizes) ? json_encode($initialSizes) : '[]' }}">
</div>

<script>
(function () {
    /* ── Stepper buttons ── */
    document.querySelectorAll('[data-step-target]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.stepTarget);
            if (!input) return;
            const step = parseInt(btn.dataset.step, 10) || 0;
            const cur = parseInt(input.value || '0', 10) || 0;
            input.value = Math.max(0, cur + step);
        });
    });
    document.querySelectorAll('[data-set-target]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.setTarget);
            if (!input) return;
            input.value = btn.dataset.value;
        });
    });

    /* ── Colors ── */
    const colorGrid = document.getElementById('color-grid');
    const colorsHidden = document.getElementById('colors-hidden');
    const colorSummary = document.getElementById('color-summary');

    function refreshColors() {
        const sel = colorGrid.querySelectorAll('.color-chip.selected');
        const out = Array.from(sel).map(b => ({
            name: b.dataset.name || b.dataset.value,
            value: b.dataset.value,
        }));
        colorsHidden.value = JSON.stringify(out);
        colorSummary.textContent = out.length;
    }

    colorGrid.addEventListener('click', (e) => {
        const chip = e.target.closest('.color-chip');
        if (!chip) return;
        chip.classList.toggle('selected');
        refreshColors();
    });

    document.getElementById('add-color-btn').addEventListener('click', () => {
        const picker = document.getElementById('custom-color-picker');
        const nameInput = document.getElementById('custom-color-name');
        const value = picker.value;
        const name = nameInput.value.trim() || value;
        const existing = colorGrid.querySelector(`.color-chip[data-value="${value}"]`);
        if (existing) {
            existing.classList.add('selected');
        } else {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'color-chip selected';
            btn.style.background = value;
            btn.dataset.value = value;
            btn.dataset.name = name;
            btn.title = name;
            colorGrid.appendChild(btn);
        }
        nameInput.value = '';
        refreshColors();
    });

    refreshColors();

    /* ── Sizes ── */
    const sizeGrid = document.getElementById('size-grid');
    const sizesHidden = document.getElementById('sizes-hidden');
    const sizeSummary = document.getElementById('size-summary');

    function refreshSizes() {
        const sel = sizeGrid.querySelectorAll('.size-chip.selected');
        const out = Array.from(sel).map(b => b.dataset.value);
        sizesHidden.value = JSON.stringify(out);
        sizeSummary.textContent = out.length;
    }

    sizeGrid.addEventListener('click', (e) => {
        const chip = e.target.closest('.size-chip');
        if (!chip) return;
        chip.classList.toggle('selected');
        refreshSizes();
    });

    document.getElementById('add-size-btn').addEventListener('click', () => {
        const input = document.getElementById('custom-size-input');
        const val = input.value.trim();
        if (!val) return;
        const existing = sizeGrid.querySelector(`.size-chip[data-value="${val}"]`);
        if (existing) {
            existing.classList.add('selected');
        } else {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'size-chip selected';
            btn.dataset.value = val;
            btn.textContent = val;
            sizeGrid.appendChild(btn);
        }
        input.value = '';
        refreshSizes();
    });

    refreshSizes();
})();
</script>
