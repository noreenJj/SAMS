<div class="modal fade" id="withholdingModal" tabindex="-1" role="dialog" aria-labelledby="withholdingTitle">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('adviceNotes.withholding', $item->advice_note_id) }}">
            @csrf
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                <h5 id="withholdingTitle" class="modal-title">{{ $item->with_holding_tax > 0 ? 'Update' : 'Apply' }} Withholding Tax</h5>
            </div>
            <div class="modal-body">
                <p>Invoice VAT <strong>{{ number_format($item->total_vat_amount, 2) }} {{ $item->currency }}</strong></p>
                @if ($item->with_holding_tax > 0)
                    <p>Current withholding <strong id="currentWithholding"></strong></p>
                @endif
                <div class="form-group">
                    <label for="withholdingMode">Apply by</label>
                    <select id="withholdingMode" class="form-control" name="mode">
                        <option value="amount">Amount ({{ $item->currency }})</option>
                        <option value="percent">Percent of VAT</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="withholdingValue" id="withholdingLabel">Amount</label>
                    <input class="form-control" id="withholdingValue" name="value" type="number" min="0" step="0.01"
                           value="{{ $item->with_holding_tax ?: '' }}" required aria-describedby="withholdingHelp">
                    <span class="help-block" id="withholdingHelp">Enter up to 100% of VAT. Enter zero to clear withholding.</span>
                </div>
                <div class="well" aria-live="polite">
                    <p>Proposed withholding <strong id="withholdingPreview"></strong></p>
                    <p>Remaining VAT <strong id="remainingVat"></strong></p>
                    <div class="row" style="border-top:1px solid #d6dfe4; padding-top:12px">
                        <div class="col-sm-6">
                            Current invoice total
                            <strong class="display-block text-size-large">{{ number_format($item->total_amount, 2) }} {{ $item->currency }}</strong>
                        </div>
                        <div class="col-sm-6">
                            New invoice total
                            <strong class="display-block text-size-large text-primary" id="withholdingTotal"></strong>
                        </div>
                    </div>
                    <div class="mt-10" id="invoiceChange"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" type="submit">Save withholding</button>
            </div>
        </form>
    </div>
</div>
<script>
(() => {
    const vat = {{ (int) round($item->total_vat_amount * 100) }};
    const saved = {{ (int) round($item->with_holding_tax * 100) }};
    const gross = {{ (int) round(($item->total_amount + $item->with_holding_tax) * 100) }};
    const currency = @json($item->currency);
    const mode = document.getElementById('withholdingMode');
    const input = document.getElementById('withholdingValue');
    const money = cents => (cents / 100).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ' + currency;
    const describe = cents => money(cents) + ' (' + (100 * cents / vat).toFixed(2) + '% of VAT)';
    if (saved) document.getElementById('currentWithholding').textContent = describe(saved);

    // Keep exact cents when a displayed percentage is rounded for editing.
    let amount = null;
    let percentage = null;
    function preview(converted = false) {
        const percent = mode.value === 'percent';
        input.max = percent ? 100 : vat / 100;
        document.getElementById('withholdingLabel').textContent = percent ? 'Percent of VAT (%)' : 'Amount (' + currency + ')';
        const valid = input.validity.valid;
        const value = Math.round(input.valueAsNumber * 100);
        if (!converted) {
            amount = !valid ? null : percent ? Number((BigInt(vat) * BigInt(value) + 5000n) / 10000n) : value;
            percentage = !valid ? null : percent ? value / 100 : 100 * amount / vat;
        }
        save.disabled = !valid || amount === saved;
        save.textContent = saved && amount === 0 ? 'Clear withholding' : saved ? 'Update withholding' : 'Save withholding';
        document.getElementById('withholdingPreview').textContent = valid
            ? describe(amount)
            : input.value ? 'Enter a value between 0 and ' + input.max : '—';
        document.getElementById('remainingVat').textContent = valid ? money(vat - amount) : '—';
        const proposed = valid ? amount : saved;
        const difference = saved - proposed;
        document.getElementById('withholdingTotal').textContent = money(gross - proposed);
        document.getElementById('invoiceChange').textContent = !valid
            ? 'Enter a valid amount or percentage to preview the change.'
            : difference === 0 ? 'No change to the invoice total.'
            : (difference < 0 ? 'Decrease of ' : 'Increase of ') + money(Math.abs(difference));
    }
    const form = input.form;
    const save = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (save.disabled) return;
        const clear = amount === 0;
        const title = clear ? 'Clear withholding tax?' : saved ? 'Update withholding tax?' : 'Apply withholding tax?';
        const withheld = document.getElementById('withholdingPreview').textContent;
        const total = document.getElementById('withholdingTotal').textContent;
        const text = (saved ? 'Change withholding from ' + describe(saved) + ' to ' : 'Withholding: ') + withheld + '. New invoice total: ' + total + '.';
        save.disabled = true;
        let confirmed = false;
        try {
            if (window.Swal) {
                const result = await Swal.fire({
                    target: document.getElementById('withholdingModal'),
                    titleText: title, text,
                    width: 'min(520px, calc(100vw - 32px))',
                    customClass: {popup: 'sams-confirm'},
                    showCancelButton: true,
                    focusCancel: true,
                    keydownListenerCapture: true,
                    reverseButtons: true,
                    confirmButtonText: save.textContent,
                    confirmButtonColor: '#14665c',
                    cancelButtonText: 'Cancel',
                    cancelButtonColor: '#526174'
                });
                confirmed = result.isConfirmed;
            } else {
                confirmed = window.confirm(title + '\n' + text);
            }
        } finally {
            if (!confirmed) save.disabled = false;
        }
        if (confirmed) {
            // Submit the exact amount if the percentage is only a rounded conversion.
            if (mode.value === 'percent' && percentage !== input.valueAsNumber) {
                mode.value = 'amount';
                input.value = (amount / 100).toFixed(2);
            }
            form.submit();
        }
        else input.focus();
    });

    mode.addEventListener('change', () => {
        if (amount !== null) {
            input.value = (mode.value === 'percent' ? percentage : amount / 100).toFixed(2);
            preview(true);
        } else {
            preview();
        }
        input.focus();
        input.select();
    });
    input.addEventListener('input', () => preview());
    preview();
})();
</script>
