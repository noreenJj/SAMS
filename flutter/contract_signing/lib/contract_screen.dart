import 'package:flutter/material.dart';
import 'package:printing/printing.dart';
import 'package:qr_flutter/qr_flutter.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'api.dart';
import 'contract_pdf.dart';
import 'main.dart' show tantradeBlue, tantradeGold;
import 'models.dart';
import 'page5.dart';
import 'signing_form.dart';

class ContractScreen extends StatefulWidget {
  const ContractScreen({super.key, required this.registrationId, required this.api});

  final String registrationId;
  final ContractApi api;

  @override
  State<ContractScreen> createState() => _ContractScreenState();
}

class _ContractScreenState extends State<ContractScreen> {
  final _scroll = ScrollController();
  final _endOfContract = GlobalKey();

  ContractStatus? _status;
  String? _loadError;
  bool _reviewed = false;
  bool _downloading = false;

  String get _reviewKey => 'contract_reviewed_${widget.registrationId}';

  @override
  void initState() {
    super.initState();
    _scroll.addListener(_checkReviewed);
    _load();
  }

  @override
  void dispose() {
    _scroll.dispose();
    super.dispose();
  }

  Future<void> _load() async {
    setState(() => _loadError = null);
    try {
      final prefs = await SharedPreferences.getInstance();
      final status = await widget.api.status(widget.registrationId);
      if (!mounted) return;
      setState(() {
        _status = status;
        _reviewed = prefs.getBool(_reviewKey) ?? false;
      });
      WidgetsBinding.instance.addPostFrameCallback((_) => _checkReviewed());
    } catch (e) {
      if (mounted) setState(() => _loadError = '$e');
    }
  }

  /// The signing form unlocks once the end of the last page has been on screen.
  void _checkReviewed() {
    if (_reviewed) return;
    final box = _endOfContract.currentContext?.findRenderObject() as RenderBox?;
    if (box == null || !box.attached) return;
    final top = box.localToGlobal(Offset.zero).dy;
    if (top <= MediaQuery.sizeOf(context).height) {
      setState(() => _reviewed = true);
      SharedPreferences.getInstance().then((p) => p.setBool(_reviewKey, true));
    }
  }

