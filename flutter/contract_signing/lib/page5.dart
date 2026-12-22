import 'models.dart';

/// Page 5 is the signature page. Everything written onto it is placed in the
/// coordinates of a 1623-px-wide preview of the 2480x3508 scan: x where the
/// text starts, y the centre of the printed line.
const page5Width = 1623.0;
const page5Height = page5Width * 3508 / 2480;

const page5Original = 'assets/contract/contract_page__page_5.jpg';

/// Same scan with only the Director General's lines blanked. The TanTrade
/// witness (Mwadawa Ally Msongo) stays as scanned.
const page5NewOrganiser = 'assets/contract/contract_page__page_5_blank.jpg';

String page5Asset(ContractStatus status) =>
    status.organiser == null ? page5Original : page5NewOrganiser;

List<String> contractPagesFor(ContractStatus status) => [
      for (var i = 1; i <= 4; i++) 'assets/contract/contract_page__page_$i.jpg',
      page5Asset(status),
    ];

sealed class PageMark {
  const PageMark(this.x, this.y);
  final double x;
  final double y;
}

class TextMark extends PageMark {
  const TextMark(super.x, super.y, this.text, {this.bold = false, this.maxWidth});
  final String text;
  final bool bold;

  /// When set, the text shrinks (never grows) to fit this width.
  final double? maxWidth;
}

class SignatureMark extends PageMark {
  const SignatureMark(super.x, super.y, this.url);
  final String url;
  static const width = 330.0;
  static const height = 92.0;
}

/// Font size of the printed contract text, in preview pixels.
const page5FontSize = 31.0;

/// Page 1: the exhibitor's name goes in the blank line between "AND" and
/// "(hereinafter called "PARTICIPANT/EXHIBITOR")". Long names shrink to fit.
List<PageMark> page1Marks(ContractStatus status) => [
      if (status.company.name.trim().isNotEmpty)
        TextMark(197, 1137, status.company.name.trim().toUpperCase(), bold: true, maxWidth: 780),
    ];

/// Marks for page [number] (1-based) of this contract.
List<PageMark> marksForPage(ContractStatus status, int number) => switch (number) {
      1 => page1Marks(status),
      5 => page5Marks(status),
      _ => const [],
    };

/// What gets written onto page 5 for this contract.
List<PageMark> page5Marks(ContractStatus status) {
  final marks = <PageMark>[];

  final dg = status.organiser;
  if (dg != null) {
    // The blanked block: labels and values, in the scan's own positions.
    marks.addAll([
      const TextMark(197, 318, 'NAME:', bold: true),
      if (dg.name.isNotEmpty) TextMark(312, 318, dg.name.toUpperCase()),
      const TextMark(197, 380, 'QUALIFICATION:', bold: true),
      if (dg.title.isNotEmpty) TextMark(468, 380, _expandTitle(dg.title)),
      const TextMark(197, 443, 'SIGNATURE:', bold: true),
      if (dg.signatureUrl.isNotEmpty) SignatureMark(430, 443, dg.signatureUrl),
    ]);
  }

  const slots = {
    'exhibitor': (name: 942.0, signature: 1005.0, qualification: 1068.0, address: 1130.0),
    'witness': (name: 1318.0, signature: 1381.0, qualification: 1443.0, address: 1506.0),
  };
  for (final MapEntry(key: type, value: y) in slots.entries) {
    final sig = status.signatureOf(type);
    if (sig == null) continue;
    marks.add(TextMark(320, y.name, sig.fullName.toUpperCase()));
    if (sig.imageUrl.isNotEmpty) marks.add(SignatureMark(420, y.signature, sig.imageUrl));
    if (sig.qualification.isNotEmpty) marks.add(TextMark(475, y.qualification, sig.qualification.toUpperCase()));
    if (sig.address.isNotEmpty) marks.add(TextMark(385, y.address, sig.address.toUpperCase()));
  }
  return marks;
}

/// board_signing may store the title as "DG"; the contract spells it out.
String _expandTitle(String title) {
  final t = title.trim();
  switch (t.toUpperCase().replaceAll('.', '')) {
    case 'DG':
      return 'DIRECTOR GENERAL';
    case 'AG DG':
    case 'ACTING DG':
      return 'ACTING DIRECTOR GENERAL';
    default:
      return t.toUpperCase();
  }
}
