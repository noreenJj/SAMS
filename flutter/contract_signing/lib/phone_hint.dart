import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';
import 'package:web/web.dart' as web;

/// True on a computer. Tablets count as phones: they are signed with a finger.
/// (An iPad reports itself as a Mac, but a Mac has no touch screen.)
final bool isComputer = switch (defaultTargetPlatform) {
  TargetPlatform.android || TargetPlatform.iOS => false,
  TargetPlatform.macOS => web.window.navigator.maxTouchPoints < 2,
  _ => true,
};

/// Red advice shown on computers: sign on a phone, with the QR code to get there.
class PhoneHint extends StatelessWidget {
  const PhoneHint({super.key, required this.url, this.compact = false});
  final String url;

  /// A thin strip for the reader; the QR code opens on a button.
  final bool compact;

  static const _red = Color(0xFFB3261E);

  @override
  Widget build(BuildContext context) {
    const title = 'You are on a computer. We recommend signing on a phone.';
    if (compact) {
      return Container(
        color: _red,
        padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 6),
        child: Row(children: [
          const Icon(Icons.warning_amber_rounded, color: Colors.white),
          const SizedBox(width: 10),
          const Expanded(child: Text(title, style: TextStyle(color: Colors.white, fontWeight: FontWeight.w600))),
          if (url.isNotEmpty)
            TextButton.icon(
              style: TextButton.styleFrom(foregroundColor: Colors.white),
              onPressed: () => showDialog<void>(
                context: context,
                builder: (context) => AlertDialog(
                  title: const Text('Scan with your phone', textAlign: TextAlign.center),
                  content: Column(mainAxisSize: MainAxisSize.min, children: [
                    SizedBox.square(dimension: 240, child: QrImageView(data: url, backgroundColor: Colors.white)),
                    const SizedBox(height: 8),
                    const Text('Log in to SAMS on your phone, then read and sign there.'),
                  ]),
                  actions: [TextButton(onPressed: () => Navigator.pop(context), child: const Text('Back to the contract'))],
                ),
              ),
              icon: const Icon(Icons.qr_code_2),
              label: const Text('Open on phone'),
            ),
        ]),
      );
    }
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFFFDECEA),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: _red, width: 1.5),
      ),
      child: Row(children: [
        const Icon(Icons.warning_amber_rounded, color: _red, size: 36),
        const SizedBox(width: 14),
        const Expanded(
          child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Text(title, style: TextStyle(color: _red, fontWeight: FontWeight.w700, fontSize: 16)),
            SizedBox(height: 4),
            Text.rich(TextSpan(children: [
              TextSpan(text: 'A signature drawn with a finger looks better than one drawn with a mouse. '),
              TextSpan(
                text: 'Scan the code with your phone, log in to SAMS and sign there. ',
                style: TextStyle(fontWeight: FontWeight.w700),
              ),
              TextSpan(text: 'You can still sign here if you have no phone.'),
            ])),
          ]),
        ),
        if (url.isNotEmpty) ...[
          const SizedBox(width: 14),
          QrImageView(data: url, size: 110, backgroundColor: Colors.white),
        ],
      ]),
    );
  }
}
