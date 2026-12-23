import 'package:flutter/material.dart';
import 'package:printing/printing.dart';

import 'api.dart';
import 'contract_pdf.dart';
import 'contract_reader.dart';
import 'main.dart' show tantradeBlue, tantradeGold;
import 'models.dart';
import 'phone_hint.dart';
import 'signing_form.dart';

class ContractScreen extends StatefulWidget {
  const ContractScreen({super.key, required this.registrationId, required this.api});

  final String registrationId;
  final ContractApi api;

  @override
  State<ContractScreen> createState() => _ContractScreenState();
}

class _ContractScreenState extends State<ContractScreen> {
  final _formTop = GlobalKey();

  ContractStatus? _status;
  String? _loadError;

  /// The person now at the screen has read the contract. Cleared after each
  /// signature, so the second signer reads it too.
  bool _read = false;
  bool _opened = false;
  bool _downloading = false;

  /// Who is signing now. Either party may sign first.
  String? _signer;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loadError = null);
    try {
      final status = await widget.api.status(widget.registrationId);
      if (!mounted) return;
      _show(status);
      if (!_opened && status.canSign) {
        _opened = true;
        WidgetsBinding.instance.addPostFrameCallback((_) => _openReader());
      }
    } catch (e) {
      if (mounted) setState(() => _loadError = '$e');
    }
  }

  void _show(ContractStatus status) => setState(() {
        _status = status;
        if (status.unsigned.length == 1) {
          _signer = status.unsigned.first;
        } else if (!status.unsigned.contains(_signer)) {
          _signer = null;
        }
      });

  Future<void> _openReader() async {
    final status = _status;
    if (status == null || !mounted) return;
    final done = await showContractReader(context, status, mustRead: status.canSign && !_read);
    if (done && status.canSign && mounted) {
      setState(() => _read = true);
      _goToForm();
    }
  }

  Future<void> _choose(String signer) async {
    setState(() => _signer = signer);
    _read ? _goToForm() : await _openReader();
  }

  void _goToForm() => WidgetsBinding.instance.addPostFrameCallback((_) {
        final target = _formTop.currentContext;
        if (target != null) {
          Scrollable.ensureVisible(target, duration: const Duration(milliseconds: 350), curve: Curves.easeOut);
        }
      });

  Future<String?> _sign(SigningInput input) async {
    final status = _status!;
    final signer = _signer!;
    try {
      final updated = await widget.api.sign(
        registrationId: status.registrationId,
        signerType: signer,
        firstName: input.firstName,
        middleName: input.middleName,
        lastName: input.lastName,
        qualification: input.qualification,
        address: input.address,
        signaturePng: input.signaturePng,
      );
      if (!mounted) return null;
      _read = false;
      _show(updated);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text(updated.isComplete
            ? 'Contract is now fully executed.'
            : 'Signature saved. The ${updated.unsigned.first} still needs to sign.'),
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
                          if (isComputer && status.canSign) ...[
                            PhoneHint(url: status.appUrl),
                            const SizedBox(height: 16),
                          ],
                          if (status.canSign && status.unsigned.length > 1) ...[
                            Text('Who is signing now?', style: Theme.of(context).textTheme.titleMedium),
                            const SizedBox(height: 8),
                          ],
                          _SignerCards(status: status, selected: _signer, onChoose: _choose),
                          SizedBox(key: _formTop, height: 16),
                          _actionCard(status),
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
          const SizedBox(height: 8),
          _viewButton('View the contract'),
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
          Wrap(spacing: 8, runSpacing: 8, alignment: WrapAlignment.center, children: [
            OutlinedButton.icon(onPressed: _load, icon: const Icon(Icons.refresh), label: const Text('Check again')),
            _viewButton('View the contract'),
          ]),
        ]),
      );
    }
    if (!_read) {
      final signed = status.signatures.isNotEmpty;
      return _Panel(
        color: Colors.white,
        child: Column(children: [
          const SizedBox(height: 8),
          const Icon(Icons.menu_book, color: tantradeBlue, size: 48),
          const SizedBox(height: 12),
          Text(signed ? 'Now the ${status.unsigned.first} reads and signs' : 'Read the contract first',
              textAlign: TextAlign.center, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
          const SizedBox(height: 6),
          Text('It is five pages long. The signing form opens when you reach the end.',
              textAlign: TextAlign.center, style: TextStyle(color: Colors.grey.shade700)),
          const SizedBox(height: 16),
          FilledButton.icon(
            onPressed: _openReader,
            style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(horizontal: 28, vertical: 18)),
            icon: const Icon(Icons.auto_stories),
            label: const Text('Read the contract'),
          ),
          const SizedBox(height: 8),
        ]),
      );
    }
    final signer = _signer;
    return _Panel(
      color: Colors.white,
      child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
        Row(children: [
          Icon(Icons.check_circle, color: Colors.green.shade700),
          const SizedBox(width: 8),
          const Expanded(child: Text('Contract read')),
          _viewButton('Read again'),
        ]),
        const Divider(height: 24),
        if (signer == null)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 20),
            child: Text('Choose above who is signing now: the exhibitor or the witness.',
                textAlign: TextAlign.center, style: TextStyle(fontSize: 16)),
          )
        else
          SigningForm(key: ValueKey(signer), signerType: signer, onSubmit: _sign),
      ]),
    );
  }

  Widget _viewButton(String label) => TextButton.icon(
        onPressed: _openReader,
        icon: const Icon(Icons.menu_book),
        label: Text(label),
      );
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

