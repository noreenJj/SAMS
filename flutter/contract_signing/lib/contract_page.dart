import 'package:flutter/material.dart';

import 'page5.dart';

/// A contract page with its marks (company name, Director General, the
/// exhibitor's signatures) written in, exactly as the PDF will show them.
class ContractPage extends StatelessWidget {
  const ContractPage({super.key, required this.asset, required this.marks});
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
                  top: m.y * k - size * 0.64 - size * _lineGap,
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
      fontFamily: 'Arimo', // bundled; same metrics as the Arial in the scan
      fontSize: size,
      height: wrap ? _lineGap : 1.0,
      fontWeight: m.bold ? FontWeight.bold : FontWeight.normal,
      color: Colors.black,
    ));