  Future<String?> _sign(SigningInput input) async {
    final status = _status!;
    try {
      final updated = await widget.api.sign(
        registrationId: status.registrationId,
        signerType: status.nextSigner!,
        firstName: input.firstName,
        middleName: input.middleName,
        lastName: input.lastName,
        qualification: input.qualification,
        address: input.address,
        signaturePng: input.signaturePng,
      );
      if (!mounted) return null;
      setState(() => _status = updated);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text(updated.isComplete
            ? 'Contract is now fully executed.'
            : 'Signature saved. The witness signs next.'),
      ));
      return null;
    } catch (e) {
      return '$e';
    }
  }

  Future<void> _download() async {
    setState(() => _downloading = true);
    try {
      final bytes = await buildContractPdf(_status!, widget.api);
      await Printing.sharePdf(bytes: bytes, filename: 'DITF_Contract_${widget.registrationId}.pdf');
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Unable to generate PDF: $e')));
      }
    } finally {
      if (mounted) setState(() => _downloading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final status = _status;
    return Scaffold(
      body: status == null
          ? Center(
              child: _loadError == null
                  ? const CircularProgressIndicator()
                  : _ErrorBox(message: _loadError!, onRetry: _load),
            )
          : RefreshIndicator(
              onRefresh: _load,
              child: SingleChildScrollView(
                controller: _scroll,
                physics: const AlwaysScrollableScrollPhysics(),
                child: Center(
                  child: ConstrainedBox(
                    constraints: const BoxConstraints(maxWidth: 920),
                    child: Padding(
                      padding: const EdgeInsets.all(16),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          _Header(status: status),
                          const SizedBox(height: 16),
                          _SignaturesCard(status: status),
                          const SizedBox(height: 16),
                          for (final (i, page) in contractPagesFor(status).indexed) ...[
                            Card(
                              clipBehavior: Clip.antiAlias,
                              child: AspectRatio(
                                aspectRatio: 2480 / 3508,
                                child: _MarkedPage(asset: page, marks: marksForPage(status, i + 1)),
                              ),
                            ),
                            const SizedBox(height: 12),
                          ],
                          SizedBox(key: _endOfContract, height: 1),
                          const SizedBox(height: 8),
                          _actionCard(status),
                          if (!status.isComplete && status.appUrl.isNotEmpty) ...[
                            const SizedBox(height: 16),
                            _QrCard(url: status.appUrl),
                          ],
                          const SizedBox(height: 40),
                        ],
                      ),
                    ),
                  ),
                ),
              ),
            ),
    );
  }

  Widget _actionCard(ContractStatus status) {
    if (status.isComplete) {
      return _Panel(
        color: Colors.green.shade50,
        child: Column(children: [
          Icon(Icons.verified, color: Colors.green.shade700, size: 48),
          const SizedBox(height: 8),
          const Text('This contract has been signed by both parties',
              textAlign: TextAlign.center, style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
          const SizedBox(height: 16),
          FilledButton.icon(
            onPressed: _downloading ? null : _download,
            icon: const Icon(Icons.download),
            label: Text(_downloading ? 'Preparing PDF…' : 'Download signed contract (PDF)'),
          ),
        ]),
      );
    }
    if (!status.isPaid) {
      final p = status.payment;
      return _Panel(
        color: Colors.orange.shade50,
        child: Column(children: [
          Icon(Icons.lock_clock, color: Colors.orange.shade800, size: 44),
          const SizedBox(height: 8),
          const Text('Payment required to sign',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
          const SizedBox(height: 8),
          Text(
            p == null
                ? 'Payment status not available. If you have paid, wait a few minutes and reload, or contact support.'
                : 'Control number ${p.controlNumber}: balance ${_money(p.balance, p.currency)} '
                    'of ${_money(p.totalAmount, p.currency)}. You can sign once the invoice is fully paid.',
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 12),
          OutlinedButton.icon(onPressed: _load, icon: const Icon(Icons.refresh), label: const Text('Check again')),
        ]),
      );
    }
    if (!_reviewed) {
      return _Panel(
        color: Colors.blue.shade50,
        child: const Row(children: [
          Icon(Icons.arrow_downward),
          SizedBox(width: 12),
          Expanded(child: Text('Scroll through all pages of the contract to proceed to signing.')),
        ]),
      );
    }
    return _Panel(
      color: Colors.white,
      child: SigningForm(
        key: ValueKey(status.nextSigner),
        signerType: status.nextSigner!,
        onSubmit: _sign,
      ),
    );
  }
}

String _money(double v, String currency) {
  final s = v.toStringAsFixed(v == v.roundToDouble() ? 0 : 2);
  final parts = s.split('.');
  final whole = parts[0].replaceAllMapped(RegExp(r'\B(?=(\d{3})+(?!\d))'), (_) => ',');
  return '$currency $whole${parts.length > 1 ? '.${parts[1]}' : ''}';
}

class _Header extends StatelessWidget {
  const _Header({required this.status});
  final ContractStatus status;

  @override
  Widget build(BuildContext context) {
    final paid = status.isPaid;
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: tantradeBlue,
        borderRadius: BorderRadius.circular(12),
        border: const Border(bottom: BorderSide(color: tantradeGold, width: 4)),
      ),
      child: Wrap(
        spacing: 20,
        runSpacing: 12,
        crossAxisAlignment: WrapCrossAlignment.center,
        children: [
          Container(
            padding: const EdgeInsets.all(6),
            decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(8)),
            child: Image.asset('assets/images/logo.png', height: 44),
          ),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('DITF Exhibitor Contract',
                  style: TextStyle(color: Colors.white70, letterSpacing: 0.5)),
              Text(status.company.name.isEmpty ? '—' : status.company.name,
                  style: const TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.bold)),
              Text('Registration ID: ${status.registrationId}', style: const TextStyle(color: Colors.white70)),
            ],
          ),
          Chip(
            avatar: Icon(paid ? Icons.check_circle : Icons.pending, color: paid ? Colors.green.shade800 : Colors.orange.shade900, size: 18),
            label: Text(paid ? 'Payment: PAID' : 'Payment: OUTSTANDING'),
            backgroundColor: paid ? Colors.green.shade100 : Colors.orange.shade100,
          ),
        ],
      ),
    );
  }
}

class _SignaturesCard extends StatelessWidget {
  const _SignaturesCard({required this.status});
  final ContractStatus status;

  @override
  Widget build(BuildContext context) => Row(
        children: [
          for (final type in ['exhibitor', 'witness']) ...[
            if (type == 'witness') const SizedBox(width: 12),
            Expanded(child: _slot(type, status.signatureOf(type))),
          ],
        ],
      );