/// Exhibitor and witness: who has signed, and a tap to choose who signs now.
class _SignerCards extends StatelessWidget {
  const _SignerCards({required this.status, required this.selected, required this.onChoose});
  final ContractStatus status;
  final String? selected;
  final void Function(String signer) onChoose;

  @override
  Widget build(BuildContext context) => IntrinsicHeight(
        child: Row(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
          for (final type in ['exhibitor', 'witness']) ...[
            if (type == 'witness') const SizedBox(width: 12),
            Expanded(child: _card(type, status.signatureOf(type))),
          ],
        ]),
      );

  Widget _card(String type, Signature? sig) {
    final canTap = sig == null && status.canSign;
    final active = canTap && selected == type;
    final (icon, color) = sig != null
        ? (Icons.check_circle, Colors.green.shade700)
        : active
            ? (Icons.draw, tantradeBlue)
            : (canTap ? Icons.touch_app_outlined : Icons.schedule, Colors.grey.shade600);
    final note = sig != null
        ? 'Signed by ${sig.fullName}${sig.signedAt == null ? '' : '\n${formatDate(sig.signedAt!)}'}'
        : active
            ? 'Signing now'
            : (canTap ? 'Tap to sign' : 'Not signed yet');
    return Semantics(
      button: canTap,
      selected: active,
      child: Material(
        color: sig != null ? Colors.green.shade50 : (active ? const Color(0xFFE8EEF8) : Colors.white),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: BorderSide(color: active ? tantradeBlue : Colors.black12, width: active ? 2 : 1),
        ),
        clipBehavior: Clip.antiAlias,
        child: InkWell(
          onTap: canTap ? () => onChoose(type) : null,
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Row(children: [
              Icon(icon, color: color, size: 28),
              const SizedBox(width: 12),
              Expanded(
                child: Column(crossAxisAlignment: CrossAxisAlignment.start, mainAxisAlignment: MainAxisAlignment.center, children: [
                  Text(type == 'witness' ? 'Witness' : 'Exhibitor',
                      style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 16)),
                  Text(note, style: TextStyle(color: active ? tantradeBlue : Colors.grey.shade700)),
                ]),
              ),
            ]),
          ),
        ),
      ),
    );
  }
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
