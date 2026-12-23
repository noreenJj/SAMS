import 'dart:typed_data';

import 'package:flutter/material.dart';
import 'package:signature/signature.dart';

/// What the signer typed and drew.
class SigningInput {
  SigningInput({
    required this.firstName,
    required this.middleName,
    required this.lastName,
    required this.qualification,
    required this.address,
    required this.signaturePng,
  });

  final String firstName;
  final String middleName;
  final String lastName;
  final String qualification;
  final String address;
  final Uint8List signaturePng;
}

class SigningForm extends StatefulWidget {
  const SigningForm({super.key, required this.signerType, required this.onSubmit});

  /// 'exhibitor' or 'witness'
  final String signerType;

  /// Returns an error message, or null when the signature was saved.
  final Future<String?> Function(SigningInput input) onSubmit;

  @override
  State<SigningForm> createState() => _SigningFormState();
}

class _SigningFormState extends State<SigningForm> {
  final _formKey = GlobalKey<FormState>();
  final _first = TextEditingController();
  final _middle = TextEditingController();
  final _last = TextEditingController();
  final _qualification = TextEditingController();
  final _address = TextEditingController();
  final _pad = SignatureController(
    penStrokeWidth: 2.5,
    penColor: const Color(0xFF1F35C9), // ballpoint blue, as on the paper contracts
    exportBackgroundColor: Colors.transparent,
  );

  bool _agreed = false;
  bool _busy = false;
  String? _error;

  @override
  void dispose() {
    for (final c in [_first, _middle, _last, _qualification, _address]) {
      c.dispose();
    }
    _pad.dispose();
    super.dispose();
  }

  String get _role => widget.signerType == 'witness' ? 'Witness' : 'Exhibitor';

  Future<void> _submit() async {
    setState(() => _error = null);
    if (!(_formKey.currentState?.validate() ?? false)) {
      setState(() => _error = 'Please fill in the fields marked in red.');
      return;
    }
    if (_pad.isEmpty) {
      setState(() => _error = 'Please draw your signature in the box.');
      return;
    }
    if (!_agreed) {
      setState(() => _error = 'Please confirm that you have read and agree to the contract.');
      return;
    }

    setState(() => _busy = true);
    final png = await _pad.toPngBytes(width: 600, height: 220);
    if (png == null) {
      setState(() {
        _busy = false;
        _error = 'Could not read the signature. Please clear it and draw again.';
      });
      return;
    }

    final error = await widget.onSubmit(SigningInput(
      firstName: _first.text.trim(),
      middleName: _middle.text.trim(),
      lastName: _last.text.trim(),
      qualification: _qualification.text.trim(),
      address: _address.text.trim(),
      signaturePng: png,
    ));
    if (!mounted) return;
    setState(() {
      _busy = false;
      _error = error;
    });
  }

  String? _required(String? v) => (v == null || v.trim().isEmpty) ? 'Required' : null;

  @override
  Widget build(BuildContext context) {
    final wide = MediaQuery.sizeOf(context).width > 700;
    final names = [
      _field(_first, 'First name *', validator: _required),
      _field(_middle, 'Middle name *', validator: _required),
      _field(_last, 'Last name *', validator: _required),
    ];

    return Form(
      key: _formKey,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text('Sign as $_role', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 4),
          Text(
            widget.signerType == 'witness'
                ? 'For the person who witnesses the exhibitor signing this contract.'
                : 'For the person who signs on behalf of the company.',
            style: TextStyle(color: Colors.grey.shade700),
          ),
          const SizedBox(height: 16),
          if (wide)
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                for (var i = 0; i < names.length; i++) ...[
                  if (i > 0) const SizedBox(width: 12),
                  Expanded(child: names[i]),
                ],
              ],
            )
          else
            for (final f in names) ...[f, const SizedBox(height: 12)],
          if (wide) const SizedBox(height: 12),
          _field(_qualification, 'Title / position (e.g. Director) *', validator: _required),
          const SizedBox(height: 12),
          _field(_address, 'Address *', maxLines: 2, validator: _required),
          const SizedBox(height: 16),
          Row(
            children: [
              const Expanded(child: Text('Signature *', style: TextStyle(fontWeight: FontWeight.w600))),
              TextButton.icon(
                onPressed: _busy ? null : _pad.clear,
                icon: const Icon(Icons.refresh),
                label: const Text('Clear'),
              ),
            ],
          ),
          Center(
            child: ConstrainedBox(
              constraints: const BoxConstraints(maxWidth: 600),
              child: Container(
                decoration: BoxDecoration(
                  border: Border.all(color: Colors.grey.shade400),
                  borderRadius: BorderRadius.circular(6),
                  color: Colors.white,
                ),
                clipBehavior: Clip.antiAlias,
                child: Signature(controller: _pad, height: 220, backgroundColor: Colors.white),
              ),
            ),
          ),
          const SizedBox(height: 4),
          Text('Draw with your mouse, finger or stylus.',
              textAlign: TextAlign.center, style: TextStyle(color: Colors.grey.shade600, fontSize: 12)),
          const SizedBox(height: 12),
          CheckboxListTile(
            value: _agreed,
            onChanged: _busy ? null : (v) => setState(() => _agreed = v ?? false),
            controlAffinity: ListTileControlAffinity.leading,
            contentPadding: EdgeInsets.zero,
            title: const Text('I have read the contract and agree to its terms.'),
          ),
          if (_error != null) ...[
            const SizedBox(height: 8),
            Text(_error!, style: TextStyle(color: Theme.of(context).colorScheme.error)),
          ],
          const SizedBox(height: 16),
          FilledButton.icon(
            onPressed: _busy ? null : _submit,
            style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 18)),
            icon: _busy
                ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                : const Icon(Icons.draw),
            label: Text(_busy ? 'Saving…' : 'Sign contract as $_role'),
          ),
        ],
      ),
    );
  }

  Widget _field(TextEditingController c, String label,
          {String? Function(String?)? validator, int maxLines = 1}) =>
      TextFormField(
        controller: c,
        enabled: !_busy,
        maxLines: maxLines,
        maxLength: maxLines == 1 ? 100 : 255,
        validator: validator,
        decoration: InputDecoration(labelText: label, counterText: ''),
      );
}