  Widget _slot(String type, Signature? sig) => _Panel(
        color: sig == null ? Colors.white : Colors.green.shade50,
        child: Row(children: [
          Icon(sig == null ? Icons.radio_button_unchecked : Icons.check_circle,
              color: sig == null ? Colors.grey : Colors.green.shade700),
          const SizedBox(width: 10),
          Expanded(
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Text(type == 'witness' ? 'Witness' : 'Exhibitor', style: const TextStyle(fontWeight: FontWeight.w600)),
              Text(
                sig == null
                    ? 'Not signed yet'
                    : '${sig.fullName}${sig.signedAt == null ? '' : '\n${formatDate(sig.signedAt!)}'}',
                style: TextStyle(color: Colors.grey.shade700),
              ),
            ]),
          ),
        ]),
      );
}

class _QrCard extends StatelessWidget {
  const _QrCard({required this.url});
  final String url;

  @override
  Widget build(BuildContext context) => _Panel(
        color: Colors.white,
        child: Row(children: [
          QrImageView(data: url, size: 120, backgroundColor: Colors.white),
          const SizedBox(width: 16),
          const Expanded(
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Text('Scan to open on phone', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
              SizedBox(height: 4),
              Text('Signing is easier with a finger. Open this page on your smartphone, log in to SAMS and sign there.'),
            ]),
          ),
        ]),
      );
}

class _Panel extends StatelessWidget {
  const _Panel({required this.child, required this.color});
  final Widget child;
  final Color color;

  @override
  Widget build(BuildContext context) => Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: color,
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: Colors.black12),
        ),
        child: child,
      );
}

class _ErrorBox extends StatelessWidget {
  const _ErrorBox({required this.message, required this.onRetry});
  final String message;
  final VoidCallback onRetry;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.all(24),
        child: Column(mainAxisSize: MainAxisSize.min, children: [
          Icon(Icons.error_outline, size: 48, color: Theme.of(context).colorScheme.error),
          const SizedBox(height: 12),
          Text(message, textAlign: TextAlign.center, style: const TextStyle(fontSize: 16)),
          const SizedBox(height: 16),
          FilledButton(onPressed: onRetry, child: const Text('Try again')),
        ]),
      );
}

/// A contract page with its marks (company name, Director General, the
/// exhibitor's signatures) written in, exactly as the PDF will show them.
class _MarkedPage extends StatelessWidget {
  const _MarkedPage({required this.asset, required this.marks});
  final String asset;
  final List<PageMark> marks;

  @override
  Widget build(BuildContext context) => LayoutBuilder(builder: (context, box) {
        final k = box.maxWidth / page5Width;
        final size = page5FontSize * k;
        return Stack(children: [
          Positioned.fill(child: Image.asset(asset, fit: BoxFit.fill, cacheWidth: 1400)),
          for (final m in marks)
            switch (m) {
              // Up to two lines at full size, the last one on the printed line;
              // anything longer shrinks to fit.
              TextMark(maxWidth: final max?) => Positioned(
                  left: m.x * k,
                  top: m.y * k - size * 0.72 - size * _lineGap,
                  width: max * k,
                  height: size * (1.2 + _lineGap),
                  child: FittedBox(
                    fit: BoxFit.scaleDown,
                    alignment: Alignment.bottomLeft,
                    child: SizedBox(width: max * k, child: _markText(m, size, wrap: true)),
                  ),
                ),
              TextMark() => Positioned(
                  left: m.x * k,
                  top: m.y * k - size * 0.62,
                  child: _markText(m, size),
                ),
              SignatureMark() => Positioned(
                  left: m.x * k,
                  top: m.y * k - SignatureMark.height * k * 0.6,
                  width: SignatureMark.width * k,
                  height: SignatureMark.height * k,
                  child: Image.network(
                    m.url,
                    fit: BoxFit.contain,
                    alignment: Alignment.centerLeft,
                    errorBuilder: (_, _, _) => const SizedBox.shrink(),
                  ),
                ),
            },
        ]);
      });
}

/// Distance between two wrapped lines, in font sizes (the scan's own spacing).
const _lineGap = 1.3;

Widget _markText(TextMark m, double size, {bool wrap = false}) => Text(m.text,
    maxLines: wrap ? null : 1,
    softWrap: wrap,
    style: TextStyle(
      fontFamily: 'Arial',
      fontFamilyFallback: const ['Helvetica', 'Liberation Sans', 'sans-serif'],
      fontSize: size,
      height: wrap ? _lineGap : 1.0,
      fontWeight: m.bold ? FontWeight.bold : FontWeight.normal,
      color: Colors.black,
    ));
