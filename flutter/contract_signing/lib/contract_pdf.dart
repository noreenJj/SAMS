import 'dart:typed_data';

import 'package:flutter/services.dart' show rootBundle;
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;

import 'api.dart';
import 'models.dart';
import 'page5.dart';

const _pxToPt = 595.28 / page5Width; // A4 width in points / preview width

/// The five contract pages with the signatures written onto page 5.
/// Built in the browser on every download; never stored.
Future<Uint8List> buildContractPdf(ContractStatus status, ContractApi api) async {
  final doc = pw.Document(title: 'DITF Contract ${status.registrationId}', author: 'TanTrade');

  final pages = contractPagesFor(status);
  final marks = [for (var i = 0; i < pages.length; i++) marksForPage(status, i + 1)];
  final images = <String, Uint8List?>{
    for (final m in marks.expand((x) => x).whereType<SignatureMark>()) m.url: await api.image(m.url),
  };
  final bold = pw.Font.ttf(await rootBundle.load('assets/fonts/Arimo-Bold.ttf'));
  final regular = pw.Font.ttf(await rootBundle.load('assets/fonts/Arimo-Regular.ttf'));

  for (var i = 0; i < pages.length; i++) {
    final bytes = (await rootBundle.load(pages[i])).buffer.asUint8List();
    final isLast = i == pages.length - 1;
    doc.addPage(pw.Page(
      pageFormat: PdfPageFormat.a4,
      margin: pw.EdgeInsets.zero,
      build: (_) => pw.Stack(children: [
        pw.Positioned.fill(child: pw.Image(pw.MemoryImage(bytes), fit: pw.BoxFit.fill)),
        for (final m in marks[i]) ?_mark(m, images, regular, bold),
        if (isLast)
          pw.Positioned(
            left: 72,
            right: 72,
            bottom: 70,
            child: pw.Text(
              'Exhibitor: ${status.company.name} (Registration ID ${status.registrationId}). '
              'Signed electronically through TanTrade SAMS'
              '${status.signatureOf('exhibitor')?.signedAt == null ? '' : ' on ${formatDate(status.signatureOf('exhibitor')!.signedAt!)}'}.',
              style: const pw.TextStyle(fontSize: 8, color: PdfColors.grey700),
            ),
          ),
      ]),
    ));
  }

  return doc.save();
}

pw.Widget? _mark(PageMark m, Map<String, Uint8List?> images, pw.Font regular, pw.Font bold) {
  const size = page5FontSize * _pxToPt;
  switch (m) {
    case TextMark(maxWidth: final max?):
      // Same rule as on screen: up to two lines at full size, then shrink.
      const gap = 1.3;
      return pw.Positioned(
        left: m.x * _pxToPt,
        top: m.y * _pxToPt - size * 0.64 - size * gap,
        child: pw.SizedBox(
          width: max * _pxToPt,
          height: size * (1.2 + gap),
          child: pw.FittedBox(
            fit: pw.BoxFit.scaleDown,
            alignment: pw.Alignment.bottomLeft,
            child: pw.SizedBox(
              width: max * _pxToPt,
              child: pw.Text(m.text,
                  style: pw.TextStyle(font: m.bold ? bold : regular, fontSize: size, lineSpacing: size * (gap - 1))),
            ),
          ),
        ),
      );
    case TextMark():
      return pw.Positioned(
        left: m.x * _pxToPt,
        top: m.y * _pxToPt - size * 0.62,
        child: pw.Text(m.text, style: pw.TextStyle(font: m.bold ? bold : regular, fontSize: size)),
      );
    case SignatureMark():
      final png = images[m.url];
      if (png == null) return null;
      return pw.Positioned(
        left: m.x * _pxToPt,
        top: m.y * _pxToPt - SignatureMark.height * _pxToPt * 0.6,
        child: pw.SizedBox(
          width: SignatureMark.width * _pxToPt,
          height: SignatureMark.height * _pxToPt,
          child: pw.Image(pw.MemoryImage(png), fit: pw.BoxFit.contain, alignment: pw.Alignment.centerLeft),
        ),
      );
  }
}

String formatDate(DateTime d) {
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  final l = d.toLocal();
  String two(int n) => n.toString().padLeft(2, '0');
  return '${l.day} ${months[l.month - 1]} ${l.year}, ${two(l.hour)}:${two(l.minute)}';
}
