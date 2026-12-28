@php
    $item = $adviceNotes->first();
@endphp

@if (!$item)
    <x-app-layout>
        <title>{{ env('APP_NAME') }} | Discount Review</title>
        <div class="content">
            <div class="panel panel-white">
                <div class="panel-body text-center">
                    <p>We could not find that invoice.</p>
                    <a href="{{ route('discount_requests.index') }}" class="btn btn-default">Back to discount requests</a>
                </div>
            </div>
        </div>
    </x-app-layout>
@else
    @php
        $invoiceNo = $item->sp_invoice_no ?: $item->advice_note_id;
        $requestedAmount = $item->discountAmount > 0
            ? $item->discountAmount
            : ceil(($item->total_amount * ($item->discount / 100)) * 100) / 100;
        $requesterName = trim(($item->requester_first_name ?? '') . ' ' . ($item->requester_last_name ?? ''));
        $approverName = trim(($item->approver_first_name ?? '') . ' ' . ($item->approver_last_name ?? ''));
        $isRequester = Auth::user()->user_uuid === $item->initially_assessed_by;
        $isApproved = !empty($item->finally_assessed_by);
        $hasDiscount = $item->discount > 0;
        $attachmentUrl = $item->discount_attachment ? asset($item->discount_attachment) : null;
        $attachmentName = $item->discount_attachment ? basename($item->discount_attachment) : null;
        $discountMode = old('discount_mode', 'percent');
        if (!in_array($discountMode, ['percent', 'amount'], true)) {
            $discountMode = 'percent';
        }
        $maxDiscountAmount = ceil(($item->total_amount * 0.5) * 100) / 100;
    @endphp
    <x-app-layout>
        <title>{{ env('APP_NAME') }} | Discount Review</title>
        <div class="page-header">
            <div class="page-header-content">
                @include('layouts.heading-elements')
            </div>
            <div class="breadcrumb-line breadcrumb-line-component">
                <ul class="breadcrumb">
                    <li><a href="{{ route('discount_requests.index') }}"><i class="icon-file-spreadsheet position-left"></i> Discount Requests</a></li>
                    <li class="active">{{ $invoiceNo }}</li>
                </ul>
                <ul class="breadcrumb-elements">
                    @include('layouts.help')
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="panel panel-white">
                <div class="panel-body">
                    <div class="discount-review-header">
                        <div>
                            <h4 class="text-bold" style="margin-top: 0;">Discount review for {{ $item->companyName }}</h4>
                            <p class="text-muted" style="margin-bottom: 0;">
                                Invoice
                                <a href="{{ route('adviceNotes.show', ['adviceNote' => $item->advice_note_id]) }}" class="text-bold">{{ $invoiceNo }}</a>
                                @if ($item->registrationID)
                                    · {{ $item->registrationID }}
                                @endif
                            </p>
                        </div>
                        <div>
                            @if ($isApproved)
                                <span class="label label-success">APPROVED</span>
                            @elseif ($hasDiscount)
                                <span class="label label-warning">UNDER REVIEW</span>
                            @else
                                <span class="label label-default">NO REQUEST YET</span>
                            @endif
                        </div>
                    </div>

                    <div class="row discount-summary">
                        <div class="col-md-3 col-sm-6">
                            <div class="discount-summary-card">
                                <span class="text-muted">Invoice total</span>
                                <strong>{{ number_format($item->total_amount, 2) }} {{ $item->currency }}</strong>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="discount-summary-card">
                                <span class="text-muted">Discount requested</span>
                                <strong>
                                    @if ($hasDiscount)
                                        {{ number_format($item->discount, 2) }}%
                                    @else
                                        Not requested
                                    @endif
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="discount-summary-card">
                                <span class="text-muted">Amount requested</span>
                                <strong>
                                    @if ($hasDiscount)
                                        {{ number_format($requestedAmount, 2) }} {{ $item->currency }}
                                    @else
                                        —
                                    @endif
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="discount-summary-card">
                                <span class="text-muted">{{ $isApproved ? 'Approved by' : 'Requested by' }}</span>
                                <strong>
                                    @if ($isApproved)
                                        {{ $approverName !== '' ? $approverName : 'N/A' }}
                                    @elseif ($hasDiscount)
                                        {{ $requesterName !== '' ? $requesterName : 'N/A' }}
                                    @else
                                        —
                                    @endif
                                </strong>
                            </div>
                        </div>
                    </div>

                    @if ($attachmentUrl && !$comments->contains('discount_attachment', $item->discount_attachment))
                        <div class="alert alert-info alert-styled-left">
                            A supporting document is attached:
                            @if (strtolower(pathinfo($attachmentName, PATHINFO_EXTENSION)) === 'pdf')
                                @include('advice_note.partials.discount-pdf', ['path' => $item->discount_attachment])
                            @else
                                <a href="{{ $attachmentUrl }}" target="_blank" rel="noopener">{{ $attachmentName }}</a>
                            @endif
                        </div>
                    @endif

                    @if (!$hasDiscount)
                        <div class="discount-panel">
                            <h5 class="text-bold">Request a discount</h5>
                            <p class="text-muted">Choose percent or amount, then tell us why this invoice should be discounted. You can attach a supporting document if you have one.</p>
                            <form action="{{ route('apply_discount') }}" method="POST" enctype="multipart/form-data" id="discountRequestForm">
                                @csrf
                                <input type="hidden" name="adviceNoteId" value="{{ $item->advice_note_id }}">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label for="discountMode">Apply by <span class="text-danger">*</span></label>
                                        <select id="discountMode" name="discount_mode" class="form-control" required>
                                            <option value="percent" {{ $discountMode === 'percent' ? 'selected' : '' }}>Percent</option>
                                            <option value="amount" {{ $discountMode === 'amount' ? 'selected' : '' }}>Amount ({{ $item->currency }})</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label for="discountValue" id="discountValueLabel">Discount percentage <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" name="discount" id="discountValue" class="form-control"
                                            placeholder="For example, 5" value="{{ old('discount') }}" min="0.01"
                                            max="{{ $discountMode === 'amount' ? $maxDiscountAmount : 50 }}" required
                                            aria-describedby="discountValueHelp">
                                        <span class="help-block" id="discountValueHelp">Enter a percentage greater than 0 and not more than 50.</span>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Equivalent</label>
                                        <p class="form-control-static text-bold" id="discountEquivalent">—</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 form-group">
                                        <label>Supporting document <span class="text-muted">(optional)</span></label>
                                        <input type="file" name="discount_attachment" class="form-control discount-file-input"
                                            accept=".pdf,application/pdf">
                                        <span class="help-block">PDF only. Maximum size 1 MB.</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Why is this discount needed? <span class="text-danger">*</span></label>
                                    <textarea name="discount_reasons" class="form-control" rows="4"
                                        placeholder="Share the reason so the reviewer can understand the request." required>{{ old('discount_reasons') }}</textarea>
                                </div>
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Send discount request</button>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="discount-panel">
                            <h5 class="text-bold">Conversation</h5>
                            <p class="text-muted">Everyone reviewing this request can follow the discussion here.</p>
                            <ul class="discount-chat">
                                @forelse ($comments as $com)
                                    @php
                                        $isMine = $com->commentedBy === Auth::user()->user_uuid;
                                        $commenter = trim(($com->first_name ?? '') . ' ' . ($com->last_name ?? ''));
                                    @endphp
                                    <li class="discount-chat-item {{ $isMine ? 'is-mine' : '' }}">
                                        <div class="discount-chat-bubble">
                                            <div class="discount-chat-meta">
                                                <strong>{{ $commenter !== '' ? $commenter : 'Officer' }}</strong>
                                                @if (!empty($com->name))
                                                    <span>{{ $com->name }}</span>
                                                @endif
                                                <span>{{ date('d M Y, h:i A', strtotime($com->commentDate)) }}</span>
                                            </div>
                                            <div>{{ $com->comment }}</div>
                                            @if ($com->discount_attachment)
                                                @include('advice_note.partials.discount-pdf', ['path' => $com->discount_attachment])
                                            @endif
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-muted">No comments have been added yet.</li>
                                @endforelse
                            </ul>
                        </div>

                        @if (!$isApproved)
                            <div class="discount-panel">
                                @if ($isRequester)
                                    <h5 class="text-bold">Waiting for another officer</h5>
                                    <p>You sent this discount request, so you cannot approve it yourself. Another officer will review the conversation and make the decision.</p>
                                    <form action="{{ route('approve_discount') }}" method="POST" enctype="multipart/form-data" id="discountReviewForm">
                                        @csrf
                                        <input type="hidden" name="adviceNoteId" value="{{ $item->advice_note_id }}">
                                        <input type="hidden" name="descision" value="UNDER_REVIEW">
                                        <div class="form-group">
                                            <label>Add a comment</label>
                                            <textarea name="comment" class="form-control" rows="3"
                                                placeholder="Add any extra detail for the reviewer." required>{{ old('comment') }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Supporting document <span class="text-muted">(optional)</span></label>
                                            <input type="file" name="discount_attachment" class="form-control discount-file-input"
                                                accept=".pdf,application/pdf">
                                            <span class="help-block">PDF only. Maximum size 1 MB.</span>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-default">Add comment</button>
                                        </div>
                                    </form>
                                @else
                                    <h5 class="text-bold">Your decision</h5>
                                    <p class="text-muted">Review the request, leave a comment, and approve it only if you are satisfied. A supporting document is optional.</p>
                                    <form action="{{ route('approve_discount') }}" method="POST" enctype="multipart/form-data" id="discountReviewForm">
                                        @csrf
                                        <input type="hidden" name="adviceNoteId" value="{{ $item->advice_note_id }}">
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label>Decision <span class="text-danger">*</span></label>
                                                <select name="descision" class="form-control" required>
                                                    <option value="UNDER_REVIEW" {{ old('descision') === 'APPROVED' ? '' : 'selected' }}>Keep under review</option>
                                                    <option value="APPROVED" {{ old('descision') === 'APPROVED' ? 'selected' : '' }}>Approve discount</option>
                                                </select>
                                            </div>
                                            <div class="col-md-8 form-group">
                                                <label>Supporting document <span class="text-muted">(optional)</span></label>
                                                <input type="file" name="discount_attachment" class="form-control discount-file-input"
                                                    accept=".pdf,application/pdf">
                                                <span class="help-block">PDF only. Maximum size 1 MB.</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Comment <span class="text-danger">*</span></label>
                                            <textarea name="comment" class="form-control" rows="3"
                                                placeholder="Explain your decision in a short note." required>{{ old('comment') }}</textarea>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-primary">Save decision</button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-success alert-styled-left">
                                This discount was approved{{ $approverName !== '' ? ' by ' . $approverName : '' }}.
                                The requested amount has been applied to the invoice.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        <dialog id="discountPdf" aria-labelledby="discountPdfTitle" style="width:min(960px,95vw);border:0;border-radius:8px">
            <form method="dialog">
                <button type="submit" class="close" aria-label="Close preview">&times;</button>
                <h5 id="discountPdfTitle">Supporting document</h5>
            </form>
            <iframe title="Supporting document PDF" style="width:100%;height:70vh;border:0"></iframe>
            <a target="_blank" rel="noopener">Open PDF in a new tab</a>
        </dialog>
    </x-app-layout>
@endif

<style>
    .discount-review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }
    .discount-summary {
        margin-bottom: 20px;
    }
    .discount-summary-card {
        background: #f8f9fb;
        border: 1px solid #e6e9ee;
        border-radius: 4px;
        padding: 14px 16px;
        margin-bottom: 12px;
        min-height: 78px;
    }
    .discount-summary-card span {
        display: block;
        margin-bottom: 6px;
    }
    .discount-summary-card strong {
        font-size: 16px;
    }
    .discount-panel {
        border: 1px solid #e6e9ee;
        border-radius: 4px;
        padding: 18px;
        margin-bottom: 18px;
    }
    .discount-chat {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .discount-chat-item {
        display: flex;
        margin-bottom: 12px;
    }
    .discount-chat-item.is-mine {
        justify-content: flex-end;
    }
    .discount-chat-bubble {
        max-width: 78%;
        background: #f4f6f8;
        border-radius: 10px;
        padding: 10px 12px;
    }
    .discount-chat-item.is-mine .discount-chat-bubble {
        background: #e8f3ff;
    }
    .discount-chat-meta {
        font-size: 12px;
        color: #777;
        margin-bottom: 6px;
    }
    .discount-chat-meta strong {
        color: #333;
        margin-right: 6px;
    }
    .discount-chat-meta span {
        margin-right: 6px;
    }
    @media (max-width: 767px) {
        .discount-review-header {
            flex-direction: column;
        }
        .discount-chat-bubble {
            max-width: 100%;
        }
    }
</style>

<script>
    (function () {
        var preview = document.getElementById('discountPdf');
        if (preview && preview.showModal) {
            var frame = preview.querySelector('iframe');
            document.querySelectorAll('.discount-pdf').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    frame.src = link.href;
                    preview.querySelector('a').href = link.href;
                    preview.showModal();
                });
            });
            preview.addEventListener('close', function () {
                frame.removeAttribute('src');
            });
        }

        var maxBytes = 1024 * 1024;
        Array.prototype.forEach.call(document.querySelectorAll('.discount-file-input'), function (input) {
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (file && (file.size > maxBytes || !/\.pdf$/i.test(file.name))) {
                    var message = 'Please choose a PDF no larger than 1 MB.';
                    input.value = '';
                    if (window.samsToast) {
                        window.samsToast('error', message);
                    } else {
                        alert(message);
                    }
                }
            });
        });

        var form = document.getElementById('discountRequestForm');
        if (!form) {
            return;
        }

        var total = @json($item ? (float) $item->total_amount : 0);
        var currency = @json($item->currency ?? '');
        var maxAmount = @json(isset($maxDiscountAmount) ? (float) $maxDiscountAmount : 0);
        var mode = document.getElementById('discountMode');
        var input = document.getElementById('discountValue');
        var label = document.getElementById('discountValueLabel');
        var help = document.getElementById('discountValueHelp');
        var equivalent = document.getElementById('discountEquivalent');

        function money(value) {
            return Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + currency;
        }

        function syncMode(convertValue) {
            var isAmount = mode.value === 'amount';
            var current = parseFloat(input.value);
            label.innerHTML = (isAmount ? 'Discount amount' : 'Discount percentage') + ' <span class="text-danger">*</span>';
            input.max = isAmount ? maxAmount : 50;
            input.placeholder = isAmount ? 'For example, 100.00' : 'For example, 5';
            help.textContent = isAmount
                ? 'Enter an amount greater than 0 and not more than ' + money(maxAmount) + ' (50% of the invoice total).'
                : 'Enter a percentage greater than 0 and not more than 50.';

            if (convertValue && !isNaN(current) && current > 0 && total > 0) {
                input.value = isAmount
                    ? (Math.ceil((total * (current / 100)) * 100) / 100).toFixed(2)
                    : ((current / total) * 100).toFixed(2);
            }
            updateEquivalent();
        }

        function updateEquivalent() {
            var value = parseFloat(input.value);
            if (isNaN(value) || value <= 0 || total <= 0) {
                equivalent.textContent = '—';
                return;
            }
            if (mode.value === 'amount') {
                equivalent.textContent = ((value / total) * 100).toFixed(2) + '% of the invoice total';
            } else {
                equivalent.textContent = money(Math.ceil((total * (value / 100)) * 100) / 100);
            }
        }

        mode.addEventListener('change', function () {
            syncMode(true);
            input.focus();
        });
        input.addEventListener('input', updateEquivalent);
        syncMode(false);
    })();
</script>
